<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AdminNotification extends Model
{
    public $timestamps = false;

    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'is_read' => 'boolean',
            'created_at' => 'datetime',
        ];
    }

    public static function notify(
        string $icon,
        string $text,
        ?int $listingId = null
    ): void {
        static::create([
            'icon' => $icon,
            'text' => mb_substr($text, 0, 300),
            'listing_id' => $listingId,
            'created_at' => now(),
        ]);
    }

    public function listing(): BelongsTo
    {
        return $this->belongsTo(Listing::class, 'listing_id');
    }
}
