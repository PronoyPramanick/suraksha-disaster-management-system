<?php

namespace App\Http\Controllers;

use App\Models\Organization;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class OrganizationController extends Controller
{
    public function adminIndex(): View
    {
        return view('organizations.admin-index', ['organizations' => Organization::with('submitter')->latest()->get()]);
    }

    public function index(Request $request): View
    {
        $query = Organization::query()->where('status', 'Verified')
            ->when($request->filled('search'), fn ($query) => $query->where('name', 'like', '%'.trim($request->string('search')).'%'))
            ->when($request->filled('type'), fn ($query) => $query->where('organization_type', $request->string('type')->toString()))
            ->when($request->filled('district'), fn ($query) => $query->where(function ($query) use ($request) {
                $district = $request->string('district')->toString();
                $query->where('district', $district)->orWhereJsonContains('service_areas', $district);
            }))
            ->when($request->filled('assistance'), fn ($query) => $query->whereJsonContains('assistance_types', $request->string('assistance')->toString()))
            ->orderBy('name');

        return view('organizations.index', ['organizations' => $query->get(), 'types' => Organization::TYPES, 'assistanceTypes' => Organization::ASSISTANCE_TYPES]);
    }

    public function show(Organization $organization): View
    {
        abort_unless($organization->status === 'Verified' || request()->user()?->role === 'admin', 404);
        return view('organizations.show', compact('organization'));
    }

    public function create(): View
    {
        return view('organizations.create', ['organization' => null]);
    }

    public function store(Request $request): RedirectResponse
    {
        Organization::create($this->validatedData($request) + ['submitted_by' => $request->user()->id, 'status' => 'Pending']);
        return redirect()->route('organizations.index')->with('status', 'Organization submitted for review.');
    }

    public function edit(Organization $organization): View
    {
        return view('organizations.edit', compact('organization'));
    }

    public function update(Request $request, Organization $organization): RedirectResponse
    {
        $organization->update($this->validatedData($request));
        return redirect()->route('organizations.show', $organization)->with('status', 'Organization information updated.');
    }

    public function destroy(Organization $organization): RedirectResponse
    {
        $organization->delete();
        return redirect()->route('organizations.index')->with('status', 'Organization deleted.');
    }

    public function review(Request $request, Organization $organization): RedirectResponse
    {
        $data = $request->validate(['status' => ['required', 'in:Pending,Verified,Rejected']]);
        $organization->update($data);
        return back()->with('status', 'Organization status updated.');
    }

    private function validatedData(Request $request): array
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'], 'organization_type' => ['required', 'in:'.implode(',', Organization::TYPES)],
            'contact_person' => ['nullable', 'string', 'max:255'], 'phone' => ['nullable', 'string', 'max:40'],
            'email' => ['nullable', 'email', 'max:255'], 'website' => ['nullable', 'url', 'max:255'],
            'office_address' => ['required', 'string', 'max:1000'], 'district' => ['required', 'string', 'max:100'],
            'service_areas' => ['nullable', 'array'], 'service_areas.*' => ['string', 'max:100'],
            'assistance_types' => ['required', 'array', 'min:1'], 'assistance_types.*' => ['in:'.implode(',', Organization::ASSISTANCE_TYPES)],
            'description' => ['nullable', 'string', 'max:3000'], 'public_contact_allowed' => ['sometimes', 'boolean'],
        ]);
        $data['service_areas'] = array_values(array_filter($data['service_areas'] ?? []));
        $data['public_contact_allowed'] = $request->boolean('public_contact_allowed');
        return $data;
    }
}
