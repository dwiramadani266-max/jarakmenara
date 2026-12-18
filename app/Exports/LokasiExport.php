<?php

namespace App\Exports;

use App\Models\Place;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class LokasiExport implements FromCollection, WithHeadings, ShouldAutoSize, WithStyles
{
    public function collection()
    {
        return Place::select([
            'provider',
            'alamat',
            'desa',
            'kecamatan',
            'tinggi',
            'jumlah_penyewa',
            'jumlah_kaki',
            'tahun',
            'pemilik_lahan',
            'masa_sewa',
            'tanggal_mulai_sewa',
            'tanggal_survei',
            'lama_sewa_lahan',
            'penanggung_jawab',
            'email',
            'no_telepon',
            'tgl_rekomendasi_surat',
            'no_surat_pengantar',
            'no_surat_rekomendasi',
            'latitude',
            'longitude',
        ])->get();
    }

    public function headings(): array
    {
        return [
            'Provider',
            'Alamat',
            'Desa',
            'Kecamatan',
            'Tinggi',
            'Jumlah_penyewa',
            'Jumlah_kaki',
            'Tahun',
            'Pemilik_lahan',
            'Masa_sewa',
            'Tanggal_mulai_sewa',
            'Tanggal_survei',
            'Lama_sewa_lahan',
            'Penanggung_jawab',
            'Email',
            'No_telepon',
            'Tgl_rekomendasi_surat',
            'No_surat_pengantar',
            'No_surat_rekomendasi',
            'Latitude',
            'Longitude',
        ];
    }

    public function styles(Worksheet $sheet)
    {
        // Tentukan jumlah kolom (A sampai V = 22 kolom)
        $lastColumn = 'V'; // kolom ke-22 = 'V'
        $rowCount = Place::count() + 1; // +1 untuk heading

        // Format heading di baris 1
        $sheet->getStyle('A1:' . $lastColumn . '1')->applyFromArray([
            'font' => [
                'bold' => true,
                'color' => ['rgb' => 'FFFFFF'],
            ],
            'fill' => [
                'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                'startColor' => ['rgb' => '007BFF'],
            ],
            'alignment' => [
                'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
            ],
        ]);

        // Format seluruh isi data (baris 2 sampai akhir)
        $sheet->getStyle('A2:' . $lastColumn . $rowCount)->getAlignment()->setHorizontal('center');

        return [];
    }
}
