<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DriverSalary extends Model
{
    protected $table = 'drivers_salary';

    protected $fillable = [
        'driver_id',
        'period',
        'base_salary',
        'total_km',
        'rate_per_km',
        'bonus',
        'total_salary',
        'status',
        'payment_date',
        'note',
    ];

    protected $casts = [
        'period'        => 'date',
        'base_salary'   => 'decimal:2',
        'total_km'      => 'decimal:2',
        'rate_per_km'   => 'decimal:2',
        'bonus'         => 'decimal:2',
        'total_salary'  => 'decimal:2',
        'payment_date'  => 'date',
    ];

    public function driver()
    {
        return $this->belongsTo(Driver::class);
    }
}
