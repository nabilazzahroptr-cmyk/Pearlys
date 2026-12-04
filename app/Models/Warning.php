<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Warning extends Model
{
    protected $guarded = ['id'];
    protected $casts = ['deadline_date' => 'date'];
    public function store() { return $this->belongsTo(Store::class); }
    public function complaint() { return $this->belongsTo(Complaint::class); }
}