<?php

namespace App\Http\Controllers;

use App\Models\EmergencyHelpline;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class EmergencyHelplineController extends Controller
{
    public function index(Request $request): View
    {
        $admin = $request->user()?->role === 'admin';
        $helplines = EmergencyHelpline::query()
            ->when(! $admin, fn ($query) => $query->where('is_active', true))
            ->when($request->filled('search'), function ($query) use ($request) {
                $term = trim($request->string('search')->toString());
                $query->where(function ($query) use ($term) {
                    $query->where('organization_name', 'like', "%{$term}%")
                        ->orWhere('service_type', 'like', "%{$term}%")
                        ->orWhere('phone_number', 'like', "%{$term}%")
                        ->orWhere('address', 'like', "%{$term}%");
                });
            })
            ->orderBy('sort_order')
            ->orderBy('organization_name')
            ->get();

        return view('emergency-helplines.index', compact('helplines', 'admin'));
    }

    public function store(Request $request): RedirectResponse
    {
        abort_unless($request->user()->role === 'admin', 403);

        $data = $this->validatedData($request);
        $data['is_active'] = $request->boolean('is_active');
        EmergencyHelpline::create($data);

        return redirect()->route('emergency-helplines.index')->with('status', 'Emergency contact added.');
    }

    public function update(Request $request, EmergencyHelpline $emergencyHelpline): RedirectResponse
    {
        abort_unless($request->user()->role === 'admin', 403);

        $data = $this->validatedData($request);
        $data['is_active'] = $request->boolean('is_active');
        $emergencyHelpline->update($data);

        return redirect()->route('emergency-helplines.index')->with('status', 'Emergency contact updated.');
    }

    public function destroy(Request $request, EmergencyHelpline $emergencyHelpline): RedirectResponse
    {
        abort_unless($request->user()->role === 'admin', 403);
        $emergencyHelpline->delete();

        return redirect()->route('emergency-helplines.index')->with('status', 'Emergency contact removed.');
    }

    private function validatedData(Request $request): array
    {
        return $request->validate([
            'organization_name' => ['required', 'string', 'max:255'],
            'service_type' => ['required', 'string', 'max:120'],
            'phone_number' => ['required', 'string', 'max:100'],
            'address' => ['required', 'string', 'max:500'],
            'description' => ['nullable', 'string', 'max:2000'],
            'source_url' => ['nullable', 'url', 'max:2048'],
            'is_active' => ['sometimes', 'boolean'],
            'sort_order' => ['required', 'integer', 'between:0,65535'],
        ]);
    }
}
