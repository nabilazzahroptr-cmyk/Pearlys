<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AppNotification extends Model
{
    protected $guarded = ['id'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public static function normalizeLink(?string $link): ?string
    {
        if (!$link) {
            return null;
        }
        if (str_starts_with($link, '/')) {
            return $link;
        }

        $parsed = parse_url($link);
        if (!empty($parsed['path'])) {
            $relative = $parsed['path'];
            if (!empty($parsed['query'])) {
                $relative .= '?' . $parsed['query'];
            }
            if (!empty($parsed['fragment'])) {
                $relative .= '#' . $parsed['fragment'];
            }
            return $relative;
        }

        return $link;
    }

    public function getLinkAttribute($value): ?string
    {
        return static::normalizeLink($value);
    }

    public static function send(int $userId, string $title, string $message, string $type = 'info', ?string $link = null): void
    {
        static::create([
            'user_id' => $userId,
            'type'    => $type,
            'title'   => $title,
            'message' => $message,
            'link'    => static::normalizeLink($link),
        ]);
    }
}
