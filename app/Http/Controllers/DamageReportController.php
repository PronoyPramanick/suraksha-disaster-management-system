<?php

namespace App\Http\Controllers;

use App\Models\DamageReport;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class DamageReportController extends Controller
{
    private const STATUSES = ['Pending', 'Under Review', 'Verified', 'Resolved', 'Rejected'];

    public function index(Request $request): View
    {
        $role = $request->user()->role;
        abort_unless(in_array($role, ['citizen', 'admin', 'volunteer'], true), 403);

        $search = trim((string) $request->query('q', ''));
        $status = $request->query('status');

        $query = DamageReport::query()
            ->with(['reporter:id,name,email', 'reviewer:id,name'])
            ->when($role === 'citizen', fn ($builder) => $builder->where('user_id', $request->user()->id))
            ->when($search !== '', function ($builder) use ($search) {
                $builder->where(function ($nested) use ($search) {
                    $nested->where('title', 'like', "%{$search}%")
                        ->orWhere('location', 'like', "%{$search}%")
                        ->orWhere('description', 'like', "%{$search}%");
                });
            })
            ->when(in_array($status, self::STATUSES, true), fn ($builder) => $builder->where('status', $status))
            ->latest();

        return view('damage-reports.index', [
            'reports' => $query->paginate(12)->withQueryString(),
            'role' => $role,
            'search' => $search,
            'status' => in_array($status, self::STATUSES, true) ? $status : '',
            'statuses' => self::STATUSES,
        ]);
    }

    public function create(Request $request): View
    {
        abort_unless($request->user()->role === 'citizen', 403);

        return view('damage-reports.create');
    }

    public function store(Request $request): RedirectResponse
    {
        abort_unless($request->user()->role === 'citizen', 403);

        $data = $request->validate([
            'title' => ['required', 'string', 'max:160'],
            'damage_type' => ['required', Rule::in(['building', 'road', 'bridge', 'utility', 'flood', 'landslide', 'other'])],
            'severity' => ['required', Rule::in(['Low', 'Moderate', 'High', 'Critical'])],
            'location' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string', 'max:5000'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ]);

        if ($request->hasFile('photo')) {
            $data['photo_path'] = $request->file('photo')->store('damage-reports', 'local');
        }

        unset($data['photo']);
        $data['user_id'] = $request->user()->id;
        $data['status'] = 'Pending';

        DamageReport::create($data);

        return redirect()->route('damage-reports.index')->with('status', 'Damage report submitted for review.');
    }

    public function updateStatus(Request $request, DamageReport $damageReport): RedirectResponse
    {
        abort_unless(in_array($request->user()->role, ['admin', 'volunteer'], true), 403);

        $data = $request->validate([
            'status' => ['required', Rule::in(self::STATUSES)],
            'reviewer_note' => ['nullable', 'string', 'max:2000'],
        ]);

        $damageReport->update([
            ...$data,
            'reviewed_by' => $request->user()->id,
            'reviewed_at' => now(),
        ]);

        return back()->with('status', 'Damage report status updated.');
    }

    public function photo(Request $request, DamageReport $damageReport): StreamedResponse
    {
        $user = $request->user();
        abort_unless(
            in_array($user->role, ['admin', 'volunteer'], true) || $damageReport->user_id === $user->id,
            403,
        );
        abort_unless($damageReport->photo_path && Storage::disk('local')->exists($damageReport->photo_path), 404);

        return Storage::disk('local')->response($damageReport->photo_path, null, [
            'Cache-Control' => 'private, no-store',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }
}
