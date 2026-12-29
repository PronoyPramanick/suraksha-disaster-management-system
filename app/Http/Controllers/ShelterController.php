<?php

namespace App\Http\Controllers;

use App\Models\Shelter;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ShelterController extends Controller
{
    private const FACILITIES = ['drinking_water', 'electricity', 'sanitation', 'first_aid', 'medical_support', 'accessibility'];

    public function index(Request $request): View
    {
        return view('shelters.index', [
            'shelters' => Shelter::query()->orderBy('district')->orderBy('name')->get(),
            'canUpdate' => in_array($request->user()?->role, ['admin', 'volunteer'], true),
        ]);
    }

    public function update(Request $request, Shelter $shelter): RedirectResponse
    {
        abort_unless(in_array($request->user()->role, ['admin', 'volunteer'], true), 403);
        $data = $request->validate(array_merge([
            'name' => ['sometimes', 'required', 'string', 'max:255'], 'type' => ['sometimes', 'required', 'string', 'max:100'],
            'district' => ['sometimes', 'required', 'string', 'max:100'], 'area' => ['sometimes', 'required', 'string', 'max:150'],
            'address' => ['sometimes', 'required', 'string', 'max:500'],
            'latitude' => ['nullable', 'numeric', 'between:-90,90'], 'longitude' => ['nullable', 'numeric', 'between:-180,180'],
            'maximum_capacity' => ['required', 'integer', 'min:0', 'max:1000000'],
            'occupied_spaces' => ['required', 'integer', 'min:0', 'lte:maximum_capacity'],
            'opening_hours' => ['nullable', 'string', 'max:255'],
            'contact_details' => ['nullable', 'string', 'max:255'],
            'operational_status' => ['required', 'in:Open,Limited,Closed,Unknown,Demo only'],
        ], array_fill_keys(self::FACILITIES, ['sometimes', 'boolean'])));
        foreach (self::FACILITIES as $facility) $data[$facility] = $request->boolean($facility);
        $data['occupancy_updated_at'] = now();
        $shelter->update($data);
        return back()->with('status', 'Shelter information updated.');
    }
}
