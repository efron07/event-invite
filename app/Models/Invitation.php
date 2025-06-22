<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

class Invitation extends Model
{
    use HasFactory, LogsActivity;

    protected $fillable = [
        'event_id',
        'guest_id',
        'template_id',
        'platform',
        'status',
        'content',
        'subject',
        'message_id',
        'delivery_receipt',
        'sent_at',
        'delivered_at',
        'opened_at',
        'error_message',
        'retry_count',
        'last_retry_at',
        'metadata',
    ];

    protected $casts = [
        'sent_at' => 'datetime',
        'delivered_at' => 'datetime',
        'opened_at' => 'datetime',
        'last_retry_at' => 'datetime',
        'metadata' => 'array',
    ];

    protected $dates = [
        'sent_at',
        'delivered_at',
        'opened_at',
        'last_retry_at',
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

    public function template(): BelongsTo
    {
        return $this->belongsTo(InvitationTemplate::class);
    }

    // Scopes
    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    public function scopeSent($query)
    {
        return $query->where('status', 'sent');
    }

    public function scopeDelivered($query)
    {
        return $query->where('status', 'delivered');
    }

    public function scopeOpened($query)
    {
        return $query->where('status', 'opened');
    }

    public function scopeFailed($query)
    {
        return $query->where('status', 'failed');
    }

    public function scopeByPlatform($query, $platform)
    {
        return $query->where('platform', $platform);
    }

    // Accessors
    public function getStatusBadgeAttribute()
    {
        return match($this->status) {
            'pending' => 'bg-gray-100 text-gray-800',
            'sent' => 'bg-blue-100 text-blue-800',
            'delivered' => 'bg-green-100 text-green-800',
            'opened' => 'bg-purple-100 text-purple-800',
            'failed' => 'bg-red-100 text-red-800',
            default => 'bg-gray-100 text-gray-800',
        };
    }

    public function getPlatformIconAttribute()
    {
        return match($this->platform) {
            'whatsapp' => 'fab fa-whatsapp text-green-500',
            'email' => 'fas fa-envelope text-blue-500',
            'sms' => 'fas fa-sms text-purple-500',
            default => 'fas fa-question text-gray-500',
        };
    }

    public function getDeliveryTimeAttribute()
    {
        if ($this->delivered_at && $this->sent_at) {
            return $this->sent_at->diffInSeconds($this->delivered_at);
        }
        return null;
    }

    public function getOpenTimeAttribute()
    {
        if ($this->opened_at && $this->delivered_at) {
            return $this->delivered_at->diffInMinutes($this->opened_at);
        }
        return null;
    }

    // Methods
    public function markAsSent()
    {
        $this->update([
            'status' => 'sent',
            'sent_at' => now(),
        ]);

        // Update guest invitation status
        $this->guest->markInvitationSent();
    }

    public function markAsDelivered()
    {
        $this->update([
            'status' => 'delivered',
            'delivered_at' => now(),
        ]);

        // Update guest invitation status
        $this->guest->markInvitationDelivered();
    }

    public function markAsOpened()
    {
        $this->update([
            'status' => 'opened',
            'opened_at' => now(),
        ]);
    }

    public function markAsFailed($errorMessage = null)
    {
        $this->update([
            'status' => 'failed',
            'error_message' => $errorMessage,
            'retry_count' => $this->retry_count + 1,
            'last_retry_at' => now(),
        ]);

        // Update guest invitation status
        $this->guest->markInvitationFailed();
    }

    public function canRetry()
    {
        return $this->status === 'failed' && $this->retry_count < 3;
    }

    public function incrementRetryCount()
    {
        $this->increment('retry_count');
        $this->update(['last_retry_at' => now()]);
    }

    public function getFormattedContent()
    {
        // Replace placeholders with actual data
        $content = $this->content;
        
        $replacements = [
            '{guest_name}' => $this->guest->name,
            '{event_name}' => $this->event->name,
            '{event_date}' => $this->event->formatted_date,
            '{event_time}' => $this->event->formatted_time,
            '{event_location}' => $this->event->location,
            '{card_number}' => $this->guest->card_number,
            '{qr_code}' => $this->guest->qr_code,
        ];

        return str_replace(array_keys($replacements), array_values($replacements), $content);
    }

    // Activity Log
    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly([
                'platform', 'status', 'sent_at', 'delivered_at', 'opened_at', 
                'error_message', 'retry_count'
            ])
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs();
    }
}
