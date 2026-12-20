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
        return view('shelters.index', ['shelters' => Shelter::query()->orderBy('district')->orderBy('name')->get(), 'admin' => $request->user()?->role === 'admin']);
    }

    public function update(Request $request, Shelter $shelter): RedirectResponse
    {
        abort_unless($request->user()->role === 'admin', 403);
        $data = $request->validate(array_merge([
            'name' => ['required', 'string', 'max:255'], 'type' => ['required', 'string', 'max:100'],
            'district' => ['required', 'string', 'max:100'], 'area' => ['required', 'string', 'max:150'],
            'address' => ['required', 'string', 'max:500'],
            'latitude' => ['nullable', 'numeric', 'between:-90,90'], 'longitude' => ['nullable', 'numeric', 'between:-180,180'],
        ], array_fill_keys(self::FACILITIES, ['sometimes', 'boolean'])));
        foreach (self::FACILITIES as $facility) $data[$facility] = $request->boolean($facility);
        $shelter->update($data);
        return back()->with('status', 'Shelter information updated.');
    }
}
