<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class AlurSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Kosongkan tabel sebelum diisi ulang
        DB::table('alurs')->truncate();

        // Contoh data alur pendaftaran PPDB
        DB::table('alurs')->insert([
            [
                'title' => '1. Buat Akun',
                'description' => 'Daftarkan email dan password untuk memulai proses pendaftaran online.',
                'icon' => 'fas fa-user-plus', // Menggunakan kelas Font Awesome
                'order' => 1,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'title' => '2. Isi Formulir',
                'description' => 'Lengkapi data diri siswa, data orang tua, dan asal sekolah dengan benar dan valid.',
                'icon' => 'fas fa-file-signature',
                'order' => 2,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'title' => '3. Upload Berkas',
                'description' => 'Unggah dokumen yang diperlukan seperti Kartu Keluarga, Akta Lahir, dan dokumen pendukung lainnya.',
                'icon' => 'fas fa-cloud-upload-alt',
                'order' => 3,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'title' => '4. Pantau Hasil',
                'description' => 'Cek pengumuman kelulusan melalui dasbor siswa sesuai jadwal yang telah ditentukan oleh panitia.',
                'icon' => 'fas fa-clipboard-check',
                'order' => 4,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
        ]);
    }
}