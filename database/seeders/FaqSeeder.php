<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class FaqSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Kosongkan tabel sebelum diisi ulang
        DB::table('faqs')->truncate();

        // Contoh data FAQ untuk PPDB
        DB::table('faqs')->insert([
            [
                'pertanyaan' => 'Kapan jadwal pendaftaran PPDB dibuka?',
                'jawaban' => 'Pendaftaran online akan dibuka mulai tanggal 1 hingga 15 Juli 2025. Pastikan untuk memantau halaman jadwal untuk informasi terbaru.',
                'urutan' => 1,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'pertanyaan' => 'Apa saja jalur pendaftaran yang tersedia?',
                'jawaban' => 'Kami membuka beberapa jalur pendaftaran, termasuk Jalur Umum, Jalur Prestasi, dan Jalur Afirmasi (KETM). Detail persyaratan untuk setiap jalur dapat dilihat di halaman utama.',
                'urutan' => 2,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'pertanyaan' => 'Dokumen apa saja yang perlu saya siapkan?',
                'jawaban' => 'Dokumen dasar yang diperlukan adalah Kartu Keluarga, Akta Kelahiran, dan Ijazah/SKL dari sekolah sebelumnya. Syarat tambahan mungkin berlaku tergantung pada jalur pendaftaran yang Anda pilih.',
                'urutan' => 3,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'pertanyaan' => 'Bagaimana cara saya mengetahui status pendaftaran saya?',
                'jawaban' => 'Setelah Anda menyelesaikan pendaftaran dan membuat akun, Anda dapat login ke dasbor siswa untuk memantau status pendaftaran Anda, mulai dari verifikasi berkas hingga pengumuman kelulusan.',
                'urutan' => 4,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
        ]);
    }
}