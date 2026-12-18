<?php

namespace App\Http\Controllers;

use App\Models\Place;
use Illuminate\Support\Facades\DB;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        // Hitung total lokasi
        $totalLokasi = Place::count();

        // Ambil data provider (group by provider)
        $providerData = Place::select('provider', DB::raw('COUNT(*) as total'))
            ->groupBy('provider')
            ->pluck('total', 'provider')
            ->toArray();

        // Ambil data kecamatan (group by kecamatan)
        $kecamatanData = Place::select('kecamatan', DB::raw('COUNT(*) as total'))
            ->groupBy('kecamatan')
            ->pluck('total', 'kecamatan')
            ->toArray();

        return view('user.index', compact(
            'totalLokasi',
            'providerData',
            'kecamatanData'
        ));
    }
}
