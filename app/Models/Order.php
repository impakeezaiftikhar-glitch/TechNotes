<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
    'customer_name',
    'email',
    'phone',
    'address',
    'city',
    'subtotal',
    'delivery_charges',
    'total',
    'payment_method',
    'payment_status',
    'transaction_id',
    'safepay_tracker',
    'paid_at',
    'status',
    ];

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }
}
