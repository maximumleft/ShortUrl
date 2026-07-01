<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Link extends Model
{
    protected $fillable = [
        'user_id',
        'code',
        'original_url',
    ];

    protected static function booted(): void
    {
        static::creating(function (Link $link) {
            if (empty($link->code)) {
                $link->code = static::generateCode();
            }
        });
    }

    public static function generateCode(): string
    {
        do {
            $code = Str::random(6);
        } while (static::where('code', $code)->exists());

        return $code;
    }

    public function getShortUrlAttribute(): string
    {
        return url($this->code);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function clicks(): HasMany
    {
        return $this->hasMany(Click::class);
    }
}
