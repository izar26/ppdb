<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\Pendaftaran;
use App\Models\Jurusan;
use App\Models\JalurPendaftaran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class PendaftaranController extends Controller
{
    /**
     * Menampilkan form untuk mengedit data pendaftaran.
     */
    public function edit()
    {
        // Ambil data pendaftaran milik user yang sedang login
        $pendaftaran = Pendaftaran::where('user_id', Auth::id())->firstOrFail();

        // Ambil data untuk dropdown
        $jurusans = Jurusan::all();
        $jalurs = JalurPendaftaran::where('status', 1)->get();

        return view('siswa.pendaftaran.edit', compact('pendaftaran', 'jurusans', 'jalurs'));
    }

    /**
     * Memperbarui data pendaftaran di database.
     */
    public function update(Request $request)
    {
        // Ambil data pendaftaran milik user yang sedang login
        $pendaftaran = Pendaftaran::where('user_id', Auth::id())->firstOrFail();

        // Validasi data yang boleh diubah oleh siswa
        $validated = $request->validate([
            'nama_lengkap' => 'required|string|max:255',
            'nisn' => ['required', 'string', 'size:10', Rule::unique('pendaftarans')->ignore($pendaftaran->id)],
            'tempat_lahir' => 'required|string',
            'tanggal_lahir' => 'required|date',
            'jenis_kelamin' => 'required|in:Laki-laki,Perempuan',
            'nama_ayah' => 'required|string|max:255',
            'nama_ibu' => 'required|string|max:255',
            'asal_sekolah' => 'required|string|max:255',
            'jurusan_id' => 'required|exists:jurusans,id',
            'jalur_id' => 'nullable|exists:ppdb_jalur,id',
            'no_wa' => 'required|string|max:255',
            'alamat' => 'required|string',
            'desa' => 'nullable|string|max:255',
            'kecamatan' => 'nullable|string|max:255',
            'kabupaten' => 'nullable|string|max:255',
            'provinsi' => 'nullable|string|max:255',
            'kode_pos' => 'nullable|string|max:255',
        ]);

        $pendaftaran->update($validated);

        return view('auth.login')->with('success', 'Data pendaftaran Anda berhasil diperbarui.');
    }

    public function cetakResi()
    {
        // Ambil data pendaftaran milik user yang sedang login
        $pendaftaran = Pendaftaran::with(['user', 'tapel', 'jalur.syarats', 'jurusan'])
            ->where('user_id', Auth::id())
            ->firstOrFail();

        // Ambil data pengaturan sekolah untuk ditampilkan di kop surat
        $settings = Setting::all()->pluck('value', 'key')->toArray();

        return view('siswa.pendaftaran.resi', compact('pendaftaran', 'settings'));
    }
}