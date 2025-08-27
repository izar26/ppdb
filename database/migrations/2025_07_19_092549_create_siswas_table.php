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
        Schema::create('siswa', function (Blueprint $table) {
            $table->id(); // bigint(20) NOT NULL AUTO_INCREMENT PRIMARY KEY
            $table->string('NIS', 9)->unique();
            $table->string('nama', 100);
            $table->string('nisn', 10);
            $table->string('npun')->nullable();
            $table->string('nik')->nullable();
            $table->string('nomor_akte')->nullable();
            $table->string('pip')->nullable();
            $table->string('pkh')->nullable();
            $table->string('kps')->nullable();
            $table->string('panggilan', 30)->nullable();
            $table->string('tempat_lahir', 100)->nullable();
            $table->date('tanggal_lahir')->nullable();
            $table->enum('jenis_kelamin', ['L', 'P'])->nullable();
            $table->tinyInteger('agama_id')->nullable();
            $table->string('kewarganegaraan', 30)->nullable();
            $table->string('kategori_anak')->nullable();
            $table->string('status_anak')->nullable();
            $table->integer('anak_ke')->nullable();
            $table->integer('saudara_kandung')->nullable();
            $table->integer('saudara_tiri')->nullable();
            $table->integer('saudara_angkat')->nullable();
            $table->string('alamat')->nullable();
            $table->string('rt', 5)->nullable();
            $table->string('rw', 5)->nullable();
            $table->smallInteger('desa_id')->nullable();
            $table->tinyInteger('kecamatan_id')->nullable();
            $table->bigInteger('kabupaten_id')->nullable();
            $table->bigInteger('provinsi_id')->nullable();
            $table->mediumInteger('negara_id')->nullable();
            $table->string('kode_pos')->nullable();
            $table->string('telepon', 12)->nullable();
            $table->string('foto')->nullable();
            $table->string('bahasa', 30)->nullable();
            $table->string('tinggal_dengan', 30)->nullable();
            $table->string('jarak_ke_sekolah', 30)->nullable();
            $table->string('kendaraan_ke_sekolah', 30)->nullable();
            $table->string('tipe_penerimaan', 30)->nullable();
            $table->string('alasan_penerimaan', 100)->nullable();
            $table->bigInteger('kelas_atur_id_diterima')->nullable();
            $table->date('tanggal_diterima')->nullable();
            $table->integer('sekolah_asal_id')->nullable();
            $table->string('sekolah_asal_pindahan')->nullable();
            $table->string('tahun_ijazah_sekolah_asal', 4)->nullable();
            $table->string('nama_ijazah_sekolah_asal', 50)->nullable();
            $table->string('tahun_skhun_sekolah_asal', 4)->nullable();
            $table->string('nama_skhun_sekolah_asal', 50)->nullable();
            $table->text('catatan')->nullable();
            $table->string('import', 1);
            $table->integer('status_terakhir')->nullable()->comment('1=siswa, 2=alumni, 3=mutasi');
            $table->string('wa')->nullable();
            $table->string('email')->nullable();
            $table->string('token_sem1', 5)->nullable();
            $table->string('token_sem2', 5)->nullable();
            // Kolom created_at dan updated_at akan ditambahkan secara otomatis oleh Laravel
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('siswa');
    }
};