<?php
namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\Pendaftaran;
use App\Models\PpdbSyarat;
use App\Models\Dokumen;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class DokumenController extends Controller
{
    public function index()
    {
        $pendaftaran = Pendaftaran::where('user_id', Auth::id())->firstOrFail();
        $syaratWajib = PpdbSyarat::where('jalur_id', $pendaftaran->jalur_id)
                                ->where('tapel_id', $pendaftaran->tapel_id)
                                ->get();
        
        // Ambil semua dokumen, termasuk yang "Lainnya"
        $dokumenTerunggah = Dokumen::where('pendaftaran_id', $pendaftaran->id)->get();

        return view('siswa.dokumen.index', compact('pendaftaran', 'syaratWajib', 'dokumenTerunggah'));
    }

    public function store(Request $request)
    {
        // Validasi baru
        $request->validate([
            'dokumen_file' => 'required|file|mimes:pdf,jpg,jpeg,png|max:2048',
            'ppdb_syarat_id' => 'required', // Sekarang bisa berupa angka atau string 'lainnya'
            'keterangan' => 'required_if:ppdb_syarat_id,lainnya|nullable|string|max:255',
        ], [
            'keterangan.required_if' => 'Keterangan wajib diisi jika Anda memilih "Lainnya".'
        ]);

        $pendaftaran = Pendaftaran::where('user_id', Auth::id())->firstOrFail();
        $filePath = $request->file('dokumen_file')->store('dokumen_pendaftaran', 'public');

        // Jika siswa memilih syarat yang sudah ada
        if ($request->ppdb_syarat_id !== 'lainnya') {
            Dokumen::updateOrCreate(
                [
                    'pendaftaran_id' => $pendaftaran->id,
                    'ppdb_syarat_id' => $request->ppdb_syarat_id,
                ],
                [
                    'nama_file' => $request->file('dokumen_file')->getClientOriginalName(),
                    'path_file' => $filePath,
                    'keterangan' => null, // Pastikan keterangan kosong
                ]
            );
        } 
        // Jika siswa memilih "Lainnya"
        else {
            Dokumen::create([
                'pendaftaran_id' => $pendaftaran->id,
                'ppdb_syarat_id' => null, // Syarat ID dikosongkan
                'keterangan' => $request->keterangan, // Simpan keterangan dari input
                'nama_file' => $request->file('dokumen_file')->getClientOriginalName(),
                'path_file' => $filePath,
            ]);
        }

        return redirect()->back()->with('success', 'Dokumen berhasil diunggah!');
    }
 
    public function destroy(Dokumen $dokumen)
    {
        // 1. Keamanan: Pastikan user yang login adalah pemilik dokumen
        $pendaftaranId = Pendaftaran::where('user_id', Auth::id())->value('id');
        if ($dokumen->pendaftaran_id !== $pendaftaranId) {
            return redirect()->back()->with('error', 'Anda tidak memiliki akses untuk menghapus dokumen ini.');
        }

        // 2. Hapus file fisik dari storage
        Storage::disk('public')->delete($dokumen->path_file);

        // 3. Hapus record dari database
        $dokumen->delete();

        return redirect()->back()->with('success', 'Dokumen berhasil dihapus.');
    }
}