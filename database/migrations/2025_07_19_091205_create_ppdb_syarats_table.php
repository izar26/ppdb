<?php
// database/migrations/xxxx_xx_xx_xxxxxx_create_ppdb_syarats_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // database/migrations/xxxx_xx_xx_xxxxxx_create_ppdb_syarats_table.php

public function up(): void
{
    Schema::create('ppdb_syarat', function (Blueprint $table) {
        $table->id();

        // Foreign key untuk tabel tapel (TIPE DATA DIPERBAIKI)
        $table->unsignedTinyInteger('tapel_id'); 
        $table->foreign('tapel_id')->references('id')->on('tapel')->cascadeOnDelete();

        // Foreign key untuk tabel ppdb_jalur (TIPE DATA DIPERBAIKI)
        $table->unsignedTinyInteger('jalur_id');
        $table->foreign('jalur_id')->references('id')->on('ppdb_jalur')->cascadeOnDelete();
        
        $table->string('syarat');
        $table->timestamps();
    });
}

    public function down(): void
    {
        Schema::dropIfExists('ppdb_syarat');
    }
};