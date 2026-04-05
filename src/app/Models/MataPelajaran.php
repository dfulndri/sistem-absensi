<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class MataPelajaran extends Model
{
    protected $table = 'mata_pelajaran';

    protected $fillable = [
        'kode',
        'nama',
        'jam_per_minggu',
        'is_aktif'
    ];

    protected $casts = [
        'is_aktif' => 'boolean',
    ];

    public function kelasMataAjaran(): HasMany
    {
        return $this->hasMany(KelasMataAjaran::class);
    }
}
