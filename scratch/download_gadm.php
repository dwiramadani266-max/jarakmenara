<?php

ini_set('memory_limit', '512M');

echo "Downloading GADM 4.1 Indonesia ADM3 (ZIP)...\n";

$zipUrl  = 'https://geodata.ucdavis.edu/gadm/gadm4.1/json/gadm41_IDN_3.json.zip';
$zipFile = __DIR__ . '/gadm41_IDN_3.json.zip';
$jsonFile = __DIR__ . '/gadm41_IDN_3.json';

// --- Download ZIP ---
if (!file_exists($zipFile)) {
    $ch = curl_init($zipUrl);
    $fp = fopen($zipFile, 'w');
    curl_setopt($ch, CURLOPT_FILE, $fp);
    curl_setopt($ch, CURLOPT_USERAGENT, 'Mozilla/5.0 JarakMenara/1.0');
    curl_setopt($ch, CURLOPT_TIMEOUT, 120);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
    curl_exec($ch);
    $code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    fclose($fp);
    echo "Download HTTP: $code | File size: " . filesize($zipFile) . " bytes\n";
} else {
    echo "ZIP already cached: " . filesize($zipFile) . " bytes\n";
}

// --- Extract ZIP ---
if (!file_exists($jsonFile)) {
    $zip = new ZipArchive();
    if ($zip->open($zipFile) === true) {
        $zip->extractTo(__DIR__);
        $zip->close();
        echo "Extracted ZIP successfully.\n";
        $files = glob(__DIR__ . '/*.json');
        echo "JSON files found: " . implode(', ', $files) . "\n";
    } else {
        echo "Failed to open ZIP file.\n";
        exit(1);
    }
} else {
    echo "JSON already extracted.\n";
}

// --- Filter Tulungagung kecamatan ---
echo "Filtering Tulungagung kecamatan from GADM data...\n";

$json = file_get_contents($jsonFile);
$data = json_decode($json, true);

if (!$data) {
    echo "Failed to parse JSON!\n";
    exit(1);
}

echo "Total features in GADM IDN ADM3: " . count($data['features']) . "\n";

$tulungagungFeatures = array_filter($data['features'], function($f) {
    $cc2 = $f['properties']['CC_2'] ?? '';
    $name2 = $f['properties']['NAME_2'] ?? '';
    return $cc2 === '3504' || stripos($name2, 'Tulungagung') !== false;
});

echo "Tulungagung kecamatan features found: " . count($tulungagungFeatures) . "\n";

foreach ($tulungagungFeatures as $f) {
    $name3 = $f['properties']['NAME_3'] ?? 'Unknown';
    $cc3   = $f['properties']['CC_3'] ?? '?';
    echo "  - $name3 ($cc3) | Geom: {$f['geometry']['type']}\n";
}

// Build proper GeoJSON with id/name matching the dropdown
$nameMap = [
    'Tulungagung'     => 'tulungagung',
    'Boyolangu'       => 'boyolangu',
    'Kedungwaru'      => 'kedungwaru',
    'Ngantru'         => 'ngantru',
    'Kauman'          => 'kauman',
    'Karangrejo'      => 'karangrejo',
    'Sendang'         => 'sendang',
    'Gondang'         => 'gondang',
    'Pagerwojo'       => 'pagerwojo',
    'Sumbergempol'    => 'sumbergempol',
    'Ngunut'          => 'ngunut',
    'Rejotangan'      => 'rejotangan',
    'Kalidawir'       => 'kalidawir',
    'Pucanglaban'     => 'pucanglaban',
    'Tanggunggunung'  => 'tanggunggunung',
    'Campurdarat'     => 'campurdarat',
    'Besuki'          => 'besuki',
    'Bandung'         => 'bandung',
    'Pakel'           => 'pakel',
];

$outputFeatures = [];
foreach ($tulungagungFeatures as $f) {
    $name3 = $f['properties']['NAME_3'] ?? '';
    // Normalize name: remove "Kecamatan " prefix if any
    $cleanName = preg_replace('/^Kecamatan\s+/i', '', $name3);

    $id = null;
    foreach ($nameMap as $gadmName => $kecId) {
        if (stripos($cleanName, $gadmName) !== false || stripos($gadmName, $cleanName) !== false) {
            $id = $kecId;
            break;
        }
    }
    if (!$id) {
        $id = strtolower(str_replace(' ', '', $cleanName));
    }

    $dispName = $cleanName;
    if ($id === 'tulungagung') $dispName = 'Tulungagung (Kota)';

    $outputFeatures[] = [
        'type' => 'Feature',
        'properties' => [
            'id' => $id,
            'name' => $dispName,
            'kecamatan' => $dispName,
        ],
        'geometry' => $f['geometry']
    ];
}

$fc = ['type' => 'FeatureCollection', 'features' => $outputFeatures];
$outPath = __DIR__ . '/../public/geojson/kecamatan_tulungagung.geojson';
file_put_contents($outPath, json_encode($fc, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
echo "SAVED " . count($outputFeatures) . " kecamatan features to $outPath\n";

// Clean up large files
unlink($zipFile);
unlink($jsonFile);
echo "Cleaned up temporary files.\n";
