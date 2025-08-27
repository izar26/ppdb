<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
{
    Schema::create('tapel', function (Blueprint $table) {
        // Tipe data di sini adalah TINYINT
        $table->tinyIncrements('id'); 
        $table->string('nama', 9);
        $table->text('keterangan')->nullable();
        $table->tinyInteger('status');
        $table->text('keterangan_ppdb');
        $table->tinyInteger('status_ppdb');
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tapel');
    }
};
