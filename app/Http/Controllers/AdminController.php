<?php

namespace App\Http\Controllers;

use App\Models\Place;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

use Illuminate\Support\Facades\DB; //

use Illuminate\Http\Request;

use Illuminate\Validation\Rules\Password;

class AdminController extends Controller
{
    public function index()
    {
        $admins = User::where('role', 'admin')->get();
        return view('manajemenuser.index', compact('admins'));
    }
    public function getChartData()
    {
        // Ambil jumlah lokasi per bulan
        $data = DB::table('places')
            ->selectRaw('MONTH(tanggal_survei) as bulan, COUNT(*) as total')
            ->groupBy('bulan')
            ->orderBy('bulan')
            ->get();

        // Mapping ke format untuk Chart.js
        $labels = [];
        $totals = [];

        foreach ($data as $row) {
            $labels[] = date("M", mktime(0, 0, 0, $row->bulan, 1)); // Jan, Feb, Mar
            $totals[] = $row->total;
        }

        return response()->json([
            'labels' => $labels,
            'data' => $totals
        ]);
    }
    public function create()
    {
        return view('manajemenuser.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email',
            'password' => [
                'required',
                'string',
                Password::min(8)
                    ->mixedCase()
                    ->numbers()
                    ->symbols()
            ],
        ], [
            'password' => 'Password harus minimal 8 karakter dan mengandung huruf besar, huruf kecil, angka, serta simbol.',
            'name.required' => 'Nama lengkap wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.unique' => 'Alamat email sudah terdaftar dalam sistem.',
        ]);

        User::create([
            'name'     => $validated['name'],
            'email'    => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role'     => 'admin',
        ]);

        return redirect()->route('admin.index')->with('success', 'Admin berhasil ditambahkan.');
    }

    public function edit(User $admin)
    {
        return view('manajemenuser.edit', compact('admin'));
    }

    public function update(Request $request, $id)
    {
        $admin = User::findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $admin->id,
            'password' => [
                'nullable',
                'string',
                Password::min(8)
                    ->mixedCase()
                    ->numbers()
                    ->symbols()
            ],
        ], [
            'password' => 'Password harus minimal 8 karakter dan mengandung huruf besar, huruf kecil, angka, serta simbol.',
            'name.required' => 'Nama lengkap wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.unique' => 'Alamat email sudah digunakan oleh pengguna lain.',
        ]);

        // Kalau password diisi → hash baru
        if ($request->filled('password')) {
            $validated['password'] = Hash::make($request->password);
        } else {
            unset($validated['password']); // jangan ubah password
        }

        $admin->update($validated);

        return redirect()->route('admin.index')->with('success', 'Admin berhasil diperbarui.');
    }


    public function destroy($id)
    {
        $admin = User::findOrFail($id);

        // Hitung jumlah admin yang masih ada
        $totalAdmins = User::where('role', 'admin')->count();

        // Cegah hapus kalau ini adalah admin terakhir
        if ($totalAdmins <= 1) {
            return redirect()->back()->with('error', 'Minimal harus ada satu admin. Tidak bisa menghapus admin terakhir.');
        }

        $admin->delete();

        return redirect()->route('admin.index')->with('success', 'Admin berhasil dihapus.');
    }
}
