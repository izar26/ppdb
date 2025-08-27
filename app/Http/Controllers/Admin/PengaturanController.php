<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use App\Models\Tapel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PengaturanController extends Controller
{
    /**
     * Menampilkan halaman pengaturan dengan data yang ada.
     */
    public function index()
    {
        // Mengambil semua settings dan mengubahnya menjadi array asosiatif (key => value)
        $settings = Setting::all()->pluck('value', 'key')->toArray();
        
        // Mengambil semua data tahun pelajaran untuk ditampilkan di form
        $tapels = Tapel::orderBy('nama', 'desc')->get(); 

        // Mengirim data settings dan tapels ke view
        return view('admin.pengaturan.index', compact('settings', 'tapels'));
    }

    /**
     * Memperbarui pengaturan berdasarkan input dari form.
     */
    public function update(Request $request)
    {
        // 1. Validasi semua input dari form, termasuk kolom baru
        $validatedData = $request->validate([
            // Tab Umum
            'nama_sekolah' => 'required|string|max:255',
            
            // Tab Tampilan Depan
            'hero_title' => 'required|string|max:255',
            'hero_subtitle' => 'nullable|string',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:1024', // Maks 1MB

            // Tab Kontak & Medsos (KOLOM-KOLOM BARU)
            'alamat_sekolah' => 'nullable|string',
            'email_sekolah' => 'nullable|email|max:255',
            'wa_sekolah' => 'nullable|string|max:20',
            'link_instagram' => 'nullable|url',
            'link_facebook' => 'nullable|url',
            'link_youtube' => 'nullable|url',
            'link_tiktok' => 'nullable|url', // Tambahan TikTok

            // Tab Hitung Mundur
            'countdown_date' => 'nullable|date',
        ]);

        // 2. Ambil semua data yang akan disimpan dari request
        $settingsToUpdate = $request->only([
            'nama_sekolah', 
            'hero_title', 
            'hero_subtitle', 
            'countdown_date',
            // Tambahkan semua key baru di sini
            'alamat_sekolah',
            'email_sekolah',
            'wa_sekolah',
            'link_instagram',
            'link_facebook',
            'link_youtube',
            'link_tiktok',
        ]);

        // 3. Proses Upload Logo Jika Ada file baru yang diunggah
        if ($request->hasFile('logo')) {
            // Dapatkan path logo lama dari database
            $oldLogoPath = Setting::where('key', 'logo')->value('value');

            // Hapus logo lama dari storage jika ada
            if ($oldLogoPath && Storage::disk('public')->exists($oldLogoPath)) {
                Storage::disk('public')->delete($oldLogoPath);
            }

            // Simpan logo baru dan dapatkan path-nya
            // File akan disimpan di storage/app/public/logos
            $logoPath = $request->file('logo')->store('logos', 'public');

            // Tambahkan path logo baru ke data yang akan disimpan
            $settingsToUpdate['logo'] = $logoPath;
        }

        // 4. Loop dan Simpan atau Perbarui Semua Pengaturan ke Database
        // Metode ini efisien karena akan membuat record baru jika belum ada,
        // atau memperbarui jika sudah ada.
        foreach ($settingsToUpdate as $key => $value) {
            Setting::updateOrCreate(
                ['key' => $key],
                ['value' => $value ?? ''] // Pastikan value tidak null untuk menghindari error
            );
        }

        // 5. Redirect Kembali ke halaman pengaturan dengan pesan sukses
        return redirect()->back()->with('success', 'Pengaturan berhasil diperbarui!');
    }
}