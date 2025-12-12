<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $table = 'orders';

    // mass assignable
    protected $fillable = [
        'order_code',
        'order_date',
        'customer_id',
        'driver_id',
        'pickup_location',
        'delivery_location',
        'km',
        'service_id',
        'service_price',
        'total_price',
    ];

    // Relations
    public function customer()
    {
        return $this->belongsTo(\App\Models\Customer::class);
    }

    public function service()
    {
        return $this->belongsTo(\App\Models\Service::class);
    }

    public function pod()
    {
        return $this->hasOne(\App\Models\PodOrder::class);
    }

    public function driver()
    {
        return $this->belongsTo(Driver::class);
    }

}
