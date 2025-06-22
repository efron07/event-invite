<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable, HasRoles, LogsActivity;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'phone',
        'avatar',
        'timezone',
        'settings',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'settings' => 'array',
        ];
    }

    // Relationships
    public function events(): HasMany
    {
        return $this->hasMany(Event::class);
    }

    public function invitationJobs(): HasMany
    {
        return $this->hasMany(InvitationJob::class);
    }

    public function attendances(): HasMany
    {
        return $this->hasMany(Attendance::class, 'checked_by');
    }

    // Scopes
    public function scopeAdmins($query)
    {
        return $query->role('admin');
    }

    public function scopeEventPlanners($query)
    {
        return $query->role('event_planner');
    }

    public function scopeActive($query)
    {
        return $query->whereNotNull('email_verified_at');
    }

    // Accessors
    public function getInitialsAttribute()
    {
        $nameParts = explode(' ', $this->name);
        $initials = '';
        
        foreach ($nameParts as $part) {
            if (!empty($part)) {
                $initials .= strtoupper(substr($part, 0, 1));
            }
        }
        
        return substr($initials, 0, 2);
    }

    public function getAvatarUrlAttribute()
    {
        if ($this->avatar) {
            return asset('storage/' . $this->avatar);
        }
        
        // Generate a default avatar with initials
        return "https://ui-avatars.com/api/?name=" . urlencode($this->name) . "&color=7C3AED&background=EBF4FF";
    }

    public function getRoleBadgeAttribute()
    {
        if ($this->hasRole('admin')) {
            return 'bg-red-100 text-red-800';
        } elseif ($this->hasRole('event_planner')) {
            return 'bg-blue-100 text-blue-800';
        }
        return 'bg-gray-100 text-gray-800';
    }

    public function getRoleLabelAttribute()
    {
        if ($this->hasRole('admin')) {
            return 'Administrator';
        } elseif ($this->hasRole('event_planner')) {
            return 'Event Planner';
        }
        return 'User';
    }

    // Methods
    public function isAdmin()
    {
        return $this->hasRole('admin');
    }

    public function isEventPlanner()
    {
        return $this->hasRole('event_planner');
    }

    public function canManageEvents()
    {
        return $this->hasAnyRole(['admin', 'event_planner']);
    }

    public function canManageUsers()
    {
        return $this->hasRole('admin');
    }

    public function canViewAnalytics()
    {
        return $this->hasAnyRole(['admin', 'event_planner']);
    }

    public function getEventStats()
    {
        return [
            'total' => $this->events()->count(),
            'active' => $this->events()->active()->count(),
            'upcoming' => $this->events()->upcoming()->count(),
            'completed' => $this->events()->completed()->count(),
        ];
    }

    public function getGuestStats()
    {
        $eventIds = $this->events()->pluck('id');
        
        return [
            'total' => Guest::whereIn('event_id', $eventIds)->count(),
            'confirmed' => Guest::whereIn('event_id', $eventIds)->confirmed()->count(),
            'attended' => Guest::whereIn('event_id', $eventIds)->attended()->count(),
        ];
    }

    public function getInvitationStats()
    {
        $eventIds = $this->events()->pluck('id');
        
        return [
            'total' => Invitation::whereIn('event_id', $eventIds)->count(),
            'sent' => Invitation::whereIn('event_id', $eventIds)->sent()->count(),
            'delivered' => Invitation::whereIn('event_id', $eventIds)->delivered()->count(),
            'opened' => Invitation::whereIn('event_id', $eventIds)->opened()->count(),
            'failed' => Invitation::whereIn('event_id', $eventIds)->failed()->count(),
        ];
    }

    public function getRecentActivity($limit = 10)
    {
        return $this->events()
            ->with(['guests', 'invitations'])
            ->latest()
            ->limit($limit)
            ->get();
    }

    // Activity Log
    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly([
                'name', 'email', 'phone', 'timezone'
            ])
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs();
    }
}
