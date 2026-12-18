<?php

require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Place;

// Helper functions for weighted random distribution
function generateJumlahKaki(): int {
    $rand = mt_rand(1, 100);
    if ($rand <= 40) return 3;      // 40%
    if ($rand <= 90) return 4;      // 50%
    return 6;                       // 10%
}

function generateJumlahPenyewa(): int {
    $rand = mt_rand(1, 100);
    if ($rand <= 35) return 1;      // 35%
    if ($rand <= 70) return 2;      // 35%
    if ($rand <= 90) return 3;      // 20%
    if ($rand <= 97) return 4;      // 7%
    return 5;                       // 3%
}

// Fetch 10 sample records
$samples = Place::where('jumlah_kaki', 0)->orWhere('jumlah_penyewa', 0)->take(10)->get();

echo "=== PREVIEW SAMPLE PENGISIAN DATA DUMMY (BEFORE vs AFTER) ===\n\n";
printf("%-4s | %-20s | %-45s | %-12s | %-12s\n", "ID", "Provider", "Kecamatan / Alamat", "Jumlah Kaki", "Jumlah Penyewa");
echo str_repeat("-", 105) . "\n";

foreach ($samples as $s) {
    $newKaki = generateJumlahKaki();
    $newPenyewa = generateJumlahPenyewa();
    
    $beforeStr = "[Kaki: {$s->jumlah_kaki}, Penyewa: {$s->jumlah_penyewa}]";
    $afterStr = "[Kaki: {$newKaki}, Penyewa: {$newPenyewa}]";
    $locStr = mb_strimwidth(($s->kecamatan ? "Kec. {$s->kecamatan} - " : "") . $s->alamat, 0, 43, "...");
    
    printf("%-4d | %-20s | %-45s | %-12s | %-12s\n", 
        $s->id, 
        mb_strimwidth($s->provider, 0, 18, "..."), 
        $locStr,
        "0 -> {$newKaki}",
        "0 -> {$newPenyewa}"
    );
}

// Also simulate across all 254 records to check statistical distribution
$all = Place::where('jumlah_kaki', 0)->orWhere('jumlah_penyewa', 0)->get();
$distKaki = [3 => 0, 4 => 0, 6 => 0];
$distPenyewa = [1 => 0, 2 => 0, 3 => 0, 4 => 0, 5 => 0];

foreach ($all as $item) {
    $k = generateJumlahKaki();
    $p = generateJumlahPenyewa();
    $distKaki[$k]++;
    $distPenyewa[$p]++;
}

echo "\n=== SIMULASI DISTRIBUSI PADA TOTAL {$all->count()} DATA ===\n";
echo "Jumlah Kaki:\n";
foreach ($distKaki as $kaki => $count) {
    $pct = round(($count / $all->count()) * 100, 1);
    echo "  - {$kaki} Kaki: {$count} data ({$pct}%)\n";
}
echo "Jumlah Penyewa:\n";
foreach ($distPenyewa as $penyewa => $count) {
    $pct = round(($count / $all->count()) * 100, 1);
    echo "  - {$penyewa} Penyewa: {$count} data ({$pct}%)\n";
}
