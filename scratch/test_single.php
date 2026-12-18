<?php

$names = [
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

foreach ($names as $id => $q) {
    $url = 'https://nominatim.openstreetmap.org/search?q=' . urlencode($q) . '&format=json&polygon_geojson=1&limit=5';
    
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_USERAGENT, 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) TestApp/1.0');
    curl_setopt($ch, CURLOPT_TIMEOUT, 10);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    
    usleep(1100000);
    $res = curl_exec($ch);
    
    if ($res) {
        $items = json_decode($res, true);
        if (is_array($items)) {
            $found = false;
            foreach ($items as $item) {
                $disp = $item['display_name'] ?? '';
                if (stripos($disp, 'Tulungagung') !== false && isset($item['geojson']['type'])) {
                    echo "MATCH FOR $id: type={$item['geojson']['type']} | disp=$disp\n";
                    $found = true;
                    break;
                }
            }
            if (!$found) echo "NO TULUNGAGUNG MATCH FOR $id\n";
        }
    }
}
