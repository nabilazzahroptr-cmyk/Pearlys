<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AppNotification extends Model
{
    protected $guarded = ['id'];
    public function user() { return $this->belongsTo(User::class); }

    public static function send(int $userId, string $title, string $message, string $type = 'info', ?string $link = null): void
    {
        static::create([
            'user_id' => $userId,
            'type' => $type,
            'title' => $title,
            'message' => $message,
            'link' => $link,
        ]);
    }
}