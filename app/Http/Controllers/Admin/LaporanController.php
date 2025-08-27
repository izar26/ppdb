<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pendaftaran;
use App\Models\Tapel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LaporanController extends Controller
{
    public function index()
    {
        $tapelAktif = Tapel::where('status', 1)->first();
        $data = [];

        if ($tapelAktif) {
            $pendaftarans = Pendaftaran::where('tapel_id', $tapelAktif->id);

            // Statistik Total Pendaftar (Laki-laki & Perempuan)
            $data['totalPendaftar'] = $pendaftarans->count();
            $data['jumlahLaki'] = $pendaftarans->clone()->where('jenis_kelamin', 'Laki-laki')->count();
            $data['jumlahPerempuan'] = $pendaftarans->clone()->where('jenis_kelamin', 'Perempuan')->count();

            // Laporan Pendaftar per Jalur
            $data['laporanPerJalur'] = Pendaftaran::where('tapel_id', $tapelAktif->id)
                ->join('ppdb_jalur', 'pendaftarans.jalur_id', '=', 'ppdb_jalur.id')
                ->select('ppdb_jalur.nama as nama_jalur', DB::raw('count(pendaftarans.id) as jumlah'))
                ->groupBy('ppdb_jalur.nama')
                ->get();
            
            // Laporan Pendaftar per Jurusan
            $data['laporanPerJurusan'] = Pendaftaran::where('tapel_id', $tapelAktif->id)
                ->join('jurusans', 'pendaftarans.jurusan_id', '=', 'jurusans.id')
                ->select('jurusans.nama_jurusan', DB::raw('count(pendaftarans.id) as jumlah'))
                ->groupBy('jurusans.nama_jurusan')
                ->get();
            
            // --- PERUBAHAN DI SINI ---
            // Laporan Peserta Didik Baru (yang sudah punya NIS) per Jurusan
            $data['laporanPesertaDidik'] = Pendaftaran::where('tapel_id', $tapelAktif->id)
                ->whereNotNull('nis') // Filter berdasarkan siswa yang sudah punya NIS
                ->join('jurusans', 'pendaftarans.jurusan_id', '=', 'jurusans.id')
                ->select('jurusans.nama_jurusan', DB::raw('count(pendaftarans.id) as jumlah'))
                ->groupBy('jurusans.nama_jurusan')
                ->get();
        }

        return view('admin.laporan.index', compact('data', 'tapelAktif'));
    }
}