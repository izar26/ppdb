<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\JalurPendaftaran;
use Illuminate\Http\Request;

class JalurPendaftaranController extends Controller
{
    /**
     * Menampilkan daftar jalur pendaftaran dan form untuk menambah/mengedit.
     */
    public function index(Request $request)
    {
        // Variabel untuk menampung data yang akan diedit
        $jalurToEdit = null;

        // Cek apakah ada request untuk mengedit data (berdasarkan parameter URL)
        if ($request->has('action') && $request->input('action') == 'edit') {
            $jalurToEdit = JalurPendaftaran::find($request->input('id'));
        }
        
        // Ambil semua data jalur untuk ditampilkan di tabel
        $jalurs = JalurPendaftaran::orderBy('id', 'asc')->get();

        // Kirim semua data (daftar dan yang akan diedit) ke satu view
        return view('admin.jalur-pendaftaran.index', compact('jalurs', 'jalurToEdit'));
    }

    /**
     * Method create() tidak lagi digunakan secara langsung,
     * karena form-nya sudah ada di halaman index.
     */
    public function create()
    {
        return redirect()->route('admin.jalur-pendaftaran.index');
    }

    /**
     * Menyimpan data baru.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'kode' => 'required|string|max:255|unique:ppdb_jalur,kode',
            'nama' => 'required|string|max:255',
            'keterangan' => 'nullable|string',
            'status' => 'required|boolean',
        ]);

        JalurPendaftaran::create($validated);
        return redirect()->route('admin.jalur-pendaftaran.index')->with('success', 'Jalur pendaftaran berhasil ditambahkan.');
    }

    /**
     * Method edit() tidak lagi digunakan secara langsung,
     * karena form-nya sudah ditangani oleh method index.
     */
    public function edit(JalurPendaftaran $jalurPendaftaran)
    {
         return redirect()->route('admin.jalur-pendaftaran.index', [
             'action' => 'edit', 
             'id' => $jalurPendaftaran->id
         ]);
    }

    /**
     * Memperbarui data yang ada.
     */
    public function update(Request $request, JalurPendaftaran $jalurPendaftaran)
    {
        $validated = $request->validate([
            'kode' => 'required|string|max:255|unique:ppdb_jalur,kode,' . $jalurPendaftaran->id,
            'nama' => 'required|string|max:255',
            'keterangan' => 'nullable|string',
            'status' => 'required|boolean',
        ]);

        $jalurPendaftaran->update($validated);
        return redirect()->route('admin.jalur-pendaftaran.index')->with('success', 'Jalur pendaftaran berhasil diperbarui.');
    }

    /**
     * Menghapus data.
     */
    public function destroy(JalurPendaftaran $jalurPendaftaran)
    {
        $jalurPendaftaran->delete();
        return redirect()->route('admin.jalur-pendaftaran.index')->with('success', 'Jalur pendaftaran berhasil dihapus.');
    }

    public function toggleStatus(JalurPendaftaran $jalurPendaftaran)
    {
        // Ubah statusnya (jika true jadi false, jika false jadi true)
        $jalurPendaftaran->status = !$jalurPendaftaran->status;
        $jalurPendaftaran->save();

        return redirect()->back()->with('success', 'Status berhasil diubah.');
    }
}