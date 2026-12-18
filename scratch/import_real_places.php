<?php

require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Place;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cache;

// 1. Create backup directory & file
$backupDir = storage_path('backups');
if (!file_exists($backupDir)) {
    mkdir($backupDir, 0755, true);
}

$currentPlaces = Place::all()->toArray();
$backupFile = $backupDir . '/places_backup_dummy.json';
file_put_contents($backupFile, json_encode($currentPlaces, JSON_PRETTY_PRINT));
echo "Backup created successfully at: {$backupFile} (" . count($currentPlaces) . " records)" . PHP_EOL;

// 2. Read live data
$jsonFile = 'scratch/live_places.json';
if (!file_exists($jsonFile)) {
    die("Error: live_places.json not found!" . PHP_EOL);
}

$livePlaces = json_decode(file_get_contents($jsonFile), true);
if (empty($livePlaces)) {
    die("Error: live_places.json is empty or invalid!" . PHP_EOL);
}

echo "Found " . count($livePlaces) . " real records in live_places.json" . PHP_EOL;

// 3. Truncate & Import
DB::statement('SET FOREIGN_KEY_CHECKS=0;');
DB::table('places')->truncate();
DB::statement('SET FOREIGN_KEY_CHECKS=1;');

$imported = 0;
foreach ($livePlaces as $item) {
    Place::create([
        'id'                    => $item['id'] ?? null,
        'provider'              => $item['provider'] ?? '-',
        'alamat'                => $item['alamat'] ?? '-',
        'desa'                  => $item['desa'] ?? '-',
        'kecamatan'             => $item['kecamatan'] ?? '-',
        'tinggi'                => $item['tinggi'] ?? 0,
        'jumlah_penyewa'        => $item['jumlah_penyewa'] ?? 0,
        'jumlah_kaki'           => $item['jumlah_kaki'] ?? 0,
        'tahun'                 => !empty($item['tahun']) && is_numeric($item['tahun']) ? (int)$item['tahun'] : null,
        'pemilik_lahan'         => $item['pemilik_lahan'] ?? '-',
        'masa_sewa'             => $item['masa_sewa'] ?? '-',
        'tanggal_survei'        => !empty($item['tanggal_survei']) ? $item['tanggal_survei'] : null,
        'lama_sewa_lahan'       => $item['lama_sewa_lahan'] ?? 0,
        'penanggung_jawab'      => $item['penanggung_jawab'] ?? '-',
        'email'                 => $item['email'] ?? '-',
        'no_telepon'            => $item['no_telepon'] ?? '-',
        'tgl_rekomendasi_surat' => !empty($item['tgl_rekomendasi_surat']) ? $item['tgl_rekomendasi_surat'] : null,
        'no_surat_pengantar'    => $item['no_surat_pengantar'] ?? '-',
        'no_surat_rekomendasi'  => $item['no_surat_rekomendasi'] ?? '-',
        'latitude'              => $item['latitude'] ?? null,
        'longitude'             => $item['longitude'] ?? null,
        'created_at'            => !empty($item['created_at']) ? date('Y-m-d H:i:s', strtotime($item['created_at'])) : now(),
        'updated_at'            => !empty($item['updated_at']) ? date('Y-m-d H:i:s', strtotime($item['updated_at'])) : now(),
    ]);
    $imported++;
}

echo "Successfully imported {$imported} real menara records into places table!" . PHP_EOL;

// 4. Clear cache
Cache::forget('statistik_home');
echo "Cleared 'statistik_home' cache successfully." . PHP_EOL;
