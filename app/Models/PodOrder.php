<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PodOrder extends Model
{
    use HasFactory;

    // Laravel akan otomatis tahu table-nya "pod_orders"
    protected $table = 'pod_orders';

    protected $fillable = [
        'order_id',
        'pod_path',
        'pod_uploaded_at',
    ];

    public function order()
    {
        return $this->belongsTo(Order::class);
    }
}
