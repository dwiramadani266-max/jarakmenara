<?php

require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Place;

$cleanedCount = 0;
$places = Place::all();

foreach ($places as $p) {
    if (empty($p->alamat)) continue;

    $clean = $p->alamat;

    // 1. Cut before first <br> tag
    if (preg_match('/^(.*?)(?:<br\s*\/?>)/i', $clean, $matches)) {
        $clean = $matches[1];
    }

    // 2. Remove leading "Alamat: " prefix
    $clean = preg_replace('/^Alamat:\s*/i', '', trim($clean));
    $clean = trim(strip_tags($clean));

    if ($p->alamat !== $clean) {
        $p->alamat = $clean;
        $p->save();
        $cleanedCount++;
    }
}

echo "Successfully cleaned alamat field for {$cleanedCount} menara places records!" . PHP_EOL;
