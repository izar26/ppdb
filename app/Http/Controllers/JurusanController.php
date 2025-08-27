<?php

namespace App\Http\Controllers;

use App\Models\Jurusan;
use Illuminate\Http\Request;

class JurusanController extends Controller
{
    // Menampilkan semua data jurusan (Read)
    public function index()
    {
        $jurusans = Jurusan::latest()->paginate(10);
        return view('admin.jurusan.index', compact('jurusans'));
    }

    // Menampilkan form untuk menambah data (Create)
    public function create()
    {
        return view('admin.jurusan.create');
    }

    // Menyimpan data baru (Create)
    public function store(Request $request)
    {
        $request->validate([
            'nama_jurusan' => 'required|string|max:255|unique:jurusans',
            'keterangan' => 'nullable|string',
        ]);

        Jurusan::create($request->all());

        return redirect()->route('admin.jurusan.index')
                         ->with('success', 'Jurusan berhasil ditambahkan.');
    }

    // Menampilkan form untuk mengubah data (Update)
    public function edit(Jurusan $jurusan)
    {
        return view('admin.jurusan.edit', compact('jurusan'));
    }

    // Memperbarui data yang ada (Update)
    public function update(Request $request, Jurusan $jurusan)
    {
        $request->validate([
            'nama_jurusan' => 'required|string|max:255|unique:jurusans,nama_jurusan,' . $jurusan->id,
            'keterangan' => 'nullable|string',
        ]);

        $jurusan->update($request->all());

        return redirect()->route('admin.jurusan.index')
                         ->with('success', 'Jurusan berhasil diperbarui.');
    }

    // Menghapus data (Delete)
    public function destroy(Jurusan $jurusan)
    {
        $jurusan->delete();

        return redirect()->route('admin.jurusan.index')
                         ->with('success', 'Jurusan berhasil dihapus.');
    }
}