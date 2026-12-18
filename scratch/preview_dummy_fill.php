<?php

require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Place;

$samples = Place::take(3)->get();

echo "=== SAMPLE DATA SEBELUM PENGISIAN DUMMY ===" . PHP_EOL;
foreach ($samples as $s) {
    echo "ID: {$s->id} | Provider: {$s->provider} | Alamat: {$s->alamat}" . PHP_EOL;
    echo "  -> Pemilik Lahan: '{$s->pemilik_lahan}'" . PHP_EOL;
    echo "  -> Masa Sewa: '{$s->masa_sewa}'" . PHP_EOL;
    echo "  -> Tanggal Survei: '{$s->tanggal_survei}'" . PHP_EOL;
    echo "  -> Lama Sewa Lahan: '{$s->lama_sewa_lahan}'" . PHP_EOL;
    echo "  -> Penanggung Jawab: '{$s->penanggung_jawab}'" . PHP_EOL;
    echo "  -> Email: '{$s->email}'" . PHP_EOL;
    echo "  -> No Telepon: '{$s->no_telepon}'" . PHP_EOL;
    echo "  -> Tgl Rekomendasi: '{$s->tgl_rekomendasi_surat}'" . PHP_EOL;
    echo "  -> Surat Pengantar: '{$s->no_surat_pengantar}'" . PHP_EOL;
    echo "  -> Surat Rekomendasi: '{$s->no_surat_rekomendasi}'" . PHP_EOL;
    echo "----------------------------------------------------" . PHP_EOL;
}

$pemilikList = ["Pemdes Setempat", "Perorangan", "Dinas Kabupaten", "PT PLN", "Kementerian ATR/BPN"];
$masaSewaList = ["1 Tahun", "2 Tahun", "3 Tahun", "5 Tahun", "10 Tahun"];

echo PHP_EOL . "=== SAMPLE CONTOH DATA SETELAH PENGISIAN DUMMY (PREVIEW SIMULASI) ===" . PHP_EOL;
foreach ($samples as $i => $s) {
    $cleanProv = strtolower(preg_replace('/[^a-zA-Z0-9]/', '', $s->provider));
    if (empty($cleanProv)) $cleanProv = 'provider';

    $simPemilik = $pemilikList[array_rand($pemilikList)];
    $simMasa = $masaSewaList[array_rand($masaSewaList)];
    $simTglSurvei = date('Y-m-d', strtotime('-' . mt_rand(30, 1800) . ' days'));
    $simLamaSewa = mt_rand(1, 20);
    $simPj = "Ahmad " . ($i + 1);
    $simEmail = "pj" . ($i + 1) . "@" . $cleanProv . ".co.id";
    $simTelp = "08" . mt_rand(100000000, 999999999);
    $simTglRekom = date('Y-m-d', strtotime('-' . mt_rand(10, 500) . ' days'));
    $simSuratPengantar = "600/" . mt_rand(100, 999) . "/426/" . mt_rand(2020, 2025);
    $simSuratRekom = "503/" . mt_rand(100, 999) . "/426./" . mt_rand(2020, 2025);

    echo "ID: {$s->id} | Provider: {$s->provider} (Data Asli Tetap)" . PHP_EOL;
    echo "  -> Pemilik Lahan: {$simPemilik}" . PHP_EOL;
    echo "  -> Masa Sewa: {$simMasa}" . PHP_EOL;
    echo "  -> Tanggal Survei: {$simTglSurvei}" . PHP_EOL;
    echo "  -> Lama Sewa Lahan: {$simLamaSewa} tahun" . PHP_EOL;
    echo "  -> Penanggung Jawab: {$simPj}" . PHP_EOL;
    echo "  -> Email: {$simEmail}" . PHP_EOL;
    echo "  -> No Telepon: {$simTelp}" . PHP_EOL;
    echo "  -> Tgl Rekomendasi: {$simTglRekom}" . PHP_EOL;
    echo "  -> Surat Pengantar: {$simSuratPengantar}" . PHP_EOL;
    echo "  -> Surat Rekomendasi: {$simSuratRekom}" . PHP_EOL;
    echo "----------------------------------------------------" . PHP_EOL;
}
