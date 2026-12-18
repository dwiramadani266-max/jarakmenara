<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Place;
use App\Http\Controllers\Controller;
use App\Models\Activity;
use Illuminate\Support\Facades\DB;

class LokasiController extends Controller
{
    public function index()
    {
        $places = Place::all();
        return view('admin.locations', compact('places'));
    }
    public function lokasi()
    {
        $providers = \App\Models\Place::select('provider')->distinct()->pluck('provider');
        $places = Place::all();
        return view('user.maps', compact('places', 'providers'));
    }
    public function create()
    {
        return view('admin.lokasi.create');
    }

    public function dashboard()
    {
        $places = Place::all();
        $latestActivities = Activity::latest()->take(5)->get();

        // Hitung status masa sewa lahan
        $sewaStats = [
            'aktif'           => 0,
            'segera_berakhir' => 0,
            'berakhir'        => 0,
            'belum_lengkap'   => 0,
        ];
        $sewaPerhatian = [];

        foreach ($places as $place) {
            $status = $place->status_sewa;
            if ($status === 'Aktif') {
                $sewaStats['aktif']++;
            } elseif ($status === 'Segera Berakhir') {
                $sewaStats['segera_berakhir']++;
                $sewaPerhatian[] = $place;
            } elseif ($status === 'Berakhir') {
                $sewaStats['berakhir']++;
                $sewaPerhatian[] = $place;
            } else {
                $sewaStats['belum_lengkap']++;
            }
        }

        // Urutkan lokasi yang perlu perhatian (paling mendesak dulu: sisa hari terkecil / negatif)
        usort($sewaPerhatian, function ($a, $b) {
            return ($a->sisa_hari_sewa ?? 0) <=> ($b->sisa_hari_sewa ?? 0);
        });

        // Query All Provider Menara
        $topProviders = Place::select('provider', DB::raw('COUNT(*) as total'))
            ->groupBy('provider')
            ->orderByDesc('total')
            ->get();

        // Query Total & All Provider Tiang FO
        $totalTiangFo = \App\Models\TiangFo::count();

        $topProvidersFo = \App\Models\TiangFo::select('nama_provider', DB::raw('COUNT(*) as total'))
            ->whereNotNull('nama_provider')
            ->where('nama_provider', '!=', '')
            ->where('nama_provider', '!=', '-')
            ->groupBy('nama_provider')
            ->orderByDesc('total')
            ->get();

        foreach ($topProvidersFo as $p) {
            $colors = \App\Models\TiangFo::where('nama_provider', $p->nama_provider)
                ->whereNotNull('warna_pengenal_tiang')
                ->where('warna_pengenal_tiang', '!=', '-')
                ->where('warna_pengenal_tiang', '!=', '')
                ->distinct()
                ->pluck('warna_pengenal_tiang')
                ->toArray();

            if (empty($colors)) {
                $colors = \App\Models\FiberOptic::where('badan_usaha', 'like', '%' . $p->nama_provider . '%')
                    ->whereNotNull('warna_pengenal_tiang')
                    ->where('warna_pengenal_tiang', '!=', '-')
                    ->where('warna_pengenal_tiang', '!=', '')
                    ->distinct()
                    ->pluck('warna_pengenal_tiang')
                    ->toArray();
            }

            $p->warna_pengenal = !empty($colors) ? implode(', ', $colors) : '-';
        }

        return view('admin.dashboard', [
            'totalLokasi' => $this->totalLokasi(),
            'totalTiangFo' => $totalTiangFo,
            'places' => $places,
            'latestActivities' => $latestActivities,
            'topProviders' => $topProviders,
            'topProvidersFo' => $topProvidersFo,
            'sewaStats' => $sewaStats,
            'sewaPerhatian' => $sewaPerhatian,
        ]);
    }



    public function locations()
    {
        $places = Place::select('provider', 'alamat', 'latitude', 'longitude', 'kecamatan')->get();

        return view('admin.locations', [
            'places' => $places
        ]);
    }


    private function totalLokasi()
    {
        return Place::count();
    }


    public function store(Request $request)
    {
        if ($request->has('email') && (trim((string)$request->email) === '-' || trim((string)$request->email) === '')) {
            $request->merge(['email' => null]);
        }

        $validated = $request->validate([
            'provider' => 'required|string|max:255',
            'latitude' => 'required|numeric',
            'longitude' => 'required|numeric',

            'alamat' => 'nullable|string',
            'desa' => 'required|string|max:255',
            'kecamatan' => 'required|string|max:255',
            'tinggi' => 'nullable|numeric',
            'jumlah_penyewa' => 'nullable|integer',
            'jumlah_kaki' => 'nullable|integer',
            'tahun' => 'nullable|digits:4|integer',
            'pemilik_lahan' => 'nullable|string|max:255',
            'masa_sewa' => 'nullable|string|max:255',
            'tanggal_mulai_sewa' => 'nullable|date',
            'tanggal_survei' => 'nullable|date',
            'lama_sewa_lahan' => 'nullable|integer',
            'penanggung_jawab' => 'nullable|string|max:255',
            'email' => 'nullable|email|max:255',
            'no_telepon' => 'nullable|string|max:255',
            'tgl_rekomendasi_surat' => 'nullable|date',
            'no_surat_pengantar' => 'nullable|string|max:255',
            'no_surat_rekomendasi' => 'nullable|string|max:255',
        ], [
            'kecamatan.required' => 'Silakan pilih Kecamatan terlebih dahulu.',
            'desa.required' => 'Silakan pilih Desa terlebih dahulu.',
        ]);

        // Validasi point-in-polygon wilayah Kabupaten Tulungagung
        if (!$this->isPointInTulungagung($validated['latitude'], $validated['longitude'])) {
            return redirect()->back()
                ->withInput()
                ->withErrors(['latitude' => 'Koordinat harus berada dalam wilayah Kabupaten Tulungagung']);
        }

        // ubah string kosong jadi "-" untuk field teks
        foreach (
            [
                'alamat',
                'pemilik_lahan',
                'masa_sewa',
                'penanggung_jawab',
                'email',
                'no_telepon',
                'no_surat_pengantar',
                'no_surat_rekomendasi'
            ] as $field
        ) {
            if (empty($validated[$field])) {
                $validated[$field] = '-';
            }
        }

        // untuk angka
        foreach (['jumlah_penyewa', 'jumlah_kaki', 'tahun', 'lama_sewa_lahan'] as $field) {
            if (!isset($validated[$field])) {
                $validated[$field] = null;
            }
        }

        // khusus tinggi default ke 0
        $validated['tinggi'] = $validated['tinggi'] ?? 0;
        $validated['jumlah_penyewa'] = $validated['jumlah_penyewa'] ?? 0;
        $validated['jumlah_kaki'] = $validated['jumlah_kaki'] ?? 0;
        $validated['tahun'] = $validated['tahun'] ?? 0;
        $validated['lama_sewa_lahan'] = $validated['lama_sewa_lahan'] ?? 0;
        $lokasi = Place::create($validated);

        Activity::create([
            'actor' => auth()->user()->name ?? 'Admin',
            'action' => 'Menambahkan lokasi baru ID ' . $lokasi->id,
            'icon' => 'plus',
        ]);

        return redirect()->route('admin.locations')->with('success', 'Data lokasi berhasil ditambahkan!');
    }


    public function update(Request $request, $id)
    {
        if ($request->has('email') && (trim((string)$request->email) === '-' || trim((string)$request->email) === '')) {
            $request->merge(['email' => null]);
        }

        $validated = $request->validate([
            'provider' => 'nullable|string|max:255',
            'alamat' => 'nullable|string',
            'desa' => 'required|string|max:255',
            'kecamatan' => 'required|string|max:255',
            'tinggi' => 'nullable|numeric',
            'jumlah_penyewa' => 'nullable|integer',
            'jumlah_kaki' => 'nullable|integer',
            'tahun' => 'nullable|digits:4|integer',
            'pemilik_lahan' => 'nullable|string|max:255',
            'masa_sewa' => 'nullable|string|max:255',
            'tanggal_mulai_sewa' => 'nullable|date',
            'tanggal_survei' => 'nullable|date',
            'lama_sewa_lahan' => 'nullable|integer',
            'penanggung_jawab' => 'nullable|string|max:255',
            'email' => 'nullable|email|max:255',
            'no_telepon' => 'nullable|string|max:255',
            'tgl_rekomendasi_surat' => 'nullable|date',
            'no_surat_pengantar' => 'nullable|string|max:255',
            'no_surat_rekomendasi' => 'nullable|string|max:255',
            'latitude' => 'nullable|numeric',
            'longitude' => 'nullable|numeric',
        ], [
            'kecamatan.required' => 'Silakan pilih Kecamatan terlebih dahulu.',
            'desa.required' => 'Silakan pilih Desa terlebih dahulu.',
        ]);

        // Validasi point-in-polygon wilayah Kabupaten Tulungagung
        if (isset($validated['latitude'], $validated['longitude']) && !$this->isPointInTulungagung($validated['latitude'], $validated['longitude'])) {
            return redirect()->back()
                ->withInput()
                ->withErrors(['latitude' => 'Koordinat harus berada dalam wilayah Kabupaten Tulungagung']);
        }

        foreach (['provider', 'alamat', 'pemilik_lahan', 'masa_sewa', 'penanggung_jawab', 'email', 'no_telepon', 'no_surat_pengantar', 'no_surat_rekomendasi'] as $field) {
            if (empty($validated[$field])) {
                $validated[$field] = '-';
            }
        }

        $lokasi = Place::findOrFail($id);
        $lokasi->update($validated);

        Activity::create([
            'actor' => auth()->user()->name ?? 'Admin',
            'action' => 'Memperbarui data lokasi ID ' . $lokasi->id,
            'icon' => 'warning',
        ]);

        return redirect()->route('admin.locations')->with('success', 'Data lokasi berhasil diperbarui!');
    }

    /**
     * Helper untuk memeriksa apakah koordinat berada di dalam polygon wilayah Kabupaten Tulungagung
     */
    private function isPointInTulungagung($lat, $lng): bool
    {
        $path = public_path('geojson/tulungagung.geojson');
        if (!file_exists($path)) {
            return true;
        }

        $json = json_decode(file_get_contents($path), true);
        if (!$json) {
            return true;
        }

        $point = [(float)$lng, (float)$lat];
        $features = $json['features'] ?? [$json];

        foreach ($features as $feature) {
            $geom = $feature['geometry'] ?? [];
            $type = $geom['type'] ?? '';
            $coords = $geom['coordinates'] ?? [];

            if ($type === 'Polygon') {
                if ($this->pointInRing($point, $coords[0])) return true;
            } elseif ($type === 'MultiPolygon') {
                foreach ($coords as $poly) {
                    if ($this->pointInRing($point, $poly[0])) return true;
                }
            }
        }
        return false;
    }

    private function pointInRing(array $pt, array $ring): bool
    {
        $x = $pt[0];
        $y = $pt[1];
        $inside = false;
        $count = count($ring);
        for ($i = 0, $j = $count - 1; $i < $count; $j = $i++) {
            $xi = (float)$ring[$i][0];
            $yi = (float)$ring[$i][1];
            $xj = (float)$ring[$j][0];
            $yj = (float)$ring[$j][1];
            $intersect = (($yi > $y) !== ($yj > $y)) && ($x < ($xj - $xi) * ($y - $yi) / ($yj - $yi) + $xi);
            if ($intersect) $inside = !$inside;
        }
        return $inside;
    }


    public function show($id)
    {
        $lokasi = Place::findOrFail($id);
        return view('lokasi.show', compact('lokasi'));
    }


    public function edit($id)
    {
        $lokasi = Place::findOrFail($id);
        return view('lokasi.edit', compact('lokasi'));
    }



    public function destroy($id)
    {
        $lokasi = Place::findOrFail($id);
        $lokasi->delete();
        Activity::create([
            'actor' => auth()->user()->name ?? 'Admin',
            'action' => 'Menghapus lokasi ID ' . $lokasi->id,
            'icon' => 'danger',
        ]);


        return redirect()->route('admin.locations')->with('success', 'Data lokasi berhasil dihapus!');
    }
    public function deleteSelected(Request $request)
    {
        $rawIds = $request->input('selected_ids', '');
        $ids = array_filter(explode(',', $rawIds), fn($id) => is_numeric($id) && $id > 0);

        if (!empty($ids)) {
            $count = count($ids);
            Place::whereIn('id', $ids)->delete();

            Activity::create([
                'actor' => auth()->user()->name ?? 'Admin',
                'action' => "Menghapus {$count} data lokasi hasil pencarian",
                'icon' => 'danger',
            ]);

            return redirect()->route('admin.locations')->with('success', "Berhasil menghapus {$count} data lokasi hasil pencarian.");
        }

        return redirect()->back()->with('error', 'Tidak ada data hasil pencarian yang dipilih atau ditemukan.');
    }
    public function bulkDelete(Request $request)
    {
        $ids = $request->ids; // dari checkbox atau input array

        if (!$ids || !is_array($ids)) {
            return response()->json(['success' => false, 'message' => 'Tidak ada data yang dipilih']);
        }

        $places = Place::whereIn('id', $ids)->get();

        foreach ($places as $place) {
            // Catat log aktivitas
            Activity::create([
                'actor'  => auth()->user()->name,
                'action' => "Menghapus lokasi: {$place->provider}",
                'icon'   => 'danger'
            ]);

            // Hapus data
            $place->delete();
        }

        return response()->json(['success' => true]);
    }
    public function detail($id)
    {
        $lokasi = Place::findOrFail($id);
        $locations = Place::all();
        return view('lokasi.show', compact('lokasi'));
    }

    /**
     * Mengembalikan daftar desa berdasarkan kecamatan (untuk cascading dropdown AJAX).
     * GET /api/wilayah/desa/{kecamatan}
     */
    public function getDesa(string $kecamatan)
    {
        $wilayah = config('wilayah.kecamatan_desa', []);

        // Cari case-insensitive untuk toleransi variasi penulisan data lama
        $key = collect(array_keys($wilayah))
            ->first(fn ($k) => strtolower($k) === strtolower($kecamatan));

        $desa = $key ? $wilayah[$key] : [];

        return response()->json([
            'kecamatan' => $key ?? $kecamatan,
            'desa'      => $desa,
        ]);
    }

    /**
     * Halaman Pengingat Masa Sewa Lahan (Admin)
     * GET /admin/pengingat-sewa
     */
    public function pengingatSewa(Request $request)
    {
        $statusFilter = $request->input('status', 'all');
        $search = $request->input('q', '');

        $query = Place::query();

        if (!empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('provider', 'LIKE', "%{$search}%")
                    ->orWhere('alamat', 'LIKE', "%{$search}%")
                    ->orWhere('desa', 'LIKE', "%{$search}%")
                    ->orWhere('kecamatan', 'LIKE', "%{$search}%")
                    ->orWhere('pemilik_lahan', 'LIKE', "%{$search}%");
            });
        }

        $allPlaces = $query->get();

        // Hitung ringkasan status sewa dari seluruh tempat
        $allTowers = Place::all();
        $sewaStats = [
            'total'           => $allTowers->count(),
            'aktif'           => 0,
            'segera_berakhir' => 0,
            'berakhir'        => 0,
            'belum_lengkap'   => 0,
        ];

        foreach ($allTowers as $p) {
            $st = $p->status_sewa;
            if ($st === 'Aktif') {
                $sewaStats['aktif']++;
            } elseif ($st === 'Segera Berakhir') {
                $sewaStats['segera_berakhir']++;
            } elseif ($st === 'Berakhir') {
                $sewaStats['berakhir']++;
            } else {
                $sewaStats['belum_lengkap']++;
            }
        }

        // Filter collection berdasarkan status bila parameter filter dipilih
        $filtered = $allPlaces->filter(function ($place) use ($statusFilter) {
            if ($statusFilter === 'all' || empty($statusFilter)) {
                return true;
            }
            return match ($statusFilter) {
                'aktif'           => $place->status_sewa === 'Aktif',
                'segera_berakhir' => $place->status_sewa === 'Segera Berakhir',
                'berakhir'        => $place->status_sewa === 'Berakhir',
                'belum_lengkap'   => $place->status_sewa === 'Data belum lengkap',
                default           => true,
            };
        });

        // Urutkan prioritas: Berakhir (1), Segera Berakhir (2), Aktif (3), Data belum lengkap (4)
        $priorityMap = [
            'Berakhir'           => 1,
            'Segera Berakhir'    => 2,
            'Aktif'              => 3,
            'Data belum lengkap' => 4,
        ];

        $sorted = $filtered->sort(function ($a, $b) use ($priorityMap) {
            $pA = $priorityMap[$a->status_sewa] ?? 5;
            $pB = $priorityMap[$b->status_sewa] ?? 5;
            if ($pA !== $pB) {
                return $pA <=> $pB;
            }
            return ($a->sisa_hari_sewa ?? 99999) <=> ($b->sisa_hari_sewa ?? 99999);
        })->values();

        return view('admin.pengingat-sewa', [
            'places'       => $sorted,
            'sewaStats'    => $sewaStats,
            'statusFilter' => $statusFilter,
            'search'       => $search,
        ]);
    }

    /**
     * Endpoint JSON Analisis Jarak & Menara Terdekat memakai rumus Haversine (Raw SQL).
     * GET/POST /api/menara/terdekat
     */
    public function analisisJarak(Request $request)
    {
        $validated = $request->validate([
            'latitude'  => 'required|numeric|between:-90,90',
            'longitude' => 'required|numeric|between:-180,180',
            'radius'    => 'required|numeric|min:1|max:100000',
        ]);

        $lat = (float) $validated['latitude'];
        $lng = (float) $validated['longitude'];
        $radius = (float) $validated['radius'];
        $minJarakConfig = (float) config('menara.min_jarak_menara_m', 200);

        // Rumus Haversine dalam raw SQL pada kolom latitude & longitude
        $rawHaversine = "
            id, provider, alamat, desa, kecamatan, latitude, longitude,
            ROUND(
                6371000 * 2 * ASIN(
                    SQRT(
                        POWER(SIN(RADIANS(latitude - ?) / 2), 2) +
                        COS(RADIANS(?)) * COS(RADIANS(latitude)) *
                        POWER(SIN(RADIANS(longitude - ?) / 2), 2)
                    )
                ), 1
            ) AS jarak_m
        ";

        $menara = Place::selectRaw($rawHaversine, [$lat, $lat, $lng])
            ->whereNotNull('latitude')
            ->whereNotNull('longitude')
            ->having('jarak_m', '<=', $radius)
            ->orderBy('jarak_m', 'asc')
            ->get();

        $nearest = $menara->first();
        $isBelowMinimum = $nearest ? ($nearest->jarak_m < $minJarakConfig) : false;

        if ($menara->isEmpty()) {
            return response()->json([
                'status'             => 'empty',
                'message'            => 'Tidak ada menara pada radius yang dipilih',
                'total'              => 0,
                'radius_m'           => $radius,
                'min_jarak_menara_m' => $minJarakConfig,
                'is_below_minimum'   => false,
                'nearest'            => null,
                'data'               => [],
            ]);
        }

        return response()->json([
            'status'             => 'success',
            'message'            => "Ditemukan {$menara->count()} menara dalam radius {$radius} meter",
            'total'              => $menara->count(),
            'radius_m'           => $radius,
            'min_jarak_menara_m' => $minJarakConfig,
            'is_below_minimum'   => $isBelowMinimum,
            'nearest'            => $nearest,
            'data'               => $menara,
        ]);
    }
}

