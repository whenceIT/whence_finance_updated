<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class BdProspect extends Model
{
    protected $table = 'bd_prospects';

    protected $fillable = [
        'first_name',
        'last_name',
        'phone',
        'alternative_phone',
        'email',
        'province_id',
        'district_id',
        'office_id',
        'interested_product',
        'source',
        'assigned_to',
        'status',
        'converted_client_id',
        'converted_at',
        'notes',
        'created_by',
    ];

    protected $casts = [
        'converted_at' => 'datetime',
    ];

    // Prospect statuses
    const STATUS_NEW = 'new';
    const STATUS_CONTACTED = 'contacted';
    const STATUS_INTERESTED = 'interested';
    const STATUS_FOLLOW_UP = 'follow-up';
    const STATUS_NOT_INTERESTED = 'not_interested';
    const STATUS_CONVERTED = 'converted';

    /**
     * Assigned loan consultant
     */
    public function assignedUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    /**
     * Staff member who registered the prospect
     */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Associated branch
     */
    public function office(): BelongsTo
    {
        return $this->belongsTo(Office::class, 'office_id');
    }

    /**
     * Province
     */
    public function province(): BelongsTo
    {
        return $this->belongsTo(Province::class, 'province_id');
    }

    /**
     * District
     */
    public function district(): BelongsTo
    {
        return $this->belongsTo(District::class, 'district_id');
    }

    /**
     * Linked LMS client after conversion
     */
    public function convertedClient(): BelongsTo
    {
        return $this->belongsTo(Client::class, 'converted_client_id');
    }

    /**
     * Prospect interaction history
     */
    public function activities(): HasMany
    {
        return $this->hasMany(BdProspectActivity::class, 'prospect_id')
            ->orderBy('activity_date', 'desc');
    }

    /**
     * Get the prospect's full name
     */
    public function getFullNameAttribute(): string
    {
        return trim($this->first_name . ' ' . $this->last_name);
    }
}
