<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MedicalCamp extends Model
{
    protected $fillable = ['name', 'location', 'operating_hours', 'contact_phone', 'services', 'provider'];
}
