<?php

// app/Models/JalurPendaftaran.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JalurPendaftaran extends Model
{
    use HasFactory;

    /**
     * Nama tabel yang terhubung dengan model ini.
     */
    protected $table = 'ppdb_jalur';

    /**
     * Nonaktifkan timestamps karena tabel asli tidak memilikinya.
     * Jika Anda ingin menggunakannya, hapus baris ini dan tambahkan
     * $table->timestamps() di migration.
     */
    public $timestamps = false;

    /**
     * Kolom yang dapat diisi secara massal.
     */
    protected $fillable = [
        'kode',
        'nama',
        'keterangan',
        'status',
    ];

    /**
     * Casts untuk mengubah tipe data secara otomatis.
     */
    protected $casts = [
        'status' => 'boolean',
    ];

     public function syarats()
    {
        // Parameter kedua ('jalur_id') adalah nama foreign key di tabel 'ppdb_syarat'
        return $this->hasMany(PpdbSyarat::class, 'jalur_id');
    }
}
