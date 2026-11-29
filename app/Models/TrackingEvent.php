<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TrackingEvent extends Model
{
    use HasFactory;

    protected $fillable = [
        'shipment_id',
        'status',
        'event_type',
        'location_id',
        'location_name',
        'latitude',
        'longitude',
        'notes',
        'is_exception',
        'created_by',
        'event_time',
    ];

    protected $casts = [
        'latitude' => 'float',
        'longitude' => 'float',
        'is_exception' => 'boolean',
        'event_time' => 'datetime',
    ];

    public function shipment()
    {
        return $this->belongsTo(Shipment::class);
    }

    public function location()
    {
        return $this->belongsTo(Location::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
