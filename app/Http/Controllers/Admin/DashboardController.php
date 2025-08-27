<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Jurusan;
use App\Models\Pendaftaran;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        // Hitung jumlah data dari masing-masing tabel
        $jumlahJurusan = Jurusan::count();
        $jumlahPendaftar = Pendaftaran::count();
        // Anda bisa tambahkan data lain di sini nanti, misalnya:
        // $pendaftarPending = Pendaftaran::where('status', 'pending')->count();
        // $pendaftarLulus = Pendaftaran::where('status', 'lulus')->count();

        // Kirim data ke view
        return view('admin.dashboard', [
            'jumlahJurusan' => $jumlahJurusan,
            'jumlahPendaftar' => $jumlahPendaftar,
        ]);
    }
}