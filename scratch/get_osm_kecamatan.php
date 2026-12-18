<?php

$kecamatanList = [
    'tulungagung'    => 'Kecamatan Tulungagung',
    'boyolangu'     => 'Kecamatan Boyolangu',
    'kedungwaru'    => 'Kecamatan Kedungwaru',
    'ngantru'       => 'Kecamatan Ngantru',
    'kauman'        => 'Kecamatan Kauman',
    'karangrejo'    => 'Kecamatan Karangrejo',
    'sendang'       => 'Kecamatan Sendang',
    'gondang'       => 'Kecamatan Gondang',
    'pagerwojo'     => 'Kecamatan Pagerwojo',
    'sumbergempol'  => 'Kecamatan Sumbergempol',
    'ngunut'        => 'Kecamatan Ngunut',
    'rejotangan'    => 'Kecamatan Rejotangan',
    'kalidawir'     => 'Kecamatan Kalidawir',
    'pucanglaban'   => 'Kecamatan Pucanglaban',
    'tanggunggunung'=> 'Kecamatan Tanggunggunung',
    'campurdarat'   => 'Kecamatan Campurdarat',
    'besuki'        => 'Kecamatan Besuki',
    'bandung'       => 'Kecamatan Bandung',
    'pakel'         => 'Kecamatan Pakel'
];

$features = [];

foreach ($kecamatanList as $id => $nameQuery) {
    $q = $nameQuery . ', Kabupaten Tulungagung, Jawa Timur';
    $url = 'https://nominatim.openstreetmap.org/search?q=' . urlencode($q) . '&format=json&polygon_geojson=1&limit=5';
    
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_USERAGENT, 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) JarakMenaraApp/1.0');
    curl_setopt($ch, CURLOPT_TIMEOUT, 15);
    curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    
    usleep(1100000);
    $res = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    
    if ($httpCode == 200 && $res) {
        $data = json_decode($res, true);
        if (is_array($data) && count($data) > 0) {
            foreach ($data as $item) {
                if (isset($item['geojson']['type'])) {
                    $type = $item['geojson']['type'];
                    if ($type === 'Polygon' || $type === 'MultiPolygon') {
                        $name = ucfirst($id);
                        if ($id === 'tulungagung') $name = 'Tulungagung (Kota)';
                        
                        $features[] = [
                            'type' => 'Feature',
                            'properties' => [
                                'id' => $id,
                                'name' => $name,
                                'kecamatan' => $name
                            ],
                            'geometry' => $item['geojson']
                        ];
                        echo "SUCCESS: $id ($type)\n";
                        continue 2;
                    }
                }
            }
        }
    }
    echo "FAILED: $id (HTTP $httpCode)\n";
}

echo "TOTAL FETCHED: " . count($features) . "\n";

if (count($features) > 0) {
    $fc = [
        'type' => 'FeatureCollection',
        'features' => $features
    ];
    file_put_contents(
        __DIR__ . '/../public/geojson/kecamatan_tulungagung.geojson',
        json_encode($fc, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)
    );
    echo "SAVED TO public/geojson/kecamatan_tulungagung.geojson\n";
}
