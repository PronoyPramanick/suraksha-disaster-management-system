<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\VolunteerApplication;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(Request $request): View
    {
        $registrationType = $request->query('type') === 'volunteer' ? 'volunteer' : 'citizen';

        return view('auth.register', compact('registrationType'));
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'registration_type' => ['required', 'in:citizen,volunteer'],
        ]);

        if ($validated['registration_type'] === 'volunteer') {
            $request->merge([
                'email' => Str::lower(trim((string) $request->input('email'))),
                'volunteer_id' => Str::upper(trim((string) $request->input('volunteer_id'))),
            ]);
            $data = $request->validate([
                'email' => ['required', 'email', 'max:255'],
                'volunteer_id' => ['required', 'string', 'max:100'],
                'password' => ['required', 'confirmed', Rules\Password::defaults()],
            ]);

            $application = VolunteerApplication::query()
                ->where('email', $data['email'])
                ->where('volunteer_id', $data['volunteer_id'])
                ->where('status', 'Approved')
                ->whereNull('user_id')
                ->first();

            if (! $application || User::where('email', $data['email'])->exists()) {
                throw \Illuminate\Validation\ValidationException::withMessages([
                    'volunteer_id' => 'The Volunteer ID and email do not match an approved application.',
                ]);
            }

            $user = DB::transaction(function () use ($application, $data): User {
                $lockedApplication = VolunteerApplication::query()->whereKey($application->id)->lockForUpdate()->firstOrFail();
                abort_unless($lockedApplication->status === 'Approved' && $lockedApplication->user_id === null, 422, 'This approved application has already been used.');

                $user = User::create([
                    'name' => $lockedApplication->name,
                    'email' => $lockedApplication->email,
                    'phone' => $lockedApplication->phone,
                    'role' => 'volunteer',
                    'volunteer_id' => $lockedApplication->volunteer_id,
                    'password' => Hash::make($data['password']),
                ]);
                $lockedApplication->update(['user_id' => $user->id]);

                return $user;
            });
        } else {
            $data = $request->validate([
                'name' => ['required', 'string', 'max:255'],
                'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
                'phone' => ['required', 'string', 'max:30'],
                'password' => ['required', 'confirmed', Rules\Password::defaults()],
            ]);

            $user = User::create([
                'name' => $data['name'],
                'email' => $data['email'],
                'phone' => $data['phone'],
                'role' => 'citizen',
                'password' => Hash::make($data['password']),
            ]);
        }

        event(new Registered($user));

        Auth::login($user);

        return redirect(route('dashboard', absolute: false));
    }
}
