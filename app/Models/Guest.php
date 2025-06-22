<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class Guest extends Model
{
    use HasFactory, LogsActivity;

    protected $fillable = [
        'event_id',
        'name',
        'email',
        'phone',
        'invite_type',
        'platform',
        'card_number',
        'qr_code',
        'invitation_status',
        'rsvp_status',
        'attendance_status',
        'invitation_sent_at',
        'rsvp_responded_at',
        'checked_in_at',
        'notes',
        'additional_info',
    ];

    protected $casts = [
        'invitation_sent_at' => 'datetime',
        'rsvp_responded_at' => 'datetime',
        'checked_in_at' => 'datetime',
        'additional_info' => 'array',
    ];

    protected $dates = [
        'invitation_sent_at',
        'rsvp_responded_at',
        'checked_in_at',
    ];

    // Relationships
    public function event(): BelongsTo
    {
        return $this->belongsTo(Event::class);
    }

    public function invitations(): HasMany
    {
        return $this->hasMany(Invitation::class);
    }

    public function attendance(): HasOne
    {
        return $this->hasOne(Attendance::class);
    }

    // Scopes
    public function scopePending($query)
    {
        return $query->where('invitation_status', 'pending');
    }

    public function scopeSent($query)
    {
        return $query->where('invitation_status', 'sent');
    }

    public function scopeConfirmed($query)
    {
        return $query->where('rsvp_status', 'confirmed');
    }

    public function scopeAttended($query)
    {
        return $query->where('attendance_status', 'attended');
    }

    public function scopeByPlatform($query, $platform)
    {
        return $query->where('platform', $platform);
    }

    public function scopeByInviteType($query, $type)
    {
        return $query->where('invite_type', $type);
    }

    // Accessors
    public function getFullContactAttribute()
    {
        $contact = [];
        if ($this->email) $contact[] = $this->email;
        if ($this->phone) $contact[] = $this->phone;
        return implode(' | ', $contact);
    }

    public function getStatusBadgeAttribute()
    {
        return match($this->invitation_status) {
            'pending' => 'bg-gray-100 text-gray-800',
            'sent' => 'bg-blue-100 text-blue-800',
            'delivered' => 'bg-green-100 text-green-800',
            'failed' => 'bg-red-100 text-red-800',
            default => 'bg-gray-100 text-gray-800',
        };
    }

    public function getRsvpBadgeAttribute()
    {
        return match($this->rsvp_status) {
            'pending' => 'bg-gray-100 text-gray-800',
            'confirmed' => 'bg-green-100 text-green-800',
            'declined' => 'bg-red-100 text-red-800',
            'maybe' => 'bg-yellow-100 text-yellow-800',
            default => 'bg-gray-100 text-gray-800',
        };
    }

    public function getAttendanceBadgeAttribute()
    {
        return match($this->attendance_status) {
            'not_attended' => 'bg-gray-100 text-gray-800',
            'attended' => 'bg-green-100 text-green-800',
            'late' => 'bg-yellow-100 text-yellow-800',
            default => 'bg-gray-100 text-gray-800',
        };
    }

    // Methods
    public function generateCardNumber()
    {
        if (!$this->card_number) {
            $this->card_number = 'CARD' . str_pad($this->id, 6, '0', STR_PAD_LEFT);
            $this->save();
        }
        return $this->card_number;
    }

    public function generateQrCode()
    {
        if (!$this->qr_code) {
            $qrData = json_encode([
                'guest_id' => $this->id,
                'event_id' => $this->event_id,
                'card_number' => $this->card_number,
                'name' => $this->name,
            ]);
            
            $this->qr_code = QrCode::size(300)->generate($qrData);
            $this->save();
        }
        return $this->qr_code;
    }

    public function markInvitationSent()
    {
        $this->update([
            'invitation_status' => 'sent',
            'invitation_sent_at' => now(),
        ]);
    }

    public function markInvitationDelivered()
    {
        $this->update([
            'invitation_status' => 'delivered',
        ]);
    }

    public function markInvitationFailed()
    {
        $this->update([
            'invitation_status' => 'failed',
        ]);
    }

    public function updateRsvpStatus($status)
    {
        $this->update([
            'rsvp_status' => $status,
            'rsvp_responded_at' => now(),
        ]);
    }

    public function checkIn()
    {
        $this->update([
            'attendance_status' => 'attended',
            'checked_in_at' => now(),
        ]);

        // Create or update attendance record
        $this->attendance()->updateOrCreate(
            ['event_id' => $this->event_id],
            [
                'status' => 'checked_in',
                'checked_in_at' => now(),
                'check_in_method' => 'qr_code',
            ]
        );
    }

    public function getLatestInvitation()
    {
        return $this->invitations()->latest()->first();
    }

    // Activity Log
    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly([
                'name', 'email', 'phone', 'invite_type', 'platform', 
                'invitation_status', 'rsvp_status', 'attendance_status'
            ])
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs();
    }
}
