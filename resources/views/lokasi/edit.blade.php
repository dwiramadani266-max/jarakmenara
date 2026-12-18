<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Data Lokasi - {{ $lokasi->provider ?? 'Menara' }}</title>
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    
    <!-- Scripts & Styles -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }
    </style>
</head>

<body class="bg-gray-50 text-gray-800 antialiased min-h-screen py-8 px-4 sm:px-6 lg:px-8">
    <div class="max-w-6xl mx-auto">
        
        @php
            $updateRoute = Route::has('admin.lokasi.update') ? route('admin.lokasi.update', $lokasi->id) : (Route::has('lokasi.update') ? route('lokasi.update', $lokasi->id) : '#');
            $backRoute = Route::has('admin.locations') ? route('admin.locations') : (Route::has('lokasi.index') ? route('lokasi.index') : '#');
        @endphp

        <!-- Form Edit Wrapper -->
        <form action="{{ $updateRoute }}" method="POST">
            @csrf
            @method('PUT')

            <!-- Header Section -->
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-8 bg-white p-6 rounded-xl shadow-sm border border-gray-100">
                <div class="flex items-center gap-3.5">
                    <div class="p-3 bg-brand-navy/10 text-brand-navy rounded-xl shadow-xs">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                        </svg>
                    </div>
                    <div>
                        <div class="flex items-center gap-3 flex-wrap">
                            <h1 class="text-2xl font-bold text-gray-900 tracking-tight">Edit Data Lokasi</h1>
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-brand-navy/10 text-brand-navy border border-brand-navy/20">
                                {{ $lokasi->provider ?? '-' }}
                            </span>
                        </div>
                        <p class="text-xs text-gray-500 mt-1">ID Lokasi: #{{ $lokasi->id }} &bull; Perbarui informasi data lokasi menara</p>
                    </div>
                </div>

                <div class="flex items-center gap-3">
                    <a href="{{ $backRoute }}" class="inline-flex items-center gap-2 px-4 py-2.5 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-brand-navy shadow-sm transition-all">
                        <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                        </svg>
                        Kembali
                    </a>
                </div>
            </div>

            <!-- Cards Layout Grid 2 Kolom di Layar Besar -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 items-start">

                <!-- Section 1: Informasi Provider -->
                <div class="bg-blue-50/50 rounded-xl shadow-sm border border-blue-200/60 border-l-4 border-l-brand-navy overflow-hidden hover:shadow-md transition-all duration-200">
                    <div class="bg-gradient-to-r from-blue-100 via-blue-100/80 to-blue-50 px-6 py-4 border-b border-blue-200/60 flex items-center gap-3">
                        <div class="p-2 rounded-full bg-white shadow-xs border border-gray-100 text-brand-navy shrink-0">
                            <i class="fas fa-building text-base"></i>
                        </div>
                        <div>
                            <h2 class="text-base font-bold text-gray-900">Informasi Provider</h2>
                            <p class="text-xs text-gray-500">Detail provider & penanggung jawab operasional</p>
                        </div>
                    </div>
                    <div class="p-6 bg-white/60 space-y-4">
                        <!-- Provider -->
                        <div>
                            <label for="provider" class="text-xs text-gray-700 uppercase tracking-wide flex items-center gap-1.5 font-semibold mb-1.5">
                                <i class="fas fa-building text-brand-navy text-xs"></i>
                                Provider <span class="text-red-500">*</span>
                            </label>
                            <input type="text" name="provider" id="provider" value="{{ $lokasi->provider }}" placeholder="Contoh: PT Mitratel" class="w-full px-3.5 py-2.5 bg-white border border-gray-300 rounded-lg text-sm font-medium text-gray-900 focus:ring-2 focus:ring-brand-navy/30 focus:border-brand-navy shadow-xs transition-all" required>
                        </div>

                        <!-- Penanggung Jawab -->
                        <div>
                            <label for="penanggung_jawab" class="text-xs text-gray-700 uppercase tracking-wide flex items-center gap-1.5 font-semibold mb-1.5">
                                <i class="fas fa-user-tie text-brand-navy text-xs"></i>
                                Penanggung Jawab
                            </label>
                            <input type="text" name="penanggung_jawab" id="penanggung_jawab" value="{{ $lokasi->penanggung_jawab }}" placeholder="Contoh: Ahmad Subagyo" class="w-full px-3.5 py-2.5 bg-white border border-gray-300 rounded-lg text-sm font-medium text-gray-900 focus:ring-2 focus:ring-brand-navy/30 focus:border-brand-navy shadow-xs transition-all" required>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <!-- Email -->
                            <div>
                                <label for="email" class="text-xs text-gray-700 uppercase tracking-wide flex items-center gap-1.5 font-semibold mb-1.5">
                                    <i class="fas fa-envelope text-brand-navy text-xs"></i>
                                    Email
                                </label>
                                <input type="text" name="email" id="email" value="{{ $lokasi->email }}" placeholder="Contoh: admin@mitratel.co.id (opsional)" class="w-full px-3.5 py-2.5 bg-white border border-gray-300 rounded-lg text-sm font-medium text-gray-900 focus:ring-2 focus:ring-brand-navy/30 focus:border-brand-navy shadow-xs transition-all">
                            </div>

                            <!-- Nomor Telepon -->
                            <div>
                                <label for="no_telepon" class="text-xs text-gray-700 uppercase tracking-wide flex items-center gap-1.5 font-semibold mb-1.5">
                                    <i class="fas fa-phone text-brand-navy text-xs"></i>
                                    Nomor Telepon
                                </label>
                                <input type="text" name="no_telepon" id="no_telepon" value="{{ $lokasi->no_telepon }}" placeholder="Contoh: 081234567890" class="w-full px-3.5 py-2.5 bg-white border border-gray-300 rounded-lg text-sm font-medium text-gray-900 focus:ring-2 focus:ring-brand-navy/30 focus:border-brand-navy shadow-xs transition-all" required>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Section 2: Spesifikasi Menara -->
                <div class="bg-indigo-50/50 rounded-xl shadow-sm border border-indigo-200/60 border-l-4 border-l-brand-navy overflow-hidden hover:shadow-md transition-all duration-200">
                    <div class="bg-gradient-to-r from-indigo-100 via-indigo-100/80 to-indigo-50 px-6 py-4 border-b border-indigo-200/60 flex items-center gap-3">
                        <div class="p-2 rounded-full bg-white shadow-xs border border-gray-100 text-brand-navy shrink-0">
                            <i class="fas fa-broadcast-tower text-base"></i>
                        </div>
                        <div>
                            <h2 class="text-base font-bold text-gray-900">Spesifikasi Menara</h2>
                            <p class="text-xs text-gray-500">Dimensi fisik & karakteristik konstruksi</p>
                        </div>
                    </div>
                    <div class="p-6 bg-white/60 grid grid-cols-1 md:grid-cols-2 gap-4">
                        <!-- Tinggi Menara -->
                        <div>
                            <label for="tinggi" class="text-xs text-gray-700 uppercase tracking-wide flex items-center gap-1.5 font-semibold mb-1.5">
                                <i class="fas fa-ruler-vertical text-brand-navy text-xs"></i>
                                Tinggi Menara (m)
                            </label>
                            <input type="number" step="0.01" name="tinggi" id="tinggi" value="{{ $lokasi->tinggi }}" placeholder="Contoh: 42.50" class="w-full px-3.5 py-2.5 bg-white border border-gray-300 rounded-lg text-sm font-medium text-gray-900 focus:ring-2 focus:ring-brand-navy/30 focus:border-brand-navy shadow-xs transition-all" required>
                        </div>

                        <!-- Jumlah Penyewa -->
                        <div>
                            <label for="jumlah_penyewa" class="text-xs text-gray-700 uppercase tracking-wide flex items-center gap-1.5 font-semibold mb-1.5">
                                <i class="fas fa-users text-brand-navy text-xs"></i>
                                Jumlah Penyewa
                            </label>
                            <input type="number" name="jumlah_penyewa" id="jumlah_penyewa" value="{{ $lokasi->jumlah_penyewa }}" placeholder="Contoh: 3" class="w-full px-3.5 py-2.5 bg-white border border-gray-300 rounded-lg text-sm font-medium text-gray-900 focus:ring-2 focus:ring-brand-navy/30 focus:border-brand-navy shadow-xs transition-all" required>
                        </div>

                        <!-- Jumlah Kaki Menara -->
                        <div>
                            <label for="jumlah_kaki" class="text-xs text-gray-700 uppercase tracking-wide flex items-center gap-1.5 font-semibold mb-1.5">
                                <i class="fas fa-cubes text-brand-navy text-xs"></i>
                                Jumlah Kaki Menara
                            </label>
                            <input type="number" name="jumlah_kaki" id="jumlah_kaki" value="{{ $lokasi->jumlah_kaki }}" placeholder="Contoh: 4" class="w-full px-3.5 py-2.5 bg-white border border-gray-300 rounded-lg text-sm font-medium text-gray-900 focus:ring-2 focus:ring-brand-navy/30 focus:border-brand-navy shadow-xs transition-all" required>
                        </div>

                        <!-- Tahun Pembangunan -->
                        <div>
                            <label for="tahun" class="text-xs text-gray-700 uppercase tracking-wide flex items-center gap-1.5 font-semibold mb-1.5">
                                <i class="fas fa-calendar-alt text-brand-navy text-xs"></i>
                                Tahun Pembangunan
                            </label>
                            <input type="text" name="tahun" id="tahun" value="{{ $lokasi->tahun }}" placeholder="Contoh: 2020" class="w-full px-3.5 py-2.5 bg-white border border-gray-300 rounded-lg text-sm font-medium text-gray-900 focus:ring-2 focus:ring-brand-navy/30 focus:border-brand-navy shadow-xs transition-all" required>
                        </div>
                    </div>
                </div>

                <!-- Section 3: Lokasi & Koordinat (Full Width Col Span 2) -->
                <div class="col-span-1 lg:col-span-2 bg-slate-50/50 rounded-xl shadow-sm border border-slate-200/80 border-l-4 border-l-brand-navy overflow-hidden hover:shadow-md transition-all duration-200">
                    <div class="bg-gradient-to-r from-slate-200 via-slate-100 to-slate-50 px-6 py-4 border-b border-slate-200/80 flex items-center gap-3">
                        <div class="p-2 rounded-full bg-white shadow-xs border border-gray-100 text-brand-navy shrink-0">
                            <i class="fas fa-map-marked-alt text-base"></i>
                        </div>
                        <div>
                            <h2 class="text-base font-bold text-gray-900">Lokasi & Koordinat</h2>
                            <p class="text-xs text-gray-500">Alamat lengkap, kecamatan, desa, dan koordinat spasial</p>
                        </div>
                    </div>
                    <div class="p-6 bg-white/60 space-y-4">
                        <!-- Alamat -->
                        <div>
                            <label for="alamat" class="text-xs text-gray-700 uppercase tracking-wide flex items-center gap-1.5 font-semibold mb-1.5">
                                <i class="fas fa-map-marker-alt text-brand-navy text-xs"></i>
                                Alamat Lengkap
                            </label>
                            <textarea name="alamat" id="alamat" rows="2" placeholder="Contoh: Jl. Raya Kalidawir No. 45" class="w-full px-3.5 py-2.5 bg-white border border-gray-300 rounded-lg text-sm font-medium text-gray-900 focus:ring-2 focus:ring-brand-navy/30 focus:border-brand-navy shadow-xs transition-all" required>{{ $lokasi->alamat }}</textarea>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <!-- Kecamatan (dropdown) -->
                            <div>
                                <label for="kecamatan" class="text-xs text-gray-700 uppercase tracking-wide flex items-center gap-1.5 font-semibold mb-1.5">
                                    <i class="fas fa-map text-brand-navy text-xs"></i>
                                    Kecamatan <span class="text-red-500">*</span>
                                </label>
                                <select name="kecamatan" id="kecamatan_edit" class="w-full px-3.5 py-2.5 bg-white border border-gray-300 rounded-lg text-sm font-medium text-gray-900 focus:ring-2 focus:ring-brand-navy/30 focus:border-brand-navy shadow-xs transition-all" required>
                                    <option value="">-- Pilih Kecamatan --</option>
                                    @php
                                        $kecamatanList = array_keys(config('wilayah.kecamatan_desa', []));
                                        sort($kecamatanList);
                                    @endphp
                                    @foreach ($kecamatanList as $kec)
                                        <option value="{{ $kec }}" {{ strtolower($lokasi->kecamatan ?? '') === strtolower($kec) ? 'selected' : '' }}>
                                            {{ $kec }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('kecamatan')
                                    <p class="text-xs text-red-600 font-medium mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Desa (cascading dropdown) -->
                            <div>
                                <label for="desa" class="text-xs text-gray-700 uppercase tracking-wide flex items-center gap-1.5 font-semibold mb-1.5">
                                    <i class="fas fa-home text-brand-navy text-xs"></i>
                                    Desa <span class="text-red-500">*</span>
                                </label>
                                <select name="desa" id="desa_edit" class="w-full px-3.5 py-2.5 bg-white border border-gray-300 rounded-lg text-sm font-medium text-gray-900 focus:ring-2 focus:ring-brand-navy/30 focus:border-brand-navy shadow-xs transition-all" required {{ empty($lokasi->kecamatan) || $lokasi->kecamatan === '-' ? 'disabled' : '' }}>
                                    <option value="">-- Pilih Kecamatan dulu --</option>
                                    @if ($lokasi->desa && $lokasi->desa !== '-')
                                        <option value="{{ $lokasi->desa }}" selected>{{ $lokasi->desa }}</option>
                                    @endif
                                </select>
                                <p id="desa_edit_hint" class="text-xs text-gray-500 mt-1">Pilih kecamatan terlebih dahulu untuk memuat daftar desa.</p>
                                <p id="desa_edit_error" class="text-xs text-red-600 font-semibold mt-1 hidden">Silakan pilih Desa terlebih dahulu.</p>
                                @error('desa')
                                    <p class="text-xs text-red-600 font-medium mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <!-- Latitude -->
                            <div>
                                <label for="latitude" class="text-xs text-gray-700 uppercase tracking-wide flex items-center gap-1.5 font-semibold mb-1.5">
                                    <i class="fas fa-compass text-brand-navy text-xs"></i>
                                    Latitude <span class="text-red-500">*</span>
                                </label>
                                <input type="text" name="latitude" id="latitude" value="{{ $lokasi->latitude }}" placeholder="Contoh: -8.064632" class="w-full px-3.5 py-2.5 bg-white border border-gray-300 rounded-lg text-sm font-mono text-gray-900 focus:ring-2 focus:ring-brand-navy/30 focus:border-brand-navy shadow-xs transition-all" required>
                            </div>

                            <!-- Longitude -->
                            <div>
                                <label for="longitude" class="text-xs text-gray-700 uppercase tracking-wide flex items-center gap-1.5 font-semibold mb-1.5">
                                    <i class="fas fa-compass text-brand-navy text-xs"></i>
                                    Longitude <span class="text-red-500">*</span>
                                </label>
                                <input type="text" name="longitude" id="longitude" value="{{ $lokasi->longitude }}" placeholder="Contoh: 111.900006" class="w-full px-3.5 py-2.5 bg-white border border-gray-300 rounded-lg text-sm font-mono text-gray-900 focus:ring-2 focus:ring-brand-navy/30 focus:border-brand-navy shadow-xs transition-all" required>
                            </div>
                        </div>

                        <!-- Preview Lokasi Map Read-Only -->
                        <div class="pt-2">
                            <span class="text-xs text-gray-700 uppercase tracking-wide flex items-center gap-1.5 font-semibold mb-2">
                                <i class="fas fa-map-pin text-brand-navy text-xs"></i>
                                Preview Lokasi Saat Ini
                            </span>
                            <div class="rounded-xl overflow-hidden border border-gray-200 shadow-sm h-52 w-full bg-white">
                                <iframe 
                                    src="https://maps.google.com/maps?q={{ $lokasi->latitude }},{{ $lokasi->longitude }}&hl=id&z=16&output=embed" 
                                    class="w-full h-full border-0 pointer-events-none" 
                                    allowfullscreen 
                                    loading="lazy">
                                </iframe>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Section 4: Administrasi & Sewa (Full Width Col Span 2) -->
                <div class="col-span-1 lg:col-span-2 bg-amber-50/50 rounded-xl shadow-sm border border-amber-200/60 border-l-4 border-l-brand-navy overflow-hidden hover:shadow-md transition-all duration-200">
                    <div class="bg-gradient-to-r from-amber-100 via-amber-100/80 to-amber-50 px-6 py-4 border-b border-amber-200/60 flex items-center gap-3">
                        <div class="p-2 rounded-full bg-white shadow-xs border border-gray-100 text-brand-navy shrink-0">
                            <i class="fas fa-file-contract text-base"></i>
                        </div>
                        <div>
                            <h2 class="text-base font-bold text-gray-900">Administrasi & Sewa Lahan</h2>
                            <p class="text-xs text-gray-500">Pemilik lahan, periode sewa, survei, dan nomor surat perizinan</p>
                        </div>
                    </div>
                    <div class="p-6 bg-white/60 space-y-4">
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                            <!-- Pemilik Lahan -->
                            <div>
                                <label for="pemilik_lahan" class="text-xs text-gray-700 uppercase tracking-wide flex items-center gap-1.5 font-semibold mb-1.5">
                                    <i class="fas fa-user-shield text-brand-navy text-xs"></i>
                                    Pemilik Lahan
                                </label>
                                <input type="text" name="pemilik_lahan" id="pemilik_lahan" value="{{ $lokasi->pemilik_lahan }}" placeholder="Contoh: H. Ahmad" class="w-full px-3.5 py-2.5 bg-white border border-gray-300 rounded-lg text-sm font-medium text-gray-900 focus:ring-2 focus:ring-brand-navy/30 focus:border-brand-navy shadow-xs transition-all" required>
                            </div>

                            <!-- Masa Sewa -->
                            <div>
                                <label for="masa_sewa" class="text-xs text-gray-700 uppercase tracking-wide flex items-center gap-1.5 font-semibold mb-1.5">
                                    <i class="fas fa-clock text-brand-navy text-xs"></i>
                                    Masa Sewa
                                </label>
                                <input type="text" name="masa_sewa" id="masa_sewa" value="{{ $lokasi->masa_sewa }}" placeholder="Contoh: 2020 - 2030" class="w-full px-3.5 py-2.5 bg-white border border-gray-300 rounded-lg text-sm font-medium text-gray-900 focus:ring-2 focus:ring-brand-navy/30 focus:border-brand-navy shadow-xs transition-all" required>
                            </div>

                            <!-- Tanggal Mulai Sewa -->
                            <div>
                                <label for="tanggal_mulai_sewa" class="text-xs text-gray-700 uppercase tracking-wide flex items-center gap-1.5 font-semibold mb-1.5">
                                    <i class="fas fa-calendar-alt text-brand-navy text-xs"></i>
                                    Tanggal Mulai Sewa
                                </label>
                                <input type="date" name="tanggal_mulai_sewa" id="tanggal_mulai_sewa" value="{{ $lokasi->tanggal_mulai_sewa ? \Carbon\Carbon::parse($lokasi->tanggal_mulai_sewa)->format('Y-m-d') : '' }}" class="w-full px-3.5 py-2.5 bg-white border border-gray-300 rounded-lg text-sm font-medium text-gray-900 focus:ring-2 focus:ring-brand-navy/30 focus:border-brand-navy shadow-xs transition-all">
                            </div>

                            <!-- Tanggal Survei -->
                            <div>
                                <label for="tanggal_survei" class="text-xs text-gray-700 uppercase tracking-wide flex items-center gap-1.5 font-semibold mb-1.5">
                                    <i class="fas fa-calendar-check text-brand-navy text-xs"></i>
                                    Tanggal Survei
                                </label>
                                <input type="date" name="tanggal_survei" id="tanggal_survei" value="{{ $lokasi->tanggal_survei }}" class="w-full px-3.5 py-2.5 bg-white border border-gray-300 rounded-lg text-sm font-medium text-gray-900 focus:ring-2 focus:ring-brand-navy/30 focus:border-brand-navy shadow-xs transition-all" required>
                            </div>

                            <!-- Lama Sewa Lahan -->
                            <div>
                                <label for="lama_sewa_lahan" class="text-xs text-gray-700 uppercase tracking-wide flex items-center gap-1.5 font-semibold mb-1.5">
                                    <i class="fas fa-hourglass-half text-brand-navy text-xs"></i>
                                    Lama Sewa (tahun)
                                </label>
                                <input type="number" name="lama_sewa_lahan" id="lama_sewa_lahan" value="{{ $lokasi->lama_sewa_lahan }}" placeholder="Contoh: 10" class="w-full px-3.5 py-2.5 bg-white border border-gray-300 rounded-lg text-sm font-medium text-gray-900 focus:ring-2 focus:ring-brand-navy/30 focus:border-brand-navy shadow-xs transition-all" required>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 pt-2 border-t border-gray-100">
                            <!-- Tanggal Rekomendasi Surat -->
                            <div>
                                <label for="tgl_rekomendasi_surat" class="text-xs text-gray-700 uppercase tracking-wide flex items-center gap-1.5 font-semibold mb-1.5">
                                    <i class="fas fa-calendar-day text-brand-navy text-xs"></i>
                                    Tanggal Rekomendasi Surat
                                </label>
                                <input type="date" name="tgl_rekomendasi_surat" id="tgl_rekomendasi_surat" value="{{ $lokasi->tgl_rekomendasi_surat }}" class="w-full px-3.5 py-2.5 bg-white border border-gray-300 rounded-lg text-sm font-medium text-gray-900 focus:ring-2 focus:ring-brand-navy/30 focus:border-brand-navy shadow-xs transition-all" required>
                            </div>

                            <!-- No Surat Pengantar -->
                            <div>
                                <label for="no_surat_pengantar" class="text-xs text-gray-700 uppercase tracking-wide flex items-center gap-1.5 font-semibold mb-1.5">
                                    <i class="fas fa-file-alt text-brand-navy text-xs"></i>
                                    No Surat Pengantar
                                </label>
                                <input type="text" name="no_surat_pengantar" id="no_surat_pengantar" value="{{ $lokasi->no_surat_pengantar }}" placeholder="Contoh: 500/123/2023" class="w-full px-3.5 py-2.5 bg-white border border-gray-300 rounded-lg text-sm font-medium text-gray-900 focus:ring-2 focus:ring-brand-navy/30 focus:border-brand-navy shadow-xs transition-all" required>
                            </div>

                            <!-- No Surat Rekomendasi -->
                            <div>
                                <label for="no_surat_rekomendasi" class="text-xs text-gray-700 uppercase tracking-wide flex items-center gap-1.5 font-semibold mb-1.5">
                                    <i class="fas fa-file-signature text-brand-navy text-xs"></i>
                                    No Surat Rekomendasi
                                </label>
                                <input type="text" name="no_surat_rekomendasi" id="no_surat_rekomendasi" value="{{ $lokasi->no_surat_rekomendasi }}" placeholder="Contoh: 050/456/REK/2023" class="w-full px-3.5 py-2.5 bg-white border border-gray-300 rounded-lg text-sm font-medium text-gray-900 focus:ring-2 focus:ring-brand-navy/30 focus:border-brand-navy shadow-xs transition-all" required>
                            </div>
                        </div>
                    </div>
                </div>

            </div>

            <!-- Sticky Bottom Action Bar -->
            <div class="mt-8 bg-white/95 backdrop-blur-md p-5 rounded-2xl shadow-xl border border-gray-200/90 flex items-center justify-end gap-3 sticky bottom-4 z-20">
                <a href="{{ $backRoute }}" class="px-5 py-2.5 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-brand-navy shadow-xs transition-all">
                    Batal
                </a>
                <button type="submit" class="inline-flex items-center gap-2 px-6 py-2.5 text-sm font-semibold text-white bg-brand-navy rounded-lg hover:bg-brand-navy/90 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-brand-navy shadow-md hover:shadow-lg transition-all">
                    <i class="fas fa-save"></i>
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>

    {{-- ===== Cascading Dropdown: Kecamatan → Desa (Edit Form) ===== --}}
    <script>
    (function () {
        const kecSelect  = document.getElementById('kecamatan_edit');
        const desaSelect = document.getElementById('desa_edit');
        const desaHint   = document.getElementById('desa_edit_hint');
        const desaError  = document.getElementById('desa_edit_error');
        const editForm   = document.querySelector('form');

        // Nilai awal dari database (bisa sudah terset di blade)
        const initialDesa = {{ json_encode($lokasi->desa && $lokasi->desa !== '-' ? $lokasi->desa : '') }};

        /**
         * Muat daftar desa dari backend berdasarkan kecamatan yang dipilih.
         * @param {string} kecamatan
         * @param {string|null} preselectDesa – desa yang langsung dipilih setelah daftar dimuat
         */
        async function loadDesa(kecamatan, preselectDesa = null) {
            if (!kecamatan) {
                desaSelect.innerHTML = '<option value="">-- Pilih Kecamatan dulu --</option>';
                desaSelect.disabled = true;
                desaSelect.value = '';
                if (desaHint) desaHint.classList.remove('hidden');
                return;
            }

            desaSelect.innerHTML = '<option value="">Memuat desa…</option>';
            desaSelect.disabled = true;

            try {
                const response = await fetch(`/api/wilayah/desa/${encodeURIComponent(kecamatan)}`);
                const data     = await response.json();

                desaSelect.disabled = false;
                desaSelect.innerHTML = '<option value="">-- Pilih Desa --</option>';

                data.desa.forEach(function (d) {
                    const opt      = document.createElement('option');
                    opt.value      = d;
                    opt.textContent = d;
                    if (preselectDesa && d.toLowerCase() === preselectDesa.toLowerCase()) {
                        opt.selected = true;
                    }
                    desaSelect.appendChild(opt);
                });

                if (desaHint) desaHint.classList.add('hidden');

                // Jika desa yang ada di database tidak ada di daftar (data lama / penulisan beda),
                // tambahkan sebagai opsi tetap dengan tanda peringatan.
                if (preselectDesa) {
                    const found = Array.from(desaSelect.options).some(
                        o => o.value.toLowerCase() === preselectDesa.toLowerCase()
                    );
                    if (!found) {
                        const opt      = document.createElement('option');
                        opt.value      = preselectDesa;
                        opt.textContent = preselectDesa + ' (data lama)';
                        opt.selected   = true;
                        desaSelect.appendChild(opt);
                    }
                }
            } catch (err) {
                desaSelect.disabled = false;
                desaSelect.innerHTML = '<option value="">Gagal memuat desa</option>';
                console.error('Error loading desa:', err);
            }
        }

        // Saat halaman dibuka: muat desa sesuai kecamatan yang sudah tersimpan
        const initialKec = kecSelect.value;
        if (initialKec) {
            loadDesa(initialKec, initialDesa);
        } else {
            desaSelect.disabled = true;
        }

        // Saat user ganti kecamatan
        kecSelect.addEventListener('change', function () {
            this.setCustomValidity('');
            desaSelect.setCustomValidity('');
            if (desaError) desaError.classList.add('hidden');
            loadDesa(this.value, null);
        });

        desaSelect.addEventListener('change', function () {
            if (this.value) {
                this.setCustomValidity('');
                if (desaError) desaError.classList.remove('hidden');
            }
        });

        // GeoJSON Tulungagung Point-in-Polygon Check
        let tulungagungGeoJsonEdit = null;
        fetch('/geojson/tulungagung.geojson')
            .then(res => res.json())
            .then(data => { tulungagungGeoJsonEdit = data; })
            .catch(err => console.error(err));

        function isPointInTulungagungEdit(lat, lng) {
            if (!tulungagungGeoJsonEdit) return true;
            const point = [parseFloat(lng), parseFloat(lat)];
            if (isNaN(point[0]) || isNaN(point[1])) return false;

            function pointInRing(pt, ring) {
                let x = pt[0], y = pt[1];
                let inside = false;
                for (let i = 0, j = ring.length - 1; i < ring.length; j = i++) {
                    let xi = ring[i][0], yi = ring[i][1];
                    let xj = ring[j][0], yj = ring[j][1];
                    let intersect = ((yi > y) !== (yj > y)) && (x < (xj - xi) * (y - yi) / (yj - yi) + xi);
                    if (intersect) inside = !inside;
                }
                return inside;
            }

            const features = tulungagungGeoJsonEdit.features || [tulungagungGeoJsonEdit];
            for (const feature of features) {
                const geom = feature.geometry;
                if (geom.type === 'Polygon') {
                    if (pointInRing(point, geom.coordinates[0])) return true;
                } else if (geom.type === 'MultiPolygon') {
                    for (const poly of geom.coordinates) {
                        if (pointInRing(point, poly[0])) return true;
                    }
                }
            }
            return false;
        }

        if (editForm) {
            editForm.addEventListener('submit', function (e) {
                if (!kecSelect.value) {
                    kecSelect.setCustomValidity('Silakan pilih Kecamatan terlebih dahulu.');
                    kecSelect.reportValidity();
                    e.preventDefault();
                    return false;
                }
                if (!desaSelect.value) {
                    desaSelect.setCustomValidity('Silakan pilih Desa terlebih dahulu.');
                    desaSelect.reportValidity();
                    if (desaError) desaError.classList.remove('hidden');
                    e.preventDefault();
                    return false;
                }

                const latInput = document.getElementById('latitude');
                const lngInput = document.getElementById('longitude');
                if (latInput && lngInput) {
                    const latVal = parseFloat(latInput.value);
                    const lngVal = parseFloat(lngInput.value);
                    if (!isNaN(latVal) && !isNaN(lngVal)) {
                        if (!isPointInTulungagungEdit(latVal, lngVal)) {
                            latInput.setCustomValidity('Koordinat harus berada dalam wilayah Kabupaten Tulungagung.');
                            latInput.reportValidity();
                            alert('Koordinat harus berada dalam wilayah Kabupaten Tulungagung');
                            e.preventDefault();
                            return false;
                        } else {
                            latInput.setCustomValidity('');
                        }
                    }
                }
            });
        }
    })();
    </script>
</body>

</html>
