<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Keunggulan;
use Illuminate\Http\Request;

class KeunggulanController extends Controller
{
    public function index()
    {
        $keunggulans = Keunggulan::orderBy('urutan', 'asc')->get();
        return view('admin.keunggulan.index', compact('keunggulans'));
    }

    public function create()
    {
        return view('admin.keunggulan.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'urutan' => 'required|integer',
            'icon' => 'required|string|max:255',
            'judul' => 'required|string|max:255',
            'deskripsi' => 'required|string',
        ]);

        Keunggulan::create($request->all());

        return redirect()->route('admin.keunggulan.index')
                         ->with('success', 'Keunggulan baru berhasil ditambahkan.');
    }

    public function edit(Keunggulan $keunggulan)
    {
        return view('admin.keunggulan.edit', compact('keunggulan'));
    }

    public function update(Request $request, Keunggulan $keunggulan)
    {
        $request->validate([
            'urutan' => 'required|integer',
            'icon' => 'required|string|max:255',
            'judul' => 'required|string|max:255',
            'deskripsi' => 'required|string',
        ]);

        $keunggulan->update($request->all());

        return redirect()->route('admin.keunggulan.index')
                         ->with('success', 'Keunggulan berhasil diperbarui.');
    }

    public function destroy(Keunggulan $keunggulan)
    {
        $keunggulan->delete();

        return redirect()->route('admin.keunggulan.index')
                         ->with('success', 'Keunggulan berhasil dihapus.');
    }
}
