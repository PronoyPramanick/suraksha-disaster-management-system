<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Organization extends Model
{
    use HasFactory;

    public const STATUSES = ['Pending', 'Verified', 'Rejected'];
    public const TYPES = ['NGO', 'Red Crescent', 'Government', 'UN Agency', 'Private Organization', 'Community Organization', 'Other'];
    public const ASSISTANCE_TYPES = ['Food Distribution', 'Medical Assistance', 'Shelter Support', 'Emergency Rescue', 'Financial Assistance', 'Clothing Distribution', 'Water and Sanitation', 'Rehabilitation', 'Other'];

    protected $fillable = ['submitted_by', 'name', 'organization_type', 'contact_person', 'phone', 'email', 'website', 'office_address', 'district', 'service_areas', 'assistance_types', 'description', 'public_contact_allowed', 'status'];

    protected function casts(): array
    {
        return ['service_areas' => 'array', 'assistance_types' => 'array', 'public_contact_allowed' => 'boolean'];
    }

    public function submitter(): BelongsTo
    {
        return $this->belongsTo(User::class, 'submitted_by');
    }
}
