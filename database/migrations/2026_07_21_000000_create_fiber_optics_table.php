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
        Schema::create('fiber_optics', function (Blueprint $table) {
            $table->id();
            // Data Perusahaan / Provider
            $table->string('badan_usaha')->nullable()->default('-');
            $table->text('alamat_perusahaan')->nullable();
            $table->string('penanggung_jawab')->nullable()->default('-');
            $table->string('no_telepon')->nullable()->default('-');
            $table->string('email')->nullable()->default('-');

            // Data Jaringan & Koordinat
            $table->string('site_id'); // Site / Jaringan ID
            $table->double('latitude_awal')->default(0);
            $table->double('longitude_awal')->default(0);
            $table->double('latitude_akhir')->nullable()->default(0);
            $table->double('longitude_akhir')->nullable()->default(0);
            $table->text('alamat_jalur')->nullable();

            // Spesifikasi Fisik
            $table->double('panjang_bentang')->default(0); // (m)
            $table->integer('jumlah_tiang')->default(0);
            $table->string('tipe_jaringan')->default('Udara'); // Udara / Ducting
            $table->integer('jumlah_core')->default(0);
            $table->double('diameter_kabel')->default(0); // (mm)
            $table->string('warna_pengenal_tiang')->nullable()->default('-');
            $table->text('keterangan')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('fiber_optics');
    }
};
