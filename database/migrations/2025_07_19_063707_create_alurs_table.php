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
    Schema::create('alurs', function (Blueprint $table) {
        $table->id();
        $table->string('title'); // Untuk judul, misal: "1. Buat Akun"
        $table->text('description'); // Untuk deskripsi singkat
        $table->text('icon'); // Untuk menyimpan kode SVG ikon
        $table->integer('order')->default(0); // Untuk urutan tampilan
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('alurs');
    }
};
