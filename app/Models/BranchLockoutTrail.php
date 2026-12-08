<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BranchLockoutTrail extends Model
{
    protected $table = 'branch_lockout_trails';

    public $timestamps = false;

    protected $fillable = [
        'branch_lockout_id',
        'lockedout_count',
        'penalty_charged',
        'status',
        'reason',
    ];

    protected $casts = [
        'lockedout_count' => 'integer',
        'penalty_charged' => 'decimal:2',
        'created_at' => 'datetime',
    ];

    public function branchLockout()
    {
        return $this->belongsTo(BranchLockout::class, 'branch_lockout_id', 'id');
    }
}
