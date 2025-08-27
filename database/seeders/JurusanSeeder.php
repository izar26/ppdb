<?php

namespace Database\Seeders;

use App\Models\Jurusan;
use Illuminate\Database\Seeder;

class JurusanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Kosongkan tabel sebelum diisi
        Jurusan::truncate();

        // CONTOH DATA - SILAKAN UBAH SESUAI KEBUTUHAN ANDA
        Jurusan::create([
            'nama_jurusan' => 'PPLG',
            'keterangan' => 'Pengembangan Perangkat Lunak dan Gim',
        ]);
        
        Jurusan::create([
            'nama_jurusan' => 'TJKT',
            'keterangan' => 'Teknik Jaringan Komputer dan Telekomunikasi',
        ]);
    }
}