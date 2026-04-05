<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AbsensiMapel extends Model
{
    protected $table = 'absensi_mapel';

    protected $fillable = [
        'siswa_id',
        'kelas_mata_pelajaran_id',
        'input_by',
        'tanggal',
        'status',
        'keterangan'
    ];

    protected $casts = [
        'tanggal' => 'date',
    ];

    public function siswa(): BelongsTo
    {
        return $this->belongsTo(Siswa::class);
    }

    public function kelasMataAjaran(): BelongsTo
    {
        return $this->belongsTo(KelasMataAjaran::class, 'kelas_mata_pelajaran_id');
    }

    public function inputBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'input_by');
    }
}
