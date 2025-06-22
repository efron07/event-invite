<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

class Attendance extends Model
{
    use HasFactory, LogsActivity;

    protected $fillable = [
        'event_id',
        'guest_id',
        'checked_by',
        'status',
        'checked_in_at',
        'checked_out_at',
        'check_in_method',
        'device_info',
        'location_info',
        'notes',
        'metadata',
    ];

    protected $casts = [
        'checked_in_at' => 'datetime',
        'checked_out_at' => 'datetime',
        'metadata' => 'array',
    ];

    protected $dates = [
        'checked_in_at',
        'checked_out_at',
    ];

    // Relationships
    public function event(): BelongsTo
    {
        return $this->belongsTo(Event::class);
    }

    public function guest(): BelongsTo
    {
        return $this->belongsTo(Guest::class);
    }

    public function checkedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'checked_by');
    }

    // Scopes
    public function scopeCheckedIn($query)
    {
        return $query->where('status', 'checked_in');
    }

    public function scopeCheckedOut($query)
    {
        return $query->where('status', 'checked_out');
    }

    public function scopeNoShow($query)
    {
        return $query->where('status', 'no_show');
    }

    public function scopeLate($query)
    {
        return $query->where('status', 'late');
    }

    public function scopeByMethod($query, $method)
    {
        return $query->where('check_in_method', $method);
    }

    public function scopeToday($query)
    {
        return $query->whereDate('checked_in_at', today());
    }

    // Accessors
    public function getStatusBadgeAttribute()
    {
        return match($this->status) {
            'checked_in' => 'bg-green-100 text-green-800',
            'checked_out' => 'bg-blue-100 text-blue-800',
            'no_show' => 'bg-red-100 text-red-800',
            'late' => 'bg-yellow-100 text-yellow-800',
            default => 'bg-gray-100 text-gray-800',
        };
    }

    public function getMethodIconAttribute()
    {
        return match($this->check_in_method) {
            'qr_code' => 'fas fa-qrcode text-blue-500',
            'manual' => 'fas fa-hand-paper text-green-500',
            'nfc' => 'fas fa-wifi text-purple-500',
            default => 'fas fa-question text-gray-500',
        };
    }

    public function getDurationAttribute()
    {
        if ($this->checked_in_at && $this->checked_out_at) {
            return $this->checked_in_at->diffInMinutes($this->checked_out_at);
        }
        return null;
    }

    public function getFormattedDurationAttribute()
    {
        $duration = $this->duration;
        if (!$duration) return null;
        
        $hours = floor($duration / 60);
        $minutes = $duration % 60;
        
        if ($hours > 0) {
            return "{$hours}h {$minutes}m";
        }
        return "{$minutes}m";
    }

    public function getIsLateAttribute()
    {
        if (!$this->checked_in_at || !$this->event) return false;
        
        $eventStartTime = $this->event->start_time;
        $checkInTime = $this->checked_in_at;
        
        // Consider late if checked in more than 15 minutes after event start
        return $checkInTime->diffInMinutes($eventStartTime, false) > 15;
    }

    // Methods
    public function checkIn($method = 'qr_code', $deviceInfo = null, $locationInfo = null)
    {
        $this->update([
            'status' => 'checked_in',
            'checked_in_at' => now(),
            'check_in_method' => $method,
            'device_info' => $deviceInfo,
            'location_info' => $locationInfo,
        ]);

        // Update guest attendance status
        $this->guest->update([
            'attendance_status' => 'attended',
            'checked_in_at' => now(),
        ]);
    }

    public function checkOut()
    {
        $this->update([
            'status' => 'checked_out',
            'checked_out_at' => now(),
        ]);
    }

    public function markAsNoShow()
    {
        $this->update([
            'status' => 'no_show',
        ]);

        // Update guest attendance status
        $this->guest->update([
            'attendance_status' => 'not_attended',
        ]);
    }

    public function markAsLate()
    {
        $this->update([
            'status' => 'late',
        ]);

        // Update guest attendance status
        $this->guest->update([
            'attendance_status' => 'late',
        ]);
    }

    public function getCheckInTimeRelative()
    {
        if (!$this->checked_in_at) return null;
        
        return $this->checked_in_at->diffForHumans();
    }

    public function getCheckOutTimeRelative()
    {
        if (!$this->checked_out_at) return null;
        
        return $this->checked_out_at->diffForHumans();
    }

    // Activity Log
    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly([
                'status', 'checked_in_at', 'checked_out_at', 'check_in_method',
                'device_info', 'location_info'
            ])
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs();
    }
}
