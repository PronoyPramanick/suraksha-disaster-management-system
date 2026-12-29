<?php

namespace App\Http\Controllers;

use App\Models\MedicalCamp;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MedicalCampController extends Controller
{
    public function index(Request $request): View
    {
        $term = trim($request->string('search')->toString());
        $records = MedicalCamp::query()
            ->when($term !== '', fn ($query) => $query->where(function ($query) use ($term) {
                $query
                    ->where('name', 'like', "%{$term}%")
                    ->orWhere('location', 'like', "%{$term}%")
                    ->orWhere('services', 'like', "%{$term}%")
                    ->orWhere('provider', 'like', "%{$term}%");
            }))
            ->orderBy('name')
            ->get();

        return view('medical-camps.index', ['records' => $records, 'admin' => $request->user()?->role === 'admin']);
    }

    public function store(Request $request): RedirectResponse
    {
        MedicalCamp::create($this->validated($request));

        return redirect()->route('medical-camps.index')->with('status', 'Medical camp added.');
    }

    public function update(Request $request, MedicalCamp $medicalCamp): RedirectResponse
    {
        $medicalCamp->update($this->validated($request));

        return back()->with('status', 'Medical camp updated.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'location' => ['required', 'string', 'max:500'],
            'operating_hours' => ['required', 'string', 'max:150'],
            'contact_phone' => ['required', 'string', 'max:30'],
            'services' => ['required', 'string', 'max:1000'],
            'provider' => ['required', 'string', 'max:255'],
        ]);
    }
}
