<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Alur; // Import model Alur
use Illuminate\Http\Request;

class AlurController extends Controller
{
    public function index()
    {
        $alurs = Alur::orderBy('order', 'asc')->get(); // Ambil data, urutkan
        return view('admin.alur.index', compact('alurs'));
    }

    public function create()
    {
        return view('admin.alur.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'icon' => 'required|string',
            'order' => 'required|integer',
        ]);

        Alur::create($validated);

        return redirect()->route('admin.alur.index')->with('success', 'Langkah alur berhasil ditambahkan.');
    }

    public function edit(Alur $alur)
    {
        return view('admin.alur.edit', compact('alur'));
    }

    public function update(Request $request, Alur $alur)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'icon' => 'required|string',
            'order' => 'required|integer',
        ]);

        $alur->update($validated);

        return redirect()->route('admin.alur.index')->with('success', 'Langkah alur berhasil diperbarui.');
    }

    public function destroy(Alur $alur)
    {
        $alur->delete();
        return redirect()->route('admin.alur.index')->with('success', 'Langkah alur berhasil dihapus.');
    }
}