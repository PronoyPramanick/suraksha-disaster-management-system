<?php

namespace App\Http\Controllers;

use App\Models\Donation;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class DonationController extends Controller
{
    public function index(Request $request): View
    {
        $role = $request->user()->role;
        abort_unless(in_array($role, ['citizen', 'admin', 'volunteer'], true), 403);

        $donations = Donation::query()
            ->with(['donor:id,name,email,role', 'reviewer:id,name'])
            ->when($role === 'citizen', fn ($query) => $query->where('user_id', $request->user()->id))
            ->latest('donation_date')
            ->latest('id')
            ->paginate(15);

        return view('donations.index', compact('donations', 'role'));
    }

    public function create(Request $request): View
    {
        abort_unless($request->user()->role === 'citizen', 403);

        return view('donations.create');
    }

    public function store(Request $request): RedirectResponse
    {
        abort_unless($request->user()->role === 'citizen', 403);

        $data = $request->validate([
            'donor_type' => ['required', 'in:individual,business,organization'],
            'donor_name' => ['required', 'string', 'max:160'],
            'donor_email' => ['nullable', 'required_without:donor_phone', 'email', 'max:255'],
            'donor_phone' => ['nullable', 'required_without:donor_email', 'string', 'max:30'],
            'donation_type' => ['required', 'in:money,items,mixed'],
            'amount' => ['nullable', 'required_if:donation_type,money,mixed', 'numeric', 'min:0.01', 'max:9999999999.99'],
            'items_description' => ['nullable', 'required_if:donation_type,items,mixed', 'string', 'max:5000'],
        ]);

        $request->user()->donations()->create([
            ...$data,
            'donation_date' => Carbon::today(),
            'status' => 'pending',
            'distribution_status' => 'not_received',
        ]);

        return redirect()->route('donations.index')->with('status', 'Donation offer submitted. An administrator or volunteer will review it.');
    }

    public function review(Request $request, Donation $donation): RedirectResponse
    {
        abort_unless(in_array($request->user()->role, ['admin', 'volunteer'], true), 403);

        $data = $request->validate([
            'status' => ['required', 'in:pending,approved,rejected'],
            'distribution_status' => ['required', 'in:not_received,received,distributed'],
            'reviewer_note' => ['nullable', 'string', 'max:2000'],
        ]);

        if ($data['status'] !== 'approved') {
            $data['distribution_status'] = 'not_received';
        } elseif ($data['distribution_status'] === 'distributed' && $donation->distribution_status === 'not_received') {
            throw ValidationException::withMessages([
                'distribution_status' => 'Mark the donation as received before marking it distributed.',
            ]);
        }

        $donation->update([
            ...$data,
            'reviewed_by' => $request->user()->id,
            'reviewed_at' => now(),
        ]);

        return back()->with('status', 'Donation review and distribution status updated.');
    }
}
