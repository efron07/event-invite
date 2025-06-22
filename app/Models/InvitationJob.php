<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

class InvitationJob extends Model
{
    use HasFactory, LogsActivity;

    protected $fillable = [
        'event_id',
        'user_id',
        'job_id',
        'status',
        'total_invitations',
        'sent_count',
        'failed_count',
        'filters',
        'started_at',
        'completed_at',
        'error_message',
        'progress',
    ];

    protected $casts = [
        'filters' => 'array',
        'progress' => 'array',
        'started_at' => 'datetime',
        'completed_at' => 'datetime',
    ];

    protected $dates = [
        'started_at',
        'completed_at',
    ];

    // Relationships
    public function event(): BelongsTo
    {
        return $this->belongsTo(Event::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // Scopes
    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    public function scopeProcessing($query)
    {
        return $query->where('status', 'processing');
    }

    public function scopeCompleted($query)
    {
        return $query->where('status', 'completed');
    }

    public function scopeFailed($query)
    {
        return $query->where('status', 'failed');
    }

    public function scopeByEvent($query, $eventId)
    {
        return $query->where('event_id', $eventId);
    }

    public function scopeByUser($query, $userId)
    {
        return $query->where('user_id', $userId);
    }

    // Accessors
    public function getStatusBadgeAttribute()
    {
        return match($this->status) {
            'pending' => 'bg-gray-100 text-gray-800',
            'processing' => 'bg-blue-100 text-blue-800',
            'completed' => 'bg-green-100 text-green-800',
            'failed' => 'bg-red-100 text-red-800',
            default => 'bg-gray-100 text-gray-800',
        };
    }

    public function getProgressPercentageAttribute()
    {
        if ($this->total_invitations === 0) return 0;
        
        $processed = $this->sent_count + $this->failed_count;
        return round(($processed / $this->total_invitations) * 100, 2);
    }

    public function getSuccessRateAttribute()
    {
        $processed = $this->sent_count + $this->failed_count;
        if ($processed === 0) return 0;
        
        return round(($this->sent_count / $processed) * 100, 2);
    }

    public function getDurationAttribute()
    {
        if (!$this->started_at) return null;
        
        $endTime = $this->completed_at ?? now();
        return $this->started_at->diffInSeconds($endTime);
    }

    public function getFormattedDurationAttribute()
    {
        $duration = $this->duration;
        if (!$duration) return null;
        
        if ($duration < 60) {
            return "{$duration}s";
        } elseif ($duration < 3600) {
            $minutes = floor($duration / 60);
            $seconds = $duration % 60;
            return "{$minutes}m {$seconds}s";
        } else {
            $hours = floor($duration / 3600);
            $minutes = floor(($duration % 3600) / 60);
            return "{$hours}h {$minutes}m";
        }
    }

    public function getRemainingCountAttribute()
    {
        return $this->total_invitations - $this->sent_count - $this->failed_count;
    }

    // Methods
    public function start()
    {
        $this->update([
            'status' => 'processing',
            'started_at' => now(),
        ]);
    }

    public function complete()
    {
        $this->update([
            'status' => 'completed',
            'completed_at' => now(),
        ]);
    }

    public function fail($errorMessage = null)
    {
        $this->update([
            'status' => 'failed',
            'error_message' => $errorMessage,
            'completed_at' => now(),
        ]);
    }

    public function incrementSent()
    {
        $this->increment('sent_count');
        $this->updateProgress();
    }

    public function incrementFailed()
    {
        $this->increment('failed_count');
        $this->updateProgress();
    }

    public function updateProgress()
    {
        $progress = [
            'percentage' => $this->progress_percentage,
            'processed' => $this->sent_count + $this->failed_count,
            'remaining' => $this->remaining_count,
            'success_rate' => $this->success_rate,
            'last_updated' => now()->toISOString(),
        ];

        $this->update(['progress' => $progress]);
    }

    public function getFiltersDescription()
    {
        if (!$this->filters) return 'All guests';
        
        $descriptions = [];
        
        if (isset($this->filters['platform'])) {
            $descriptions[] = 'Platform: ' . ucfirst($this->filters['platform']);
        }
        
        if (isset($this->filters['invite_type'])) {
            $descriptions[] = 'Type: ' . ucfirst($this->filters['invite_type']);
        }
        
        if (isset($this->filters['status'])) {
            $descriptions[] = 'Status: ' . ucfirst($this->filters['status']);
        }
        
        return implode(', ', $descriptions) ?: 'All guests';
    }

    public function isStuck()
    {
        // Consider stuck if processing for more than 30 minutes
        if ($this->status === 'processing' && $this->started_at) {
            return $this->started_at->diffInMinutes(now()) > 30;
        }
        
        return false;
    }

    public function canRetry()
    {
        return $this->status === 'failed';
    }

    // Activity Log
    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly([
                'status', 'total_invitations', 'sent_count', 'failed_count',
                'started_at', 'completed_at', 'error_message'
            ])
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs();
    }
}
