<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Contact extends Model
{
    protected $fillable = [
        'label',
        'address',
        'phone',
        'whatsapp',
        'email',
        'operational_hours',
        'google_maps_embed',
        'instagram_url',
        'youtube_url',
        'facebook_url',
        'website_url',
        'is_primary',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_primary' => 'boolean',
            'is_active' => 'boolean',
        ];
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true)->orderByDesc('is_primary')->orderBy('id');
    }

    public static function primary(): ?self
    {
        return static::active()->first();
    }
}
