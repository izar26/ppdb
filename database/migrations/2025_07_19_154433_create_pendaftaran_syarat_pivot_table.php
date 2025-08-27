<?php
// database/migrations/xxxx..._create_pendaftaran_syarat_pivot_table.php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
// database/migrations/xxxx_xx_xx_xxxxxx_create_pendaftaran_syarat_pivot_table.php

// database/migrations/xxxx_xx_xx_xxxxxx_create_pendaftaran_syarat_pivot_table.php

public function up(): void
{
    Schema::create('pendaftaran_syarat', function (Blueprint $table) {
        // Mendefinisikan kolom secara manual dengan tipe data yang benar (UNSIGNED BIGINT)
        $table->unsignedBigInteger('pendaftaran_id');
        $table->unsignedBigInteger('ppdb_syarat_id');

        // Mendefinisikan relasi (foreign key) secara manual
        $table->foreign('pendaftaran_id')->references('id')->on('pendaftarans')->onDelete('cascade');
        $table->foreign('ppdb_syarat_id')->references('id')->on('ppdb_syarat')->onDelete('cascade');

        // Menetapkan primary key gabungan
        $table->primary(['pendaftaran_id', 'ppdb_syarat_id']);
    });
}

    public function down(): void
    {
        Schema::dropIfExists('pendaftaran_syarat');
    }
};