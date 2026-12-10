<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'phone',
        'address',
        'avatar',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    // Relasi sebagai penjual
    public function products()
    {
        return $this->hasMany(Product::class, 'seller_id');
    }

    // Relasi sebagai pembeli
    public function orders()
    {
        return $this->hasMany(Order::class);
    }

    // Relasi keranjang belanja
    public function cart()
    {
        return $this->hasOne(Cart::class);
    }

    // Pesan yang dikirim
    public function sentMessages()
    {
        return $this->hasMany(Message::class, 'sender_id');
    }

    // Pesan yang diterima
    public function receivedMessages()
    {
        return $this->hasMany(Message::class, 'receiver_id');
    }
}