<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PlaceSeeder extends Seeder
{
    /**
     * Validasi Point-in-Polygon (Ray Casting)
     */
    private function pointInPolygon($lat, $lng, $polygon)
    {
        $inside = false;
        $count = count($polygon);
        for ($i = 0, $j = $count - 1; $i < $count; $j = $i++) {
            $xi = $polygon[$i][0]; // lng
            $yi = $polygon[$i][1]; // lat
            $xj = $polygon[$j][0]; // lng
            $yj = $polygon[$j][1]; // lat

            $intersect = (($yi > $lat) != ($yj > $lat))
                && ($lng < ($xj - $xi) * ($lat - $yi) / ($yj - $yi + 1e-12) + $xi);
            if ($intersect) $inside = !$inside;
        }
        return $inside;
    }

    private function isPointInGeoJson($lat, $lng, $geoJsonPath)
    {
        static $geoData = null;
        if ($geoData === null && file_exists($geoJsonPath)) {
            $geoData = json_decode(file_get_contents($geoJsonPath), true);
        }
        if (!$geoData || !isset($geoData['features'])) return true;

        foreach ($geoData['features'] as $feature) {
            $geom = $feature['geometry'];
            if ($geom['type'] === 'Polygon') {
                foreach ($geom['coordinates'] as $ring) {
                    if ($this->pointInPolygon($lat, $lng, $ring)) return true;
                }
            } elseif ($geom['type'] === 'MultiPolygon') {
                foreach ($geom['coordinates'] as $poly) {
                    foreach ($poly as $ring) {
                        if ($this->pointInPolygon($lat, $lng, $ring)) return true;
                    }
                }
            }
        }
        return false;
    }

    public function run(): void
    {
        DB::table('places')->truncate();

        $providers = [
            'Telkomsel', 'Indosat Ooredoo', 'XL Axiata', 'Smartfren',
            'Tri Indonesia', 'Telkom Indonesia', 'PT Tower Bersama',
            'PT Mitratel', 'PT STP', 'PT IBS',
        ];

        $kecamatans = [
            'Tulungagung', 'Kedungwaru', 'Boyolangu', 'Kauman',
            'Gondang', 'Sumbergempol', 'Ngunut', 'Rejotangan',
            'Kalidawir', 'Pucanglaban', 'Tanggunggunung', 'Besuki',
            'Pagerwojo', 'Sendang', 'Campurdarat',
            'Pakel', 'Karangrejo', 'Bandung', 'Ngantru',
        ];

        $desas = [
            'Rejoagung', 'Bago', 'Karangtalun', 'Tertek', 'Botoran',
            'Panggungrejo', 'Ngunut', 'Sumberejo', 'Kalidawir',
            'Campurdarat', 'Gandusari', 'Pagerwojo', 'Sendang',
            'Kutoanyar', 'Tamanan', 'Sambirobyong', 'Pucang',
            'Ringinpitu', 'Wonorejo', 'Ngranti', 'Jeli', 'Suruhan',
            'Karangsari', 'Mojoagung', 'Bangoan', 'Domasan',
        ];

        $centerLat = -8.066;
        $centerLng = 111.902;
        $geoPath = public_path('geojson/tulungagung.geojson');

        $now = now();
        $places = [];

        for ($i = 1; $i <= 254; $i++) {
            do {
                $latOffset = (mt_rand(-2000, 2000)) / 10000;
                $lngOffset = (mt_rand(-2000, 2000)) / 10000;
                $lat = round($centerLat + $latOffset, 8);
                $lng = round($centerLng + $lngOffset, 8);
            } while (!$this->isPointInGeoJson($lat, $lng, $geoPath));

            $kec = $kecamatans[array_rand($kecamatans)];
            $desa = $desas[array_rand($desas)];
            $prov = $providers[array_rand($providers)];

            $places[] = [
                'provider'             => $prov,
                'alamat'               => 'Jl. ' . $desa . ' No. ' . mt_rand(1, 99) . ', ' . $kec,
                'desa'                 => $desa,
                'kecamatan'            => $kec,
                'tinggi'               => mt_rand(25, 75) + (mt_rand(0, 99) / 100),
                'jumlah_penyewa'       => mt_rand(1, 4),
                'jumlah_kaki'          => [3, 4][mt_rand(0, 1)],
                'tahun'                => mt_rand(2015, 2024),
                'pemilik_lahan'        => '-',
                'masa_sewa'            => '-',
                'tanggal_survei'       => null,
                'lama_sewa_lahan'      => 0,
                'penanggung_jawab'     => '-',
                'email'                => '-',
                'no_telepon'           => '-',
                'tgl_rekomendasi_surat'=> null,
                'no_surat_pengantar'   => '-',
                'no_surat_rekomendasi' => '-',
                'latitude'             => $lat,
                'longitude'            => $lng,
                'created_at'           => $now,
                'updated_at'           => $now,
            ];
        }

        foreach (array_chunk($places, 50) as $chunk) {
            DB::table('places')->insert($chunk);
        }
    }
}
