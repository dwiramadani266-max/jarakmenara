@extends('layouts.admin')

@section('title', 'Tambah Admin Baru - Manajemen Akun')

@push('styles')
<style>
    .rule-card {
        transition: background-color 0.3s ease, border-color 0.3s ease, color 0.3s ease, transform 0.25s cubic-bezier(0.34, 1.56, 0.64, 1);
    }
    .rule-icon-box {
        transition: transform 0.3s cubic-bezier(0.68, -0.55, 0.265, 1.55);
    }
    .rule-icon-box.met-icon {
        animation: iconPop 0.35s cubic-bezier(0.68, -0.55, 0.265, 1.55) forwards;
    }
    @keyframes iconPop {
        0% { transform: scale(0) rotate(-45deg); opacity: 0; }
        70% { transform: scale(1.35) rotate(10deg); opacity: 1; }
        100% { transform: scale(1) rotate(0deg); opacity: 1; }
    }
</style>
@endpush

@section('content')
<div class="max-w-4xl mx-auto">
    <!-- Header Section -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6 p-6 rounded-xl shadow-md border border-[#1e2a78]/20" style="background: linear-gradient(135deg, #1e2a78 0%, #3d4fb0 100%);">
        <div class="flex items-center gap-3.5">
            <div class="p-3 rounded-xl shadow-xs" style="background: rgba(255, 255, 255, 0.15); backdrop-filter: blur(4px); border: 1px solid rgba(255, 255, 255, 0.2); color: #ffffff;">
                <i class="fas fa-user-plus text-xl"></i>
            </div>
            <div>
                <h1 class="text-2xl font-bold tracking-tight" style="color: #ffffff;">Tambah Admin Baru</h1>
                <p class="text-sm font-medium mt-0.5" style="color: #e2e8f0;">Buat akun administrator baru untuk pengelolaan sistem</p>
            </div>
        </div>

        <a href="{{ route('admin.index') }}" class="inline-flex items-center gap-2 px-4 py-2.5 text-sm font-semibold rounded-lg shadow-sm transition-all w-fit" style="background-color: #ffffff; color: #1e2a78; border: 1px solid rgba(255, 255, 255, 0.8);" onmouseover="this.style.backgroundColor='#f0f4ff'" onmouseout="this.style.backgroundColor='#ffffff'">
            <i class="fas fa-arrow-left text-xs"></i>
            Kembali ke Daftar Admin
        </a>
    </div>

    <!-- Notification Error Alert -->
    @if ($errors->any())
    <div class="mb-6 p-4 rounded-xl bg-red-50 border border-red-200 text-red-800 text-sm font-medium flex flex-col gap-1.5 shadow-xs">
        <div class="flex items-center gap-2 font-bold text-red-900">
            <i class="fas fa-exclamation-circle text-red-600"></i>
            <span>Terdapat kesalahan pengisian form:</span>
        </div>
        <ul class="list-disc list-inside space-y-0.5 text-xs text-red-700 pl-6">
            @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    <!-- Form Card Container with subtle shadow -->
    <div class="bg-white rounded-2xl shadow-md border border-gray-200/80 overflow-hidden p-6 sm:p-8">
        <form action="{{ route('admin.store') }}" method="POST" autocomplete="off" class="space-y-6">
            @csrf

            <!-- Field Nama Lengkap -->
            <div>
                <label for="name" class="block text-sm font-bold text-gray-700 mb-2">
                    Nama Lengkap <span class="text-red-500">*</span>
                </label>
                <input type="text" name="name" id="name" class="w-full px-4 py-2.5 rounded-lg border border-gray-300 text-gray-900 focus:ring-2 focus:ring-[#1a3e72] focus:border-[#1a3e72] transition-all text-sm font-medium @error('name') border-red-500 ring-2 ring-red-200 @enderror" value="{{ old('name') }}" required placeholder="Masukkan nama lengkap">
                @error('name')
                <p class="text-xs font-semibold text-red-600 mt-1.5 flex items-center gap-1">
                    <i class="fas fa-exclamation-circle"></i> {{ $message }}
                </p>
                @enderror
            </div>

            <!-- Field Email -->
            <div>
                <label for="email" class="block text-sm font-bold text-gray-700 mb-2">
                    Email <span class="text-red-500">*</span>
                </label>
                <input type="email" name="email" id="email" class="w-full px-4 py-2.5 rounded-lg border border-gray-300 text-gray-900 focus:ring-2 focus:ring-[#1a3e72] focus:border-[#1a3e72] transition-all text-sm font-medium @error('email') border-red-500 ring-2 ring-red-200 @enderror" value="{{ old('email') }}" required placeholder="contoh@domain.com" autocomplete="new-email">
                @error('email')
                <p class="text-xs font-semibold text-red-600 mt-1.5 flex items-center gap-1">
                    <i class="fas fa-exclamation-circle"></i> {{ $message }}
                </p>
                @enderror
            </div>

            <!-- Field Password & Checklist -->
            <div>
                <label for="password" class="block text-sm font-bold text-gray-700 mb-1">
                    Password <span class="text-red-500">*</span>
                </label>
                
                <!-- Password Input Container with Native Inline Event Handlers & Right-Aligned Eye Icon -->
                <div class="relative w-full" style="position: relative;">
                    <input type="password" name="password" id="password" oninput="window.checkPasswordStrength()" onkeyup="window.checkPasswordStrength()" class="w-full pl-4 pr-12 py-2.5 rounded-lg border border-gray-300 text-gray-900 focus:ring-2 focus:ring-[#1a3e72] focus:border-[#1a3e72] transition-all text-sm font-medium @error('password') border-red-500 ring-2 ring-red-200 @enderror" required placeholder="Buat password baru" autocomplete="new-password" style="padding-right: 48px;">
                    
                    <button type="button" id="togglePassword" onclick="window.togglePasswordVisibility()" class="text-gray-400 hover:text-[#1a3e72] focus:outline-none p-1.5 flex items-center justify-center transition-colors" style="position: absolute; right: 12px; top: 50%; transform: translateY(-50%); z-index: 10; background: transparent; border: none;" title="Lihat/Sembunyikan Password">
                        <i class="fas fa-eye-slash text-base"></i>
                    </button>
                </div>

                @error('password')
                <p class="text-xs font-semibold text-red-600 mt-1.5 flex items-center gap-1">
                    <i class="fas fa-exclamation-circle"></i> {{ $message }}
                </p>
                @enderror

                <!-- Syarat Keamanan Password Checklist Box (Distinct Soft Gray Card Section) -->
                <div class="mt-4 p-4 sm:p-5 rounded-2xl shadow-2xs transition-all duration-300" style="background-color: #f1f5f9; border: 1px solid #cbd5e1;">
                    <div class="flex items-center gap-2 mb-3 pb-2.5 border-b border-slate-300">
                        <i class="fas fa-shield-alt text-[#1e2a78] text-sm"></i>
                        <span class="text-xs font-bold text-[#1e2a78] uppercase tracking-wider">Syarat Keamanan Password</span>
                    </div>

                    <div class="space-y-2 sm:space-y-2.5">
                        <!-- Rule 1: Min 8 Karakter -->
                        <div id="rule-min" class="flex items-center gap-2.5 text-xs text-slate-600 font-medium transition-colors duration-200">
                            <span class="rule-icon-box shrink-0 flex items-center justify-center">
                                <i class="far fa-circle text-sm text-slate-400"></i>
                            </span>
                            <span class="rule-text">Minimal 8 karakter</span>
                        </div>

                        <!-- Rule 2: Huruf Besar -->
                        <div id="rule-upper" class="flex items-center gap-2.5 text-xs text-slate-600 font-medium transition-colors duration-200">
                            <span class="rule-icon-box shrink-0 flex items-center justify-center">
                                <i class="far fa-circle text-sm text-slate-400"></i>
                            </span>
                            <span class="rule-text">Huruf besar (A-Z)</span>
                        </div>

                        <!-- Rule 3: Huruf Kecil -->
                        <div id="rule-lower" class="flex items-center gap-2.5 text-xs text-slate-600 font-medium transition-colors duration-200">
                            <span class="rule-icon-box shrink-0 flex items-center justify-center">
                                <i class="far fa-circle text-sm text-slate-400"></i>
                            </span>
                            <span class="rule-text">Huruf kecil (a-z)</span>
                        </div>

                        <!-- Rule 4: Angka -->
                        <div id="rule-number" class="flex items-center gap-2.5 text-xs text-slate-600 font-medium transition-colors duration-200">
                            <span class="rule-icon-box shrink-0 flex items-center justify-center">
                                <i class="far fa-circle text-sm text-slate-400"></i>
                            </span>
                            <span class="rule-text">Angka (0-9)</span>
                        </div>

                        <!-- Rule 5: Simbol -->
                        <div id="rule-symbol" class="flex items-center gap-2.5 text-xs text-slate-600 font-medium transition-colors duration-200">
                            <span class="rule-icon-box shrink-0 flex items-center justify-center">
                                <i class="far fa-circle text-sm text-slate-400"></i>
                            </span>
                            <span class="rule-text">Simbol / Karakter Spesial (!@#$%^&*)</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="pt-4 border-t border-gray-100 flex flex-wrap items-center justify-end gap-3">
                <a href="{{ route('admin.index') }}" class="inline-flex items-center gap-2 px-5 py-2.5 text-sm font-semibold rounded-lg shadow-xs transition-all border border-gray-300" style="background-color: #ffffff !important; color: #374151 !important; text-decoration: none !important;">
                    <i class="fas fa-times text-xs" style="color: #6b7280 !important;"></i>
                    <span>Batal</span>
                </a>
                <button type="submit" class="inline-flex items-center gap-2 px-6 py-2.5 text-sm font-bold rounded-lg shadow-md hover:opacity-95 transition-all cursor-pointer" style="background-color: #1a3e72 !important; color: #ffffff !important; border: none !important;">
                    <i class="fas fa-plus text-xs" style="color: #ffffff !important;"></i>
                    <span style="color: #ffffff !important;">Simpan Admin Baru</span>
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // Global password toggle function
    window.togglePasswordVisibility = function() {
        const passwordInput = document.getElementById("password");
        const togglePasswordBtn = document.getElementById("togglePassword");
        if (passwordInput && togglePasswordBtn) {
            const isPassword = passwordInput.getAttribute("type") === "password";
            passwordInput.setAttribute("type", isPassword ? "text" : "password");
            const icon = togglePasswordBtn.querySelector("i");
            if (icon) {
                icon.className = isPassword ? "fas fa-eye text-base text-[#1a3e72]" : "fas fa-eye-slash text-base text-gray-400";
            }
        }
    };

    // Global real-time password strength checklist function
    (function() {
        const MET_ICON = '<i class="fas fa-check-circle text-sm" style="color: #10b981 !important;"></i>';
        const UNMET_ICON = '<i class="far fa-circle text-slate-400 text-sm"></i>';

        const rules = {
            min: { id: "rule-min", test: val => val.length >= 8 },
            upper: { id: "rule-upper", test: val => /[A-Z]/.test(val) },
            lower: { id: "rule-lower", test: val => /[a-z]/.test(val) },
            number: { id: "rule-number", test: val => /[0-9]/.test(val) },
            symbol: { id: "rule-symbol", test: val => /[!@#$%^&*()_+\-=\[\]{};':"\\|,.<>\/?]/.test(val) },
        };

        window.checkPasswordStrength = function() {
            const passwordInput = document.getElementById("password");
            if (!passwordInput) return;

            const val = passwordInput.value;

            for (const key in rules) {
                const { id, test } = rules[key];
                const el = document.getElementById(id);
                if (!el) continue;

                const passed = test(val);
                const iconSpan = el.querySelector(".rule-icon-box");

                // Always keep text color constant dark/black (#1e293b / slate-800)
                el.className = 'flex items-center gap-2.5 text-xs text-slate-800 font-medium transition-colors duration-200';
                el.style.color = '#1e293b';

                if (passed) {
                    if (iconSpan) {
                        iconSpan.innerHTML = MET_ICON;
                    }
                } else {
                    if (iconSpan) {
                        iconSpan.innerHTML = UNMET_ICON;
                    }
                }
            }
        };

        // Run check on initial load & DOMReady
        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', window.checkPasswordStrength);
        } else {
            window.checkPasswordStrength();
        }
    })();
</script>
@endpush