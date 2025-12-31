<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kecamatan extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description'
    ];

    /**
     * 🔥 RELATIONSHIP: KECAMATAN HAS MANY ADMINISTRATIVE REGIONS
     */
    public function administrativeRegions()
    {
        return $this->hasMany(AdministrativeRegion::class);
    }

    /**
     * 🔥 RELATIONSHIP: KECAMATAN HAS MANY TRANSCEIVERS THROUGH ADMINISTRATIVE REGIONS
     */
    public function transceivers()
    {
        return $this->hasManyThrough(
            Transceiver::class,
            AdministrativeRegion::class,
            'kecamatan_id',  // Foreign key on administrative_regions table
            'administrative_region_id', // Foreign key on transceivers table
            'id', // Local key on kecamatans table
            'id'  // Local key on administrative_regions table
        );
    }

    /**
     * 🔥 ACCESSOR: GET TRANSCEIVERS COUNT
     */
    public function getTransceiversCountAttribute()
    {
        return $this->transceivers()->count();
    }

    /**
     * 🔥 ACCESSOR: GET ADMINISTRATIVE REGIONS COUNT
     */
    public function getAdministrativeRegionsCountAttribute()
    {
        return $this->administrativeRegions()->count();
    }
}