<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TruckDepreciation extends Model
{
    protected $table = 'trucks_depreciation';

    protected $fillable = [
        'truck_id',
        'amount',
        'period_month',
        'period_year',
    ];

    public $timestamps = false;

    public function truck()
    {
        return $this->belongsTo(Truck::class);
    }
}
