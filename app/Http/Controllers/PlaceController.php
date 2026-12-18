<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use App\Models\Place;

class PlaceController extends Controller
{
    public function mapForm()
    {
        $places = Place::all();
        return view('admin.admin-map', compact('places'));
    }

    public function mapStore(Request $request)
    {
        Log::info('DATA:', $request->all());

        $request->validate([
            'provider' => 'nullable|string|max:255',
            'alamat' => 'nullable|string',
            'desa' => 'nullable|string|max:255',
            'kecamatan' => 'nullable|string|max:255',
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
        ]);


        Place::create($request->all());

        return response()->json(['status' => 'success']);
    }

    public function getAll()
    {
        $places = Place::all();
        return response()->json($places);
    }
    public function search(Request $request)
    {
        $query = $request->q;

        $results = Place::where('provider', 'LIKE', "%{$query}%")
            ->orWhere('alamat', 'LIKE', "%{$query}%")
            ->select('id', 'provider', 'alamat', 'latitude', 'longitude')
            ->get();

        return response()->json($results);
    }
}
