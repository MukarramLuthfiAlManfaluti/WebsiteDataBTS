<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AdministrativeRegion extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'type',
        'kecamatan_id',
    ];

    // Existing relationships
    public function kecamatan()
    {
        return $this->belongsTo(Kecamatan::class);
    }

    public function transceivers()
    {
        return $this->hasMany(Transceiver::class);
    }

    // ADD THIS - ActivityLog relationship
    public function activityLogs()
    {
        return $this->morphMany(ActivityLog::class, 'related');
    }
}