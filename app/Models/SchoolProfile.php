<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SchoolProfile extends Model
{
    protected $fillable = [
        'school_name',
        'npsn',
        'accreditation',
        'tagline',
        'academic_year',
        'principal_name',
        'principal_photo',
        'principal_greeting',
        'vision',
        'mission',
        'history',
        'facilities',
        'achievements',
        'logo',
        'banner_image',
        'latitude',
        'longitude',
        'max_zoning_distance_km',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'latitude' => 'float',
            'longitude' => 'float',
            'max_zoning_distance_km' => 'float',
            'is_active' => 'boolean',
        ];
    }

    public static function current(): ?self
    {
        return static::where('is_active', true)->latest('id')->first()
            ?? static::latest('id')->first();
    }

    /**
     * Calculate Haversine distance in kilometers from school coordinates to given coordinates.
     */
    public function distanceKmTo(?float $lat, ?float $lng): ?float
    {
        if ($lat === null || $lng === null || $this->latitude === null || $this->longitude === null) {
            return null;
        }

        $earthRadiusKm = 6371.0;
        $dLat = deg2rad($lat - $this->latitude);
        $dLon = deg2rad($lng - $this->longitude);

        $a = sin($dLat / 2) * sin($dLat / 2)
            + cos(deg2rad($this->latitude)) * cos(deg2rad($lat))
            * sin($dLon / 2) * sin($dLon / 2);

        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));

        return round($earthRadiusKm * $c, 2);
    }
}
