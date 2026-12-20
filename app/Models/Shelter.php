<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Shelter extends Model
{
    protected $fillable = ['name', 'type', 'district', 'area', 'address', 'latitude', 'longitude', 'drinking_water', 'electricity', 'sanitation', 'first_aid', 'medical_support', 'accessibility'];

    protected function casts(): array
    {
        return ['latitude' => 'float', 'longitude' => 'float', 'drinking_water' => 'boolean', 'electricity' => 'boolean', 'sanitation' => 'boolean', 'first_aid' => 'boolean', 'medical_support' => 'boolean', 'accessibility' => 'boolean'];
    }
}
