<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon; // Gunakan Carbon untuk mengelola tanggal

class JadwalSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Kosongkan tabel sebelum diisi ulang untuk menghindari duplikasi
        DB::table('jadwals')->truncate();

        // Contoh data jadwal PPDB
        DB::table('jadwals')->insert([
            [
                'tanggal' => '01 - 15 Juli 2025',
                'judul' => 'Pendaftaran Online',
                'deskripsi' => 'Calon siswa melakukan pendaftaran secara online melalui website resmi sekolah.',
                'urutan' => 1,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'tanggal' => '16 - 18 Juli 2025',
                'judul' => 'Verifikasi Berkas',
                'deskripsi' => 'Panitia melakukan verifikasi kelengkapan dan keabsahan dokumen yang diunggah oleh calon siswa.',
                'urutan' => 2,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'tanggal' => '21 Juli 2025',
                'judul' => 'Pengumuman Hasil Seleksi',
                'deskripsi' => 'Hasil seleksi akan diumumkan di website dan dapat diakses melalui dasbor masing-masing siswa.',
                'urutan' => 3,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'tanggal' => '22 - 25 Juli 2025',
                'judul' => 'Daftar Ulang',
                'deskripsi' => 'Siswa yang dinyatakan lulus wajib melakukan daftar ulang dengan melunasi administrasi dan menyerahkan berkas fisik.',
                'urutan' => 4,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
        ]);
    }
}