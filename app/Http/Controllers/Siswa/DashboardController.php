<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\Pendaftaran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        // Ambil data pendaftaran milik user yang sedang login
        $pendaftaran = Pendaftaran::with(['jurusan', 'tapel', 'dokumens'])
            ->where('user_id', Auth::id())
            ->firstOrFail();

        return view('siswa.dashboard', compact('pendaftaran'));
    }
}