<?php
// app/Http/Controllers/Admin/PesertaDidikController.php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pendaftaran;
use App\Models\Tapel;
use Illuminate\Http\Request;

class PesertaDidikController extends Controller
{
    public function index()
    {
        $tapelAktif = Tapel::where('status', 1)->first();

        // Ambil pendaftar yang SUDAH punya NIS, tapi BELUM ditempatkan
        $pesertaDidik = Pendaftaran::with(['jurusan', 'tapel'])
            ->whereNotNull('nis')
            // ->whereNull('penempatan') // Aktifkan baris ini nanti setelah fitur penempatan dibuat
            ->where('tapel_id', $tapelAktif->id ?? null)
            ->get();

        return view('admin.peserta-didik.index', compact('pesertaDidik', 'tapelAktif'));
    }
}