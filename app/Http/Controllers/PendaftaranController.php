<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Pendaftaran;
use App\Models\Jurusan;
use App\Models\Tapel; // <-- TAMBAHKAN INI
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class PendaftaranController extends Controller
{
    /**
     * Menampilkan halaman formulir pendaftaran.
     */
    public function create()
    {
        $jurusans = Jurusan::orderBy('nama_jurusan', 'asc')->get();
        $jalurs = \App\Models\JalurPendaftaran::where('status', 1)->get(); 
        return view('daftar', compact('jurusans', 'jalurs'));
    }

    /**
     * Menyimpan data pendaftaran baru ke database.
     */
    public function store(Request $request)
{
    // 1. Validasi data (termasuk alamat terpisah dan jalur_id)
    $validatedData = $request->validate([
        // Validasi untuk tabel users
        'username' => 'required|string|max:255|unique:users,username|alpha_dash',
        'password' => 'required|min:8|confirmed',

        // Validasi untuk tabel pendaftarans
        'nama_lengkap' => 'required|string|max:255',
        'nisn' => 'required|string|size:10|unique:pendaftarans,nisn',
        'tempat_lahir' => 'required|string|max:100',
        'tanggal_lahir' => 'required|date',
        'jenis_kelamin' => 'required|in:Laki-laki,Perempuan',
        'no_wa' => 'required|string|max:15',
        'nama_ayah' => 'required|string|max:255',
        'nama_ibu' => 'required|string|max:255',
        'asal_sekolah' => 'required|string|max:255',
        'jurusan_id' => 'required|exists:jurusans,id',
        'jalur_id' => 'nullable|exists:ppdb_jalur,id', // <-- Validasi untuk jalur
        
        // Validasi Alamat Terpisah
        'alamat' => 'required|string',
        'desa' => 'nullable|string|max:255',
        'kecamatan' => 'nullable|string|max:255',
        'kabupaten' => 'nullable|string|max:255',
        'provinsi' => 'nullable|string|max:255',
        'kode_pos' => 'nullable|string|max:10',
    ], [
        'username.alpha_dash' => 'Username hanya boleh berisi huruf, angka, tanda hubung (-), dan garis bawah (_).',
    ]);

    try {
        DB::beginTransaction();

        // 2. Buat akun user baru
        $user = User::create([
            'name' => $validatedData['nama_lengkap'],
            'username' => $validatedData['username'],
            'password' => Hash::make($validatedData['password']),
            'role' => 'siswa', // Set role otomatis
        ]);
        
        // Siapkan data untuk tabel pendaftaran
        $pendaftaranData = $validatedData;
        $pendaftaranData['user_id'] = $user->id;
        $pendaftaranData['tanggal_daftar'] = now();

        // 3. Logika untuk generate nomor urut dan nomor resi
        $tapelAktif = Tapel::where('status', 1)->first();
        if ($tapelAktif) {
            $pendaftaranData['tapel_id'] = $tapelAktif->id;

            // Cari nomor urut terakhir di tahun pelajaran aktif, lalu tambah 1
            $lastUrut = Pendaftaran::where('tapel_id', $tapelAktif->id)->max('nomor_urut');
            $pendaftaranData['nomor_urut'] = $lastUrut ? $lastUrut + 1 : 1;

            // Buat nomor resi, contoh: PPDB-20242025-0001
            $nomorUrutPadded = str_pad($pendaftaranData['nomor_urut'], 4, '0', STR_PAD_LEFT);
            $pendaftaranData['nomor_resi'] = 'PPDB-' . str_replace('/', '', $tapelAktif->nama) . '-' . $nomorUrutPadded;
        } else {
            // Fallback jika tidak ada tapel aktif (opsional, tapi aman)
            $pendaftaranData['nomor_urut'] = Pendaftaran::max('nomor_urut') + 1;
            $pendaftaranData['nomor_resi'] = 'PPDB-REG-' . $pendaftaranData['nomor_urut'];
        }

        // 4. Simpan data pendaftaran dengan semua data yang sudah disiapkan
        Pendaftaran::create($pendaftaranData);

        DB::commit();

        // 5. Redirect ke halaman sukses atau login
        return redirect('/')->with('success', 'Pendaftaran berhasil! Silakan login dengan username dan password Anda.');

    } catch (\Exception $e) {
        DB::rollBack();
        // Tampilkan pesan error yang lebih detail saat development
        return back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage())->withInput();
    }
}
}