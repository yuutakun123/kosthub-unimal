<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RoommatePost extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'tipe_gender',
        'judul',
        'kampus_jurusan',
        'budget_patungan',
        'lokasi_diinginkan',
        'kriteria',
        'no_wa',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'budget_patungan' => 'float',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
