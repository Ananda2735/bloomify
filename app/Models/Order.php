<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
        'order_number', 'buyer_id', 'courier_id', 'recipient_name',
        'recipient_phone', 'shipping_address', 'latitude', 'longitude',
        'distance_km', 'shipping_cost', 'subtotal', 'saldo_used',
        'koin_used', 'total_amount', 'payment_method', 'payment_status',
        'status', 'cancellation_reason', 'notes', 'delivery_proof',
    ];

    protected function casts(): array
    {
        return [
            'distance_km' => 'decimal:2',
            'shipping_cost' => 'decimal:2',
            'subtotal' => 'decimal:2',
            'saldo_used' => 'decimal:2',
            'total_amount' => 'decimal:2',
        ];
    }

    public function buyer()
    {
        return $this->belongsTo(User::class, 'buyer_id');
    }

    public function courier()
    {
        return $this->belongsTo(User::class, 'courier_id');
    }

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function review()
    {
        return $this->hasOne(Review::class);
    }
}
