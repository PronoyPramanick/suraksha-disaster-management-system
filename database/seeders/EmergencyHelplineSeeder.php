<?php

namespace Database\Seeders;

use App\Models\EmergencyHelpline;
use Illuminate\Database\Seeder;

class EmergencyHelplineSeeder extends Seeder
{
    public function run(): void
    {
        $contacts = [
            [
                'organization_name' => 'National Emergency Service 999',
                'service_type' => 'Police, fire service & ambulance',
                'phone_number' => '999',
                'address' => 'Nationwide service, Bangladesh',
                'description' => 'Call for urgent police, fire service, or ambulance assistance.',
                'source_url' => 'https://www.police.gov.bd/en/hot_line_number',
                'sort_order' => 1,
            ],
            [
                'organization_name' => 'Bangladesh Fire Service and Civil Defence',
                'service_type' => 'Fire service & rescue',
                'phone_number' => '102',
                'address' => 'Nationwide service, Bangladesh',
                'description' => 'National fire service hotline.',
                'source_url' => 'https://www.police.gov.bd/en/hot_line_number',
                'sort_order' => 2,
            ],
            [
                'organization_name' => 'Health Batayon (DGHS)',
                'service_type' => 'Health advice, hospital & ambulance information',
                'phone_number' => '16263',
                'address' => 'Nationwide service, Bangladesh',
                'description' => 'Call for health advice and information about government hospitals and ambulance services.',
                'source_url' => 'https://16263.dghs.gov.bd/',
                'sort_order' => 3,
            ],
            [
                'organization_name' => 'Disaster Early Warning',
                'service_type' => 'Disaster information & early warning',
                'phone_number' => '1090',
                'address' => 'Nationwide service, Bangladesh',
                'description' => 'National hotline listed for disaster early warning information.',
                'source_url' => 'https://www.police.gov.bd/en/hot_line_number',
                'sort_order' => 4,
            ],
            [
                'organization_name' => 'Women and Children Help Line',
                'service_type' => 'Violence against women and children',
                'phone_number' => '109',
                'address' => 'Nationwide service, Bangladesh',
                'description' => 'National hotline for assistance related to violence against women and children.',
                'source_url' => 'https://www.police.gov.bd/en/hot_line_number',
                'sort_order' => 5,
            ],
            [
                'organization_name' => 'Child Helpline',
                'service_type' => 'Child protection & support',
                'phone_number' => '1098',
                'address' => 'Nationwide service, Bangladesh',
                'description' => 'National child helpline.',
                'source_url' => 'https://www.police.gov.bd/en/hot_line_number',
                'sort_order' => 6,
            ],
        ];

        foreach ($contacts as $contact) {
            EmergencyHelpline::firstOrCreate(
                ['phone_number' => $contact['phone_number'], 'organization_name' => $contact['organization_name']],
                $contact + ['is_active' => true],
            );
        }
    }
}
