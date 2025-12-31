<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ActivityLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'action',
        'description',
        'loggable_id',
        'loggable_type'
    ];

    public $timestamps = false;

    protected $dates = [
        'created_at'
    ];

    // Relationship with User
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Polymorphic relationship
    public function loggable()
    {
        return $this->morphTo();
    }

    // Helper method to create activity log
    public static function createLog($action, $description, $loggable = null, $userId = null)
    {
        return self::create([
            'user_id' => $userId ?? \Illuminate\Support\Facades\Auth::id(),
            'action' => $action,
            'description' => $description,
            'loggable_id' => $loggable?->id,
            'loggable_type' => $loggable ? get_class($loggable) : null,
            'created_at' => now(),
        ]);
    }
}