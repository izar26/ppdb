<?php
// app/Models/PpdbSyarat.php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PpdbSyarat extends Model
{
    use HasFactory;

    protected $table = 'ppdb_syarat';

    protected $fillable = [
        'tapel_id',
        'jalur_id',
        'syarat',
    ];

    // Relasi ke model Tapel
    public function tapel()
    {
        return $this->belongsTo(Tapel::class, 'tapel_id');
    }

    // Relasi ke model JalurPendaftaran
    public function jalur()
    {
        return $this->belongsTo(JalurPendaftaran::class, 'jalur_id');
    }
}