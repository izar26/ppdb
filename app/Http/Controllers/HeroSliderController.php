<?php

namespace App\Http\Controllers;

use App\Models\HeroSlider;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class HeroSliderController extends Controller
{
    public function index()
    {
        $sliders = HeroSlider::orderBy('order')->get();
        return view('admin.slider.index', compact('sliders'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'image' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'title' => 'nullable|string|max:255',
            'caption' => 'nullable|string',
        ]);

        $path = $request->file('image')->store('sliders', 'public');

        HeroSlider::create([
            'title' => $request->title,
            'caption' => $request->caption,
            'image_path' => $path,
        ]);

        return redirect()->route('admin.slider.index')->with('success', 'Gambar slider berhasil ditambahkan.');
    }

    /**
     * Mengambil data slider untuk ditampilkan di modal edit (via AJAX).
     */
    public function show(HeroSlider $slider)
    {
        return response()->json($slider);
    }

    /**
     * Memperbarui data slider.
     */
    public function update(Request $request, HeroSlider $slider)
    {
        $request->validate([
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048', // Gambar tidak wajib saat update
            'title' => 'nullable|string|max:255',
            'caption' => 'nullable|string',
        ]);

        $data = $request->only('title', 'caption');

        // Cek jika ada gambar baru yang di-upload
        if ($request->hasFile('image')) {
            // Hapus gambar lama
            Storage::delete($slider->image_path);
            // Upload gambar baru dan simpan path-nya
            $data['image_path'] = $request->file('image')->store('sliders', 'public');
        }

        $slider->update($data);

        return redirect()->route('admin.slider.index')->with('success', 'Gambar slider berhasil diperbarui.');
    }

    public function destroy(HeroSlider $slider)
    {
        Storage::delete($slider->image_path);
        $slider->delete();
        return redirect()->route('admin.slider.index')->with('success', 'Gambar slider berhasil dihapus.');
    }
}
