<?php
// database/migrations/xxxx_xx_xx_xxxxxx_create_ppdb_quotas_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
{
    Schema::create('ppdb_quota', function (Blueprint $table) {
        $table->id();

        // Foreign key untuk tabel tapel (SUDAH DIPERBAIKI)
        $table->unsignedTinyInteger('tapel_id');
        $table->foreign('tapel_id')->references('id')->on('tapel')->cascadeOnDelete();

        // Foreign key untuk tabel jurusans (ini sudah benar karena jurusans.id adalah BIGINT)
        $table->foreignId('keahlian_id')->constrained('jurusans')->cascadeOnDelete();
        
        $table->integer('jumlah_kelas');
        $table->integer('quota');
        $table->timestamps();
    });
}

    public function down(): void
    {
        Schema::dropIfExists('ppdb_quota');
    }
};
