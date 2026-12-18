<?php

// Try multiple geoboundaries endpoints
$urls = [
    'https://www.geoboundaries.org/api/current/gbOpen/IDN/ADM3/',
    'https://geoboundaries.org/api/current/gbOpen/IDN/ADM3/',
    'https://www.geoboundaries.org/api/latest/gbOpen/IDN/ADM3/',
];

foreach ($urls as $url) {
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_USERAGENT, 'Mozilla/5.0 JarakMenara/1.0');
    curl_setopt($ch, CURLOPT_TIMEOUT, 15);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
    $res = curl_exec($ch);
    $code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    echo "URL: $url -> HTTP $code\n";
    if ($code == 200) {
        $data = json_decode($res, true);
        print_r(array_keys($data));
        break;
    }
}

// Also try direct github raw
$githubUrls = [
    'https://raw.githubusercontent.com/wmgeolab/geoBoundaries/main/releaseData/gbOpen/IDN/ADM3/geoBoundaries-IDN-ADM3.geojson',
    'https://raw.githubusercontent.com/wmgeolab/geoBoundaries/main/releaseData/CGAZ/ADM3/geoBoundaries-IDN-ADM3.geojson',
];
foreach ($githubUrls as $url) {
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_USERAGENT, 'Mozilla/5.0 JarakMenara/1.0');
    curl_setopt($ch, CURLOPT_TIMEOUT, 15);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    $res = curl_exec($ch);
    $code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    echo "GitHub URL: $url -> HTTP $code (len=" . strlen($res) . ")\n";
}
