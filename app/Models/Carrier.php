<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Carrier extends Model
{
    use HasFactory;

    protected $fillable = [
        'code',
        'name',
        'service_type',
        'contact_email',
        'contact_phone',
        'tracking_portal_url',
        'status',
    ];

    public function shipments()
    {
        return $this->hasMany(Shipment::class);
    }
}
