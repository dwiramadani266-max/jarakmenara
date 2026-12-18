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
        Schema::create('places', function (Blueprint $table) {
            $table->id();
            $table->string('provider')->default('-');
            $table->text('alamat')->nullable();
            $table->string('desa')->default('-');
            $table->string('kecamatan')->default('-');
            $table->decimal('tinggi', 5, 2)->default(0);
            $table->unsignedInteger('jumlah_penyewa')->default(0);
            $table->unsignedInteger('jumlah_kaki')->default(0);
            $table->year('tahun')->nullable();
            $table->string('pemilik_lahan')->default('-');
            $table->string('masa_sewa')->default('-');
            $table->date('tanggal_survei')->nullable();
            $table->integer('lama_sewa_lahan')->default(0);
            $table->string('penanggung_jawab')->default('-');
            $table->string('email')->default('-');
            $table->string('no_telepon')->default('-');
            $table->date('tgl_rekomendasi_surat')->nullable();
            $table->string('no_surat_pengantar')->default('-');
            $table->string('no_surat_rekomendasi')->default('-');
            $table->decimal('latitude', 10, 8)->nullable();
            $table->decimal('longitude', 11, 8)->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('places');
    }
};
