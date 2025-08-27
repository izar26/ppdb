<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pendaftaran;
use App\Models\Siswa; // <-- Tambahkan model Siswa
use App\Models\Tapel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB; // <-- Tambahkan DB Facade

class NisController extends Controller
{
    /**
     * Menampilkan halaman untuk generate NIS.
     */
    public function index()
    {
        $tapelAktif = Tapel::where('status', 1)->first();
        $calonSiswa = Pendaftaran::with('jurusan')
            ->where('status', 'lulus')
            ->whereNull('nis')
            ->where('tapel_id', $tapelAktif->id ?? null)
            ->get();

        return view('admin.nis.index', compact('calonSiswa', 'tapelAktif'));
    }

    /**
     * Memproses, generate NIS, dan memindahkan data ke tabel siswa.
     */
    // app/Http/Controllers/Admin/NisController.php

public function store(Request $request)
{
    $request->validate(['pendaftar_ids' => 'required|array']);
    
    $tapelAktif = Tapel::where('status', 1)->firstOrFail();

    $tahunParts = explode('/', $tapelAktif->nama);
    $tahunKode = substr($tahunParts[0], -2) . substr($tahunParts[1], -2);
    
    foreach ($request->pendaftar_ids as $pendaftarId) {
        $pendaftaran = Pendaftaran::find($pendaftarId);

        if ($pendaftaran && is_null($pendaftaran->nis)) {
            // Logika generate NIS (sudah benar)
            $kodeStatis = '1';
            $nomorUrutTerakhir = Pendaftaran::where('tapel_id', $tapelAktif->id)->whereNotNull('nis')->count();
            $nomorUrutBaru = str_pad($nomorUrutTerakhir + 1, 4, '0', STR_PAD_LEFT);
            $nis = $tahunKode . $kodeStatis . $nomorUrutBaru;

            // AKSI SEKARANG HANYA UPDATE, TIDAK LAGI CREATE SISWA
            $pendaftaran->update(['nis' => $nis]);
        }
    }

    return redirect()->back()->with('success', 'NIS berhasil di-generate untuk siswa yang dipilih.');
}
}