<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;

class Kost extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'user_id',
        'nama_kost',
        'foto',
        'tipe_kost',
        'alamat',
        'latitude',
        'longitude',
        'deskripsi',
        'no_hp',
        'foto_ktp',
        'foto_selfie_ktp',
        'bukti_kepemilikan',
        'catatan_verifikasi',
        'is_verified',
    ];

    /**
     * Get the full URL for the kost image with fallback placeholder.
     */
    public function getFotoUrlAttribute(): string
    {
        if ($this->foto && Storage::disk('public')->exists($this->foto)) {
            return asset('storage/'.$this->foto);
        }

        // Dummy/Unsplash aesthetic architecture photo fallback
        return $this->tipe_kost === 'putra'
            ? 'https://images.unsplash.com/photo-1555854877-bab0e564b8d5?auto=format&fit=crop&w=800&q=80'
            : 'https://images.unsplash.com/photo-1522708323590-d24dbb6b0267?auto=format&fit=crop&w=800&q=80';
    }

    /**
     * The attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'latitude' => 'float',
            'longitude' => 'float',
            'is_verified' => 'boolean',
        ];
    }

    /**
     * Get the user (pemilik) that owns the kost.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the rooms for this kost.
     */
    public function rooms(): HasMany
    {
        return $this->hasMany(Room::class);
    }

    /**
     * Get the facilities associated with this kost.
     */
    public function facilities(): BelongsToMany
    {
        return $this->belongsToMany(Facility::class, 'kost_facility');
    }

    /**
     * Get the reviews for this kost.
     */
    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }

    /**
     * Get the average rating for this kost (rounded to 1 decimal).
     */
    public function getAverageRatingAttribute(): float
    {
        $avg = $this->reviews()->avg('rating');

        return round((float) $avg, 1);
    }

    /**
     * Calculate straight-line Haversine distance in kilometers to Unimal Reuleut main campus.
     */
    public function getDistanceToUnimalKmAttribute(): ?float
    {
        if ($this->latitude === null || $this->longitude === null) {
            return null;
        }

        $earthRadiusKm = 6371.0;
        $campusLat = deg2rad(5.2312);
        $campusLng = deg2rad(97.0615);
        $kostLat = deg2rad((float) $this->latitude);
        $kostLng = deg2rad((float) $this->longitude);

        $deltaLat = $kostLat - $campusLat;
        $deltaLng = $kostLng - $campusLng;

        $a = sin($deltaLat / 2) ** 2
            + cos($campusLat) * cos($kostLat) * (sin($deltaLng / 2) ** 2);
        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));

        return round($earthRadiusKm * $c, 1);
    }
}
