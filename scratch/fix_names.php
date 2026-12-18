<?php

ini_set('memory_limit', '256M');

$path = __DIR__ . '/../public/geojson/kecamatan_tulungagung.geojson';
$json = json_decode(file_get_contents($path), true);

// Peta nama ID => nama resmi sesuai peta Kabupaten Tulungagung
$namaResmi = [
    'bandung'        => 'Bandung',
    'besuki'         => 'Besuki',
    'boyolangu'      => 'Boyolangu',
    'campurdarat'    => 'Campurdarat',
    'gondang'        => 'Gondang',
    'kalidawir'      => 'Kalidawir',
    'karangrejo'     => 'Karangrejo',
    'kauman'         => 'Kauman',
    'kedungwaru'     => 'Kedungwaru',
    'ngantru'        => 'Ngantru',
    'ngunut'         => 'Ngunut',
    'pagerwojo'      => 'Pagerwojo',
    'pakel'          => 'Pakel',
    'pucanglaban'    => 'Pucanglaban',
    'rejotangan'     => 'Rejotangan',
    'sendang'        => 'Sendang',
    'sumbergempol'   => 'Sumbergempol',
    'tanggunggunung' => 'Tanggunggunung',
    'tulungagung'    => 'Tulungagung',
];

foreach ($json['features'] as &$f) {
    $id = $f['properties']['id'] ?? '';
    if (isset($namaResmi[$id])) {
        $f['properties']['name']      = $namaResmi[$id];
        $f['properties']['kecamatan'] = $namaResmi[$id];
    }
}
unset($f);

file_put_contents($path, json_encode($json, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
echo "DONE! Updated names:\n";
foreach ($json['features'] as $f) {
    echo "  {$f['properties']['id']} => {$f['properties']['name']}\n";
}
