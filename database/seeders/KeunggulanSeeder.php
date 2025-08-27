<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class KeunggulanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Kosongkan tabel sebelum diisi ulang
        DB::table('keunggulans')->truncate();

        // Contoh data keunggulan sekolah
        DB::table('keunggulans')->insert([
            [
                'icon' => 'fas fa-chalkboard-teacher',
                'judul' => 'Tenaga Pendidik Profesional',
                'deskripsi' => 'Didukung oleh guru-guru berpengalaman dan bersertifikasi di bidangnya masing-masing.',
                'urutan' => 1,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'icon' => 'fas fa-flask',
                'judul' => 'Fasilitas Laboratorium Modern',
                'deskripsi' => 'Laboratorium komputer dan bahasa yang dilengkapi dengan perangkat terkini untuk menunjang praktik siswa.',
                'urutan' => 2,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'icon' => 'fas fa-briefcase',
                'judul' => 'Kerjasama Industri',
                'deskripsi' => 'Memiliki jaringan kerjasama yang luas dengan perusahaan terkemuka untuk program magang dan penyerapan lulusan.',
                'urutan' => 3,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'icon' => 'fas fa-award',
                'judul' => 'Ekstrakurikuler Berprestasi',
                'deskripsi' => 'Berbagai pilihan ekstrakurikuler untuk mengembangkan bakat dan minat siswa di bidang akademik maupun non-akademik.',
                'urutan' => 4,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
        ]);
    }
}