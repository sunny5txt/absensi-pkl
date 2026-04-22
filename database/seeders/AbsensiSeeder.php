<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Absensi;

class AbsensiSeeder extends Seeder
{
    public function run(): void
    {
        Absensi::create([
            'user_id' => 2,
            'hari' => 'Senin',
            'tanggal' => now(),
            'asal_sekolah' => 'SMK 1',
            'departemen' => 'IT',
            'lama_pkl' => '3 bulan',
            'lokasi' => 'PT ABC',
            'email' => 'user@gmail.com',
            'jam_datang' => '07:30',
            'status_datang' => 'hadir',
            'jam_pulang' => null,
            'status_pulang' => null
        ]);
    }
}