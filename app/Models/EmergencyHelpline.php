<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EmergencyHelpline extends Model
{
    protected $fillable = [
        'organization_name',
        'service_type',
        'phone_number',
        'address',
        'description',
        'source_url',
        'is_active',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'sort_order' => 'integer',
        ];
    }
}
