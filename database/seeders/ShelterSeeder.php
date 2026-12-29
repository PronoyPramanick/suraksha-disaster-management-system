<?php

namespace Database\Seeders;

use App\Models\Shelter;
use Illuminate\Database\Seeder;

class ShelterSeeder extends Seeder
{
    public function run(): void
    {
        $shelters = [
            ['name'=>'Cyclone Shelter — Kutubdia','type'=>'Cyclone shelter','district'=>'Cox’s Bazar','area'=>'Kutubdia','address'=>'Kutubdia Upazila, Cox’s Bazar, Bangladesh','latitude'=>21.816,'longitude'=>91.858],
            ['name'=>'Cyclone Shelter — Maheshkhali','type'=>'Cyclone shelter','district'=>'Cox’s Bazar','area'=>'Maheshkhali','address'=>'Maheshkhali Upazila, Cox’s Bazar, Bangladesh','latitude'=>21.566,'longitude'=>91.966],
            ['name'=>'Multipurpose Cyclone Shelter — Dacope','type'=>'Cyclone shelter','district'=>'Khulna','area'=>'Dacope','address'=>'Dacope Upazila, Khulna, Bangladesh','latitude'=>22.572,'longitude'=>89.511],
            ['name'=>'Flood Shelter — Sirajganj Sadar','type'=>'Flood shelter','district'=>'Sirajganj','area'=>'Sirajganj Sadar','address'=>'Sirajganj Sadar Upazila, Bangladesh','latitude'=>24.453,'longitude'=>89.700],
            ['name'=>'Cyclone Shelter — Patharghata','type'=>'Cyclone shelter','district'=>'Barguna','area'=>'Patharghata','address'=>'Patharghata Upazila, Barguna, Bangladesh','latitude'=>22.025,'longitude'=>89.973],
            ['name'=>'Emergency Shelter — Char Fasson','type'=>'Emergency shelter','district'=>'Bhola','area'=>'Char Fasson','address'=>'Char Fasson Upazila, Bhola, Bangladesh','latitude'=>22.189,'longitude'=>90.716],
        ];

        foreach ($shelters as $shelter) {
            Shelter::updateOrCreate(['name' => $shelter['name']], array_merge($shelter, [
                'opening_hours' => 'Demo: 24 hours during declared emergencies',
                'contact_details' => 'Demo only — replace with verified local contact',
                'operational_status' => 'Demo only',
            ]));
        }
    }
}
