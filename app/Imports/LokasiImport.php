<?php

namespace App\Imports;

use App\Models\Place;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Imports\HeadingRowFormatter;
use Illuminate\Support\Facades\Log;

class LokasiImport implements ToModel, WithHeadingRow
{
    public function __construct()
    {
        // Agar header Excel tidak otomatis diubah jadi lowercase
        HeadingRowFormatter::default('none');
    }

    public function model(array $row)
    {
        return new Place([
            'provider' => $row['Provider'] ?? '-',
            'alamat' => $row['Alamat'] ?? '-',
            'desa' => $row['Desa'] ?? '-',
            'kecamatan' => $row['Kecamatan'] ?? '-',
            'tinggi' => $row['Tinggi'] ?? 0,
            'jumlah_penyewa' => $row['Jumlah_penyewa'] ?? 0,
            'jumlah_kaki' => $row['Jumlah_kaki'] ?? 0,
            'tahun' => $row['Tahun'] ?? null,
            'pemilik_lahan' => $row['Pemilik_lahan'] ?? '-',
            'masa_sewa' => $row['Masa_sewa'] ?? '-',
            'tanggal_mulai_sewa' => $row['Tanggal_mulai_sewa'] ?? ($row['tanggal_mulai_sewa'] ?? null),
            'tanggal_survei' => $row['Tanggal_survei'] ?? null,
            'lama_sewa_lahan' => $row['Lama_sewa_lahan'] ?? 0,
            'penanggung_jawab' => $row['Penanggung_jawab'] ?? '-',
            'email' => $row['Email'] ?? '-',
            'no_telepon' => $row['No_telepon'] ?? '-',
            'tgl_rekomendasi_surat' => $row['Tgl_rekomendasi_surat'] ?? null,
            'no_surat_pengantar' => $row['No_surat_pengantar'] ?? '-',
            'no_surat_rekomendasi' => $row['No_surat_rekomendasi'] ?? '-',
            'latitude' => $row['Latitude'] ?? null,
            'longitude' => $row['Longitude'] ?? null,
        ]);
    }
}
