<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Transceiver extends Model
{
    use HasFactory;

    protected $fillable = [
        'site_id',
        'site_name',
        'no',
        'pemilik_menara',
        'alamat',
        'administrative_region_id',
        'latitude',
        'longitude',
        'status',
    ];

    protected $attributes = [
        'site_name' => null,
        'site_id' => null,
        'no' => null,
        'latitude' => null,
        'longitude' => null,
        'status' => 'Aktif'
    ];

    protected $casts = [
        'latitude' => 'decimal:6',
        'longitude' => 'decimal:6',
    ];

    public function administrativeRegion()
    {
        return $this->belongsTo(AdministrativeRegion::class);
    }

    public function getDisplayNameAttribute()
    {
        if ($this->site_name) {
            return $this->site_name;
        }
        
        if ($this->site_id) {
            return "BTS {$this->site_id}";
        }
        
        $region = $this->administrativeRegion->name ?? 'Unknown';
        return "BTS {$region}";
    }

    public function getStatusBadgeClassAttribute()
    {
        return match($this->status) {
            'Aktif' => 'bg-success',
            'Tidak Aktif' => 'bg-danger',
            'Dalam Perbaikan' => 'bg-warning',
            default => 'bg-secondary'
        };
    }
}