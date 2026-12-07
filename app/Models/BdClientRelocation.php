<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BdClientRelocation extends Model
{
    protected $table = 'bd_client_relocations';

    protected $fillable = [
        'client_id',

        // Previous location
        'previous_province_id',
        'previous_district_id',
        'previous_office_id',
        'previous_town',
        'previous_district',
        'previous_region',

        // New location
        'new_province_id',
        'new_district_id',
        'new_office_id',
        'new_town',

        // Relocation details
        'relocation_date',
        'reason',
        'notes',
        'recorded_by',
    ];

    protected $casts = [
        'relocation_date' => 'date',
    ];

    public function client()
    {
        return $this->belongsTo(Client::class, 'client_id');
    }

    public function previousProvince()
    {
        return $this->belongsTo(Province::class, 'previous_province_id');
    }

    public function previousDistrict()
    {
        return $this->belongsTo(District::class, 'previous_district_id');
    }

    public function previousOffice()
    {
        return $this->belongsTo(Office::class, 'previous_office_id');
    }

    public function newProvince()
    {
        return $this->belongsTo(Province::class, 'new_province_id');
    }

    public function newDistrict()
    {
        return $this->belongsTo(District::class, 'new_district_id');
    }

    public function newOffice()
    {
        return $this->belongsTo(Office::class, 'new_office_id');
    }

    public function recorder()
    {
        return $this->belongsTo(User::class, 'recorded_by');
    }
}
