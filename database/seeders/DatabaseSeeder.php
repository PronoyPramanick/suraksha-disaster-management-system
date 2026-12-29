<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\VolunteerApplication;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call(ShelterSeeder::class);
        // User::factory(10)->create();

        User::updateOrCreate(
            ['email' => 'admin@gmail.com'],
            [
                'name' => 'Admin',
                'role' => 'admin',
                'email_verified_at' => now(),
                'password' => '12345',
            ]
        );

        User::updateOrCreate(
            ['email' => 'citi@gmail.com'],
            [
                'name' => 'Citizen Demo',
                'role' => 'citizen',
                'password' => '12345',
            ]
        );

        $volunteer = User::updateOrCreate(
            ['email' => 'vol@gmail.com'],
            [
                'name' => 'Volunteer Demo',
                'role' => 'volunteer',
                'volunteer_id' => '1234',
                'email_verified_at' => now(),
                'password' => '12345',
            ]
        );

        VolunteerApplication::updateOrCreate(
            ['user_id' => $volunteer->id],
            [
                'name' => 'Volunteer Demo',
                'email' => 'vol@gmail.com',
                'phone' => '0000000000',
                'address' => 'Demo address — replace with verified information',
                'blood_group' => 'Unknown',
                'skills' => 'Demo volunteer account',
                'availability' => 'Demo availability',
                'experience' => 'Demo account',
                'status' => 'Approved',
                'reviewed_by' => User::where('email', 'admin@gmail.com')->value('id'),
            ]
        );

        User::firstOrCreate(
            ['email' => 'test@example.com'],
            [
                'name' => 'Test User',
                'role' => 'citizen',
                'password' => 'password',
            ]
        );
    }
}
