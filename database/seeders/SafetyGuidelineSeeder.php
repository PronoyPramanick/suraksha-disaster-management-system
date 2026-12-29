<?php

namespace Database\Seeders;

use App\Models\SafetyGuideline;
use Illuminate\Database\Seeder;

class SafetyGuidelineSeeder extends Seeder
{
    public function run(): void
    {
        $floodSource = ['source_name' => 'Flood Forecasting and Warning Centre (BWDB)', 'source_url' => 'https://ffwc.gov.bd/'];
        $cycloneSource = ['source_name' => 'Cyclone Preparedness Programme (BDRCS)', 'source_url' => 'https://bdrcs.org/cyclone-preparedness-programm-cpp/'];
        $earthquakeSource = ['source_name' => 'Earthquake safety guidance', 'source_url' => 'https://www.cdc.gov/earthquakes/safety/'];

        $guidelines = [
            ['disaster_type' => 'flood', 'phase' => 'before', 'title' => 'Prepare a waterproof go-bag', 'instruction' => 'Pack drinking water, dry food, essential medicines, a first-aid kit, torch and batteries, a charged phone and power bank, and copies of important documents in waterproof packaging.'] + $floodSource,
            ['disaster_type' => 'flood', 'phase' => 'before', 'title' => 'Plan a safe route', 'instruction' => 'Know your nearest safe high ground or designated shelter and more than one route to reach it. Plan how children, older people, people with disabilities, and livestock can move safely.'] + $floodSource,
            ['disaster_type' => 'flood', 'phase' => 'before', 'title' => 'Monitor official forecasts', 'instruction' => 'Check the Flood Forecasting and Warning Centre and local administration updates. Store clean water and move medicines, documents, and valuables above expected flood level.'] + $floodSource,
            ['disaster_type' => 'flood', 'phase' => 'during', 'title' => 'Evacuate when instructed', 'instruction' => 'Move to the designated shelter or safe high ground as soon as authorities or local volunteers advise evacuation. Take your go-bag and help household members who need assistance.'] + $floodSource,
            ['disaster_type' => 'flood', 'phase' => 'during', 'title' => 'Stay out of floodwater', 'instruction' => 'Do not walk, swim, or drive through floodwater. It can hide drains, debris, and strong currents. Keep away from downed power lines and electrical equipment in wet areas.'] + $floodSource,
            ['disaster_type' => 'flood', 'phase' => 'during', 'title' => 'Use safe water and follow updates', 'instruction' => 'Do not drink floodwater. Use sealed, boiled, or otherwise officially treated water. Listen to local authorities and do not return home until they say it is safe.'] + $floodSource,
            ['disaster_type' => 'flood', 'phase' => 'after', 'title' => 'Wait for the all-clear', 'instruction' => 'Return only when local authorities say the area is safe. Avoid damaged buildings, bridges, roads, and downed wires; report hazards to local authorities or emergency services.'] + $floodSource,
            ['disaster_type' => 'flood', 'phase' => 'after', 'title' => 'Protect your health', 'instruction' => 'Continue using safe drinking water. Discard food that touched floodwater, wash hands with soap, and wear sturdy footwear and gloves when cleaning. Seek medical care for injuries or illness.'] + $floodSource,
            ['disaster_type' => 'flood', 'phase' => 'after', 'title' => 'Check utilities carefully', 'instruction' => 'Do not touch electrical equipment while standing in water. If you suspect a gas leak or see damaged wiring, move away and contact the relevant utility or emergency service.'] + $floodSource,

            ['disaster_type' => 'cyclone', 'phase' => 'before', 'title' => 'Follow official cyclone warnings', 'instruction' => 'Monitor Bangladesh Meteorological Department bulletins and warnings from Cyclone Preparedness Programme volunteers and local administration. Do not rely on rumours.'] + $cycloneSource,
            ['disaster_type' => 'cyclone', 'phase' => 'before', 'title' => 'Prepare supplies and documents', 'instruction' => 'Prepare a waterproof go-bag with drinking water, dry food, medicines, first aid, torch, batteries, phone and power bank, and protected identity and property documents.'] + $cycloneSource,
            ['disaster_type' => 'cyclone', 'phase' => 'before', 'title' => 'Move to a safe shelter', 'instruction' => 'Know your nearest cyclone shelter or safe high ground. Evacuate promptly when instructed, and plan transport and support for children, older people, people with disabilities, and livestock.'] + $cycloneSource,
            ['disaster_type' => 'cyclone', 'phase' => 'during', 'title' => 'Stay inside a strong shelter', 'instruction' => 'Stay in the designated cyclone shelter or the strongest available safe building. Keep away from windows, glass, and the seaward side; follow shelter staff and local authority directions.'] + $cycloneSource,
            ['disaster_type' => 'cyclone', 'phase' => 'during', 'title' => 'Do not go outside during a lull', 'instruction' => 'A sudden calm may be the cyclone eye. Dangerous winds can return from another direction. Stay sheltered until authorities give an all-clear.'] + $cycloneSource,
            ['disaster_type' => 'cyclone', 'phase' => 'during', 'title' => 'Avoid surge and electrical hazards', 'instruction' => 'Stay away from the coast, riverbanks, rising water, damaged structures, and fallen power lines. Do not attempt to cross floodwater.'] + $cycloneSource,
            ['disaster_type' => 'cyclone', 'phase' => 'after', 'title' => 'Wait for official clearance', 'instruction' => 'Remain in the shelter until local authorities or CPP volunteers say it is safe to leave. Be alert for storm surge, flooding, falling trees, broken glass, and unstable buildings.'] + $cycloneSource,
            ['disaster_type' => 'cyclone', 'phase' => 'after', 'title' => 'Avoid damaged areas', 'instruction' => 'Keep away from downed wires, damaged bridges, and unstable buildings. Do not touch electrical equipment in wet areas; report hazards to authorities.'] + $cycloneSource,
            ['disaster_type' => 'cyclone', 'phase' => 'after', 'title' => 'Use safe food and water', 'instruction' => 'Use sealed or officially treated drinking water and safe food. Seek first aid or medical help for injuries and follow public health instructions at the shelter or in your community.'] + $cycloneSource,

            ['disaster_type' => 'earthquake', 'phase' => 'before', 'title' => 'Reduce falling-object hazards', 'instruction' => 'Secure heavy shelves and furniture, place heavy items on lower shelves, and keep beds away from heavy objects that could fall. Ask a qualified professional to assess structural cracks or needed retrofits.'] + $earthquakeSource,
            ['disaster_type' => 'earthquake', 'phase' => 'before', 'title' => 'Choose safe places and exits', 'instruction' => 'Identify sturdy cover such as a strong table, clear exit routes, and an outdoor meeting point away from buildings, trees, and power lines. Practice Drop, Cover, and Hold On with your household.'] + $earthquakeSource,
            ['disaster_type' => 'earthquake', 'phase' => 'before', 'title' => 'Keep supplies and a contact plan', 'instruction' => 'Keep a torch, battery radio, first-aid supplies, essential medicines, drinking water, food, sturdy shoes, and a whistle accessible. Agree how family members will reconnect if separated.'] + $earthquakeSource,
            ['disaster_type' => 'earthquake', 'phase' => 'during', 'title' => 'Drop, Cover, and Hold On', 'instruction' => 'Drop to your hands and knees, cover your head and neck under a sturdy table if available, and hold on until shaking stops. Stay away from windows and items that may fall.'] + $earthquakeSource,
            ['disaster_type' => 'earthquake', 'phase' => 'during', 'title' => 'Stay inside while shaking', 'instruction' => 'If indoors, stay inside and do not use lifts or rush down stairs while the ground is shaking. If outside, move to an open area away from buildings, trees, and power lines.'] + $earthquakeSource,
            ['disaster_type' => 'earthquake', 'phase' => 'during', 'title' => 'If you are in a vehicle', 'instruction' => 'Stop in a clear place away from buildings, trees, flyovers, and power lines. Stay in the vehicle until shaking stops, then watch for damaged roads and bridges.'] + $earthquakeSource,
            ['disaster_type' => 'earthquake', 'phase' => 'after', 'title' => 'Expect aftershocks', 'instruction' => 'Be ready to Drop, Cover, and Hold On again. Move carefully, wear sturdy shoes, and check yourself and others for injuries when it is safe. Call 999 for urgent emergency help or 102 for fire and rescue.'] + $earthquakeSource,
            ['disaster_type' => 'earthquake', 'phase' => 'after', 'title' => 'Avoid damaged buildings and utilities', 'instruction' => 'Do not enter a damaged building until authorities say it is safe. Avoid downed wires. If you smell gas, leave the area, do not operate switches or flames, and report it from a safe location.'] + $earthquakeSource,
            ['disaster_type' => 'earthquake', 'phase' => 'after', 'title' => 'Follow reliable updates', 'instruction' => 'Listen to official announcements and local emergency services. Avoid spreading unverified reports, and use phone calls only when needed so networks remain available for emergencies.'] + $earthquakeSource,
        ];

        foreach ($guidelines as $index => $guideline) {
            SafetyGuideline::firstOrCreate(
                [
                    'disaster_type' => $guideline['disaster_type'],
                    'phase' => $guideline['phase'],
                    'title' => $guideline['title'],
                ],
                $guideline + ['sort_order' => $index + 1, 'is_active' => true],
            );
        }
    }
}
