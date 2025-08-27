<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PpdbSyarat;
use App\Models\Tapel;
use App\Models\JalurPendaftaran;
use Illuminate\Http\Request;

class PpdbSyaratController extends Controller
{
    /**
     * Menampilkan halaman utama (form dan tabel).
     */
    public function index(Request $request)
    {
        $syaratToEdit = null;
        if ($request->has('action') && $request->input('action') == 'edit') {
            $syaratToEdit = PpdbSyarat::find($request->input('id'));
        }

        $tapelAktif = Tapel::where('status', 1)->first();
        $jalurs = JalurPendaftaran::where('status', 1)->orderBy('nama', 'asc')->get();
        $syarats = PpdbSyarat::with(['tapel', 'jalur'])->latest()->get();

        return view('admin.syarat-pendaftaran.index', compact('syarats', 'syaratToEdit', 'tapelAktif', 'jalurs'));
    }

    /**
     * Menyimpan data baru.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'tapel_id' => 'required|exists:tapel,id',
            'jalur_id' => 'required|exists:ppdb_jalur,id',
            'syarat' => 'required|string|max:255',
        ]);

        PpdbSyarat::create($validated);
        return redirect()->route('admin.syarat-pendaftaran.index')->with('success', 'Syarat pendaftaran berhasil ditambahkan.');
    }

    /**
     * Memperbarui data yang ada.
     */
    public function update(Request $request, PpdbSyarat $syaratPendaftaran)
    {
        $validated = $request->validate([
            'tapel_id' => 'required|exists:tapel,id',
            'jalur_id' => 'required|exists:ppdb_jalur,id',
            'syarat' => 'required|string|max:255',
        ]);

        $syaratPendaftaran->update($validated);
        return redirect()->route('admin.syarat-pendaftaran.index')->with('success', 'Syarat pendaftaran berhasil diperbarui.');
    }

    /**
     * Menghapus data.
     */
    public function destroy(PpdbSyarat $syaratPendaftaran)
    {
        $syaratPendaftaran->delete();
        return redirect()->route('admin.syarat-pendaftaran.index')->with('success', 'Syarat pendaftaran berhasil dihapus.');
    }

    /**
     * Method untuk AJAX: Mengambil syarat berdasarkan jalur.
     */
    public function getSyaratByJalur($jalur_id)
    {
        $tapelAktif = Tapel::where('status', 1)->first();
        if (!$tapelAktif) {
            return response()->json([]);
        }

        $syarats = PpdbSyarat::where('jalur_id', $jalur_id)
            ->where('tapel_id', $tapelAktif->id)
            ->get();
        
        return response()->json($syarats);
    }

    // Redirect method yang tidak lagi dipakai
    public function create()
    {
        return redirect()->route('admin.syarat-pendaftaran.index');
    }

    public function edit(PpdbSyarat $syaratPendaftaran)
    {
         return redirect()->route('admin.syarat-pendaftaran.index', ['action' => 'edit', 'id' => $syaratPendaftaran->id]);
    }
}