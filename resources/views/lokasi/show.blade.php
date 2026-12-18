<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Lokasi - {{ $lokasi->provider ?? 'Menara' }}</title>
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    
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
        
        <!-- Header Section -->
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-8 bg-white p-6 rounded-xl shadow-sm border border-gray-100">
            <div class="flex items-center gap-3.5">
                <div class="p-3 bg-brand-navy/10 text-brand-navy rounded-xl shadow-xs">
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5m0 0h4m-4 0V11m0 0h4m-4 0H9m4 0V7m0 0h4m-4 0H9"></path>
                    </svg>
                </div>
                <div>
                    <div class="flex items-center gap-3 flex-wrap">
                        <h1 class="text-2xl font-bold text-gray-900 tracking-tight">Detail Lokasi</h1>
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-brand-navy/10 text-brand-navy border border-brand-navy/20">
                            {{ $lokasi->provider ?? '-' }}
                        </span>
                    </div>
                    <p class="text-xs text-gray-500 mt-1">ID Lokasi: #{{ $lokasi->id }} &bull; {{ $lokasi->desa ?? '-' }}, {{ $lokasi->kecamatan ?? '-' }}</p>
                </div>
            </div>

            <div class="flex items-center gap-3">
                @php
                    $backRoute = Route::has('admin.locations') ? route('admin.locations') : (Route::has('lokasi.index') ? route('lokasi.index') : '#');
                    $editRoute = Route::has('admin.lokasi.edit') ? route('admin.lokasi.edit', $lokasi->id) : (Route::has('lokasi.edit') ? route('lokasi.edit', $lokasi->id) : '#');
                @endphp
                <a href="{{ $backRoute }}" class="inline-flex items-center gap-2 px-4 py-2.5 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-brand-navy shadow-sm transition-all">
                    <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                    </svg>
                    Kembali ke Daftar
                </a>
                <a href="{{ $editRoute }}" class="inline-flex items-center gap-2 px-5 py-2.5 text-sm font-medium text-white bg-brand-navy rounded-lg hover:bg-brand-navy/90 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-brand-navy shadow-sm transition-all">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                    </svg>
                    Edit
                </a>
            </div>
        </div>

        <!-- Cards Layout Grid 2 Kolom di Layar Besar -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 items-start">

            <!-- Card 1: Informasi Umum -->
            <div class="bg-blue-50 rounded-xl shadow-sm border border-blue-200/60 border-l-4 border-l-brand-navy overflow-hidden hover:shadow-lg hover:-translate-y-0.5 transition-all duration-200">
                <!-- Header Card dengan Gradient Pastel Pekat -->
                <div class="bg-gradient-to-r from-blue-100 via-blue-100/80 to-blue-50 px-6 py-4 border-b border-blue-200/60 flex items-center gap-3">
                    <div class="p-2 rounded-full bg-white shadow-xs border border-gray-100 text-brand-navy shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                    <h2 class="text-lg font-bold text-gray-900">Informasi Umum</h2>
                </div>
                <!-- Body Card -->
                <div class="p-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Provider -->
                        <div>
                            <span class="text-xs text-gray-500 uppercase tracking-wide flex items-center gap-1.5 font-medium">
                                <svg class="w-4 h-4 text-brand-navy" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5m0 0h4m-4 0V11m0 0h4m-4 0H9m4 0V7m0 0h4m-4 0H9"></path>
                                </svg>
                                Provider
                            </span>
                            <p class="text-base font-semibold text-gray-900 mt-1">{{ $lokasi->provider ?? '-' }}</p>
                        </div>

                        <!-- Alamat -->
                        <div>
                            <span class="text-xs text-gray-500 uppercase tracking-wide flex items-center gap-1.5 font-medium">
                                <svg class="w-4 h-4 text-brand-navy" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                </svg>
                                Alamat
                            </span>
                            <p class="text-base font-semibold text-gray-900 mt-1">{{ $lokasi->alamat ?? '-' }}</p>
                        </div>

                        <!-- Desa -->
                        <div>
                            <span class="text-xs text-gray-500 uppercase tracking-wide flex items-center gap-1.5 font-medium">
                                <svg class="w-4 h-4 text-brand-navy" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
                                </svg>
                                Desa
                            </span>
                            <p class="text-base font-semibold text-gray-900 mt-1">{{ $lokasi->desa ?? '-' }}</p>
                        </div>

                        <!-- Kecamatan -->
                        <div>
                            <span class="text-xs text-gray-500 uppercase tracking-wide flex items-center gap-1.5 font-medium">
                                <svg class="w-4 h-4 text-brand-navy" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"></path>
                                </svg>
                                Kecamatan
                            </span>
                            <p class="text-base font-semibold text-gray-900 mt-1">{{ $lokasi->kecamatan ?? '-' }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Card 2: Spesifikasi Menara -->
            <div class="bg-indigo-50 rounded-xl shadow-sm border border-indigo-200/60 border-l-4 border-l-brand-navy overflow-hidden hover:shadow-lg hover:-translate-y-0.5 transition-all duration-200">
                <!-- Header Card dengan Gradient Pastel Pekat -->
                <div class="bg-gradient-to-r from-indigo-100 via-indigo-100/80 to-indigo-50 px-6 py-4 border-b border-indigo-200/60 flex items-center gap-3">
                    <div class="p-2 rounded-full bg-white shadow-xs border border-gray-100 text-brand-navy shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                        </svg>
                    </div>
                    <h2 class="text-lg font-bold text-gray-900">Spesifikasi Menara</h2>
                </div>
                <!-- Body Card -->
                <div class="p-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Tinggi Menara -->
                        <div>
                            <span class="text-xs text-gray-500 uppercase tracking-wide flex items-center gap-1.5 font-medium">
                                <svg class="w-4 h-4 text-brand-navy" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 10l7-7m0 0l7 7m-7-7v18"></path>
                                </svg>
                                Tinggi Menara
                            </span>
                            <p class="text-base font-semibold text-gray-900 mt-1">{{ $lokasi->tinggi ? $lokasi->tinggi . ' meter' : '-' }}</p>
                        </div>

                        <!-- Jumlah Penyewa -->
                        <div>
                            <span class="text-xs text-gray-500 uppercase tracking-wide flex items-center gap-1.5 font-medium">
                                <svg class="w-4 h-4 text-brand-navy" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                                </svg>
                                Jumlah Penyewa
                            </span>
                            <p class="text-base font-semibold text-gray-900 mt-1">{{ $lokasi->jumlah_penyewa ?? '-' }}</p>
                        </div>

                        <!-- Jumlah Kaki Menara -->
                        <div>
                            <span class="text-xs text-gray-500 uppercase tracking-wide flex items-center gap-1.5 font-medium">
                                <svg class="w-4 h-4 text-brand-navy" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                                </svg>
                                Jumlah Kaki Menara
                            </span>
                            <p class="text-base font-semibold text-gray-900 mt-1">{{ $lokasi->jumlah_kaki ?? '-' }}</p>
                        </div>

                        <!-- Tahun Pembangunan -->
                        <div>
                            <span class="text-xs text-gray-500 uppercase tracking-wide flex items-center gap-1.5 font-medium">
                                <svg class="w-4 h-4 text-brand-navy" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                </svg>
                                Tahun Pembangunan
                            </span>
                            <p class="text-base font-semibold text-gray-900 mt-1">{{ $lokasi->tahun ?? '-' }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Card 3: Informasi Sewa Lahan -->
            <div class="bg-amber-50 rounded-xl shadow-sm border border-amber-200/60 border-l-4 border-l-brand-navy overflow-hidden hover:shadow-lg hover:-translate-y-0.5 transition-all duration-200">
                <!-- Header Card dengan Gradient Pastel Pekat -->
                <div class="bg-gradient-to-r from-amber-100 via-amber-100/80 to-amber-50 px-6 py-4 border-b border-amber-200/60 flex items-center gap-3">
                    <div class="p-2 rounded-full bg-white shadow-xs border border-gray-100 text-brand-navy shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                        </svg>
                    </div>
                    <h2 class="text-lg font-bold text-gray-900">Informasi Sewa Lahan</h2>
                </div>
                <!-- Body Card -->
                <div class="p-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Pemilik Lahan -->
                        <div>
                            <span class="text-xs text-gray-500 uppercase tracking-wide flex items-center gap-1.5 font-medium">
                                <svg class="w-4 h-4 text-brand-navy" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                </svg>
                                Pemilik Lahan
                            </span>
                            <p class="text-base font-semibold text-gray-900 mt-1">{{ $lokasi->pemilik_lahan ?? '-' }}</p>
                        </div>

                        <!-- Masa Sewa -->
                        <div>
                            <span class="text-xs text-gray-500 uppercase tracking-wide flex items-center gap-1.5 font-medium">
                                <svg class="w-4 h-4 text-brand-navy" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                                Masa Sewa
                            </span>
                            <p class="text-base font-semibold text-gray-900 mt-1">{{ $lokasi->masa_sewa ?? '-' }}</p>
                        </div>

                        <!-- Lama Sewa Lahan -->
                        <div>
                            <span class="text-xs text-gray-500 uppercase tracking-wide flex items-center gap-1.5 font-medium">
                                <svg class="w-4 h-4 text-brand-navy" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                </svg>
                                Lama Sewa Lahan
                            </span>
                            <p class="text-base font-semibold text-gray-900 mt-1">{{ $lokasi->lama_sewa_lahan ? $lokasi->lama_sewa_lahan . ' Tahun' : '-' }}</p>
                        </div>

                        <!-- Tanggal Survei -->
                        <div>
                            <span class="text-xs text-gray-500 uppercase tracking-wide flex items-center gap-1.5 font-medium">
                                <svg class="w-4 h-4 text-brand-navy" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"></path>
                                </svg>
                                Tanggal Survei
                            </span>
                            <p class="text-base font-semibold text-gray-900 mt-1">{{ $lokasi->tanggal_survei ?? '-' }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Card 4: Penanggung Jawab -->
            <div class="bg-emerald-50 rounded-xl shadow-sm border border-emerald-200/60 border-l-4 border-l-brand-navy overflow-hidden hover:shadow-lg hover:-translate-y-0.5 transition-all duration-200">
                <!-- Header Card dengan Gradient Pastel Pekat -->
                <div class="bg-gradient-to-r from-emerald-100 via-emerald-100/80 to-emerald-50 px-6 py-4 border-b border-emerald-200/60 flex items-center gap-3">
                    <div class="p-2 rounded-full bg-white shadow-xs border border-gray-100 text-brand-navy shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5.121 17.804A13.937 13.937 0 0112 16c2.5 0 4.847.655 6.879 1.804M15 10a3 3 0 11-6 0 3 3 0 016 0zm6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                    <h2 class="text-lg font-bold text-gray-900">Penanggung Jawab</h2>
                </div>
                <!-- Body Card -->
                <div class="p-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Penanggung Jawab -->
                        <div>
                            <span class="text-xs text-gray-500 uppercase tracking-wide flex items-center gap-1.5 font-medium">
                                <svg class="w-4 h-4 text-brand-navy" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                </svg>
                                Penanggung Jawab
                            </span>
                            <p class="text-base font-semibold text-gray-900 mt-1">{{ $lokasi->penanggung_jawab ?? '-' }}</p>
                        </div>

                        <!-- Email -->
                        <div>
                            <span class="text-xs text-gray-500 uppercase tracking-wide flex items-center gap-1.5 font-medium">
                                <svg class="w-4 h-4 text-brand-navy" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                                </svg>
                                Email
                            </span>
                            <p class="text-base font-semibold text-gray-900 mt-1">{{ $lokasi->email ?? '-' }}</p>
                        </div>

                        <!-- No. Telepon -->
                        <div>
                            <span class="text-xs text-gray-500 uppercase tracking-wide flex items-center gap-1.5 font-medium">
                                <svg class="w-4 h-4 text-brand-navy" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path>
                                </svg>
                                No. Telepon
                            </span>
                            <p class="text-base font-semibold text-gray-900 mt-1">{{ $lokasi->no_telepon ?? '-' }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Card 5: Dokumen & Legalitas (Full Width Col Span 2) -->
            <div class="col-span-1 lg:col-span-2 bg-purple-50 rounded-xl shadow-sm border border-purple-200/60 border-l-4 border-l-brand-navy overflow-hidden hover:shadow-lg hover:-translate-y-0.5 transition-all duration-200">
                <!-- Header Card dengan Gradient Pastel Pekat -->
                <div class="bg-gradient-to-r from-purple-100 via-purple-100/80 to-purple-50 px-6 py-4 border-b border-purple-200/60 flex items-center gap-3">
                    <div class="p-2 rounded-full bg-white shadow-xs border border-gray-100 text-brand-navy shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                        </svg>
                    </div>
                    <h2 class="text-lg font-bold text-gray-900">Dokumen & Legalitas</h2>
                </div>
                <!-- Body Card -->
                <div class="p-6">
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        <!-- Tanggal Rekomendasi Surat -->
                        <div>
                            <span class="text-xs text-gray-500 uppercase tracking-wide flex items-center gap-1.5 font-medium">
                                <svg class="w-4 h-4 text-brand-navy" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                </svg>
                                Tanggal Rekomendasi Surat
                            </span>
                            <p class="text-base font-semibold text-gray-900 mt-1">{{ $lokasi->tgl_rekomendasi_surat ?? '-' }}</p>
                        </div>

                        <!-- No. Surat Pengantar -->
                        <div>
                            <span class="text-xs text-gray-500 uppercase tracking-wide flex items-center gap-1.5 font-medium">
                                <svg class="w-4 h-4 text-brand-navy" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path>
                                </svg>
                                No. Surat Pengantar
                            </span>
                            <p class="text-base font-semibold text-gray-900 mt-1">{{ $lokasi->no_surat_pengantar ?? '-' }}</p>
                        </div>

                        <!-- No. Surat Rekomendasi -->
                        <div>
                            <span class="text-xs text-gray-500 uppercase tracking-wide flex items-center gap-1.5 font-medium">
                                <svg class="w-4 h-4 text-brand-navy" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                                No. Surat Rekomendasi
                            </span>
                            <p class="text-base font-semibold text-gray-900 mt-1">{{ $lokasi->no_surat_rekomendasi ?? '-' }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Card 6: Lokasi & Peta (Full Width Col Span 2) -->
            <div class="col-span-1 lg:col-span-2 bg-slate-50 rounded-xl shadow-sm border border-slate-200/80 border-l-4 border-l-brand-navy overflow-hidden hover:shadow-lg hover:-translate-y-0.5 transition-all duration-200">
                <!-- Header Card dengan Gradient Pastel Pekat -->
                <div class="bg-gradient-to-r from-slate-200 via-slate-100 to-slate-50 px-6 py-4 border-b border-slate-200/80 flex items-center gap-3">
                    <div class="p-2 rounded-full bg-white shadow-xs border border-gray-100 text-brand-navy shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                        </svg>
                    </div>
                    <h2 class="text-lg font-bold text-gray-900">Lokasi & Peta</h2>
                </div>
                <!-- Body Card -->
                <div class="p-6">
                    <!-- Koordinat -->
                    <div class="mb-4">
                        <span class="text-xs text-gray-500 uppercase tracking-wide flex items-center gap-1.5 font-medium">
                            <svg class="w-4 h-4 text-brand-navy" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 002 2h1.5a2.5 2.5 0 002.5-2.5V7a2 2 0 00-2-2h-1.5a1.5 1.5 0 01-1.5-1.5V3a2 2 0 00-2-2H9.5A2.5 2.5 0 007 3.5v.435z"></path>
                            </svg>
                            Koordinat (Lat, Lng)
                        </span>
                        <p class="text-base font-semibold text-gray-900 mt-1 font-mono bg-white inline-block px-3.5 py-1.5 rounded-lg border border-gray-200/80 shadow-xs">
                            {{ $lokasi->latitude ?? '-' }}, {{ $lokasi->longitude ?? '-' }}
                        </p>
                    </div>

                    <!-- Google Maps Embed -->
                    <div>
                        <span class="text-xs text-gray-500 uppercase tracking-wide flex items-center gap-1.5 font-medium mb-2">
                            <svg class="w-4 h-4 text-brand-navy" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"></path>
                            </svg>
                            Peta Lokasi
                        </span>
                        <div class="rounded-xl overflow-hidden border border-gray-200/80 shadow-sm h-96 w-full bg-white">
                            <iframe 
                                src="https://maps.google.com/maps?q={{ $lokasi->latitude }},{{ $lokasi->longitude }}&hl=id&z=16&output=embed" 
                                class="w-full h-full border-0" 
                                allowfullscreen 
                                loading="lazy">
                            </iframe>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</body>

</html>