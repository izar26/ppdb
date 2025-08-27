<?php
// .../database/migrations/..._make_ppdb_syarat_id_nullable_in_dokumens_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('dokumens', function (Blueprint $table) {
            // Mengubah kolom ppdb_syarat_id agar boleh kosong (nullable)
            $table->unsignedBigInteger('ppdb_syarat_id')->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('dokumens', function (Blueprint $table) {
            // Kode untuk mengembalikan jika diperlukan (opsional)
            $table->unsignedBigInteger('ppdb_syarat_id')->nullable(false)->change();
        });
    }
};