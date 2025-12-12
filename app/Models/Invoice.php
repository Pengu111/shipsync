<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Invoice extends Model
{
    use HasFactory;

    protected $fillable = [
        'invoice_number',
        'customer_id',
        'order_id',
        'invoice_date',
        'total_amount',
        'status',
        'payment_proof',
    ];

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function order()
    {
        return $this->belongsTo(Order::class);
    }


    public function getPaymentProofUrlAttribute()
    {
    return $this->payment_proof ? \Illuminate\Support\Facades\Storage::url($this->payment_proof) : null;
    }

}
