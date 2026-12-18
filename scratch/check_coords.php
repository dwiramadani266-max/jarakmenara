<?php

require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Place;
use App\Models\TiangFo;
use App\Models\FiberOptic;

echo "=== TOTAL RECORDS IN DATABASE ===" . PHP_EOL;
echo "Places (Menara): " . Place::count() . PHP_EOL;
echo "TiangFo: " . TiangFo::count() . PHP_EOL;
echo "FiberOptic: " . FiberOptic::count() . PHP_EOL;

echo PHP_EOL . "=== PLACES LAT/LNG MIN & MAX ===" . PHP_EOL;
echo "Lat min: " . Place::min('latitude') . " | max: " . Place::max('latitude') . PHP_EOL;
echo "Lng min: " . Place::min('longitude') . " | max: " . Place::max('longitude') . PHP_EOL;

echo PHP_EOL . "=== TIANG FO LAT/LNG MIN & MAX ===" . PHP_EOL;
echo "Lat min: " . TiangFo::min('latitude') . " | max: " . TiangFo::max('latitude') . PHP_EOL;
echo "Lng min: " . TiangFo::min('longitude') . " | max: " . TiangFo::max('longitude') . PHP_EOL;

echo PHP_EOL . "=== FIBER OPTIC LAT/LNG MIN & MAX ===" . PHP_EOL;
echo "Lat Awal min: " . FiberOptic::min('latitude_awal') . " | max: " . FiberOptic::max('latitude_awal') . PHP_EOL;
echo "Lng Awal min: " . FiberOptic::min('longitude_awal') . " | max: " . FiberOptic::max('longitude_awal') . PHP_EOL;

// Bounds of Tulungagung: approx Lat -8.35 to -7.75, Lng 111.65 to 112.15
// Narrower bounds for strict check: Lat -8.20 to -7.85, Lng 111.75 to 112.10
$minLat = -8.20;
$maxLat = -7.85;
$minLng = 111.75;
$maxLng = 112.10;

echo PHP_EOL . "=== PLACES OUT OF BOUNDS (Lat < $minLat or > $maxLat or Lng < $minLng or > $maxLng) ===" . PHP_EOL;
$outPlaces = Place::where('latitude', '<', $minLat)
    ->orWhere('latitude', '>', $maxLat)
    ->orWhere('longitude', '<', $minLng)
    ->orWhere('longitude', '>', $maxLng)
    ->orWhereNull('latitude')
    ->orWhereNull('longitude')
    ->get();
echo "Out of bounds Places count: " . $outPlaces->count() . PHP_EOL;
foreach ($outPlaces->take(15) as $p) {
    echo "ID: {$p->id} | Provider: {$p->provider} | Lat: {$p->latitude} | Lng: {$p->longitude} | Alamat: {$p->alamat}" . PHP_EOL;
}

echo PHP_EOL . "=== TIANG FO OUT OF BOUNDS ===" . PHP_EOL;
$outTiang = TiangFo::where('latitude', '<', $minLat)
    ->orWhere('latitude', '>', $maxLat)
    ->orWhere('longitude', '<', $minLng)
    ->orWhere('longitude', '>', $maxLng)
    ->orWhereNull('latitude')
    ->orWhereNull('longitude')
    ->orWhere('latitude', 0)
    ->orWhere('longitude', 0)
    ->get();
echo "Out of bounds TiangFo count: " . $outTiang->count() . PHP_EOL;
foreach ($outTiang->take(15) as $t) {
    echo "ID: {$t->id} | Provider: " . ($t->nama_provider ?? '-') . " | Lat: {$t->latitude} | Lng: {$t->longitude}" . PHP_EOL;
}

echo PHP_EOL . "=== FIBER OPTICS OUT OF BOUNDS ===" . PHP_EOL;
$outFo = FiberOptic::where('latitude_awal', '<', $minLat)
    ->orWhere('latitude_awal', '>', $maxLat)
    ->orWhere('longitude_awal', '<', $minLng)
    ->orWhere('longitude_awal', '>', $maxLng)
    ->orWhereNull('latitude_awal')
    ->orWhereNull('longitude_awal')
    ->orWhere('latitude_awal', 0)
    ->orWhere('longitude_awal', 0)
    ->get();
echo "Out of bounds FiberOptic count: " . $outFo->count() . PHP_EOL;
foreach ($outFo->take(15) as $f) {
    echo "ID: {$f->id} | Site ID: {$f->site_id} | Badan Usaha: {$f->badan_usaha} | Lat Awal: {$f->latitude_awal} | Lng Awal: {$f->longitude_awal}" . PHP_EOL;
}
