<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VolunteerTask extends Model
{
    public const TYPES = ['Rescue', 'Relief'];
    public const PRIORITIES = ['Low', 'Medium', 'High', 'Critical'];
    public const STATUSES = ['Assigned', 'In Progress', 'Completed'];

    protected $fillable = ['assigned_to', 'assigned_by', 'title', 'type', 'location', 'priority', 'deadline', 'status', 'completed_at'];

    protected function casts(): array
    {
        return ['deadline' => 'datetime', 'completed_at' => 'datetime'];
    }

    public function volunteer()
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    // Deadlines are entered and stored as Bangladesh local time.
    public static function localNow(): string
    {
        return now('Asia/Dhaka')->format('Y-m-d H:i:s');
    }

    public function isOverdue(): bool
    {
        return $this->status !== 'Completed' && $this->deadline->format('Y-m-d H:i:s') < self::localNow();
    }
}
