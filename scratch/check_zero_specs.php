<?php

require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Place;

$total = Place::count();
$zeroKaki = Place::where('jumlah_kaki', 0)->orWhereNull('jumlah_kaki')->count();
$zeroPenyewa = Place::where('jumlah_penyewa', 0)->orWhereNull('jumlah_penyewa')->count();

echo "Total records in places: {$total}\n";
echo "jumlah_kaki = 0 / null: {$zeroKaki}\n";
echo "jumlah_penyewa = 0 / null: {$zeroPenyewa}\n";

$nonZeroKaki = Place::where('jumlah_kaki', '>', 0)->count();
$nonZeroPenyewa = Place::where('jumlah_penyewa', '>', 0)->count();
echo "jumlah_kaki > 0: {$nonZeroKaki}\n";
echo "jumlah_penyewa > 0: {$nonZeroPenyewa}\n";

$sample = Place::where('jumlah_kaki', 0)->orWhere('jumlah_penyewa', 0)->take(5)->get();
echo "\n=== SAMPLE BARIS DENGAN DUA FIELD 0 ===\n";
foreach ($sample as $s) {
    echo "ID: {$s->id} | Provider: {$s->provider} | Alamat: {$s->alamat} | Kaki: {$s->jumlah_kaki} | Penyewa: {$s->jumlah_penyewa}\n";
}
