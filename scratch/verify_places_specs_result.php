<?php

require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Place;

echo "=== 1. VERIFIKASI QUERY HASIL DARI DATABASE (10 SAMPEL BARIS) ===\n\n";
printf("%-4s | %-18s | %-42s | %-12s | %-14s\n", "ID", "Provider", "Kecamatan / Alamat", "jumlah_kaki", "jumlah_penyewa");
echo str_repeat("-", 100) . "\n";

$samples = Place::take(12)->get();
foreach ($samples as $s) {
    $locStr = mb_strimwidth(($s->kecamatan ? "Kec. {$s->kecamatan} - " : "") . $s->alamat, 0, 40, "...");
    printf("%-4d | %-18s | %-42s | %-12d | %-14d\n", 
        $s->id, 
        mb_strimwidth($s->provider, 0, 16, "..."), 
        $locStr,
        $s->jumlah_kaki,
        $s->jumlah_penyewa
    );
}

echo "\n=== 2. HASH CHECK & COUNT AKHIR DATABASE ===\n";
$total = Place::count();
$zeroKaki = Place::where('jumlah_kaki', 0)->orWhereNull('jumlah_kaki')->count();
$zeroPenyewa = Place::where('jumlah_penyewa', 0)->orWhereNull('jumlah_penyewa')->count();

echo "Total data di tabel places   : {$total}\n";
echo "Sisa baris dengan jumlah_kaki = 0 / NULL    : {$zeroKaki}\n";
echo "Sisa baris dengan jumlah_penyewa = 0 / NULL : {$zeroPenyewa}\n";

echo "\n=== 3. DISTRIBUSI REAL DATABASE SETELAH DIUPDATE ===\n";
$distKaki = Place::selectRaw('jumlah_kaki, count(*) as total')->groupBy('jumlah_kaki')->pluck('total', 'jumlah_kaki');
echo "Jumlah Kaki:\n";
foreach ($distKaki as $kaki => $cnt) {
    $pct = round(($cnt / $total) * 100, 1);
    echo "  - {$kaki} Kaki: {$cnt} baris ({$pct}%)\n";
}

$distPenyewa = Place::selectRaw('jumlah_penyewa, count(*) as total')->groupBy('jumlah_penyewa')->pluck('total', 'jumlah_penyewa');
echo "Jumlah Penyewa:\n";
foreach ($distPenyewa as $penyewa => $cnt) {
    $pct = round(($cnt / $total) * 100, 1);
    echo "  - {$penyewa} Penyewa: {$cnt} baris ({$pct}%)\n";
}
