<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

class Event extends Model
{
    use HasFactory, LogsActivity;

    protected $fillable = [
        'user_id',
        'name',
        'type',
        'date',
        'start_time',
        'end_time',
        'location',
        'description',
        'status',
        'expected_guests',
        'venue_address',
        'venue_city',
        'venue_state',
        'venue_country',
        'venue_zip_code',
        'latitude',
        'longitude',
        'cover_image',
        'settings',
    ];

    protected $casts = [
        'date' => 'date',
        'start_time' => 'datetime:H:i',
        'end_time' => 'datetime:H:i',
        'settings' => 'array',
        'latitude' => 'decimal:8',
        'longitude' => 'decimal:8',
    ];

    protected $dates = [
        'date',
        'start_time',
        'end_time',
    ];

    // Relationships
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function guests(): HasMany
    {
        return $this->hasMany(Guest::class);
    }

    public function invitations(): HasMany
    {
        return $this->hasMany(Invitation::class);
    }

    public function templates(): HasMany
    {
        return $this->hasMany(InvitationTemplate::class);
    }

    public function attendances(): HasMany
    {
        return $this->hasMany(Attendance::class);
    }

    public function invitationJobs(): HasMany
    {
        return $this->hasMany(InvitationJob::class);
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    public function scopeUpcoming($query)
    {
        return $query->where('date', '>=', now()->toDateString());
    }

    public function scopeCompleted($query)
    {
        return $query->where('date', '<', now()->toDateString());
    }

    public function scopeByType($query, $type)
    {
        return $query->where('type', $type);
    }

    // Accessors
    public function getFullVenueAttribute()
    {
        $parts = array_filter([
            $this->venue_address,
            $this->venue_city,
            $this->venue_state,
            $this->venue_zip_code,
            $this->venue_country,
        ]);

        return implode(', ', $parts);
    }

    public function getDateTimeAttribute()
    {
        return $this->date->format('Y-m-d') . ' ' . $this->start_time->format('H:i');
    }

    public function getFormattedDateAttribute()
    {
        return $this->date->format('F j, Y');
    }

    public function getFormattedTimeAttribute()
    {
        $time = $this->start_time->format('g:i A');
        if ($this->end_time) {
            $time .= ' - ' . $this->end_time->format('g:i A');
        }
        return $time;
    }

    // Methods
    public function getGuestCount()
    {
        return $this->guests()->count();
    }

    public function getConfirmedCount()
    {
        return $this->guests()->where('rsvp_status', 'confirmed')->count();
    }

    public function getAttendanceCount()
    {
        return $this->attendances()->where('status', 'checked_in')->count();
    }

    public function getAttendanceRate()
    {
        $totalGuests = $this->getGuestCount();
        if ($totalGuests === 0) return 0;
        
        return round(($this->getAttendanceCount() / $totalGuests) * 100, 2);
    }

    public function getInvitationStats()
    {
        return [
            'total' => $this->invitations()->count(),
            'sent' => $this->invitations()->where('status', 'sent')->count(),
            'delivered' => $this->invitations()->where('status', 'delivered')->count(),
            'opened' => $this->invitations()->where('status', 'opened')->count(),
            'failed' => $this->invitations()->where('status', 'failed')->count(),
        ];
    }

    // Activity Log
    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly([
                'name', 'type', 'date', 'start_time', 'end_time', 'location', 
                'status', 'expected_guests', 'venue_address', 'venue_city'
            ])
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs();
    }
}
