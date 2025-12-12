<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Truck extends Model
{
    protected $fillable = [
        'name',
        'plate_number',
        'type',
        'service_code',
        'buying_price',
        'year',
    ];

    public function service()
    {
    return $this->belongsTo(Service::class, 'service_code', 'code');
    }
}
