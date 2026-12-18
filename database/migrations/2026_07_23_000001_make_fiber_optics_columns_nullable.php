<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Make all non-nullable columns in fiber_optics nullable with sensible defaults.
     */
    public function up(): void
    {
        Schema::table('fiber_optics', function (Blueprint $table) {
            $table->string('site_id')->nullable()->default(null)->change();
            $table->double('latitude_awal')->nullable()->default(null)->change();
            $table->double('longitude_awal')->nullable()->default(null)->change();
            $table->double('panjang_bentang')->nullable()->default(null)->change();
            $table->integer('jumlah_tiang')->nullable()->default(null)->change();
            $table->integer('jumlah_core')->nullable()->default(null)->change();
            $table->double('diameter_kabel')->nullable()->default(null)->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('fiber_optics', function (Blueprint $table) {
            $table->string('site_id')->nullable(false)->default('')->change();
            $table->double('latitude_awal')->nullable(false)->default(0)->change();
            $table->double('longitude_awal')->nullable(false)->default(0)->change();
            $table->double('panjang_bentang')->nullable(false)->default(0)->change();
            $table->integer('jumlah_tiang')->nullable(false)->default(0)->change();
            $table->integer('jumlah_core')->nullable(false)->default(0)->change();
            $table->double('diameter_kabel')->nullable(false)->default(0)->change();
        });
    }
};
