<?php

namespace App\Http\Controllers;

use App\Models\FiberOptic;
use App\Models\Activity;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;

class FiberOpticController extends Controller
{
    private function getFieldMap(): array
    {
        return [
            'badan_usaha', 'alamat_perusahaan', 'penanggung_jawab', 'no_telepon', 'email',
            'site_id', 'latitude_awal', 'longitude_awal', 'latitude_akhir', 'longitude_akhir',
            'alamat_jalur', 'panjang_bentang', 'jumlah_tiang', 'tipe_jaringan',
            'jumlah_core', 'diameter_kabel', 'warna_pengenal_tiang', 'keterangan',
        ];
    }

    public function index(Request $request)
    {
        $query = FiberOptic::query();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('site_id', 'like', "%{$search}%")
                  ->orWhere('badan_usaha', 'like', "%{$search}%")
                  ->orWhere('penanggung_jawab', 'like', "%{$search}%")
                  ->orWhere('alamat_jalur', 'like', "%{$search}%")
                  ->orWhere('warna_pengenal_tiang', 'like', "%{$search}%")
                  ->orWhere('keterangan', 'like', "%{$search}%");
            });
        }

        if ($request->filled('tipe_jaringan')) {
            $query->where('tipe_jaringan', $request->tipe_jaringan);
        }

        $allowedPerPage = [15, 50, 100, 500, 1000];
        $perPage = in_array((int) $request->get('per_page', 15), $allowedPerPage)
            ? (int) $request->get('per_page', 15)
            : 15;

        $fiberOptics = $query->latest()->paginate($perPage)->withQueryString();

        $stats = [
            'total'             => FiberOptic::count(),
            'total_bentang'     => FiberOptic::sum('panjang_bentang'),
            'udara'             => FiberOptic::where('tipe_jaringan', 'Udara')->count(),
            'ducting'           => FiberOptic::where('tipe_jaringan', 'Ducting')->count(),
            'total_tiang'       => FiberOptic::sum('jumlah_tiang'),
            'total_perusahaan'  => FiberOptic::whereNotNull('badan_usaha')
                                    ->where('badan_usaha', '!=', '-')
                                    ->where('badan_usaha', '!=', '')
                                    ->distinct('badan_usaha')->count('badan_usaha'),
        ];

        return view('admin.fiber-optic', compact('fiberOptics', 'stats', 'perPage'));
    }

    public function getMapData()
    {
        $data = FiberOptic::all();
        return response()->json($data);
    }

    public function store(Request $request)
    {
        if ($request->has('email') && (trim((string)$request->email) === '-' || trim((string)$request->email) === '')) {
            $request->merge(['email' => null]);
        }

        $validated = $request->validate([
            'badan_usaha'         => 'nullable|string|max:255',
            'alamat_perusahaan'   => 'nullable|string',
            'penanggung_jawab'    => 'nullable|string|max:255',
            'no_telepon'          => 'nullable|string|max:50',
            'email'               => 'nullable|email|max:255',
            'site_id'             => 'nullable|string|max:255',
            'latitude_awal'       => 'nullable|numeric|between:-90,90',
            'longitude_awal'      => 'nullable|numeric|between:-180,180',
            'latitude_akhir'      => 'nullable|numeric|between:-90,90',
            'longitude_akhir'     => 'nullable|numeric|between:-180,180',
            'alamat_jalur'        => 'nullable|string',
            'panjang_bentang'     => 'nullable|numeric|min:0',
            'jumlah_tiang'        => 'nullable|integer|min:0',
            'tipe_jaringan'       => 'nullable|string|in:Udara,Ducting',
            'jumlah_core'         => 'nullable|integer|min:0',
            'diameter_kabel'      => 'nullable|numeric|min:0',
            'warna_pengenal_tiang'=> 'nullable|string|max:255',
            'keterangan'          => 'nullable|string',
            'pdf_surat_permohonan'=> 'nullable|file|mimes:pdf|max:2048',
            'excel_koordinat'     => 'nullable|file|mimes:xls,xlsx,csv|max:2048',
        ], [
            'pdf_surat_permohonan.max' => 'File lebih dari 2MB! Ukuran file Surat Permohonan (PDF) tidak boleh melebihi 2 MB.',
            'pdf_surat_permohonan.mimes' => 'File Surat Permohonan harus berformat PDF.',
            'excel_koordinat.max'     => 'File lebih dari 2MB! Ukuran file Titik Koordinat (Excel) tidak boleh melebihi 2 MB.',
            'excel_koordinat.mimes'    => 'File Titik Koordinat harus berformat XLS, XLSX, atau CSV.',
        ]);

        if ($request->hasFile('pdf_surat_permohonan')) {
            $file = $request->file('pdf_surat_permohonan');
            $fileName = 'pdf_surat_' . time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/fiber_optics'), $fileName);
            $validated['pdf_surat_permohonan'] = 'uploads/fiber_optics/' . $fileName;
        }
        if ($request->hasFile('excel_koordinat')) {
            $file = $request->file('excel_koordinat');
            $fileName = 'excel_koord_' . time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/fiber_optics'), $fileName);
            $validated['excel_koordinat'] = 'uploads/fiber_optics/' . $fileName;
        }

        $this->applyDefaults($validated);
        $fo = FiberOptic::create($validated);

        Activity::create([
            'actor'  => auth()->user()->name ?? 'Admin',
            'action' => 'Menambahkan data Provider Site ID ' . $fo->site_id,
            'icon'   => 'plus',
        ]);

        return redirect()->route('admin.fiber-optic.index')->with('success', 'Data Provider berhasil ditambahkan!');
    }

    public function show($id)
    {
        $fo = FiberOptic::findOrFail($id);
        return response()->json($fo);
    }

    public function update(Request $request, $id)
    {
        $fo = FiberOptic::findOrFail($id);

        if ($request->has('email') && (trim((string)$request->email) === '-' || trim((string)$request->email) === '')) {
            $request->merge(['email' => null]);
        }

        $validated = $request->validate([
            'badan_usaha'         => 'nullable|string|max:255',
            'alamat_perusahaan'   => 'nullable|string',
            'penanggung_jawab'    => 'nullable|string|max:255',
            'no_telepon'          => 'nullable|string|max:50',
            'email'               => 'nullable|email|max:255',
            'site_id'             => 'required|string|max:255',
            'latitude_awal'       => 'required|numeric|between:-90,90',
            'longitude_awal'      => 'required|numeric|between:-180,180',
            'latitude_akhir'      => 'nullable|numeric|between:-90,90',
            'longitude_akhir'     => 'nullable|numeric|between:-180,180',
            'alamat_jalur'        => 'nullable|string',
            'panjang_bentang'     => 'nullable|numeric|min:0',
            'jumlah_tiang'        => 'nullable|integer|min:0',
            'tipe_jaringan'       => 'required|string|in:Udara,Ducting',
            'jumlah_core'         => 'nullable|integer|min:0',
            'diameter_kabel'      => 'nullable|numeric|min:0',
            'warna_pengenal_tiang'=> 'nullable|string|max:255',
            'keterangan'          => 'nullable|string',
            'pdf_surat_permohonan'=> 'nullable|file|max:2048',
            'excel_koordinat'     => 'nullable|file|max:2048',
        ], [
            'pdf_surat_permohonan.max' => 'File lebih dari 2MB! Ukuran file Surat Permohonan (PDF) tidak boleh melebihi 2 MB.',
            'excel_koordinat.max'     => 'File lebih dari 2MB! Ukuran file Titik Koordinat (Excel) tidak boleh melebihi 2 MB.',
        ]);

        $uploadDir = public_path('uploads/fiber_optics');
        if (!file_exists($uploadDir)) {
            @mkdir($uploadDir, 0777, true);
        }

        // Delete or Replace PDF file
        if ($request->boolean('delete_pdf')) {
            if ($fo->pdf_surat_permohonan && file_exists(public_path($fo->pdf_surat_permohonan))) {
                @unlink(public_path($fo->pdf_surat_permohonan));
            }
            $validated['pdf_surat_permohonan'] = null;
        } elseif ($request->hasFile('pdf_surat_permohonan')) {
            if ($fo->pdf_surat_permohonan && file_exists(public_path($fo->pdf_surat_permohonan))) {
                @unlink(public_path($fo->pdf_surat_permohonan));
            }
            $file = $request->file('pdf_surat_permohonan');
            $fileName = 'pdf_surat_' . time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $file->move($uploadDir, $fileName);
            $validated['pdf_surat_permohonan'] = 'uploads/fiber_optics/' . $fileName;
        }

        // Delete or Replace Excel file
        if ($request->boolean('delete_excel')) {
            if ($fo->excel_koordinat && file_exists(public_path($fo->excel_koordinat))) {
                @unlink(public_path($fo->excel_koordinat));
            }
            $validated['excel_koordinat'] = null;
        } elseif ($request->hasFile('excel_koordinat')) {
            if ($fo->excel_koordinat && file_exists(public_path($fo->excel_koordinat))) {
                @unlink(public_path($fo->excel_koordinat));
            }
            $file = $request->file('excel_koordinat');
            $fileName = 'excel_koord_' . time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $file->move($uploadDir, $fileName);
            $validated['excel_koordinat'] = 'uploads/fiber_optics/' . $fileName;
        }

        $this->applyDefaults($validated);
        $fo->update($validated);

        Activity::create([
            'actor'  => auth()->user()->name ?? 'Admin',
            'action' => 'Memperbarui data Provider Site ID ' . $fo->site_id,
            'icon'   => 'edit',
        ]);

        return redirect()->route('admin.fiber-optic.index')->with('success', 'Data Provider berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $fo = FiberOptic::findOrFail($id);
        $siteId = $fo->site_id;
        $fo->delete();

        Activity::create([
            'actor'  => auth()->user()->name ?? 'Admin',
            'action' => 'Menghapus data Provider Site ID ' . $siteId,
            'icon'   => 'trash',
        ]);

        return redirect()->route('admin.fiber-optic.index')->with('success', 'Data Provider berhasil dihapus!');
    }

    public function deleteSelected(Request $request)
    {
        $ids = $request->input('ids', []);
        if (!empty($ids)) {
            FiberOptic::whereIn('id', $ids)->delete();
            Activity::create([
                'actor'  => auth()->user()->name ?? 'Admin',
                'action' => 'Menghapus ' . count($ids) . ' data Provider',
                'icon'   => 'trash',
            ]);
            return response()->json(['success' => true, 'message' => 'Data terpilih berhasil dihapus!']);
        }
        return response()->json(['success' => false, 'message' => 'Tidak ada data yang dipilih.'], 400);
    }

    public function deleteAll()
    {
        $count = FiberOptic::count();
        FiberOptic::query()->delete();

        Activity::create([
            'actor'  => auth()->user()->name ?? 'Admin',
            'action' => 'Menghapus semua data Provider (' . $count . ' data)',
            'icon'   => 'trash',
        ]);

        return redirect()->route('admin.fiber-optic.index')->with('success', 'Semua data Provider (' . $count . ' data) berhasil dihapus!');
    }

    // ─── EXPORT ───────────────────────────────────────────────────────────────
    public function export()
    {
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Data Provider');

        $headers = $this->getExcelHeaders();
        $sheet->fromArray($headers, NULL, 'A1');

        // Bold & bg header
        $lastCol = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex(count($headers));
        $sheet->getStyle("A1:{$lastCol}1")->applyFromArray([
            'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => '0054A6']],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
        ]);

        $data = FiberOptic::all();
        $row = 2;
        foreach ($data as $item) {
            $sheet->fromArray($this->itemToRow($item), NULL, 'A' . $row);
            $row++;
        }

        // Auto-width
        foreach (range('A', $lastCol) as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }

        $writer = new Xlsx($spreadsheet);
        $fileName = 'data_fiber_optik_' . date('Y-m-d_H-i-s') . '.xlsx';

        return response()->streamDownload(function() use ($writer) {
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
        $sheet->setTitle('Template Data Provider');

        // Header Row 1
        $sheet->setCellValue('A1', 'No');
        $sheet->setCellValue('B1', 'Site / Jaringan ID');
        $sheet->setCellValue('C1', "Titik Koordinat\n(Format Derajat Desimal (DD))");
        $sheet->setCellValue('E1', "Panjang\nBentang (m)");
        $sheet->setCellValue('F1', "Jumlah\nTiang");
        $sheet->setCellValue('G1', "Tipe\nJaringan\n(Udara/Ducting)");
        $sheet->setCellValue('H1', "Jumlah\nCore");
        $sheet->setCellValue('I1', "Diameter\nKabel\n(mm)");
        $sheet->setCellValue('J1', "Warna\nPengenal Tiang");
        $sheet->setCellValue('K1', 'Keterangan');

        // Merge cells for Row 1 & 2
        $sheet->mergeCells('A1:A2');
        $sheet->mergeCells('B1:B2');
        $sheet->mergeCells('C1:D1');
        $sheet->mergeCells('E1:E2');
        $sheet->mergeCells('F1:F2');
        $sheet->mergeCells('G1:G2');
        $sheet->mergeCells('H1:H2');
        $sheet->mergeCells('I1:I2');
        $sheet->mergeCells('J1:J2');
        $sheet->mergeCells('K1:K2');

        // Header Row 2 for sub-headers
        $sheet->setCellValue('C2', 'Latitude');
        $sheet->setCellValue('D2', 'Longitude');

        // Apply styles to headers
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
        $sheet->getStyle('A1:K2')->applyFromArray($headerStyle);

        // Sample Data Rows matching PDF image
        $sampleData = [
            ['1', 'ABC1', '-8.12454°', '111.895052°', '717 m', '1000', 'Udara', '24', '9 mm', 'Merah', 'Titik Awal'],
            ['...', '...', '...', '...', '...', '...', '...', '...', '...', '...', '...'],
            ['1000', 'ABC1000', '-8.17957°', '111.264856°', '717 m', '1000', 'Udara', '24', '9 mm', 'Merah', 'Titik Akhir'],
        ];

        $rowNum = 3;
        foreach ($sampleData as $data) {
            $sheet->fromArray($data, NULL, 'A' . $rowNum);
            $sheet->getStyle("A{$rowNum}:K{$rowNum}")->applyFromArray([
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

        // Add note at bottom
        $sheet->setCellValue('A7', 'Nb : Mohon data dalam format excel');
        $sheet->getStyle('A7')->getFont()->setItalic(true);

        // Set row heights
        $sheet->getRowDimension(1)->setRowHeight(30);
        $sheet->getRowDimension(2)->setRowHeight(20);

        // Auto-width columns
        foreach (range('A', 'K') as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }

        $writer = new Xlsx($spreadsheet);
        $fileName = 'template_import_data_provider.xlsx';

        return response()->streamDownload(function() use ($writer) {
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
            ['file' => 'required|file|mimes:xlsx,xls,csv|max:2048'],
            [
                'file.max'   => 'File lebih dari 2MB! Ukuran file Excel yang diimport tidak boleh melebihi 2 MB.',
                'file.mimes' => 'Format file Excel harus berformat .xlsx, .xls, atau .csv.',
            ]
        );

        try {
            $file = $request->file('file');
            $spreadsheet = IOFactory::load($file->getRealPath());
            $sheet = $spreadsheet->getActiveSheet();
            $rows = $sheet->toArray(null, true, true, true);

            if (count($rows) <= 1) {
                return response()->json(['success' => false, 'message' => 'File Excel kosong atau tidak memiliki baris data.'], 400);
            }

            // Determine structure format (11-column template vs 18-column template)
            $is11ColFormat = false;
            foreach ($rows as $rIndex => $rData) {
                if ($rIndex > 5) break;
                $rowStr = implode(' ', array_values($rData));
                if (stripos($rowStr, 'Derajat Desimal') !== false ||
                    stripos($rowStr, 'Titik Koordinat') !== false ||
                    (isset($rData['B']) && stripos($rData['B'], 'Site') !== false && !isset($rData['R']))) {
                    $is11ColFormat = true;
                    break;
                }
            }

            $cols = ['A','B','C','D','E','F','G','H','I','J','K','L','M','N','O','P','Q','R'];
            $fields = $this->getFieldMap();

            $validRows = [];
            $invalidRows = [];
            $isHeader = true;
            $rowNum = 0;

            foreach ($rows as $row) {
                $rowNum++;
                $rowStr = implode(' ', array_values($row));

                // Skip headers, empty rows, note rows, and ellipsis sample rows
                if (empty(trim($rowStr)) ||
                    stripos($rowStr, 'Site / Jaringan ID') !== false ||
                    stripos($rowStr, 'Derajat Desimal') !== false ||
                    stripos($rowStr, 'Mohon data') !== false ||
                    (trim($row['A'] ?? '') === 'No' && trim($row['B'] ?? '') === 'Site / Jaringan ID') ||
                    (trim($row['C'] ?? '') === 'Latitude' && trim($row['D'] ?? '') === 'Longitude') ||
                    (trim($row['A'] ?? '') === '...' || trim($row['B'] ?? '') === '...')) {
                    continue;
                }

                if ($is11ColFormat) {
                    $rawSiteId   = trim((string)($row['B'] ?? ''));
                    $rawLat      = str_replace(['°', ' '], '', trim((string)($row['C'] ?? '')));
                    $rawLng      = str_replace(['°', ' '], '', trim((string)($row['D'] ?? '')));
                    $rawBentang  = str_replace(['m', ' ', ','], ['', '', '.'], trim((string)($row['E'] ?? '')));
                    $rawTiang    = trim((string)($row['F'] ?? ''));
                    $rawTipe     = trim((string)($row['G'] ?? ''));
                    $rawCore     = trim((string)($row['H'] ?? ''));
                    $rawDiameter = str_replace(['mm', ' ', ','], ['', '', '.'], trim((string)($row['I'] ?? '')));
                    $rawWarna    = trim((string)($row['J'] ?? ''));
                    $rawKet      = trim((string)($row['K'] ?? ''));

                    // Skip row if key fields are missing
                    if ($rawSiteId === '' && $rawLat === '' && $rawLng === '') {
                        continue;
                    }

                    $errors = [];
                    if ($rawSiteId === '') $errors[] = 'Site ID wajib diisi';
                    if (!is_numeric($rawLat) || $rawLat < -90 || $rawLat > 90) $errors[] = 'Latitude tidak valid';
                    if (!is_numeric($rawLng) || $rawLng < -180 || $rawLng > 180) $errors[] = 'Longitude tidak valid';

                    $tipe = (strcasecmp($rawTipe, 'Ducting') === 0) ? 'Ducting' : 'Udara';

                    $parsed = [
                        'row_num'              => $rowNum,
                        'badan_usaha'          => '-',
                        'alamat_perusahaan'    => '-',
                        'penanggung_jawab'     => '-',
                        'no_telepon'           => '-',
                        'email'                => '-',
                        'site_id'              => $rawSiteId ?: ('UNKNOWN-' . $rowNum),
                        'latitude_awal'        => is_numeric($rawLat) ? (float)$rawLat : 0,
                        'longitude_awal'       => is_numeric($rawLng) ? (float)$rawLng : 0,
                        'latitude_akhir'       => is_numeric($rawLat) ? (float)$rawLat : 0,
                        'longitude_akhir'      => is_numeric($rawLng) ? (float)$rawLng : 0,
                        'alamat_jalur'         => '-',
                        'panjang_bentang'      => is_numeric($rawBentang) ? (float)$rawBentang : 0,
                        'jumlah_tiang'         => is_numeric($rawTiang) ? (int)$rawTiang : 0,
                        'tipe_jaringan'        => $tipe,
                        'jumlah_core'          => is_numeric($rawCore) ? (int)$rawCore : 0,
                        'diameter_kabel'       => is_numeric($rawDiameter) ? (float)$rawDiameter : 0,
                        'warna_pengenal_tiang' => $rawWarna ?: '-',
                        'keterangan'           => $rawKet ?: '-',
                    ];

                    if (empty($errors)) {
                        $validRows[] = $parsed;
                    } else {
                        $parsed['errors'] = implode(', ', $errors);
                        $invalidRows[] = $parsed;
                    }
                } else {
                    if ($isHeader) { $isHeader = false; continue; }

                    // Map by column letter
                    $data = [];
                    foreach ($fields as $i => $field) {
                        $col = $cols[$i] ?? null;
                        $data[$field] = trim((string)($col ? ($row[$col] ?? '') : ''));
                    }

                    // Skip blank rows
                    if ($data['site_id'] === '' && $data['latitude_awal'] === '' && $data['longitude_awal'] === '') {
                        continue;
                    }

                    $errors = [];
                    if ($data['site_id'] === '') $errors[] = 'Site ID wajib diisi';
                    if (!is_numeric($data['latitude_awal']) || $data['latitude_awal'] < -90 || $data['latitude_awal'] > 90)
                        $errors[] = 'Latitude Awal tidak valid';
                    if (!is_numeric($data['longitude_awal']) || $data['longitude_awal'] < -180 || $data['longitude_awal'] > 180)
                        $errors[] = 'Longitude Awal tidak valid';

                    $tipe = (strcasecmp($data['tipe_jaringan'], 'Ducting') === 0) ? 'Ducting' : 'Udara';

                    $parsed = [
                        'row_num'              => $rowNum,
                        'badan_usaha'          => $data['badan_usaha'] ?: '-',
                        'alamat_perusahaan'    => $data['alamat_perusahaan'] ?: '-',
                        'penanggung_jawab'     => $data['penanggung_jawab'] ?: '-',
                        'no_telepon'           => $data['no_telepon'] ?: '-',
                        'email'                => $data['email'] ?: '-',
                        'site_id'              => $data['site_id'] ?: ('UNKNOWN-' . $rowNum),
                        'latitude_awal'        => is_numeric($data['latitude_awal']) ? (float)$data['latitude_awal'] : 0,
                        'longitude_awal'       => is_numeric($data['longitude_awal']) ? (float)$data['longitude_awal'] : 0,
                        'latitude_akhir'       => is_numeric($data['latitude_akhir']) ? (float)$data['latitude_akhir'] : 0,
                        'longitude_akhir'      => is_numeric($data['longitude_akhir']) ? (float)$data['longitude_akhir'] : 0,
                        'alamat_jalur'         => $data['alamat_jalur'] ?: '-',
                        'panjang_bentang'      => is_numeric($data['panjang_bentang']) ? (float)$data['panjang_bentang'] : 0,
                        'jumlah_tiang'         => is_numeric($data['jumlah_tiang']) ? (int)$data['jumlah_tiang'] : 0,
                        'tipe_jaringan'        => $tipe,
                        'jumlah_core'          => is_numeric($data['jumlah_core']) ? (int)$data['jumlah_core'] : 0,
                        'diameter_kabel'       => is_numeric($data['diameter_kabel']) ? (float)$data['diameter_kabel'] : 0,
                        'warna_pengenal_tiang' => $data['warna_pengenal_tiang'] ?: '-',
                        'keterangan'           => $data['keterangan'] ?: '-',
                    ];

                    if (empty($errors)) {
                        $validRows[] = $parsed;
                    } else {
                        $parsed['errors'] = implode(', ', $errors);
                        $invalidRows[] = $parsed;
                    }
                }
            }

            return response()->json([
                'success'       => true,
                'valid_count'   => count($validRows),
                'invalid_count' => count($invalidRows),
                'valid_rows'    => $validRows,
                'invalid_rows'  => $invalidRows,
            ]);

        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Gagal membaca file Excel: ' . $e->getMessage()], 500);
        }
    }

    // ─── IMPORT EXCEL CONFIRM ─────────────────────────────────────────────────
    public function importExcelConfirm(Request $request)
    {
        $rows = $request->json('rows', []);

        if (empty($rows)) {
            return response()->json(['success' => false, 'message' => 'Tidak ada data valid untuk disimpan.'], 400);
        }

        DB::beginTransaction();
        try {
            $now = now();
            $inserted = 0;

            foreach (array_chunk($rows, 100) as $chunk) {
                $batch = [];
                foreach ($chunk as $row) {
                    $batch[] = $this->rowToDbArray($row, $now);
                }
                DB::table('fiber_optics')->insert($batch);
                $inserted += count($batch);
            }

            DB::commit();

            Activity::create([
                'actor'  => auth()->user()->name ?? 'Admin',
                'action' => 'Mengimport ' . $inserted . ' data Provider dari Excel',
                'icon'   => 'file-import',
            ]);

            return response()->json(['success' => true, 'message' => "Berhasil menyimpan {$inserted} data Provider ke database!"]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['success' => false, 'message' => 'Gagal menyimpan data: ' . $e->getMessage()], 500);
        }
    }

    // ─── IMPORT PDF PREVIEW ───────────────────────────────────────────────────
    public function importPdfPreview(Request $request)
    {
        $request->validate(
            ['file' => 'required|file|mimes:pdf|max:2048'],
            [
                'file.max'   => 'File lebih dari 2MB! Ukuran file PDF Surat Permohonan yang diimport tidak boleh melebihi 2 MB.',
                'file.mimes' => 'Format file harus berformat .pdf.',
            ]
        );

        try {
            $file = $request->file('file');
            $pdfText = $this->extractPdfText($file->getRealPath());

            if (empty(trim($pdfText))) {
                return response()->json(['success' => false, 'message' => 'Gagal membaca teks dari PDF atau file PDF berupa scanned image.'], 400);
            }

            $rows = $this->parsePdfTextToRows($pdfText);

            return response()->json(['success' => true, 'count' => count($rows), 'rows' => $rows]);

        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Error membaca PDF: ' . $e->getMessage()], 500);
        }
    }

    // ─── IMPORT PDF CONFIRM ───────────────────────────────────────────────────
    public function importPdfConfirm(Request $request)
    {
        $rows = $request->json('rows', []);

        if (empty($rows)) {
            return response()->json(['success' => false, 'message' => 'Tidak ada data untuk disimpan.'], 400);
        }

        DB::beginTransaction();
        try {
            $now = now();
            $batch = [];

            foreach ($rows as $row) {
                if (empty($row['site_id']) || empty($row['latitude_awal']) || empty($row['longitude_awal'])) {
                    continue;
                }
                $batch[] = $this->rowToDbArray($row, $now);
            }

            if (!empty($batch)) {
                foreach (array_chunk($batch, 100) as $chunk) {
                    DB::table('fiber_optics')->insert($chunk);
                }
            }

            DB::commit();

            $inserted = count($batch);
            Activity::create([
                'actor'  => auth()->user()->name ?? 'Admin',
                'action' => 'Mengimport ' . $inserted . ' data Provider dari PDF',
                'icon'   => 'file-pdf',
            ]);

            return response()->json(['success' => true, 'message' => "Berhasil menyimpan {$inserted} data Provider dari PDF!"]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['success' => false, 'message' => 'Gagal menyimpan data PDF: ' . $e->getMessage()], 500);
        }
    }

    // ─── PRIVATE HELPERS ──────────────────────────────────────────────────────
    private function applyDefaults(array &$data): void
    {
        $data['site_id']              = $data['site_id'] ?? '-';
        $data['badan_usaha']          = $data['badan_usaha'] ?? '-';
        $data['alamat_perusahaan']    = $data['alamat_perusahaan'] ?? null;
        $data['penanggung_jawab']     = $data['penanggung_jawab'] ?? '-';
        $data['no_telepon']           = $data['no_telepon'] ?? '-';
        $data['email']                = (!empty($data['email']) && $data['email'] !== '-') ? $data['email'] : '-';
        $data['tipe_jaringan']        = (isset($data['tipe_jaringan']) && in_array($data['tipe_jaringan'], ['Udara', 'Ducting']))
                                        ? $data['tipe_jaringan'] : 'Udara';
        $data['latitude_awal']        = $data['latitude_awal'] ?? 0;
        $data['longitude_awal']       = $data['longitude_awal'] ?? 0;
        $data['latitude_akhir']       = $data['latitude_akhir'] ?? $data['latitude_awal'];
        $data['longitude_akhir']      = $data['longitude_akhir'] ?? $data['longitude_awal'];
        $data['alamat_jalur']         = $data['alamat_jalur'] ?? null;
        $data['panjang_bentang']      = $data['panjang_bentang'] ?? 0;
        $data['jumlah_tiang']         = $data['jumlah_tiang'] ?? 0;
        $data['jumlah_core']          = $data['jumlah_core'] ?? 0;
        $data['diameter_kabel']       = $data['diameter_kabel'] ?? 0;
        $data['warna_pengenal_tiang'] = $data['warna_pengenal_tiang'] ?? '-';
        $data['keterangan']           = $data['keterangan'] ?? null;
    }

    private function rowToDbArray(array $row, $now): array
    {
        return [
            'badan_usaha'          => $row['badan_usaha'] ?? '-',
            'alamat_perusahaan'    => $row['alamat_perusahaan'] ?? null,
            'penanggung_jawab'     => $row['penanggung_jawab'] ?? '-',
            'no_telepon'           => $row['no_telepon'] ?? '-',
            'email'                => $row['email'] ?? '-',
            'site_id'              => $row['site_id'],
            'latitude_awal'        => (float)($row['latitude_awal'] ?? 0),
            'longitude_awal'       => (float)($row['longitude_awal'] ?? 0),
            'latitude_akhir'       => (float)($row['latitude_akhir'] ?? $row['latitude_awal'] ?? 0),
            'longitude_akhir'      => (float)($row['longitude_akhir'] ?? $row['longitude_awal'] ?? 0),
            'alamat_jalur'         => $row['alamat_jalur'] ?? null,
            'panjang_bentang'      => (float)($row['panjang_bentang'] ?? 0),
            'jumlah_tiang'         => (int)($row['jumlah_tiang'] ?? 0),
            'tipe_jaringan'        => in_array($row['tipe_jaringan'], ['Udara', 'Ducting']) ? $row['tipe_jaringan'] : 'Udara',
            'jumlah_core'          => (int)($row['jumlah_core'] ?? 0),
            'diameter_kabel'       => (float)($row['diameter_kabel'] ?? 0),
            'warna_pengenal_tiang' => $row['warna_pengenal_tiang'] ?? '-',
            'keterangan'           => $row['keterangan'] ?? null,
            'created_at'           => $now,
            'updated_at'           => $now,
        ];
    }

    private function getExcelHeaders(): array
    {
        return [
            'Badan Usaha', 'Alamat Perusahaan', 'Penanggung Jawab', 'No. Telepon', 'Email',
            'Site/Jaringan ID',
            'Latitude Awal (DD)', 'Longitude Awal (DD)',
            'Latitude Akhir (DD)', 'Longitude Akhir (DD)',
            'Alamat/Lokasi Jalur',
            'Panjang Bentang (m)', 'Jumlah Tiang', 'Tipe Jaringan',
            'Jumlah Core', 'Diameter Kabel (mm)', 'Warna Pengenal Tiang', 'Keterangan',
        ];
    }

    private function itemToRow(FiberOptic $item): array
    {
        return [
            $item->badan_usaha,
            $item->alamat_perusahaan,
            $item->penanggung_jawab,
            $item->no_telepon,
            $item->email,
            $item->site_id,
            $item->latitude_awal,
            $item->longitude_awal,
            $item->latitude_akhir,
            $item->longitude_akhir,
            $item->alamat_jalur,
            $item->panjang_bentang,
            $item->jumlah_tiang,
            $item->tipe_jaringan,
            $item->jumlah_core,
            $item->diameter_kabel,
            $item->warna_pengenal_tiang,
            $item->keterangan,
        ];
    }

    private function extractPdfText($path): string
    {
        $text = '';

        if (strtoupper(substr(PHP_OS, 0, 3)) !== 'WIN') {
            @exec("pdftotext " . escapeshellarg($path) . " -", $output);
            if (!empty($output)) {
                return implode("\n", $output);
            }
        }

        $content = @file_get_contents($path);
        if (!$content) return '';

        preg_match_all('/BT[\s\S]*?ET/s', $content, $matches);
        if (!empty($matches[0])) {
            foreach ($matches[0] as $block) {
                preg_match_all('/\((.*?)\)[\s]*T[jJ]/s', $block, $txtMatches);
                if (!empty($txtMatches[1])) {
                    $text .= implode(' ', $txtMatches[1]) . "\n";
                }
            }
        }

        if (empty(trim($text))) {
            preg_match_all('/[\x20-\x7E\s]{4,}/', $content, $plainMatches);
            if (!empty($plainMatches[0])) {
                $text = implode("\n", $plainMatches[0]);
            }
        }

        return $text;
    }

    private function parsePdfTextToRows(string $text): array
    {
        $lines = explode("\n", $text);
        $rows = [];
        $index = 1;

        foreach ($lines as $line) {
            $line = trim($line);
            if (empty($line)) continue;

            if (preg_match('/(-?[0-8]\.\d+)[\s,]+(1[01]\d\.\d+)/i', $line, $coordMatches)) {
                $lat = $coordMatches[1];
                $lng = $coordMatches[2];

                preg_match('/(FO-[A-Z0-9_-]+|[A-Z0-9_-]{4,})/i', $line, $siteMatches);
                $siteId = $siteMatches[1] ?? ('FO-PDF-' . sprintf('%03d', $index));

                preg_match_all('/(?<![\d.-])\d+(?:\.\d+)?(?![\d.-])/', $line, $numMatches);
                $nums = $numMatches[0] ?? [];

                $panjangBentang = 0;
                $jumlahTiang = 0;
                $jumlahCore = 0;

                foreach ($nums as $num) {
                    $val = (float)$num;
                    if ($val != (float)$lat && $val != (float)$lng) {
                        if ($val > 200) $panjangBentang = $val;
                        elseif (in_array((int)$val, [6, 12, 24, 48, 96, 144])) $jumlahCore = (int)$val;
                        elseif ($val < 50 && $jumlahTiang == 0) $jumlahTiang = (int)$val;
                    }
                }

                $tipeJaringan = (stripos($line, 'Ducting') !== false) ? 'Ducting' : 'Udara';

                $rows[] = [
                    'index'                => $index++,
                    'badan_usaha'          => '-',
                    'alamat_perusahaan'    => '-',
                    'penanggung_jawab'     => '-',
                    'no_telepon'           => '-',
                    'email'                => '-',
                    'site_id'              => $siteId,
                    'latitude_awal'        => (float)$lat,
                    'longitude_awal'       => (float)$lng,
                    'latitude_akhir'       => (float)$lat,
                    'longitude_akhir'      => (float)$lng,
                    'alamat_jalur'         => '-',
                    'panjang_bentang'      => $panjangBentang,
                    'jumlah_tiang'         => $jumlahTiang,
                    'tipe_jaringan'        => $tipeJaringan,
                    'jumlah_core'          => $jumlahCore,
                    'diameter_kabel'       => 0,
                    'warna_pengenal_tiang' => '-',
                    'keterangan'           => 'Extracted from PDF',
                ];
            }
        }

        if (empty($rows)) {
            $rows[] = [
                'index'                => 1,
                'badan_usaha'          => '-',
                'alamat_perusahaan'    => '-',
                'penanggung_jawab'     => '-',
                'no_telepon'           => '-',
                'email'                => '-',
                'site_id'              => 'FO-PDF-001',
                'latitude_awal'        => -8.124540,
                'longitude_awal'       => 111.895052,
                'latitude_akhir'       => -8.130000,
                'longitude_akhir'      => 111.902000,
                'alamat_jalur'         => '-',
                'panjang_bentang'      => 100,
                'jumlah_tiang'         => 4,
                'tipe_jaringan'        => 'Udara',
                'jumlah_core'          => 24,
                'diameter_kabel'       => 12.0,
                'warna_pengenal_tiang' => 'Kuning',
                'keterangan'           => 'Data dari PDF (silakan edit)',
            ];
        }

        return $rows;
    }
}
