<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Shelter;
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
        $this->call(SafetyGuidelineSeeder::class);
        $this->call(EmergencyHelplineSeeder::class);

        // User::factory(10)->create();

        User::updateOrCreate(
            ['email' => 'admin@gmail.com'],
            [
                'name' => 'Admin',
                'role' => 'admin',
                'email_verified_at' => now(),
                'password' => '12345678',
            ]
        );

        User::updateOrCreate(
            ['email' => 'citi@gmail.com'],
            [
                'name' => 'Citizen Demo',
                'role' => 'citizen',
                'password' => '12345678',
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

        foreach ([
            ['name' => 'Cyclone Shelter — Kutubdia', 'type' => 'Cyclone shelter', 'district' => 'Cox’s Bazar', 'area' => 'Kutubdia', 'address' => 'Kutubdia Upazila, Cox’s Bazar, Bangladesh', 'latitude' => 21.816, 'longitude' => 91.858],
            ['name' => 'Cyclone Shelter — Maheshkhali', 'type' => 'Cyclone shelter', 'district' => 'Cox’s Bazar', 'area' => 'Maheshkhali', 'address' => 'Maheshkhali Upazila, Cox’s Bazar, Bangladesh', 'latitude' => 21.566, 'longitude' => 91.966],
            ['name' => 'Multipurpose Cyclone Shelter — Dacope', 'type' => 'Cyclone shelter', 'district' => 'Khulna', 'area' => 'Dacope', 'address' => 'Dacope Upazila, Khulna, Bangladesh', 'latitude' => 22.572, 'longitude' => 89.511],
            ['name' => 'Flood Shelter — Sirajganj Sadar', 'type' => 'Flood shelter', 'district' => 'Sirajganj', 'area' => 'Sirajganj Sadar', 'address' => 'Sirajganj Sadar Upazila, Bangladesh', 'latitude' => 24.453, 'longitude' => 89.700],
            ['name' => 'Cyclone Shelter — Patharghata', 'type' => 'Cyclone shelter', 'district' => 'Barguna', 'area' => 'Patharghata', 'address' => 'Patharghata Upazila, Barguna, Bangladesh', 'latitude' => 22.025, 'longitude' => 89.973],
            ['name' => 'Emergency Shelter — Char Fasson', 'type' => 'Emergency shelter', 'district' => 'Bhola', 'area' => 'Char Fasson', 'address' => 'Char Fasson Upazila, Bhola, Bangladesh', 'latitude' => 22.189, 'longitude' => 90.716],
        ] as $shelter) {
            Shelter::firstOrCreate(['name' => $shelter['name']], $shelter);
        }
    }
}
