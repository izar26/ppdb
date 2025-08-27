<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TapelSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Kosongkan tabel sebelum diisi
        DB::table('tapel')->truncate();

        DB::table('tapel')->insert([
            [
                'id' => 1,
                'nama' => '2022/2023',
                'keterangan' => 'Tahun Pelajaran 2022/2023',
                'status' => 0,
                'keterangan_ppdb' => '',
                'status_ppdb' => 0,
            ],
            [
                'id' => 2,
                'nama' => '2023/2024',
                'keterangan' => 'Tahun Pelajaran 2023/2024',
                'status' => 0,
                'keterangan_ppdb' => '',
                'status_ppdb' => 0,
            ],
            [
                'id' => 3,
                'nama' => '2024/2025',
                'keterangan' => 'Tahun Pelajaran 2024/2025',
                'status' => 1,
                'keterangan_ppdb' => '',
                'status_ppdb' => 1,
            ],
        ]);
    }
}