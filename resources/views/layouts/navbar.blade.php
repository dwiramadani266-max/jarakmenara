<nav class="sticky top-0 z-50 bg-gradient-to-r from-[#0d1544] via-[#1e2a78] to-[#283794] text-white shadow-xl backdrop-blur-md bg-opacity-95 transition-all">
    <div class="w-full px-4 sm:px-6">
        <div class="flex items-center justify-between h-20 sm:h-24 py-2">
            <!-- Brand / Logo -->
            <div class="flex items-center">
                @php
                $logoPath = null;
                if (file_exists(public_path('img/logo-kominfo.png'))) {
                    $logoPath = 'img/logo-kominfo.png';
                } elseif (file_exists(public_path('img/logo-kominfo.jpg'))) {
                    $logoPath = 'img/logo-kominfo.jpg';
                }
                @endphp

                <a href="/" class="flex items-center group">
                    @if($logoPath)
                    <img src="{{ asset($logoPath) }}" alt="Logo Kominfo" class="h-12 sm:h-14 md:h-16 w-auto object-contain transition-all duration-300 group-hover:scale-105 filter drop-shadow-[0_2px_10px_rgba(255,255,255,0.35)]">
                    @else
                    <span class="font-extrabold text-xl sm:text-2xl tracking-wider text-white group-hover:text-blue-200 transition-colors drop-shadow-md">DISKOMINFO TULUNGAGUNG</span>
                    @endif
                </a>
            </div>

            <!-- Nav Links -->
            <div class="flex items-center space-x-3 sm:space-x-5">
                <a href="/" class="flex items-center space-x-2 px-4 py-2.5 rounded-xl text-sm sm:text-base font-medium text-white bg-white/15 backdrop-blur-sm transition-all duration-200 hover:bg-white/25 shadow-sm">
                    <i class="fas fa-home text-blue-200"></i>
                    <span>Home</span>
                </a>

                <a href="{{ url('/maps') }}" class="flex items-center space-x-2 px-4 py-2.5 rounded-xl text-sm sm:text-base font-medium text-white/90 hover:text-white hover:bg-white/10 transition-all duration-200">
                    <i class="fas fa-map-marked-alt text-blue-200"></i>
                    <span>Maps</span>
                </a>

                @auth
                <a href="{{ route('admin.dashboard') }}" class="flex items-center space-x-2 px-4 py-2.5 rounded-xl text-sm sm:text-base font-semibold text-white bg-white/20 hover:bg-white/30 transition-all duration-200">
                    <i class="fas fa-tachometer-alt"></i>
                    <span>Dashboard Admin</span>
                </a>
                @else
                <a href="{{ route('login') }}" class="flex items-center space-x-2 px-5 py-2.5 rounded-xl text-sm sm:text-base font-semibold text-white bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-500 hover:to-indigo-500 shadow-md hover:shadow-lg transition-all duration-200 hover:-translate-y-0.5">
                    <i class="fas fa-user-shield"></i>
                    <span>Login Admin</span>
                </a>
                @endauth
            </div>
        </div>
    </div>
</nav>