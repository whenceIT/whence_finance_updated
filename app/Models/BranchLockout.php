<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BranchLockout extends Model
{
    use HasFactory;

    protected $table = 'branch_lockouts';

    protected $fillable = [
        'office_id',
        'month',
        'lockout_count',
        'penalty_amount',
        'amount_paid',
        'locked_at',
        'unlocked_at',
        'unlocked_by',
    ];

    protected $casts = [
        'locked_at' => 'datetime',
        'unlocked_at' => 'datetime',
        'penalty_amount' => 'decimal:2',
        'amount_paid' => 'decimal:2',
        'lockout_count' => 'integer',
    ];

    public function office()
    {
        return $this->belongsTo(Office::class, 'office_id', 'id');
    }

    public function unlockedBy()
    {
        return $this->belongsTo(User::class, 'unlocked_by', 'id');
    }

    public function isLocked(): bool
    {
        return $this->locked_at && !$this->unlocked_at;
    }

    public function trails()
    {
        return $this->hasMany(BranchLockoutTrail::class, 'branch_lockout_id', 'id');
    }
    public function getPenaltyForCount(int $count): float
    {
        $penalties = [
            1 => 500,
            2 => 1000,
            3 => 1500,
        ];
        return $penalties[$count] ?? 1500;
    }

    public function getOutstandingBalanceAttribute(): float
    {
        return (float) ($this->penalty_amount ?? 0) - (float) ($this->amount_paid ?? 0);
    }
}