<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Siswa extends Model
{
    use HasFactory;

    /**
     * Nama tabel yang terhubung dengan model ini.
     */
    protected $table = 'siswa';

    /**
     * Nonaktifkan timestamps (created_at, updated_at) karena tabel asli tidak memilikinya.
     */
    public $timestamps = false;

    /**
     * Izinkan semua kolom untuk diisi (mass assignable).
     * Gunakan ini jika Anda memiliki banyak kolom seperti di tabel siswa Anda.
     */
    protected $guarded = ['id'];

    /**
     * Relasi: Satu siswa berasal dari satu data pendaftaran.
     */
    public function pendaftaran()
    {
        // Asumsi ada kolom 'pendaftaran_id' di tabel siswa untuk melacak asalnya
        return $this->belongsTo(Pendaftaran::class);
    }
}