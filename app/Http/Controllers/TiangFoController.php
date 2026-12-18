<?php

namespace App\Http\Controllers;

use App\Models\TiangFo;
use App\Models\Activity;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;

class TiangFoController extends Controller
{
    // ─── INDEX ────────────────────────────────────────────────────────────────
    public function index(Request $request)
    {
        $query = TiangFo::query();

        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function ($q) use ($s) {
                $q->where('nama_provider', 'like', "%{$s}%")
                  ->orWhere('jaringan_id', 'like', "%{$s}%")
                  ->orWhere('warna_pengenal_tiang', 'like', "%{$s}%")
                  ->orWhere('keterangan', 'like', "%{$s}%")
                  ->orWhere('deskripsi', 'like', "%{$s}%");
            });
        }

        if ($request->filled('provider')) {
            $query->where('nama_provider', $request->provider);
        }

        if ($request->filled('tipe_jaringan')) {
            $query->where('tipe_jaringan', $request->tipe_jaringan);
        }

        $allowedPerPage = [15, 50, 100, 500, 1000];
        $perPage = in_array((int) $request->get('per_page', 15), $allowedPerPage)
            ? (int) $request->get('per_page', 15)
            : 15;

        $tiangFos = $query->latest()->paginate($perPage)->withQueryString();

        $stats = [
            'total'         => TiangFo::count(),
            'total_bentang' => TiangFo::sum('panjang_bentang'),
            'total_tiang'   => TiangFo::count(),
            'udara'         => TiangFo::where('tipe_jaringan', 'Udara')->count(),
            'ducting'       => TiangFo::where('tipe_jaringan', 'Ducting')->count(),
            'total_provider'=> TiangFo::whereNotNull('nama_provider')
                                    ->where('nama_provider', '!=', '-')
                                    ->where('nama_provider', '!=', '')
                                    ->distinct('nama_provider')->count('nama_provider'),
        ];

        $providersList = TiangFo::whereNotNull('nama_provider')
                            ->where('nama_provider', '!=', '-')
                            ->where('nama_provider', '!=', '')
                            ->distinct('nama_provider')
                            ->pluck('nama_provider');

        return view('admin.tiang-fo', compact('tiangFos', 'stats', 'providersList', 'perPage'));
    }

    public function mapView()
    {
        return view('admin.tiang-fo-map');
    }

    // ─── MAP DATA ─────────────────────────────────────────────────────────────
    public function getMapData()
    {
        return response()->json(TiangFo::all());
    }

    // ─── STORE ────────────────────────────────────────────────────────────────
    public function store(Request $request)
    {
        $data = $request->validate([
            'nama_provider'        => 'nullable|string|max:255',
            'jaringan_id'          => 'nullable|string|max:255',
            'latitude'             => 'nullable|numeric|between:-90,90',
            'longitude'            => 'nullable|numeric|between:-180,180',
            'panjang_bentang'      => 'nullable|numeric|min:0',
            'jumlah_tiang'         => 'nullable|integer|min:0',
            'tipe_jaringan'        => 'nullable|string|in:Udara,Ducting',
            'jumlah_core'          => 'nullable|integer|min:0',
            'diameter_kabel'       => 'nullable|numeric|min:0',
            'warna_pengenal_tiang' => 'nullable|string|max:255',
            'keterangan'           => 'nullable|string|max:255',
        ]);

        $this->applyDefaults($data);
        $data['deskripsi'] = TiangFo::buildDeskripsi($data);

        $tiang = TiangFo::create($data);

        Activity::create([
            'actor'  => auth()->user()->name ?? 'Admin',
            'action' => 'Menambahkan Data Tiang FO ID ' . $tiang->jaringan_id,
            'icon'   => 'plus',
        ]);

        return redirect()->route('admin.tiang-fo.index')->with('success', 'Data Tiang FO berhasil ditambahkan!');
    }

    // ─── SHOW (JSON) ──────────────────────────────────────────────────────────
    public function show($id)
    {
        return response()->json(TiangFo::findOrFail($id));
    }

    // ─── UPDATE ───────────────────────────────────────────────────────────────
    public function update(Request $request, $id)
    {
        $tiang = TiangFo::findOrFail($id);

        $data = $request->validate([
            'nama_provider'        => 'nullable|string|max:255',
            'jaringan_id'          => 'nullable|string|max:255',
            'latitude'             => 'nullable|numeric|between:-90,90',
            'longitude'            => 'nullable|numeric|between:-180,180',
            'panjang_bentang'      => 'nullable|numeric|min:0',
            'jumlah_tiang'         => 'nullable|integer|min:0',
            'tipe_jaringan'        => 'nullable|string|in:Udara,Ducting',
            'jumlah_core'          => 'nullable|integer|min:0',
            'diameter_kabel'       => 'nullable|numeric|min:0',
            'warna_pengenal_tiang' => 'nullable|string|max:255',
            'keterangan'           => 'nullable|string|max:255',
        ]);

        $this->applyDefaults($data);
        $data['deskripsi'] = TiangFo::buildDeskripsi($data);

        $tiang->update($data);

        Activity::create([
            'actor'  => auth()->user()->name ?? 'Admin',
            'action' => 'Memperbarui Data Tiang FO ID ' . $tiang->jaringan_id,
            'icon'   => 'edit',
        ]);

        return redirect()->route('admin.tiang-fo.index')->with('success', 'Data Tiang FO berhasil diperbarui!');
    }

    // ─── DESTROY ──────────────────────────────────────────────────────────────
    public function destroy($id)
    {
        $tiang = TiangFo::findOrFail($id);
        $jaringanId = $tiang->jaringan_id;
        $tiang->delete();

        Activity::create([
            'actor'  => auth()->user()->name ?? 'Admin',
            'action' => 'Menghapus Data Tiang FO ID ' . $jaringanId,
            'icon'   => 'trash',
        ]);

        return redirect()->route('admin.tiang-fo.index')->with('success', 'Data Tiang FO berhasil dihapus!');
    }

    // ─── DELETE SELECTED ──────────────────────────────────────────────────────
    public function deleteSelected(Request $request)
    {
        $ids = $request->input('ids', []);
        if (!empty($ids)) {
            TiangFo::whereIn('id', $ids)->delete();
            Activity::create([
                'actor'  => auth()->user()->name ?? 'Admin',
                'action' => 'Menghapus ' . count($ids) . ' Data Tiang FO',
                'icon'   => 'trash',
            ]);
            return response()->json(['success' => true, 'message' => 'Data terpilih berhasil dihapus!']);
        }
        return response()->json(['success' => false, 'message' => 'Tidak ada data yang dipilih.'], 400);
    }

    // ─── DELETE ALL ───────────────────────────────────────────────────────────
    public function deleteAll()
    {
        $count = TiangFo::count();
        TiangFo::query()->delete();

        Activity::create([
            'actor'  => auth()->user()->name ?? 'Admin',
            'action' => 'Menghapus semua Data Tiang FO (' . $count . ' data)',
            'icon'   => 'trash',
        ]);

        return redirect()->route('admin.tiang-fo.index')->with('success', 'Semua Data Tiang FO (' . $count . ' data) berhasil dihapus!');
    }

    // ─── EXPORT EXCEL ─────────────────────────────────────────────────────────
    public function exportExcel()
    {
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Data Tiang FO');

        $headers = $this->getExcelHeaders();
        $sheet->fromArray($headers, NULL, 'A1');

        $lastCol = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex(count($headers));
        $sheet->getStyle("A1:{$lastCol}1")->applyFromArray([
            'font'      => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
            'fill'      => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => '1a5276']],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
            'borders'   => ['allBorders' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['rgb' => 'FFFFFF']]],
        ]);

        $data = TiangFo::all();
        $row = 2;
        foreach ($data as $item) {
            $sheet->fromArray($this->itemToRow($item), NULL, 'A' . $row);
            $row++;
        }

        foreach (range('A', $lastCol) as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }

        $writer   = new Xlsx($spreadsheet);
        $fileName = 'data_tiang_fo_' . date('Y-m-d_H-i-s') . '.xlsx';

        return response()->streamDownload(function () use ($writer) {
            $writer->save('php://output');
        }, $fileName, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'Cache-Control' => 'max-age=0',
        ]);
    }

    // ─── DOWNLOAD TEMPLATE ────────────────────────────────────────────────────
    public function downloadTemplate()
    {
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Template Tiang FO');

        // Row 1 Headers
        $sheet->setCellValue('A1', 'No');
        $sheet->setCellValue('B1', 'Nama Provider');
        $sheet->setCellValue('C1', 'Site / Jaringan ID');
        $sheet->setCellValue('D1', "Titik Koordinat\n(Format Derajat Desimal (DD))");
        $sheet->setCellValue('F1', "Panjang\nBentang (m)");
        $sheet->setCellValue('G1', "Jumlah\nTiang");
        $sheet->setCellValue('H1', "Tipe\nJaringan\n(Udara/Ducting)");
        $sheet->setCellValue('I1', "Jumlah\nCore");
        $sheet->setCellValue('J1', "Diameter\nKabel\n(mm)");
        $sheet->setCellValue('K1', "Warna\nPengenal Tiang");
        $sheet->setCellValue('L1', 'Keterangan');

        // Merge cells for Row 1 & 2
        $sheet->mergeCells('A1:A2');
        $sheet->mergeCells('B1:B2');
        $sheet->mergeCells('C1:C2');
        $sheet->mergeCells('D1:E1');
        $sheet->mergeCells('F1:F2');
        $sheet->mergeCells('G1:G2');
        $sheet->mergeCells('H1:H2');
        $sheet->mergeCells('I1:I2');
        $sheet->mergeCells('J1:J2');
        $sheet->mergeCells('K1:K2');
        $sheet->mergeCells('L1:L2');

        // Row 2 sub-headers
        $sheet->setCellValue('D2', 'Latitude');
        $sheet->setCellValue('E2', 'Longitude');

        // Header style
        $headerStyle = [
            'font' => ['bold' => true, 'name' => 'Calibri', 'size' => 11],
            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_CENTER,
                'vertical' => Alignment::VERTICAL_CENTER,
                'wrapText' => true,
            ],
            'borders' => [
                'allBorders' => [
                    'borderStyle' => Border::BORDER_THIN,
                    'color' => ['rgb' => '000000'],
                ],
            ],
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => ['rgb' => 'E0E0E0'],
            ],
        ];
        $sheet->getStyle('A1:L2')->applyFromArray($headerStyle);

        // Sample Data
        $sampleData = [
            ['1', 'PT Telkom Indonesia', 'ABC1', '-8.12454°', '111.895052°', '717 m', '1000', 'Udara', '24', '9 mm', 'Merah', 'Titik Awal'],
            ['...', '...', '...', '...', '...', '...', '...', '...', '...', '...', '...', '...'],
            ['1000', 'PT Telkom Indonesia', 'ABC1000', '-8.17957°', '111.264856°', '717 m', '1000', 'Udara', '24', '9 mm', 'Merah', 'Titik Akhir'],
        ];

        $rowNum = 3;
        foreach ($sampleData as $data) {
            $sheet->fromArray($data, NULL, 'A' . $rowNum);
            $sheet->getStyle("A{$rowNum}:L{$rowNum}")->applyFromArray([
                'alignment' => [
                    'horizontal' => Alignment::HORIZONTAL_CENTER,
                    'vertical' => Alignment::VERTICAL_CENTER,
                ],
                'borders' => [
                    'allBorders' => [
                        'borderStyle' => Border::BORDER_THIN,
                        'color' => ['rgb' => '000000'],
                    ],
                ],
            ]);
            $rowNum++;
        }

        // Bottom Note
        $sheet->setCellValue('A7', 'Nb : Mohon data dalam format excel');
        $sheet->getStyle('A7')->getFont()->setItalic(true);

        $sheet->getRowDimension(1)->setRowHeight(30);
        $sheet->getRowDimension(2)->setRowHeight(20);

        foreach (range('A', 'L') as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }

        $writer   = new Xlsx($spreadsheet);
        $fileName = 'template_import_tiang_fo.xlsx';

        return response()->streamDownload(function () use ($writer) {
            $writer->save('php://output');
        }, $fileName, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'Cache-Control' => 'max-age=0',
        ]);
    }

    // ─── IMPORT EXCEL PREVIEW ─────────────────────────────────────────────────
    public function importExcelPreview(Request $request)
    {
        $request->validate(
            ['file' => 'required|file|mimes:xlsx,xls,csv|max:10240'],
            ['file.mimes' => 'Format file harus .xlsx, .xls, atau .csv.']
        );

        try {
            $spreadsheet = IOFactory::load($request->file('file')->getRealPath());
            $rows = $spreadsheet->getActiveSheet()->toArray(null, true, true, true);

            if (count($rows) <= 1) {
                return response()->json(['success' => false, 'message' => 'File Excel kosong.'], 400);
            }

            // Determine if 12-column format (matching PDF example with provider) or old 9/10 column format
            $is12ColFormat = false;
            foreach ($rows as $rIndex => $rData) {
                if ($rIndex > 5) break;
                $rowStr = implode(' ', array_values($rData));
                if (stripos($rowStr, 'Nama Provider') !== false ||
                    (isset($rData['B']) && stripos($rData['B'], 'Provider') !== false)) {
                    $is12ColFormat = true;
                    break;
                }
            }

            $valid   = [];
            $invalid = [];
            $rowNum  = 0;
            $isHeader = true;

            foreach ($rows as $row) {
                $rowNum++;
                $rowStr = implode(' ', array_values($row));

                if (empty(trim($rowStr)) ||
                    stripos($rowStr, 'Site / Jaringan ID') !== false ||
                    stripos($rowStr, 'Derajat Desimal') !== false ||
                    stripos($rowStr, 'Mohon data') !== false ||
                    (trim($row['A'] ?? '') === 'No' && trim($row['B'] ?? '') === 'Nama Provider') ||
                    (trim($row['D'] ?? '') === 'Latitude' && trim($row['E'] ?? '') === 'Longitude') ||
                    (trim($row['A'] ?? '') === '...' || trim($row['B'] ?? '') === '...')) {
                    continue;
                }

                if ($is12ColFormat) {
                    $rawProvider = trim((string)($row['B'] ?? ''));
                    $rawSiteId   = trim((string)($row['C'] ?? ''));
                    $rawLat      = str_replace(['°', ' '], '', trim((string)($row['D'] ?? '')));
                    $rawLng      = str_replace(['°', ' '], '', trim((string)($row['E'] ?? '')));
                    $rawBentang  = str_replace(['m', ' ', ','], ['', '', '.'], trim((string)($row['F'] ?? '')));
                    $rawTiang    = trim((string)($row['G'] ?? ''));
                    $rawTipe     = trim((string)($row['H'] ?? ''));
                    $rawCore     = trim((string)($row['I'] ?? ''));
                    $rawDiameter = str_replace(['mm', ' ', ','], ['', '', '.'], trim((string)($row['J'] ?? '')));
                    $rawWarna    = trim((string)($row['K'] ?? ''));
                    $rawKet      = trim((string)($row['L'] ?? ''));

                    if ($rawSiteId === '' && $rawLat === '' && $rawLng === '') continue;

                    $errors = [];
                    if ($rawSiteId === '') $errors[] = 'Site / Jaringan ID wajib';
                    if (!is_numeric($rawLat) || $rawLat < -90 || $rawLat > 90) $errors[] = 'Latitude tidak valid';
                    if (!is_numeric($rawLng) || $rawLng < -180 || $rawLng > 180) $errors[] = 'Longitude tidak valid';

                    $parsed = [
                        'row_num'              => $rowNum,
                        'nama_provider'        => $rawProvider ?: '-',
                        'jaringan_id'          => $rawSiteId ?: 'UNKNOWN-' . $rowNum,
                        'latitude'             => is_numeric($rawLat) ? (float)$rawLat : 0,
                        'longitude'            => is_numeric($rawLng) ? (float)$rawLng : 0,
                        'panjang_bentang'      => is_numeric($rawBentang) ? (float)$rawBentang : 0,
                        'jumlah_tiang'         => is_numeric($rawTiang) ? (int)$rawTiang : 0,
                        'tipe_jaringan'        => (strcasecmp($rawTipe, 'Ducting') === 0) ? 'Ducting' : 'Udara',
                        'jumlah_core'          => is_numeric($rawCore) ? (int)$rawCore : 0,
                        'diameter_kabel'       => is_numeric($rawDiameter) ? (float)$rawDiameter : 0,
                        'warna_pengenal_tiang' => $rawWarna ?: '-',
                        'keterangan'           => $rawKet ?: '-',
                    ];

                    if (empty($errors)) {
                        $valid[] = $parsed;
                    } else {
                        $parsed['errors'] = implode(', ', $errors);
                        $invalid[] = $parsed;
                    }
                } else {
                    if ($isHeader) { $isHeader = false; continue; }

                    $fields = ['jaringan_id','latitude','longitude','panjang_bentang','jumlah_tiang','tipe_jaringan','jumlah_core','diameter_kabel','warna_pengenal_tiang'];
                    $cols   = ['A','B','C','D','E','F','G','H','I'];
                    $d = [];
                    foreach ($fields as $i => $f) {
                        $d[$f] = trim((string)($row[$cols[$i]] ?? ''));
                    }

                    if ($d['jaringan_id'] === '' && $d['latitude'] === '' && $d['longitude'] === '') continue;

                    $errors = [];
                    if ($d['jaringan_id'] === '') $errors[] = 'Jaringan ID wajib';
                    if (!is_numeric($d['latitude']) || $d['latitude'] < -90 || $d['latitude'] > 90) $errors[] = 'Latitude tidak valid';
                    if (!is_numeric($d['longitude']) || $d['longitude'] < -180 || $d['longitude'] > 180) $errors[] = 'Longitude tidak valid';

                    $parsed = [
                        'row_num'              => $rowNum,
                        'nama_provider'        => '-',
                        'jaringan_id'          => $d['jaringan_id'] ?: 'UNKNOWN-' . $rowNum,
                        'latitude'             => is_numeric($d['latitude']) ? (float)$d['latitude'] : 0,
                        'longitude'            => is_numeric($d['longitude']) ? (float)$d['longitude'] : 0,
                        'panjang_bentang'      => is_numeric($d['panjang_bentang']) ? (float)$d['panjang_bentang'] : 0,
                        'jumlah_tiang'         => is_numeric($d['jumlah_tiang']) ? (int)$d['jumlah_tiang'] : 0,
                        'tipe_jaringan'        => (strcasecmp($d['tipe_jaringan'], 'Ducting') === 0) ? 'Ducting' : 'Udara',
                        'jumlah_core'          => is_numeric($d['jumlah_core']) ? (int)$d['jumlah_core'] : 0,
                        'diameter_kabel'       => is_numeric($d['diameter_kabel']) ? (float)$d['diameter_kabel'] : 0,
                        'warna_pengenal_tiang' => $d['warna_pengenal_tiang'] ?: '-',
                        'keterangan'           => '-',
                    ];

                    if (empty($errors)) {
                        $valid[] = $parsed;
                    } else {
                        $parsed['errors'] = implode(', ', $errors);
                        $invalid[] = $parsed;
                    }
                }
            }

            return response()->json([
                'success'       => true,
                'valid_count'   => count($valid),
                'invalid_count' => count($invalid),
                'valid_rows'    => $valid,
                'invalid_rows'  => $invalid,
            ]);

        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Gagal membaca file: ' . $e->getMessage()], 500);
        }
    }

    // ─── IMPORT EXCEL CONFIRM ─────────────────────────────────────────────────
    public function importExcelConfirm(Request $request)
    {
        $rows = $request->json('rows', []);
        if (empty($rows)) {
            return response()->json(['success' => false, 'message' => 'Tidak ada data valid.'], 400);
        }

        DB::beginTransaction();
        try {
            $now     = now();
            $inserted = 0;

            foreach (array_chunk($rows, 100) as $chunk) {
                $batch = [];
                foreach ($chunk as $row) {
                    $batch[] = $this->rowToDbArray($row, $now);
                }
                DB::table('tiang_fo')->insert($batch);
                $inserted += count($batch);
            }

            DB::commit();

            Activity::create([
                'actor'  => auth()->user()->name ?? 'Admin',
                'action' => 'Import ' . $inserted . ' Data Tiang FO dari Excel',
                'icon'   => 'file-import',
            ]);

            return response()->json(['success' => true, 'message' => "Berhasil menyimpan {$inserted} Data Tiang FO!"]);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['success' => false, 'message' => 'Gagal menyimpan: ' . $e->getMessage()], 500);
        }
    }

    // ─── PRIVATE HELPERS ──────────────────────────────────────────────────────
    private function applyDefaults(array &$data): void
    {
        $data['nama_provider']        = $data['nama_provider'] ?? '-';
        $data['jaringan_id']          = $data['jaringan_id'] ?? '-';
        $data['latitude']             = $data['latitude'] ?? 0;
        $data['longitude']            = $data['longitude'] ?? 0;
        $data['panjang_bentang']      = $data['panjang_bentang'] ?? 0;
        $data['jumlah_tiang']         = $data['jumlah_tiang'] ?? 0;
        $data['tipe_jaringan']        = (isset($data['tipe_jaringan']) && in_array($data['tipe_jaringan'], ['Udara', 'Ducting']))
                                        ? $data['tipe_jaringan'] : 'Udara';
        $data['jumlah_core']          = $data['jumlah_core'] ?? 0;
        $data['diameter_kabel']       = $data['diameter_kabel'] ?? 0;
        $data['warna_pengenal_tiang'] = $data['warna_pengenal_tiang'] ?? '-';
        $data['keterangan']           = $data['keterangan'] ?? '-';
    }

    private function rowToDbArray(array $row, $now): array
    {
        $d = [
            'nama_provider'        => $row['nama_provider'] ?? '-',
            'jaringan_id'          => $row['jaringan_id'] ?? '-',
            'latitude'             => (float)($row['latitude'] ?? 0),
            'longitude'            => (float)($row['longitude'] ?? 0),
            'panjang_bentang'      => (float)($row['panjang_bentang'] ?? 0),
            'jumlah_tiang'         => (int)($row['jumlah_tiang'] ?? 0),
            'tipe_jaringan'        => in_array($row['tipe_jaringan'] ?? '', ['Udara','Ducting']) ? $row['tipe_jaringan'] : 'Udara',
            'jumlah_core'          => (int)($row['jumlah_core'] ?? 0),
            'diameter_kabel'       => (float)($row['diameter_kabel'] ?? 0),
            'warna_pengenal_tiang' => $row['warna_pengenal_tiang'] ?? '-',
            'keterangan'           => $row['keterangan'] ?? '-',
            'created_at'           => $now,
            'updated_at'           => $now,
        ];
        $d['deskripsi'] = TiangFo::buildDeskripsi($d);
        return $d;
    }

    private function getExcelHeaders(): array
    {
        return [
            'Nama Provider', 'Site / Jaringan ID', 'Latitude', 'Longitude',
            'Panjang Bentang (m)', 'Jumlah Tiang', 'Tipe Jaringan',
            'Jumlah Core', 'Diameter Kabel (mm)', 'Warna Pengenal Tiang', 'Keterangan',
        ];
    }

    private function itemToRow(TiangFo $item): array
    {
        return [
            $item->nama_provider,
            $item->jaringan_id,
            $item->latitude,
            $item->longitude,
            $item->panjang_bentang,
            $item->jumlah_tiang,
            $item->tipe_jaringan,
            $item->jumlah_core,
            $item->diameter_kabel,
            $item->warna_pengenal_tiang,
            $item->keterangan,
        ];
    }
}
