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
        Schema::table('fiber_optics', function (Blueprint $table) {
            if (!Schema::hasColumn('fiber_optics', 'pdf_surat_permohonan')) {
                $table->string('pdf_surat_permohonan')->nullable()->after('keterangan');
            }
            if (!Schema::hasColumn('fiber_optics', 'excel_koordinat')) {
                $table->string('excel_koordinat')->nullable()->after('pdf_surat_permohonan');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('fiber_optics', function (Blueprint $table) {
            $table->dropColumn(['pdf_surat_permohonan', 'excel_koordinat']);
        });
    }
};
