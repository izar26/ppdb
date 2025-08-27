<?php

// database/seeders/JalurPendaftaranSeeder.php

namespace Database\Seeders; // <-- TAMBAHKAN BARIS INI

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class JalurPendaftaranSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('ppdb_jalur')->insert([
            [
                'id' => 1,
                'kode' => 'UMUM',
                'nama' => 'Jalur Umum',
                'keterangan' => 'Sertifikat Hasil Ujian Nasional (SHUN) dari satuan pendidikan asal sekolah',
                'status' => 1,
            ],
            [
                'id' => 2,
                'kode' => 'KETM',
                'nama' => 'Jalur Keluarga Ekonomi Tidak Mampu',
                'keterangan' => 'Calon peserta didik melampirkan dokumen yang mendukung bukti ketidakmampuan secara ekonomi, seperti Surat Keterangan Tidak Mampu (SKTM), Kartu Keluarga Sejahtera (KKS), Kartu Indonesia Pintar (KIP) serta Kartu Indonesia Sehat (KIS)',
                'status' => 1,
            ],
            [
                'id' => 3,
                'kode' => 'PRESTASI',
                'nama' => 'Jalur Prestasi',
                'keterangan' => 'Calon peserta didik dapat melampirkan bukti kepemilikan piala, medali, sertifikat/piagam yang dilegalisasi oleh panitia penyelenggara atau pihak berwenang',
                'status' => 1,
            ],
            [
                'id' => 4,
                'kode' => 'PMG',
                'nama' => 'Jalur Penghargaan Maslahat Guru',
                'keterangan' => 'Pada Jalur PMG, orang tua calon peserta didik yang berprofesi sebagai guru dapat melampirkan surat keterangan dari pimpinan tempat bertugas, sertifikat pendidik, surat keputusan pengangkatan pertama dan surat tugas mengajar/membimbing/membina',
                'status' => 1,
            ],
            [
                'id' => 5,
                'kode' => 'WPS',
                'nama' => 'Jalur Warga Penduduk Setempat',
                'keterangan' => 'Calon peserta didik akan diminta melampirkan Kartu Keluarga (KK) yang menunjukkan calon peserta didik telah menetap pada tempat domisili sekurang-kurangnya selama enam bulan di sekitar satuan pendidikan yang dituju',
                'status' => 1,
            ],
        ]);
    }
}