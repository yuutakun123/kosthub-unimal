<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Facility extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama',
        'icon',
    ];

    public function kosts(): BelongsToMany
    {
        return $this->belongsToMany(Kost::class, 'kost_facility');
    }
}
