<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PpdbQuota extends Model
{
    use HasFactory;

    protected $table = 'ppdb_quota';

    protected $fillable = [
        'tapel_id',
        'keahlian_id',
        'jumlah_kelas',
        'quota',
    ];

    // Relasi ke model Tapel
    public function tapel()
    {
        return $this->belongsTo(Tapel::class, 'tapel_id');
    }

    // Relasi ke model Jurusan
    public function jurusan()
    {
        // Kita beritahu Laravel bahwa foreign key-nya adalah 'keahlian_id'
        return $this->belongsTo(Jurusan::class, 'keahlian_id');
    }
}