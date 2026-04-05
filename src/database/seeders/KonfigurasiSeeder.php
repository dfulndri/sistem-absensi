<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class KonfigurasiSeeder extends Seeder {
    public function run(): void {
        $configs = [
            ['key' => 'jam_masuk',          'value' => '07:00', 'keterangan' => 'Jam masuk sekolah'],
            ['key' => 'jam_pulang',         'value' => '15:00', 'keterangan' => 'Jam pulang sekolah'],
            ['key' => 'toleransi_terlambat','value' => '15',    'keterangan' => 'Toleransi terlambat (menit)'],
            ['key' => 'nama_sekolah',       'value' => 'SMK Negeri 1',  'keterangan' => 'Nama sekolah'],
            ['key' => 'alamat_sekolah',     'value' => '-',     'keterangan' => 'Alamat sekolah'],
            ['key' => 'threshold_alpa',     'value' => '3',     'keterangan' => 'Batas alpa berturut-turut untuk notifikasi BK'],
            ['key' => 'threshold_kehadiran','value' => '75',    'keterangan' => 'Minimal % kehadiran siswa'],
        ];

        foreach ($configs as $config) {
            DB::table('konfigurasi')->updateOrInsert(
                ['key' => $config['key']],
                $config
            );
        }
    }
}