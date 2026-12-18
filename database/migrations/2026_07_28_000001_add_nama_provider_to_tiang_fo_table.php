<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tiang_fo', function (Blueprint $table) {
            if (!Schema::hasColumn('tiang_fo', 'nama_provider')) {
                $table->string('nama_provider')->nullable()->default('-')->after('id');
            }
            if (!Schema::hasColumn('tiang_fo', 'keterangan')) {
                $table->string('keterangan')->nullable()->default('-')->after('warna_pengenal_tiang');
            }
        });
    }

    public function down(): void
    {
        Schema::table('tiang_fo', function (Blueprint $table) {
            if (Schema::hasColumn('tiang_fo', 'nama_provider')) {
                $table->dropColumn('nama_provider');
            }
            if (Schema::hasColumn('tiang_fo', 'keterangan')) {
                $table->dropColumn('keterangan');
            }
        });
    }
};
