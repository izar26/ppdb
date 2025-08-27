<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Jadwal;
use Illuminate\Http\Request;

class JadwalController extends Controller
{
    /**
     * Display a listing of the resource.
     * Menampilkan halaman utama manajemen jadwal.
     */
    public function index()
    {
        // Ambil semua data jadwal, urutkan berdasarkan kolom 'urutan'
        $jadwals = Jadwal::orderBy('urutan', 'asc')->get();
        
        // Kirim data ke view
        return view('admin.jadwal.index', compact('jadwals'));
    }

    /**
     * Show the form for creating a new resource.
     * Menampilkan formulir untuk membuat jadwal baru.
     */
    public function create()
    {
        // Langsung tampilkan view create
        return view('admin.jadwal.create');
    }

    /**
     * Store a newly created resource in storage.
     * Menyimpan data dari formulir tambah jadwal baru.
     */
    public function store(Request $request)
    {
        // 1. Validasi input
        $request->validate([
            'urutan' => 'required|integer',
            'tanggal' => 'required|string|max:255',
            'judul' => 'required|string|max:255',
            'deskripsi' => 'required|string',
        ]);

        // 2. Simpan data ke database
        Jadwal::create($request->all());

        // 3. Redirect kembali ke halaman index dengan pesan sukses
        return redirect()->route('admin.jadwal.index')
                         ->with('success', 'Jadwal baru berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     * (Opsional) Menampilkan detail satu jadwal. Untuk kasus ini, kita tidak menggunakannya.
     */
    public function show(Jadwal $jadwal)
    {
        // Tidak digunakan, bisa langsung redirect ke edit atau index
        return redirect()->route('admin.jadwal.edit', $jadwal->id);
    }

    /**
     * Show the form for editing the specified resource.
     * Menampilkan formulir untuk mengedit jadwal.
     */
    public function edit(Jadwal $jadwal)
    {
        // Kirim data jadwal yang akan diedit ke view edit
        return view('admin.jadwal.edit', compact('jadwal'));
    }

    /**
     * Update the specified resource in storage.
     * Memperbarui data jadwal yang sudah ada di database.
     */
    public function update(Request $request, Jadwal $jadwal)
    {
        // 1. Validasi input
        $request->validate([
            'urutan' => 'required|integer',
            'tanggal' => 'required|string|max:255',
            'judul' => 'required|string|max:255',
            'deskripsi' => 'required|string',
        ]);

        // 2. Update data di database
        $jadwal->update($request->all());

        // 3. Redirect kembali ke halaman index dengan pesan sukses
        return redirect()->route('admin.jadwal.index')
                         ->with('success', 'Jadwal berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     * Menghapus data jadwal dari database.
     */
    public function destroy(Jadwal $jadwal)
    {
        // Hapus data
        $jadwal->delete();

        // Redirect kembali ke halaman index dengan pesan sukses
        return redirect()->route('admin.jadwal.index')
                         ->with('success', 'Jadwal berhasil dihapus.');
    }
}
