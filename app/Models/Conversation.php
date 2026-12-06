<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\{BelongsTo, HasMany, HasOne};

class Conversation extends Model
{
    protected $guarded = [];

    protected function casts(): array { return ['last_message_at' => 'datetime']; }
    public function listing(): BelongsTo { return $this->belongsTo(Listing::class); }
    public function buyer(): BelongsTo { return $this->belongsTo(User::class, 'buyer_id'); }
    public function seller(): BelongsTo { return $this->belongsTo(User::class, 'seller_id'); }
    public function messages(): HasMany { return $this->hasMany(SellerMessage::class); }
    public function latestMessage(): HasOne { return $this->hasOne(SellerMessage::class)->latestOfMany(); }

    public function includesUser(int $userId): bool
    {
        return (int) $this->buyer_id === $userId || (int) $this->seller_id === $userId;
    }
}
