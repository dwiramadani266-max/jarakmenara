<?php

// GADM Indonesia level 3 (kecamatan) - data resmi, sama sumbernya dengan tulungagung.geojson yang sudah ada
// URL file GADM Indonesia ADM3 - versi simpel (simplified) agar tidak terlalu besar
$gadmUrls = [
    // GADM 4.1 JSON for East Java (level 3)
    'https://geodata.ucdavis.edu/gadm/gadm4.1/json/gadm41_IDN_3.json.zip',
    'https://geodata.ucdavis.edu/gadm/gadm4.1/json/gadm41_IDN_3.json',
    // GADM 3.6
    'https://biogeo.ucdavis.edu/data/gadm3.6/json/gadm36_IDN_3.json.zip',
    'https://biogeo.ucdavis.edu/data/gadm3.6/json/gadm36_IDN_3.json',
];

foreach ($gadmUrls as $url) {
    echo "Trying: $url\n";
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_NOBODY, true); // HEAD request only
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_USERAGENT, 'Mozilla/5.0 JarakMenara/1.0');
    curl_setopt($ch, CURLOPT_TIMEOUT, 10);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
    curl_exec($ch);
    $code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $size = curl_getinfo($ch, CURLINFO_CONTENT_LENGTH_DOWNLOAD);
    echo "  -> HTTP $code, Content-Length: $size\n";
}
