<?php

namespace App\Http\Controllers;

use App\Models\VolunteerApplication;
use App\Services\GmailApiMailer;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class VolunteerApplicationController extends Controller
{
    public function publicCreate(): View
    {
        return view('volunteers.public-create');
    }

    public function publicStore(Request $request): RedirectResponse
    {
        $request->merge(['email' => Str::lower(trim((string) $request->input('email')))]);
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email'), Rule::unique('volunteer_applications', 'email')->where(fn ($query) => $query->whereIn('status', ['Pending', 'Approved']))],
            'phone' => ['required', 'string', 'max:30'],
            'address' => ['required', 'string', 'max:1000'],
            'blood_group' => ['required', 'in:A+,A-,B+,B-,AB+,AB-,O+,O-,Unknown'],
            'skills' => ['required', 'string', 'max:2000'],
            'availability' => ['required', 'string', 'max:255'],
            'experience' => ['nullable', 'string', 'max:2000'],
        ]);

        VolunteerApplication::create($data);

        return redirect()->route('login', ['type' => 'volunteer'])
            ->with('status', 'Your volunteer application was submitted. If approved, your Volunteer ID will be sent to your email.');
    }

    public function index(Request $request): View
    {
        $admin = $request->user()->role === 'admin';
        $applications = VolunteerApplication::query()
            ->with('user')
            ->when(! $admin, fn ($query) => $query->where('user_id', $request->user()->id))
            ->latest()
            ->paginate(15);

        return view('volunteers.index', compact('applications', 'admin'));
    }

    public function create(Request $request): View|RedirectResponse
    {
        abort_if($request->user()->role === 'admin', 403);
        abort_if($request->user()->role === 'volunteer', 403, 'Your volunteer application has already been approved.');

        if (VolunteerApplication::where('user_id', $request->user()->id)->exists()) {
            return redirect()->route('volunteers.index');
        }

        return view('volunteers.create');
    }

    public function store(Request $request): RedirectResponse
    {
        abort_if($request->user()->role === 'admin' || $request->user()->role === 'volunteer', 403);
        abort_if(VolunteerApplication::where('user_id', $request->user()->id)->exists(), 403, 'You have already applied.');

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'phone' => ['required', 'string', 'max:30'],
            'address' => ['required', 'string', 'max:1000'],
            'blood_group' => ['required', 'in:A+,A-,B+,B-,AB+,AB-,O+,O-,Unknown'],
            'skills' => ['required', 'string', 'max:2000'],
            'availability' => ['required', 'string', 'max:255'],
            'experience' => ['nullable', 'string', 'max:2000'],
        ]);

        $request->user()->update([
            'name' => $data['name'],
            'phone' => $data['phone'],
        ]);
        $request->user()->volunteerApplication()->create($data);

        return redirect()->route('volunteers.index')->with('status', 'Application submitted. You will receive volunteer access after administrator approval.');
    }

    public function review(Request $request, VolunteerApplication $application): RedirectResponse
    {
        abort_unless($request->user()->role === 'admin', 403);

        $data = $request->validate([
            'status' => ['required', 'in:Approved,Rejected'],
        ]);

        $approvedApplication = DB::transaction(function () use ($application, $request, $data): VolunteerApplication {
            $lockedApplication = VolunteerApplication::query()
                ->whereKey($application->id)
                ->lockForUpdate()
                ->firstOrFail();

            abort_unless($lockedApplication->status === 'Pending', 422, 'This application has already been reviewed.');

            $user = $lockedApplication->user;
            $approved = $data['status'] === 'Approved';
            $volunteerId = $approved
                ? ($lockedApplication->volunteer_id ?: $user?->volunteer_id ?: $this->newVolunteerId())
                : null;

            $lockedApplication->update([
                'status' => $data['status'],
                'reviewed_by' => $request->user()->id,
                'volunteer_id' => $volunteerId,
            ]);

            if ($user) {
                $user->update([
                    'role' => $approved ? 'volunteer' : 'citizen',
                    'volunteer_id' => $volunteerId,
                ]);
            }

            return $lockedApplication->fresh();
        });

        $emailSent = false;
        if ($data['status'] === 'Approved') {
            try {
                app(GmailApiMailer::class)->sendVolunteerApproval($approvedApplication);
                $emailSent = true;
            } catch (\Throwable $exception) {
                report($exception);
            }
        }

        return back()->with('status', $data['status'] === 'Approved'
            ? ($emailSent
                ? 'Application approved. Volunteer ID sent to '.$approvedApplication->email.'.'
                : 'Application approved, but the email could not be sent. Volunteer ID: '.$approvedApplication->volunteer_id.'. Check Gmail API settings.')
            : 'Volunteer application rejected.');
    }

    public function sendVolunteerId(VolunteerApplication $application): RedirectResponse
    {
        abort_unless($application->status === 'Approved' && $application->volunteer_id && $application->email, 422, 'This approved application has no email or Volunteer ID.');

        try {
            app(GmailApiMailer::class)->sendVolunteerApproval($application);
        } catch (\Throwable $exception) {
            report($exception);

            return back()->with('status', 'The Volunteer ID email could not be sent. Check Gmail API settings and try again. The assigned ID is '.$application->volunteer_id.'.');
        }

        return back()->with('status', 'Volunteer ID '.$application->volunteer_id.' sent to '.$application->email.'.');
    }

    private function newVolunteerId(): string
    {
        do {
            $id = 'SUR-VOL-'.Str::upper(Str::random(8));
        } while (VolunteerApplication::where('volunteer_id', $id)->exists() || \App\Models\User::where('volunteer_id', $id)->exists());

        return $id;
    }
}
