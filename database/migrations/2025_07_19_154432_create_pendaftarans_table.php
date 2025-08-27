<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    // database/migrations/..._create_pendaftarans_table.php
public function up(): void
{
    Schema::create('pendaftarans', function (Blueprint $table) {
        // ... kolom-kolom lain seperti id, user_id, nama_lengkap, dll ...
        $table->id();
        $table->foreignId('user_id')->constrained()->onDelete('cascade');
        $table->string('nama_lengkap');
        $table->string('nisn', 10)->unique();
        $table->string('tempat_lahir');
        $table->date('tanggal_lahir');
        $table->enum('jenis_kelamin', ['Laki-laki', 'Perempuan']);
        $table->string('npun')->nullable();
        $table->string('nis')->nullable();
        $table->string('nama_ayah');
        $table->string('nama_ibu');
        $table->string('asal_sekolah');
        $table->foreignId('jurusan_id')->constrained('jurusans');
        $table->string('no_wa');

        // --- INI BAGIAN PENTING UNTUK ALAMAT ---
        $table->text('alamat'); // Untuk nama jalan, kampung, RT/RW
        $table->string('desa')->nullable();
        $table->string('kecamatan')->nullable();
        $table->string('kabupaten')->nullable();
        $table->string('provinsi')->nullable();
        $table->string('kode_pos')->nullable();
        // --- BATAS BAGIAN ALAMAT ---

        $table->bigInteger('nomor_urut');
        $table->string('nomor_resi');
        $table->date('tanggal_daftar')->nullable();
        $table->unsignedTinyInteger('tapel_id')->nullable();
        $table->unsignedTinyInteger('jalur_id')->nullable();
        $table->string('ukuran_pakaian')->nullable();
        $table->bigInteger('pembayaran')->nullable();
        $table->integer('daftar_ulang')->nullable()->default(2)->comment('1=sudah, 2=belum');
        $table->boolean('penempatan')->nullable()->comment('1=sudah ditempatkan, null=belum');
        $table->enum('status', ['pending', 'diverifikasi', 'lulus', 'tidak_lulus'])->default('pending');
        $table->timestamps();

        $table->foreign('tapel_id')->references('id')->on('tapel')->onDelete('set null');
        $table->foreign('jalur_id')->references('id')->on('ppdb_jalur')->onDelete('set null');
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pendaftarans');
    }
};