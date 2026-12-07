<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BdProspectActivity extends Model
{
    protected $table = 'bd_prospect_activities';

    protected $fillable = [
        'prospect_id',
        'activity_type',
        'activity_date',
        'outcome',
        'next_follow_up_at',
        'notes',
        'created_by',
    ];

    protected $casts = [
        'activity_date' => 'datetime',
        'next_follow_up_at' => 'datetime',
    ];

    /**
     * Associated prospect
     */
    public function prospect(): BelongsTo
    {
        return $this->belongsTo(BdProspect::class, 'prospect_id');
    }

    /**
     * Staff member who recorded the activity
     */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
