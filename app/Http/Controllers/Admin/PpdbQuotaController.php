<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PpdbQuota;
use App\Models\Tapel;
use App\Models\Jurusan;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PpdbQuotaController extends Controller
{
    // ... (method index() dan store() tidak berubah) ...
    public function index(Request $request)
    {
        $quotaToEdit = null;
        $tapelAktif = Tapel::where('status', 1)->first();
        $jurusans = Jurusan::orderBy('nama_jurusan', 'asc')->get();
        $quotas = PpdbQuota::with(['tapel', 'jurusan'])->latest('updated_at')->get();
        if ($request->has('action') && $request->input('action') == 'edit') {
            $quotaToEdit = PpdbQuota::with('tapel')->find($request->input('id'));
        }
        return view('admin.ppdb-quota.index', compact('quotas', 'quotaToEdit', 'tapelAktif', 'jurusans'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'tapel_id' => ['required', 'exists:tapel,id',
                Rule::unique('ppdb_quota')->where(fn ($query) => $query->where('keahlian_id', $request->keahlian_id))
            ],
            'keahlian_id' => 'required|exists:jurusans,id',
            'jumlah_kelas' => 'required|integer|min:1',
            'quota' => 'required|integer|min:1',
        ], ['tapel_id.unique' => 'Kuota untuk Tahun Pelajaran dan Jurusan ini sudah ada.']);
        PpdbQuota::create($validated);
        return redirect()->route('admin.ppdb-quota.index')->with('success', 'Kuota berhasil ditambahkan.');
    }


    // =============================================================
    // PERUBAHAN DIMULAI DARI SINI
    // =============================================================

    public function create()
    {
        return redirect()->route('admin.ppdb-quota.index');
    }
    
    // Ganti $ppdbQuota menjadi $ppdbQuotum
    public function edit(PpdbQuota $ppdbQuotum)
    {
         return redirect()->route('admin.ppdb-quota.index', ['action' => 'edit', 'id' => $ppdbQuotum->id]);
    }

    // Ganti $ppdbQuota menjadi $ppdbQuotum
    public function update(Request $request, PpdbQuota $ppdbQuotum)
    {
        // Validasi input dasar
        $validated = $request->validate([
            'tapel_id'      => 'required|exists:tapel,id',
            'keahlian_id'   => 'required|exists:jurusans,id',
            'jumlah_kelas'  => 'required|integer|min:1',
            'quota'         => 'required|integer|min:1',
        ]);

        // Pengecekan unique secara manual
        $existingQuota = PpdbQuota::where('tapel_id', $request->tapel_id)
                                ->where('keahlian_id', $request->keahlian_id)
                                ->where('id', '!=', $ppdbQuotum->id) // Gunakan $ppdbQuotum->id
                                ->first();

        // Jika ditemukan duplikat, kembalikan dengan pesan error
        if ($existingQuota) {
            return redirect()->back()
                ->withErrors(['keahlian_id' => 'Kombinasi Tahun Pelajaran dan Jurusan ini sudah memiliki kuota.'])
                ->withInput();
        }
        
        // Jika tidak ada duplikat, baru update data
        $ppdbQuotum->update($validated);

        return redirect()->route('admin.ppdb-quota.index')->with('success', 'Kuota berhasil diperbarui.');
    }

    // Ganti $ppdbQuota menjadi $ppdbQuotum
    public function destroy(PpdbQuota $ppdbQuotum)
    {
        $ppdbQuotum->delete();
        return redirect()->route('admin.ppdb-quota.index')->with('success', 'Kuota berhasil dihapus.');
    }
}