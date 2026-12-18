<!DOCTYPE html>
<html lang="id" class="scroll-smooth">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home | Menara Kominfo Tulungagung</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css" />
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Figtree:wght@400;500;600;700&family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    @stack('styles')
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Poppins', 'sans-serif'],
                    },
                    colors: {
                        'navy-dark': '#0f1738',
                        'navy-primary': '#030a38ff',
                        'navy-light': '#3d4fb0',
                    }
                }
            }
        }
    </script>
    <style>
        body {
            font-family: 'Poppins', sans-serif;
        }

        .scroll-reveal {
            opacity: 0;
            transform: translateY(30px);
            transition: all 0.7s cubic-bezier(0.16, 1, 0.3, 1);
        }

        .scroll-reveal.revealed {
            opacity: 1;
            transform: translateY(0);
        }

        @keyframes pulseGlow {
            0%, 100% { opacity: 0.2; transform: scale(1); }
            50% { opacity: 0.4; transform: scale(1.08); }
        }

        .animate-pulse-glow {
            animation: pulseGlow 6s infinite ease-in-out;
        }


        .ticker-container {
            overflow: hidden;
            white-space: nowrap;
            width: 100%;
            background: linear-gradient(to bottom, rgba(0, 0, 0, 0.4), rgba(0, 0, 0, 0.18));
        }

        .ticker-text {
            display: inline-block;
            white-space: nowrap;
            padding-left: 100%;
            font-family: 'Figtree', 'Poppins', sans-serif;
            font-size: 1.125rem;
            font-weight: 600;
            animation: ticker-scroll 34s linear infinite;
            text-shadow: 0 2px 10px rgba(0, 0, 0, 0.95), 0 1px 4px rgba(0, 0, 0, 0.9);
        }

        @media (max-width: 640px) {
            .ticker-text {
                font-size: 0.95rem;
            }
        }

        .ticker-text:hover {
            animation-play-state: paused;
        }

        @keyframes ticker-scroll {
            0% { transform: translateX(0); }
            100% { transform: translateX(-100%); }
        }
    </style>
</head>

<body class="bg-slate-50 text-slate-800 antialiased flex flex-col min-h-screen">
    <!-- Navbar -->
    @include('layouts.navbar')

    <!-- HERO SECTION WITH DYNAMIC SLIDESHOW & NAVY COLOR BLENDING -->
    <header class="relative min-h-[640px] md:min-h-[720px] flex flex-col justify-between overflow-hidden text-center text-white">
        <!-- Background Slideshow Container (Dynamic Scan) -->
        <div id="hero-slideshow" class="absolute inset-0 z-0">
            @foreach($heroImages as $index => $image)
            <div class="hero-slide absolute inset-0 bg-cover bg-center bg-no-repeat transition-opacity duration-1000 ease-in-out {{ $index === 0 ? 'opacity-100' : 'opacity-0' }}"
                 style="filter: brightness(0.88) contrast(1.05) blur(3px); transform: scale(1.03); {{ $index === 0 ? "background-image: url('" . $image . "');" : "" }}"
                 data-bg="{{ $image }}">
            </div>
            @endforeach
        </div>

        <!-- Soft Navy Gradient Overlay (Keeps photos visible & text high-contrast) -->
        <div class="absolute inset-0 bg-gradient-to-b from-[#0a1033]/75 via-[#1e2a78]/60 to-[#121b54]/85 z-[1] pointer-events-none"></div>

        <!-- Ambient Glow Circles -->
        <div class="absolute -top-32 -left-32 w-96 h-96 bg-blue-500/15 rounded-full blur-3xl animate-pulse-glow z-[1] pointer-events-none"></div>
        <div class="absolute -bottom-32 -right-32 w-96 h-96 bg-indigo-500/15 rounded-full blur-3xl animate-pulse-glow z-[1] pointer-events-none" style="animation-delay: 3s;"></div>

        <!-- Hero Content -->
        <div class="relative z-10 max-w-6xl mx-auto px-4 pt-12 pb-8 flex flex-col items-center my-auto">
            <!-- Single Prominent Logo (Centered) -->
            <div class="mb-6">
                <img src="{{ asset('img/logo-tulungagung.png') }}" alt="Logo Kabupaten Tulungagung" class="h-32 sm:h-36 md:h-40 w-auto drop-shadow-2xl object-contain hover:scale-105 transition-transform duration-300">
            </div>

            <!-- Unified 2-Line Title (Perfectly Centered) -->
            <h1 class="w-full flex flex-col items-center text-center drop-shadow-md">
                <span class="block text-xl sm:text-2xl md:text-3xl font-semibold tracking-wide text-blue-100 mb-2 drop-shadow text-center">
                    Selamat Datang Di Sistem
                </span>
                <span class="block text-2xl sm:text-3xl md:text-3xl lg:text-4xl xl:text-[2.75rem] font-extrabold text-white tracking-tight leading-tight drop-shadow-md whitespace-normal md:whitespace-nowrap text-center">
                    Informasi Menara Telekomunikasi Tulungagung
                </span>
            </h1>

            <!-- Hero Action Buttons -->
            <div class="mt-8 sm:mt-10 flex flex-wrap justify-center gap-4 sm:gap-5 w-full sm:w-auto">
                <a href="{{ url('/maps') }}" class="w-full sm:w-auto inline-flex items-center justify-center gap-3 bg-white text-[#1e2a78] hover:bg-blue-50 font-bold px-8 py-3.5 sm:py-4 rounded-full shadow-lg hover:shadow-2xl hover:-translate-y-0.5 active:translate-y-0 transition-all duration-300 group text-base">
                    <i class="fas fa-map-marked-alt text-lg group-hover:scale-110 transition-transform"></i>
                    <span>Jelajahi Peta</span>
                </a>

                <a href="#tentang" class="w-full sm:w-auto inline-flex items-center justify-center gap-2 border-2 border-white/70 text-white hover:bg-white/15 hover:border-white font-semibold px-8 py-3.5 sm:py-4 rounded-full backdrop-blur-md transition-all duration-300 text-base">
                    <i class="fas fa-info-circle text-lg"></i>
                    <span>Pelajari Lebih Lanjut</span>
                </a>
            </div>

            <!-- Slide Dots Indicator -->
            @if(count($heroImages) > 1)
            <div class="mt-8 flex items-center justify-center gap-2">
                @foreach($heroImages as $index => $image)
                <button onclick="goToSlide({{ $index }})"
                        class="slide-dot transition-all duration-300 shadow-md {{ $index === 0 ? 'w-8 h-2.5 rounded-full bg-white' : 'w-2.5 h-2.5 rounded-full bg-white/40 hover:bg-white/70' }}"
                        aria-label="Slide {{ $index + 1 }}"></button>
                @endforeach
            </div>
            @endif
        </div>

        <!-- TICKER / RUNNING TEXT BAR (Full-Bleed Selebar Layar) -->
        <div class="relative z-20 w-full mb-12 sm:mb-16 md:mb-20">
            <div class="ticker-container text-white py-3.5 sm:py-4 shadow-md border-t border-b border-white/15">
                <div class="ticker-text tracking-wide">
                    <span>Selamat datang di Sistem Informasi Menara Telekomunikasi Kabupaten Tulungagung — platform resmi Dinas Komunikasi dan Informatika untuk transparansi data infrastruktur telekomunikasi, diperbarui secara berkala guna mendukung pemerataan akses digital di seluruh wilayah Tulungagung.</span>
                </div>
            </div>
        </div>

        <!-- Modern Curve SVG Transition -->
        <div class="absolute bottom-0 left-0 right-0 w-full overflow-hidden leading-none z-10 pointer-events-none">
            <svg class="relative block w-full h-12 sm:h-16 md:h-20 text-slate-50" viewBox="0 0 1440 120" fill="none" preserveAspectRatio="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M0,32L60,42.7C120,53,240,75,360,80C480,85,600,75,720,58.7C840,43,960,21,1080,21.3C1200,21,1320,43,1380,53.3L1440,64L1440,120L1380,120C1320,120,1200,120,1080,120C960,120,840,120,720,120C600,120,480,120,360,120C240,120,120,120,60,120L0,120Z" fill="currentColor"></path>
            </svg>
        </div>
    </header>

    <!-- KONTEN UTAMA / SECTION FITUR -->
    <main class="flex-grow max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-12 w-full">
        <!-- Section Header -->
        <div id="tentang" class="text-center max-w-3xl mx-auto scroll-reveal">
            <span class="inline-flex items-center gap-1.5 px-4 py-1.5 rounded-full text-xs font-bold uppercase tracking-wider bg-blue-100 text-[#1e2a78] border border-blue-200/80 mb-4 shadow-sm">
                <i class="fas fa-shield-alt text-xs"></i> TENTANG KAMI
            </span>
            <h2 class="text-3xl sm:text-4xl font-extrabold text-slate-800 tracking-tight leading-tight">
                Selamat Datang di Sistem Menara Telekomunikasi
            </h2>
            <div class="w-16 h-1.5 bg-gradient-to-r from-[#1e2a78] to-[#3d4fb0] rounded-full mx-auto my-5"></div>
            <p class="text-slate-600 text-base sm:text-lg leading-relaxed">
                Platform terintegrasi untuk manajemen dan pemantauan menara telekomunikasi di Kabupaten Tulungagung. Sistem kami menyediakan solusi cerdas untuk pengelolaan infrastruktur telekomunikasi.
            </p>
        </div>

        <!-- ===== PREMIUM STATS BAND ===== -->
        <div class="mt-14 sm:mt-20 mx-auto w-full max-w-7xl scroll-reveal">
            <!-- Outer wrapper: full-bleed dark band with glow -->
            <div class="relative rounded-3xl overflow-hidden bg-gradient-to-br from-[#0b1240] via-[#1e2a78] to-[#0e1957] shadow-2xl shadow-blue-950/40">

                <!-- Decorative glow blobs -->
                <div class="absolute -top-16 -left-16 w-72 h-72 bg-blue-500/10 rounded-full blur-3xl pointer-events-none"></div>
                <div class="absolute -bottom-16 -right-16 w-72 h-72 bg-indigo-400/10 rounded-full blur-3xl pointer-events-none"></div>
                <!-- Subtle grid pattern overlay -->
                <div class="absolute inset-0 opacity-[0.04] pointer-events-none" style="background-image: repeating-linear-gradient(0deg,transparent,transparent 39px,rgba(255,255,255,1) 39px,rgba(255,255,255,1) 40px),repeating-linear-gradient(90deg,transparent,transparent 39px,rgba(255,255,255,1) 39px,rgba(255,255,255,1) 40px);"></div>

                <div class="relative z-10 grid grid-cols-1 md:grid-cols-3 divide-y md:divide-y-0 md:divide-x divide-white/10">


                    <!-- Item 1: Pemetaan Digital -->
                    <div class="flex-1 flex flex-col items-center justify-center gap-4 px-6 py-10 sm:py-12 group cursor-default">
                        <!-- Icon ring -->
                        <div class="relative">
                            <div class="absolute inset-0 rounded-full bg-blue-400/20 blur-md scale-125 group-hover:scale-150 transition-transform duration-500"></div>
                            <div class="relative w-16 h-16 rounded-full bg-white/10 border border-white/20 flex items-center justify-center text-white text-2xl group-hover:bg-white/20 group-hover:border-white/40 transition-all duration-300 backdrop-blur-sm">
                                <i class="fas fa-map-marked-alt"></i>
                            </div>
                        </div>
                        <div class="text-center">
                            <div class="text-white font-bold text-lg leading-tight group-hover:text-blue-200 transition-colors duration-300">Pemetaan Digital</div>
                            <div class="text-blue-200/70 text-xs mt-1.5 leading-relaxed max-w-[180px] mx-auto">Visualisasi geografis menara telekomunikasi secara interaktif</div>
                        </div>
                        <!-- Bottom accent line -->
                        <div class="w-8 h-0.5 rounded-full bg-blue-400/50 group-hover:w-14 group-hover:bg-blue-300 transition-all duration-500"></div>
                    </div>

                    <!-- Item 2: Total Menara Terdata -->
                    <div class="flex-1 flex flex-col items-center justify-center gap-3 px-6 py-10 sm:py-12 group cursor-default">
                        <!-- Icon ring -->
                        <div class="relative">
                            <div class="absolute inset-0 rounded-full bg-cyan-400/20 blur-md scale-125 group-hover:scale-150 transition-transform duration-500"></div>
                            <div class="relative w-16 h-16 rounded-full bg-white/10 border border-white/20 flex items-center justify-center text-white text-2xl group-hover:bg-white/20 group-hover:border-white/40 transition-all duration-300 backdrop-blur-sm">
                                <i class="fas fa-broadcast-tower"></i>
                            </div>
                        </div>
                        <div class="text-center">
                            <!-- Big animated counter -->
                            <div class="text-5xl sm:text-6xl font-black text-white tracking-tight leading-none counter-up drop-shadow-lg" data-target="{{ $stats['total_menara'] ?? 0 }}">0</div>
                            <div class="mt-2 text-sm font-semibold text-blue-100/90 uppercase tracking-widest">Total Menara Terdata</div>
                            <div class="mt-1.5 inline-flex items-center gap-1.5 bg-white/10 rounded-full px-3 py-1 text-xs text-blue-200/80">
                                <i class="fas fa-building text-[10px]"></i>
                                {{ $stats['total_provider_menara'] ?? 0 }} Perusahaan
                            </div>
                        </div>
                        <div class="w-8 h-0.5 rounded-full bg-cyan-400/50 group-hover:w-14 group-hover:bg-cyan-300 transition-all duration-500"></div>
                    </div>

                    <!-- Item 3: Total Tiang Fiber Optik -->
                    <div class="flex-1 flex flex-col items-center justify-center gap-3 px-6 py-10 sm:py-12 group cursor-default">
                        <!-- Icon ring -->
                        <div class="relative">
                            <div class="absolute inset-0 rounded-full bg-violet-400/20 blur-md scale-125 group-hover:scale-150 transition-transform duration-500"></div>
                            <div class="relative w-16 h-16 rounded-full bg-white/10 border border-white/20 flex items-center justify-center text-white text-2xl group-hover:bg-white/20 group-hover:border-white/40 transition-all duration-300 backdrop-blur-sm">
                                <i class="fas fa-network-wired"></i>
                            </div>
                        </div>
                        <div class="text-center">
                            <div class="text-5xl sm:text-6xl font-black text-white tracking-tight leading-none counter-up drop-shadow-lg" data-target="{{ $stats['total_tiang_fo'] ?? 0 }}">0</div>
                            <div class="mt-2 text-sm font-semibold text-blue-100/90 uppercase tracking-widest">Total Tiang Fiber Optik</div>
                            <div class="mt-1.5 inline-flex items-center gap-1.5 bg-white/10 rounded-full px-3 py-1 text-xs text-blue-200/80">
                                <i class="fas fa-building text-[10px]"></i>
                                {{ $stats['total_provider_fo'] ?? 0 }} Perusahaan
                            </div>
                        </div>
                        <div class="w-8 h-0.5 rounded-full bg-violet-400/50 group-hover:w-14 group-hover:bg-violet-300 transition-all duration-500"></div>
                    </div>

                </div>
            </div>
        </div>
        <!-- ===== END PREMIUM STATS BAND ===== -->

        <!-- SECTION TEMUKAN MENARA TELEKOMUNIKASI (Clean & Minimalist Section) -->
        <section class="mt-20 sm:mt-24 py-12 px-4 sm:px-6 relative scroll-reveal text-center">
            <div class="max-w-4xl mx-auto border-t border-slate-200/80 pt-12 pb-2">
                <span class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full text-xs font-bold uppercase tracking-wider bg-blue-100 text-[#1e2a78] border border-blue-200/80 mb-4 shadow-xs">
                    <i class="fas fa-map-marked-alt text-xs"></i> PETA GEOGRAFIS INTERAKTIF
                </span>

                <h2 class="text-3xl sm:text-4xl font-extrabold text-slate-900 tracking-tight leading-tight">
                    Temukan Menara Telekomunikasi di Tulungagung
                </h2>

                <div class="w-16 h-1.5 bg-gradient-to-r from-[#1e2a78] to-[#3d4fb0] rounded-full mx-auto my-5"></div>

                <p class="text-slate-600 text-base sm:text-lg max-w-2xl mx-auto leading-relaxed mb-8">
                    Mulai eksplorasi data menara telekomunikasi dan infrastruktur jaringan fiber optik secara interaktif di Kabupaten Tulungagung.
                </p>

                <!-- Pill Badges Bar -->
                <div class="flex flex-wrap items-center justify-center gap-3">
                    <span class="inline-flex items-center gap-2 bg-slate-100 border border-slate-200/90 rounded-full px-4 py-2 text-xs sm:text-sm font-medium text-slate-700 shadow-xs">
                        <i class="fas fa-check-circle text-emerald-500 text-xs"></i>
                        Pemetaan Real-time
                    </span>
                    <span class="inline-flex items-center gap-2 bg-slate-100 border border-slate-200/90 rounded-full px-4 py-2 text-xs sm:text-sm font-medium text-slate-700 shadow-xs">
                        <i class="fas fa-check-circle text-emerald-500 text-xs"></i>
                        Infrastruktur Terintegrasi
                    </span>
                    <span class="inline-flex items-center gap-2 bg-slate-100 border border-slate-200/90 rounded-full px-4 py-2 text-xs sm:text-sm font-medium text-slate-700 shadow-xs">
                        <i class="fas fa-check-circle text-emerald-500 text-xs"></i>
                        Kabupaten Tulungagung
                    </span>
                </div>
            </div>
        </section>


    </main>

    <!-- FOOTER SECTION -->
    <footer class="bg-[#0f1738] text-slate-300 pt-14 pb-8 border-t border-slate-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-10 lg:gap-14">

                <!-- Bagian Kontak -->
                <div class="space-y-4">
                    <h3 class="text-xl font-bold text-white relative inline-block pb-2">
                        Kontak
                        <span class="absolute bottom-0 left-0 w-12 h-1 bg-[#3d4fb0] rounded-full"></span>
                    </h3>
                    <div class="space-y-3 pt-2 text-sm sm:text-base">
                        <p class="flex items-center gap-3 hover:text-white transition-colors">
                            <i class="fas fa-envelope text-blue-400 w-5 shrink-0"></i>
                            <span>diskominfo@tulungagung.go.id</span>
                        </p>
                        <p class="flex items-center gap-3 hover:text-white transition-colors">
                            <i class="fas fa-phone text-blue-400 w-5 shrink-0"></i>
                            <span>+62 355 321123</span>
                        </p>
                        <p class="flex items-start gap-3 hover:text-white transition-colors">
                            <i class="fas fa-map-marker-alt text-blue-400 w-5 shrink-0 mt-1"></i>
                            <span>Jl. Sultan Agung No.9-11, Dusun Kedungsingkal, Ketanon, Kec. Kedungwaru, Kabupaten Tulungagung, Jawa Timur 66229</span>
                        </p>
                        <p class="flex items-center gap-3 hover:text-white transition-colors">
                            <i class="fas fa-clock text-blue-400 w-5 shrink-0"></i>
                            <span>07.30 - 16.00 WIB</span>
                        </p>
                    </div>

                    <!-- Social Links -->
                    <div class="pt-4">
                        <p class="text-xs uppercase tracking-wider text-slate-400 font-semibold mb-3">Ikuti Kami</p>
                        <div class="flex items-center gap-3">
                            <a href="https://www.facebook.com/DinasKominfoTulungagung" target="_blank" rel="noopener noreferrer" class="w-10 h-10 rounded-full bg-white/10 hover:bg-blue-600 flex items-center justify-center text-white hover:scale-110 transition-all duration-300 shadow-sm" aria-label="Facebook">
                                <i class="fab fa-facebook-f"></i>
                            </a>
                            <a href="https://www.instagram.com/dinaskominfo_tulungagung/" target="_blank" rel="noopener noreferrer" class="w-10 h-10 rounded-full bg-white/10 hover:bg-pink-600 flex items-center justify-center text-white hover:scale-110 transition-all duration-300 shadow-sm" aria-label="Instagram">
                                <i class="fab fa-instagram"></i>
                            </a>
                            <a href="https://www.youtube.com/channel/UCA6dVQwLj6xrGlkTapEGlVg" target="_blank" rel="noopener noreferrer" class="w-10 h-10 rounded-full bg-white/10 hover:bg-red-600 flex items-center justify-center text-white hover:scale-110 transition-all duration-300 shadow-sm" aria-label="YouTube">
                                <i class="fab fa-youtube"></i>
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Bagian Maps -->
                <div class="space-y-4">
                    <h3 class="text-xl font-bold text-white relative inline-block pb-2">
                        Lokasi Kami
                        <span class="absolute bottom-0 left-0 w-12 h-1 bg-[#3d4fb0] rounded-full"></span>
                    </h3>
                    <div class="rounded-2xl border border-white/10 shadow-xl overflow-hidden h-52 sm:h-56 mt-2">
                        <iframe
                            src="https://www.google.com/maps?q=-8.048994,111.904235&hl=id&z=17&output=embed"
                            width="100%"
                            height="100%"
                            style="border:0;"
                            allowfullscreen=""
                            loading="lazy"
                            referrerpolicy="no-referrer-when-downgrade"
                            title="Peta Lokasi Diskominfo Tulungagung">
                        </iframe>
                    </div>
                </div>
            </div>

            <!-- Divider & Copyright -->
            <div class="border-t border-white/10 mt-12 pt-6 text-center text-xs sm:text-sm text-slate-400">
                &copy; {{ date('Y') }} DISKOMINFO Kabupaten Tulungagung. All rights reserved.
            </div>
        </div>
    </footer>

    <!-- JavaScript for Dynamic Slideshow, Count-Up Counter & Scroll Reveal -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // ====== 1. DYNAMIC HERO SLIDESHOW WITH LAZY LOADING & BLEND TINT ======
            let currentSlide = 0;
            const slides = document.querySelectorAll('.hero-slide');
            const dots = document.querySelectorAll('.slide-dot');

            function loadSlideImage(slide) {
                if (slide && slide.dataset.bg && !slide.style.backgroundImage) {
                    slide.style.backgroundImage = `url('${slide.dataset.bg}')`;
                }
            }

            function preloadUpcomingSlides() {
                slides.forEach(slide => {
                    if (slide.dataset.bg) {
                        const img = new Image();
                        img.src = slide.dataset.bg;
                    }
                });
            }

            function showSlide(index) {
                if (!slides.length) return;

                const targetSlide = slides[index];
                loadSlideImage(targetSlide);

                slides.forEach((slide, i) => {
                    if (i === index) {
                        slide.classList.remove('opacity-0');
                        slide.classList.add('opacity-100');
                    } else {
                        slide.classList.remove('opacity-100');
                        slide.classList.add('opacity-0');
                    }
                });

                dots.forEach((dot, i) => {
                    if (i === index) {
                        dot.className = 'slide-dot w-8 h-2.5 rounded-full bg-white transition-all duration-300 shadow-md';
                    } else {
                        dot.className = 'slide-dot w-2.5 h-2.5 rounded-full bg-white/40 hover:bg-white/70 transition-all duration-300 shadow-md';
                    }
                });

                currentSlide = index;
            }

            if (slides.length > 1) {
                setTimeout(preloadUpcomingSlides, 1000);

                function nextSlide() {
                    let next = (currentSlide + 1) % slides.length;
                    showSlide(next);
                }

                window.goToSlide = function(index) {
                    showSlide(index);
                    resetSlideTimer();
                };

                let slideInterval = setInterval(nextSlide, 5000);
                function resetSlideTimer() {
                    clearInterval(slideInterval);
                    slideInterval = setInterval(nextSlide, 5000);
                }
            }

            // ====== 2. COUNT-UP COUNTER ANIMATION ======
            const counters = document.querySelectorAll('.counter-up');
            const counterObserver = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        const counter = entry.target;
                        const target = parseInt(counter.getAttribute('data-target')) || 0;
                        if (target === 0) {
                            counter.innerText = '0';
                            return;
                        }
                        let count = 0;
                        const duration = 1200; // 1.2s total
                        const stepTime = 30;
                        const totalSteps = duration / stepTime;
                        const step = Math.max(1, Math.ceil(target / totalSteps));
                        
                        const timer = setInterval(() => {
                            count += step;
                            if (count >= target) {
                                counter.innerText = target.toLocaleString('id-ID');
                                clearInterval(timer);
                            } else {
                                counter.innerText = count.toLocaleString('id-ID');
                            }
                        }, stepTime);
                        
                        counterObserver.unobserve(counter);
                    }
                });
            }, { threshold: 0.4 });

            counters.forEach(c => counterObserver.observe(c));

            // ====== 3. SCROLL REVEAL ANIMATION ======
            const reveals = document.querySelectorAll('.scroll-reveal');
            const revealObserver = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('revealed');
                    }
                });
            }, {
                threshold: 0.1,
                rootMargin: '0px 0px -40px 0px'
            });

            reveals.forEach(el => revealObserver.observe(el));
        });
    </script>
</body>

</html>