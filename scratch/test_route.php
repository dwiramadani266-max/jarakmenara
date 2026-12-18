<?php

require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

echo "admin.create: " . route('admin.create') . "\n";
echo "admin.index: " . route('admin.index') . "\n";
echo "Route::has('admin.create'): " . (Route::has('admin.create') ? 'YES' : 'NO') . "\n";
