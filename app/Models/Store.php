<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Store extends Model
{
    protected $guarded = ['id'];

    public function user() { return $this->belongsTo(User::class); }
    public function products() { return $this->hasMany(Product::class); }
    public function orders() { return $this->hasMany(Order::class); }
    public function vouchers() { return $this->hasMany(Voucher::class); }
    public function warnings() { return $this->hasMany(Warning::class)->latest(); }
    public function complaints() { return $this->hasMany(Complaint::class); }
}