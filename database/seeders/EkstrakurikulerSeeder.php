<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class EkstrakurikulerSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    
        public function run(): void {
    \App\Models\Ekstrakurikuler::create([
        'nama_siswa' => 'Luluk Cantik',
        'kelas' => '4A',
        'pilihan_ekskul' => 'Programmer 🕵️‍♀️',
        'hari_latihan' => 'Senin',
        'status_keaktifan' => 'Sangat Aktif 🔥'
    ]);
    // Tambahkan data lucu lainnya sesuai permintaan Anda
}
    }

