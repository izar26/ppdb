<?php
// .../database/migrations/..._create_dokumens_table.php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('dokumens', function (Blueprint $table) {
            $table->id();
            // Menghubungkan dokumen ke pendaftar
            $table->foreignId('pendaftaran_id')->constrained('pendaftarans')->cascadeOnDelete();
            // Menghubungkan dokumen ke jenis syarat yang diunggah
            $table->foreignId('ppdb_syarat_id')->constrained('ppdb_syarat')->cascadeOnDelete();
            $table->string('keterangan')->nullable();
            // Informasi file
            $table->string('nama_file');
            $table->string('path_file');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('dokumens');
    }
};