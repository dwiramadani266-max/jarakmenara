<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Login Admin | Sistem Informasi Menara Telekomunikasi</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: { sans: ['Poppins', 'sans-serif'] },
                    colors: {
                        'navy-dark':    '#0f1738',
                        'navy-primary': '#1e2a78',
                        'navy-light':   '#3d4fb0',
                    }
                }
            }
        }
    </script>
    @livewireStyles
    <style>
        body { font-family: 'Poppins', sans-serif; }

        @keyframes pulseGlow {
            0%, 100% { opacity: .15; transform: scale(1); }
            50%       { opacity: .30; transform: scale(1.08); }
        }
        .animate-pulse-glow { animation: pulseGlow 7s infinite ease-in-out; }

        /* Custom checkbox accent */
        input[type="checkbox"] { accent-color: #1e2a78; }

        /* Input focus ring override for non-Tailwind JIT */
        .custom-input:focus {
            outline: none;
            box-shadow: 0 0 0 3px rgba(30, 42, 120, 0.2);
            border-color: #1e2a78;
        }
    </style>
</head>
<body class="h-full antialiased bg-slate-100">

<div class="min-h-screen grid grid-cols-1 lg:grid-cols-2">

    {{-- ============================================================
         KOLOM KIRI — Panel Branding (hanya tampil di lg ke atas)
    ============================================================ --}}
    <div class="relative hidden lg:flex flex-col items-center justify-center overflow-hidden
                bg-gradient-to-br from-[#0a1033] via-[#1e2a78] to-[#3d4fb0]
                text-white px-12 py-16 select-none">

        {{-- Dot pattern overlay --}}
        <div class="absolute inset-0 opacity-10
                    bg-[radial-gradient(#fff_1px,transparent_1px)]
                    [background-size:22px_22px] pointer-events-none"></div>

        {{-- Ambient glow circles --}}
        <div class="absolute -top-28 -left-28 w-80 h-80 bg-blue-400/20 rounded-full blur-3xl animate-pulse-glow"></div>
        <div class="absolute -bottom-28 -right-28 w-96 h-96 bg-indigo-500/20 rounded-full blur-3xl animate-pulse-glow"
             style="animation-delay:3.5s"></div>

        {{-- Decorative tower icon --}}
        <div class="absolute right-8 bottom-10 text-white/[0.05] pointer-events-none">
            <i class="fas fa-broadcast-tower" style="font-size:16rem; line-height:1;"></i>
        </div>

        {{-- Logo --}}
        @php
            $logoPath = null;
            if (file_exists(public_path('img/logo-kominfo.png'))) $logoPath = 'img/logo-kominfo.png';
            elseif (file_exists(public_path('img/logo-kominfo.jpg'))) $logoPath = 'img/logo-kominfo.jpg';
        @endphp

        <div class="relative z-10 flex flex-col items-center text-center max-w-md">
            @if($logoPath)
            <img src="{{ asset($logoPath) }}" alt="Logo Kominfo"
                 class="h-20 w-auto object-contain mb-8 drop-shadow-[0_4px_16px_rgba(255,255,255,0.3)]">
            @endif

            {{-- Badge --}}
            <span class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full text-xs font-semibold
                         uppercase tracking-widest bg-white/10 border border-white/20 text-blue-200 mb-6">
                <i class="fas fa-shield-halved text-xs"></i> Panel Administrator
            </span>

            <h1 class="text-3xl xl:text-4xl font-extrabold leading-tight tracking-tight text-white drop-shadow mb-4">
                Sistem Informasi<br>Menara Telekomunikasi
            </h1>

            <p class="text-blue-100/80 text-sm sm:text-base leading-relaxed">
                Platform terintegrasi untuk manajemen dan pemantauan menara telekomunikasi
                di <strong class="text-white font-semibold">Kabupaten Tulungagung</strong>.
            </p>

            {{-- Decorative divider --}}
            <div class="mt-10 flex items-center gap-4 w-full">
                <div class="flex-1 h-px bg-white/15"></div>
                <span class="text-white/30 text-xs uppercase tracking-widest">DISKOMINFO</span>
                <div class="flex-1 h-px bg-white/15"></div>
            </div>
        </div>
    </div>

    {{-- ============================================================
         KOLOM KANAN — Form Login
    ============================================================ --}}
    <div class="flex flex-col justify-center items-center min-h-screen px-6 py-12 bg-slate-50">

        {{-- Mobile-only: logo kecil di atas --}}
        <div class="lg:hidden flex flex-col items-center mb-8">
            @if($logoPath)
            <img src="{{ asset($logoPath) }}" alt="Logo Kominfo" class="h-12 w-auto object-contain mb-3
                 drop-shadow filter brightness-[0.9]">
            @endif
            <span class="text-xs font-bold uppercase tracking-widest text-[#1e2a78]">
                Sistem Informasi Menara Telekomunikasi
            </span>
        </div>

        <div class="w-full max-w-md">

            {{-- Form heading --}}
            <div class="mb-8">
                <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">
                    Masuk ke Akun Anda
                </h2>
                <p class="mt-1.5 text-sm text-slate-500">
                    Gunakan kredensial administrator untuk mengakses panel.
                </p>
            </div>

            {{-- Session status --}}
            @if (session('status'))
            <div class="mb-5 flex items-center gap-3 bg-green-50 border-l-4 border-green-500 rounded-r-lg p-4 text-sm text-green-800">
                <i class="fas fa-check-circle text-green-500 flex-shrink-0"></i>
                {{ session('status') }}
            </div>
            @endif

            {{-- Validation errors --}}
            @if ($errors->any())
            <div class="mb-5 bg-red-50 border-l-4 border-red-400 rounded-r-lg p-4 text-sm text-red-800 shadow-xs">
                <div class="flex items-start gap-3">
                    <i class="fas fa-triangle-exclamation text-red-400 flex-shrink-0 mt-0.5"></i>
                    <div>
                        <p class="font-semibold mb-1">Terdapat kesalahan:</p>
                        <ul class="list-disc list-inside space-y-0.5">
                            @foreach ($errors->all() as $error)
                            <li>{{ $error == 'These credentials do not match our records.' ? 'Email atau password yang Anda masukkan salah. Silakan periksa kembali.' : $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>
            @endif

            {{-- LOGIN FORM --}}
            <form method="POST" action="{{ route('login') }}" class="space-y-5">
                @csrf

                {{-- Email --}}
                <div>
                    <label for="email"
                           class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">
                        Email
                    </label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 flex items-center pl-3.5 pointer-events-none text-slate-400">
                            <i class="fas fa-envelope text-sm"></i>
                        </span>
                        <input id="email" name="email" type="email"
                               value="{{ old('email') }}"
                               required autofocus autocomplete="username"
                               placeholder="admin@diskominfo.go.id"
                               class="custom-input w-full pl-10 pr-4 py-3 rounded-lg border
                                      bg-white text-slate-800 text-sm placeholder-slate-400
                                      border-slate-300 transition-colors duration-200
                                      @error('email') border-red-400 bg-red-50 @enderror">
                    </div>
                </div>

                {{-- Password --}}
                <div>
                    <label for="password"
                           class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">
                        Password
                    </label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 flex items-center pl-3.5 pointer-events-none text-slate-400">
                            <i class="fas fa-lock text-sm"></i>
                        </span>
                        <input id="password" name="password" type="password"
                               required autocomplete="current-password"
                               placeholder="••••••••"
                               class="custom-input w-full pl-10 pr-12 py-3 rounded-lg border
                                      bg-white text-slate-800 text-sm placeholder-slate-400
                                      border-slate-300 transition-colors duration-200
                                      @error('password') border-red-400 bg-red-50 @enderror">
                        {{-- Toggle show/hide --}}
                        <button type="button"
                                onclick="togglePassword()"
                                id="toggle-pwd-btn"
                                class="absolute inset-y-0 right-0 flex items-center pr-3.5 text-slate-400
                                       hover:text-slate-600 transition-colors focus:outline-none"
                                aria-label="Toggle password visibility">
                            <i id="eye-icon" class="fas fa-eye text-sm"></i>
                        </button>
                    </div>
                </div>

                {{-- Captcha --}}
                <div>
                    <label for="captcha"
                           class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">
                        Kode CAPTCHA
                    </label>
                    <div class="flex items-center gap-2 mb-2">
                        <div class="relative flex-1 overflow-hidden rounded-lg border border-slate-300 bg-white p-1 flex items-center justify-center min-h-[46px]">
                            <img id="captcha-img" src="{{ captcha_src('flat') }}" alt="CAPTCHA Kode" class="h-10 object-contain rounded">
                        </div>
                        <button type="button"
                                onclick="refreshCaptcha()"
                                id="refresh-captcha-btn"
                                title="Ganti Kode CAPTCHA"
                                class="inline-flex items-center justify-center w-11 h-11 rounded-lg
                                       bg-slate-100 border border-slate-300 text-slate-600
                                       hover:bg-[#1e2a78] hover:text-white hover:border-[#1e2a78]
                                       active:scale-95 transition-all duration-200 focus:outline-none"
                                aria-label="Refresh Captcha">
                            <i id="refresh-icon" class="fas fa-sync-alt text-sm"></i>
                        </button>
                    </div>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 flex items-center pl-3.5 pointer-events-none text-slate-400">
                            <i class="fas fa-shield-alt text-sm"></i>
                        </span>
                        <input id="captcha" name="captcha" type="text"
                               required autocomplete="off"
                               placeholder="Masukkan kode di atas"
                               class="custom-input w-full pl-10 pr-4 py-3 rounded-lg border
                                      bg-white text-slate-800 text-sm placeholder-slate-400
                                      border-slate-300 transition-colors duration-200
                                      @error('captcha') border-red-400 bg-red-50 @enderror">
                    </div>
                    @error('captcha')
                        <p class="mt-1 text-xs text-red-500 font-medium">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Remember me + Forgot password --}}
                <div class="flex items-center justify-between">
                    <label for="remember_me" class="flex items-center gap-2 cursor-pointer group">
                        <input id="remember_me" name="remember" type="checkbox"
                               class="w-4 h-4 rounded border-slate-300 cursor-pointer">
                        <span class="text-sm text-slate-600 group-hover:text-slate-800 transition-colors">
                            Ingat saya
                        </span>
                    </label>

                    @if (Route::has('password.request'))
                    <a href="{{ route('password.request') }}"
                       class="text-sm font-medium text-[#1e2a78] hover:text-[#3d4fb0]
                              hover:underline underline-offset-2 transition-all duration-200">
                        Lupa password?
                    </a>
                    @endif
                </div>

                {{-- Submit button --}}
                <button type="submit"
                        class="w-full flex items-center justify-center gap-2.5
                               bg-gradient-to-r from-[#1e2a78] to-[#3d4fb0]
                               hover:from-[#162060] hover:to-[#2e3d9e]
                               text-white font-bold py-3.5 px-6 rounded-lg
                               shadow-md hover:shadow-lg hover:scale-[1.02]
                               active:scale-100 transition-all duration-200 text-base
                               focus:outline-none focus:ring-2 focus:ring-[#1e2a78] focus:ring-offset-2">
                    <i class="fas fa-right-to-bracket text-sm"></i>
                    Masuk
                </button>
            </form>

            {{-- Back to home link --}}
            <div class="mt-8 text-center">
                <a href="{{ url('/') }}"
                   class="inline-flex items-center gap-2 text-sm text-slate-500
                          hover:text-[#1e2a78] transition-colors duration-200 group">
                    <i class="fas fa-arrow-left text-xs group-hover:-translate-x-0.5 transition-transform duration-200"></i>
                    Kembali ke Beranda
                </a>
            </div>

        </div>{{-- /max-w-md --}}
    </div>{{-- /right col --}}

</div>{{-- /grid --}}

@livewireScripts
<script>
    function togglePassword() {
        const input   = document.getElementById('password');
        const icon    = document.getElementById('eye-icon');
        const isHide  = input.type === 'password';
        input.type    = isHide ? 'text' : 'password';
        icon.classList.toggle('fa-eye',        !isHide);
        icon.classList.toggle('fa-eye-slash',   isHide);
    }

    function refreshCaptcha() {
        const icon = document.getElementById('refresh-icon');
        if (icon) icon.classList.add('fa-spin');

        fetch('{{ route('reload.captcha') }}')
            .then(response => response.json())
            .then(data => {
                const captchaImg = document.getElementById('captcha-img');
                if (captchaImg && data.captcha) {
                    captchaImg.src = data.captcha;
                }
            })
            .catch(error => console.error('Gagal memperbarui captcha:', error))
            .finally(() => {
                if (icon) {
                    setTimeout(() => icon.classList.remove('fa-spin'), 400);
                }
            });
    }
</script>
</body>
</html>