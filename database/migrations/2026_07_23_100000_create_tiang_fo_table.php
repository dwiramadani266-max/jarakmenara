<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tiang_fo', function (Blueprint $table) {
            $table->id();
            $table->string('jaringan_id')->nullable()->default('-');
            $table->double('latitude')->nullable()->default(0);
            $table->double('longitude')->nullable()->default(0);
            $table->double('panjang_bentang')->nullable()->default(0);   // meter
            $table->integer('jumlah_tiang')->nullable()->default(0);
            $table->string('tipe_jaringan')->default('Udara');           // Udara / Ducting
            $table->integer('jumlah_core')->nullable()->default(0);
            $table->double('diameter_kabel')->nullable()->default(0);    // mm
            $table->string('warna_pengenal_tiang')->nullable()->default('-');
            $table->text('deskripsi')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tiang_fo');
    }
};
