<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pendaftaran;
use App\Models\Jurusan;
use App\Models\Tapel;
use App\Models\JalurPendaftaran;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PendaftaranController extends Controller
{
    public function index()
    {
        $pendaftarans = Pendaftaran::with([
            'jurusan', 
            'tapel', 
            'jalur.syarats',
            'dokumens'
        ])->latest()->get();
        
        return view('admin.pendaftaran.index', compact('pendaftarans'));
    }

    public function create()
    {
        $jurusans = Jurusan::all();
        $tapels = Tapel::orderBy('nama', 'desc')->get();
        $jalurs = JalurPendaftaran::where('status', 1)->get();
        $users = User::where('role', 'siswa')->get();
        $tapelAktif = Tapel::where('status', 1)->first(); 

        return view('admin.pendaftaran.create', compact('jurusans', 'tapels', 'jalurs', 'users', 'tapelAktif'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate($this->validationRules());
        Pendaftaran::create($validated);
        return redirect()->route('admin.pendaftaran.index')->with('success', 'Data pendaftar baru berhasil disimpan.');
    }

    public function edit(Pendaftaran $pendaftaran)
    {
        $jurusans = Jurusan::all();
        $tapels = Tapel::orderBy('nama', 'desc')->get();
        $jalurs = JalurPendaftaran::get();
        $users = User::where('role', 'siswa')->get();
        $tapelAktif = Tapel::where('status', 1)->first();

        return view('admin.pendaftaran.edit', compact('pendaftaran', 'jurusans', 'tapels', 'jalurs', 'users', 'tapelAktif'));
    }

    public function update(Request $request, Pendaftaran $pendaftaran)
    {
        $validated = $request->validate($this->validationRules($pendaftaran->id));
        $pendaftaran->update($validated);
        return redirect()->route('admin.pendaftaran.index')->with('success', 'Data pendaftar berhasil diperbarui.');
    }

    public function destroy(Pendaftaran $pendaftaran)
    {
        $pendaftaran->delete();
        return redirect()->route('admin.pendaftaran.index')->with('success', 'Data pendaftar berhasil dihapus.');
    }

    private function validationRules($id = null)
    {
        return [
            'user_id' => 'required|exists:users,id',
            'nama_lengkap' => 'required|string|max:255',
            'nisn' => ['required', 'string', 'size:10', Rule::unique('pendaftarans')->ignore($id)],
            'tempat_lahir' => 'required|string',
            'tanggal_lahir' => 'required|date',
            'jenis_kelamin' => 'required|in:Laki-laki,Perempuan',
            'nama_ayah' => 'required|string|max:255',
            'nama_ibu' => 'required|string|max:255',
            'asal_sekolah' => 'required|string|max:255',
            'jurusan_id' => 'required|exists:jurusans,id',
            'no_wa' => 'required|string|max:255',
            'alamat' => 'required|string',
            'desa' => 'nullable|string|max:255',
            'kecamatan' => 'nullable|string|max:255',
            'kabupaten' => 'nullable|string|max:255',
            'provinsi' => 'nullable|string|max:255',
            'kode_pos' => 'nullable|string|max:255',
            'nomor_urut' => 'required|integer',
            'nomor_resi' => 'required|string|max:255',
            'tanggal_daftar' => 'nullable|date',
            'npun' => 'nullable|string|max:255',
            'nis' => 'nullable|string|max:255',
            'tapel_id' => 'nullable|exists:tapel,id',
            'jalur_id' => 'nullable|exists:ppdb_jalur,id',
            'ukuran_pakaian' => 'nullable|string|max:255',
            'pembayaran' => 'nullable|integer',
            'daftar_ulang' => 'nullable|integer',
            'penempatan' => 'nullable|boolean',
            'status' => 'required|in:pending,diverifikasi,lulus,tidak_lulus',
        ];
    }

    public function updateStatus(Request $request, Pendaftaran $pendaftaran)
    {
        $request->validate([
            'status' => 'required|in:pending,diverifikasi,lulus,tidak_lulus',
        ]);

        $pendaftaran->update(['status' => $request->status]);

        return redirect()->back()->with('success', "Status untuk {$pendaftaran->nama_lengkap} berhasil diubah menjadi '{$request->status}'.");
    }
}