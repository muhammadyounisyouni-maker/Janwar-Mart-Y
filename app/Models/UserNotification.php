<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UserNotification extends Model
{
    public $timestamps = false;
    protected $guarded = [];

    protected function casts(): array { return ['is_read' => 'boolean', 'created_at' => 'datetime']; }
    public function user(): BelongsTo { return $this->belongsTo(User::class); }
    public function actor(): BelongsTo { return $this->belongsTo(User::class, 'actor_id'); }

    public static function notify(int $userId, ?int $actorId, string $type, string $text, string $targetUrl): void
    {
        static::create([
            'user_id' => $userId,
            'actor_id' => $actorId,
            'type' => $type,
            'text' => mb_substr($text, 0, 300),
            'target_url' => $targetUrl,
            'created_at' => now(),
        ]);
    }
}
