<?php

require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\TiangFo;

if (class_exists('App\Models\TiangFo')) {
    $colors = TiangFo::select('warna_pengenal')->distinct()->pluck('warna_pengenal');
    echo "Warna pengenal in DB:\n";
    print_r($colors);
} else {
    echo "TiangFo model check\n";
}
