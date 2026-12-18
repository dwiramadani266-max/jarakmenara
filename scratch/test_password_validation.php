<?php

require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rules\Password;

$rule = [
    'password' => [
        'required',
        'string',
        Password::min(8)
            ->mixedCase()
            ->numbers()
            ->symbols()
    ]
];

$testCases = [
    '123456'       => 'Sangat Lemah (< 8 char)',
    'password'     => 'Hanya Huruf Kecil',
    'Admin123'     => 'Tanpa Simbol',
    'admin#123'    => 'Tanpa Huruf Besar',
    'ADMIN#123'    => 'Tanpa Huruf Kecil',
    'Admin#1234'   => 'Sangat Kuat (Memenuhi Semua Syarat)'
];

echo "=== HASIL PENGUJIAN ATURAN VALIDASI PASSWORD ===\n\n";

foreach ($testCases as $pwd => $desc) {
    $v = Validator::make(['password' => $pwd], $rule, [
        'password' => 'Password harus minimal 8 karakter dan mengandung huruf besar, huruf kecil, angka, serta simbol.'
    ]);
    $status = $v->fails() ? "REJECTED (Ditolak)" : "PASSED (Diterima)";
    echo sprintf("[%s] Password: '%s' (%s)\n", $status, $pwd, $desc);
    if ($v->fails()) {
        echo "   Pesan Error: " . implode(', ', $v->errors()->all()) . "\n";
    }
    echo "\n";
}
