<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

class InvitationTemplate extends Model
{
    use HasFactory, LogsActivity;

    protected $fillable = [
        'event_id',
        'name',
        'type',
        'content',
        'subject',
        'background_image',
        'variables',
        'is_active',
        'is_default',
        'sort_order',
        'settings',
    ];

    protected $casts = [
        'variables' => 'array',
        'settings' => 'array',
        'is_active' => 'boolean',
        'is_default' => 'boolean',
    ];

    // Relationships
    public function event(): BelongsTo
    {
        return $this->belongsTo(Event::class);
    }

    public function invitations(): HasMany
    {
        return $this->hasMany(Invitation::class, 'template_id');
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeDefault($query)
    {
        return $query->where('is_default', true);
    }

    public function scopeByType($query, $type)
    {
        return $query->where('type', $type);
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('sort_order')->orderBy('name');
    }

    // Accessors
    public function getTypeIconAttribute()
    {
        return match($this->type) {
            'whatsapp' => 'fab fa-whatsapp text-green-500',
            'email' => 'fas fa-envelope text-blue-500',
            'sms' => 'fas fa-sms text-purple-500',
            default => 'fas fa-file-alt text-gray-500',
        };
    }

    public function getTypeLabelAttribute()
    {
        return match($this->type) {
            'whatsapp' => 'WhatsApp',
            'email' => 'Email',
            'sms' => 'SMS',
            default => 'Unknown',
        };
    }

    public function getStatusBadgeAttribute()
    {
        if ($this->is_default) {
            return 'bg-purple-100 text-purple-800';
        }
        return $this->is_active ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800';
    }

    // Methods
    public function getAvailableVariables()
    {
        $defaultVariables = [
            '{guest_name}' => 'Guest Name',
            '{event_name}' => 'Event Name',
            '{event_date}' => 'Event Date',
            '{event_time}' => 'Event Time',
            '{event_location}' => 'Event Location',
            '{card_number}' => 'Card Number',
            '{qr_code}' => 'QR Code',
            '{event_description}' => 'Event Description',
            '{venue_address}' => 'Venue Address',
            '{organizer_name}' => 'Organizer Name',
            '{organizer_phone}' => 'Organizer Phone',
            '{organizer_email}' => 'Organizer Email',
        ];

        return array_merge($defaultVariables, $this->variables ?? []);
    }

    public function validateContent()
    {
        $content = $this->content;
        $availableVariables = array_keys($this->getAvailableVariables());
        
        // Extract variables from content using regex
        preg_match_all('/\{[^}]+\}/', $content, $matches);
        $usedVariables = $matches[0] ?? [];
        
        $invalidVariables = array_diff($usedVariables, $availableVariables);
        
        return [
            'valid' => empty($invalidVariables),
            'invalid_variables' => $invalidVariables,
            'used_variables' => $usedVariables,
        ];
    }

    public function renderPreview($guestData = [])
    {
        $content = $this->content;
        
        // Default preview data
        $defaultData = [
            '{guest_name}' => 'John Doe',
            '{event_name}' => 'Sample Event',
            '{event_date}' => 'December 25, 2024',
            '{event_time}' => '7:00 PM - 10:00 PM',
            '{event_location}' => 'Grand Hotel Ballroom',
            '{card_number}' => 'CARD000001',
            '{qr_code}' => 'QR_CODE_PLACEHOLDER',
            '{event_description}' => 'Join us for a wonderful celebration',
            '{venue_address}' => '123 Main Street, City, State 12345',
            '{organizer_name}' => 'Event Organizer',
            '{organizer_phone}' => '+1 (555) 123-4567',
            '{organizer_email}' => 'organizer@example.com',
        ];
        
        // Merge with provided guest data
        $replacements = array_merge($defaultData, $guestData);
        
        return str_replace(array_keys($replacements), array_values($replacements), $content);
    }

    public function makeDefault()
    {
        // Remove default from other templates of same type
        static::where('event_id', $this->event_id)
            ->where('type', $this->type)
            ->where('id', '!=', $this->id)
            ->update(['is_default' => false]);
        
        $this->update(['is_default' => true]);
    }

    public function duplicate()
    {
        $newTemplate = $this->replicate();
        $newTemplate->name = $this->name . ' (Copy)';
        $newTemplate->is_default = false;
        $newTemplate->save();
        
        return $newTemplate;
    }

    // Activity Log
    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly([
                'name', 'type', 'is_active', 'is_default', 'sort_order'
            ])
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs();
    }
}
