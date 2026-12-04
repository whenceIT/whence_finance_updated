<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class BdCompany extends Model
{
    protected $table = 'bd_companies';

    protected $fillable = [
        'company_name',
        'industry',
        'company_type',
        'website',
        'email',
        'phone',
        'is_existing_employer',
        'employee_count',
        'status',
        'notes',
        'created_by',
    ];

    protected $casts = [
        'is_existing_employer' => 'boolean',
        'employee_count' => 'integer',
    ];

    public function locations(): HasMany
    {
        return $this->hasMany(BdCompanyLocation::class, 'company_id');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function getTotalEmployeesAttribute(): int
    {
        return (int) ($this->employee_count ?? 0);
    }
}
