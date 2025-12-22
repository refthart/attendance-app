<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Carbon\Carbon;

class Attendance extends Model
{
    protected $fillable = [
        'user_id',
        'schedule_id',
        'attendance_date',
        'check_in_time',
        'check_out_time',
        'latitude',
        'longitude',
        'is_late',
        'notes',
    ];

    protected $casts = [
        'attendance_date' => 'date',
        'check_in_time' => 'datetime',
        'check_out_time' => 'datetime',
        'is_late' => 'boolean',
        'latitude' => 'decimal:8',
        'longitude' => 'decimal:8',
    ];

    // Relationship to User
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // Relationship to Schedule
    public function schedule(): BelongsTo
    {
        return $this->belongsTo(Schedule::class);
    }

    /**
     * Calculate if the check-in is late
     */
    public function calculateIsLate(): bool
    {
        if (!$this->check_in_time || !$this->schedule) {
            return false;
        }

        // Get schedule start time
        $scheduleStartTime = Carbon::parse($this->schedule->start_time);
        
        // Get check-in time (only time part)
        $checkInTime = Carbon::parse($this->check_in_time);
        
        // Add grace period
        $gracePeriodMinutes = $this->schedule->grace_period_minutes ?? 0;
        $latestAllowedTime = $scheduleStartTime->copy()->addMinutes($gracePeriodMinutes);
        
        // Compare only the time (not date)
        $checkInTimeOnly = $checkInTime->format('H:i:s');
        $latestAllowedTimeOnly = $latestAllowedTime->format('H:i:s');
        
        return $checkInTimeOnly > $latestAllowedTimeOnly;
    }

    /**
     * Boot method to automatically calculate is_late when saving
     */
    protected static function boot()
    {
        parent::boot();

        static::saving(function ($attendance) {
            // Automatically calculate is_late if check_in_time is set
            if ($attendance->check_in_time && $attendance->schedule_id) {
                $attendance->is_late = $attendance->calculateIsLate();
            }
        });
    }
}