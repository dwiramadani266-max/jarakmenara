<?php

namespace App\Http\Controllers;

use App\Imports\LokasiImport;
use Maatwebsite\Excel\Facades\Excel;

use Illuminate\Http\Request;

class ImportController extends Controller
{
    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:xlsx,xls,csv'
        ]);

        Excel::import(new LokasiImport, $request->file('file'));

        return redirect()->back()->with('success', 'Data berhasil diimport!');
    }
    public function showForm()
    {
        return view('lokasi.import'); // misalnya file view-nya: resources/views/lokasi/import.blade.php
    }
}
