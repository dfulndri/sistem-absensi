<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HariLibur extends Model
{
    protected $table = 'hari_libur';

    protected $fillable = [
        'nama',
        'tanggal',
        'tipe',
        'keterangan'
    ];

    protected $casts = [
        'tanggal' => 'date',
    ];

    public static function isLibur(\Carbon\Carbon $tanggal): bool
    {
        return static::whereDate('tanggal', $tanggal)->exists();
    }
}
