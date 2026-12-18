<?php

require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Place;
use Illuminate\Support\Facades\Cache;

$pemilikList = ["Pemdes Setempat", "Perorangan", "Dinas Kabupaten", "PT PLN", "Kementerian ATR/BPN"];
$masaSewaList = ["1 Tahun", "2 Tahun", "3 Tahun", "5 Tahun", "10 Tahun"];

$updatedCount = 0;
$places = Place::all();

foreach ($places as $p) {
    $cleanProv = strtolower(preg_replace('/[^a-zA-Z0-9]/', '', $p->provider));
    if (empty($cleanProv)) $cleanProv = 'provider';

    // Populate sensitive fields ONLY if they are empty/null/default dash
    $p->pemilik_lahan        = ($p->pemilik_lahan === '-' || empty($p->pemilik_lahan)) ? $pemilikList[array_rand($pemilikList)] : $p->pemilik_lahan;
    $p->masa_sewa            = ($p->masa_sewa === '-' || empty($p->masa_sewa)) ? $masaSewaList[array_rand($masaSewaList)] : $p->masa_sewa;
    $p->tanggal_survei       = empty($p->tanggal_survei) ? date('Y-m-d', strtotime('-' . mt_rand(30, 1800) . ' days')) : $p->tanggal_survei;
    $p->lama_sewa_lahan      = (empty($p->lama_sewa_lahan) || $p->lama_sewa_lahan == 0) ? mt_rand(1, 20) : $p->lama_sewa_lahan;
    $p->penanggung_jawab     = ($p->penanggung_jawab === '-' || empty($p->penanggung_jawab)) ? "Ahmad " . $p->id : $p->penanggung_jawab;
    $p->email                = ($p->email === '-' || empty($p->email)) ? "pj" . $p->id . "@" . $cleanProv . ".co.id" : $p->email;
    $p->no_telepon           = ($p->no_telepon === '-' || empty($p->no_telepon)) ? "08" . mt_rand(100000000, 999999999) : $p->no_telepon;
    $p->tgl_rekomendasi_surat= empty($p->tgl_rekomendasi_surat) ? date('Y-m-d', strtotime('-' . mt_rand(10, 500) . ' days')) : $p->tgl_rekomendasi_surat;
    $p->no_surat_pengantar   = ($p->no_surat_pengantar === '-' || empty($p->no_surat_pengantar)) ? "600/" . mt_rand(100, 999) . "/426/" . mt_rand(2020, 2025) : $p->no_surat_pengantar;
    $p->no_surat_rekomendasi = ($p->no_surat_rekomendasi === '-' || empty($p->no_surat_rekomendasi)) ? "503/" . mt_rand(100, 999) . "/426./" . mt_rand(2020, 2025) : $p->no_surat_rekomendasi;

    $p->save();
    $updatedCount++;
}

Cache::forget('statistik_home');

echo "Successfully populated sensitive dummy fields for all {$updatedCount} menara places records!" . PHP_EOL;
