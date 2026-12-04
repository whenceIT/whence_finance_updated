<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BdCompanyLocation extends Model
{
    protected $table = 'bd_company_locations';

    protected $fillable = [
        'company_id',
        'location_name',
        'location_type',
        'address',
        'town',
        'province_id',
        'district_id',
        'contact_person',
        'contact_phone',
        'contact_email',
        'employee_count',
        'latitude',
        'longitude',
        'notes',
        'created_by',
    ];

    protected $casts = [
        'employee_count' => 'integer',
        'latitude' => 'decimal:7',
        'longitude' => 'decimal:7',
    ];

    public function company(): BelongsTo
    {
        return $this->belongsTo(BdCompany::class, 'company_id');
    }

    public function province(): BelongsTo
    {
        return $this->belongsTo(Province::class, 'province_id');
    }

    public function district(): BelongsTo
    {
        return $this->belongsTo(District::class, 'district_id');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
