<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SafetyGuideline extends Model
{
    protected $fillable = [
        'disaster_type',
        'phase',
        'title',
        'instruction',
        'source_name',
        'source_url',
        'sort_order',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'sort_order' => 'integer',
            'is_active' => 'boolean',
        ];
    }
}
