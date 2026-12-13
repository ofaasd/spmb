<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class RegistrationWave extends Model
{
    protected $fillable = [
        'name',
        'code',
        'academic_year',
        'start_date',
        'end_date',
        'exam_date',
        'announcement_date',
        'quota',
        'tracks',
        'registration_fee',
        'description',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'start_date' => 'date',
            'end_date' => 'date',
            'exam_date' => 'date',
            'announcement_date' => 'date',
            'quota' => 'integer',
            'tracks' => 'array',
            'registration_fee' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    public function registrations(): HasMany
    {
        return $this->hasMany(Registration::class);
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true)->orderBy('start_date');
    }

    public function scopeCurrentlyOpen(Builder $query): Builder
    {
        $today = now()->toDateString();

        return $query->where('is_active', true)
            ->whereDate('start_date', '<=', $today)
            ->whereDate('end_date', '>=', $today)
            ->orderBy('start_date');
    }

    public function isCurrentlyOpen(): bool
    {
        if (! $this->is_active) {
            return false;
        }

        $today = now()->toDateString();

        return $this->start_date->toDateString() <= $today
            && $this->end_date->toDateString() >= $today;
    }

    public function remainingQuota(): int
    {
        $submitted = $this->registrations()
            ->where('status', '!=', 'draft')
            ->count();

        return max(0, $this->quota - $submitted);
    }
}
