<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

#[Fillable([
    'user_id',
    'title',
    'title_en',
    'slug',
    'duration',
    'level',
    'description',
    'description_en',
    'image',
])]
class Formation extends Model
{
    protected static function booted(): void
    {
        static::creating(function (Formation $formation) {
            if (empty($formation->slug)) {
                $formation->slug = Str::slug($formation->title) . '-' . Str::random(5);
            }
        });
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}