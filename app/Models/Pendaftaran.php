<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pendaftaran extends Model
{
    use HasFactory;

    /**
     * Nama tabel yang terhubung dengan model ini.
     */
    protected $table = 'pendaftarans';

    /**
     * Kolom yang dapat diisi secara massal.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'user_id',
        'nama_lengkap',
        'nisn',
        'tempat_lahir',
        'tanggal_lahir',
        'jenis_kelamin',
        'nama_ayah',
        'nama_ibu',
        'asal_sekolah',
        'jurusan_id',
        'alamat',
        'no_wa',
        'status',
        // --- Kolom Baru Ditambahkan Di Sini ---
        'npun',
        'nis',
        'nomor_urut',
        'nomor_resi',
        'tanggal_daftar',
        'tapel_id',
        'jalur_id',
        'sekolah_asal_id',
        'desa',
        'kecamatan',
        'kabupaten',
        'provinsi',
        'kode_pos',
        'ukuran_pakaian',
        'pembayaran',
        'daftar_ulang',
        'penempatan',
    ];

    /**
     * Relasi: Pendaftaran ini milik satu User.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Relasi: Pendaftaran ini memilih satu Jurusan.
     */
    public function jurusan()
    {
        return $this->belongsTo(Jurusan::class);
    }

    /**
     * Relasi: Pendaftaran ini milik satu Tahun Pelajaran (Tapel).
     */
    public function tapel()
    {
        return $this->belongsTo(Tapel::class);
    }

    /**
     * Relasi: Pendaftaran ini memilih satu Jalur Pendaftaran.
     */
    public function jalur()
    {
        // Parameter kedua ('jalur_id') diperlukan karena nama kolom tidak mengikuti standar Laravel
        return $this->belongsTo(JalurPendaftaran::class, 'jalur_id');
    }

    public function syaratTerkumpul()
{
    return $this->belongsToMany(PpdbSyarat::class, 'pendaftaran_syarat', 'pendaftaran_id', 'ppdb_syarat_id');
}

public function dokumens()
{
    return $this->hasMany(Dokumen::class);
}
}