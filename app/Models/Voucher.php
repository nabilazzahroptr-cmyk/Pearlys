<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Voucher extends Model
{
    protected $guarded = ['id'];
    protected $casts = ['start_date' => 'date', 'end_date' => 'date'];

    public function store() { return $this->belongsTo(Store::class); }
    public function isMarketplace(): bool { return is_null($this->store_id); }
}