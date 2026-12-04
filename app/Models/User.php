<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

    protected $fillable = [
        'name', 'email', 'phone', 'password', 'role', 'avatar', 'notif_preferences'
    ];

    protected $hidden = ['password', 'remember_token'];

    protected $casts = [
        'password' => 'hashed',
        'notif_preferences' => 'array',
    ];

    public function store() { return $this->hasOne(Store::class); }
    public function addresses() { return $this->hasMany(Address::class); }
    public function carts() { return $this->hasMany(Cart::class); }
    public function wishlists() { return $this->hasMany(Wishlist::class); }
    public function orders() { return $this->hasMany(Order::class); }
    public function appNotifications() { return $this->hasMany(AppNotification::class)->latest(); }
    public function userVouchers() { return $this->hasMany(UserVoucher::class); }
}