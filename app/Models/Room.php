<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Room extends Model
{
    use HasFactory;

    protected $fillable = [
        'kost_id',
        'user_id',
        'nomor_kamar',
        'harga_bulanan',
        'status',
        'deskripsi',
    ];

    protected function casts(): array
    {
        return [
            'harga_bulanan' => 'float',
        ];
    }

    public function kost(): BelongsTo
    {
        return $this->belongsTo(Kost::class);
    }

    public function tenant(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function billings(): HasMany
    {
        return $this->hasMany(Billing::class);
    }

    public function maintenanceTickets(): HasMany
    {
        return $this->hasMany(MaintenanceTicket::class);
    }

    public function roomApplications(): HasMany
    {
        return $this->hasMany(RoomApplication::class);
    }
}
