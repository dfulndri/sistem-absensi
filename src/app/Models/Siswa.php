<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Siswa extends Model
{
    protected $table = 'siswa';

    protected $fillable = [
        'user_id',
        'kelas_id',
        'nis',
        'nisn',
        'nama',
        'jenis_kelamin',
        'tanggal_lahir',
        'tempat_lahir',
        'alamat',
        'no_telp',
        'no_telp_ortu',
        'nama_ortu',
        'foto',
        'is_aktif'
    ];

    protected $casts = [
        'tanggal_lahir' => 'date',
        'is_aktif'      => 'boolean',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function kelas(): BelongsTo
    {
        return $this->belongsTo(Kelas::class);
    }

    public function absensiHarian(): HasMany
    {
        return $this->hasMany(AbsensiHarian::class);
    }

    public function absensiMapel(): HasMany
    {
        return $this->hasMany(AbsensiMapel::class);
    }

    // Hitung persentase kehadiran
    public function persentaseKehadiran(?int $tahunAjaranId = null): float
    {
        $query = $this->absensiHarian();
        if ($tahunAjaranId) {
            $query->where('tahun_ajaran_id', $tahunAjaranId);
        }
        $total = $query->count();
        if ($total === 0) return 0;
        $hadir = $query->whereIn('status', ['hadir', 'terlambat'])->count();
        return round(($hadir / $total) * 100, 2);
    }
}
