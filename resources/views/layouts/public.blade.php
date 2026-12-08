<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $title ?? 'Portal Akademik Terpadu' }} | SmartAkademik MAN 4 Jombang</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <meta name="description" content="Sistem Informasi dan Manajemen Akademik MAN 4 Jombang untuk presensi per jam pelajaran, nilai formatif, dan rekapitulasi kurikulum.">

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700,800|outfit:500,600,700,800&display=swap" rel="stylesheet" />

    <script>
        try {
            if (localStorage.getItem('theme') === 'dark') {
                document.documentElement.classList.add('dark');
            }
        } catch (e) {}
    </script>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body class="font-sans antialiased bg-surface-page text-text-primary min-h-screen flex flex-col selection:bg-brand selection:text-white relative overflow-x-clip">
    <a href="#main-content" class="skip-link">Langsung ke konten utama</a>

    <header
        class="sticky top-0 z-40 bg-surface-container-lowest border-b border-border-default"
        x-data="{
            mobileOpen: false,
            isDark: document.documentElement.classList.contains('dark'),
            init() {
                window.addEventListener('theme-changed', (e) => { this.isDark = !!e.detail.isDark; });
            }
        }"
        @keydown.escape.window="mobileOpen = false"
    >
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16 sm:h-20 gap-3">
                <a href="{{ url('/') }}" class="flex items-center gap-2.5 sm:gap-3.5 group min-w-0">
                    <div class="w-10 h-10 sm:w-11 sm:h-11 rounded-xl bg-white border border-border-default p-1 flex items-center justify-center shadow-xs shrink-0 overflow-hidden">
                        <img src="{{ asset('images/man4jombang/logo-man4-jombang.jpg') }}" width="489" height="408" alt="Logo Resmi MAN 4 Jombang" class="w-full h-full object-contain" />
                    </div>
                    <div class="flex flex-col min-w-0">
                        <span class="text-base sm:text-lg font-extrabold tracking-tight text-text-primary leading-tight font-display group-hover:text-brand transition-colors sm:whitespace-nowrap">
                            SmartAkademik
                        </span>
                        <span class="text-[11px] font-semibold text-text-secondary uppercase tracking-wider sm:whitespace-nowrap">
                            MAN 4 Jombang &bull; Denanyar
                        </span>
                    </div>
                </a>

                <nav aria-label="Navigasi Publik" class="hidden lg:flex items-center gap-0.5 xl:gap-1.5">
                    <a href="{{ url('/') }}" class="min-h-[44px] inline-flex items-center px-3 py-2 rounded-lg text-xs font-bold whitespace-nowrap transition-colors {{ request()->is('/') ? 'text-brand-dark bg-brand-surface' : 'text-text-secondary hover:text-text-primary hover:bg-surface-container-low' }}">
                        Beranda
                    </a>
                    @if(config('features.public_marketing'))
                        <a href="{{ route('tentang') }}" class="min-h-[44px] inline-flex items-center px-3 py-2 rounded-lg text-xs font-bold whitespace-nowrap transition-colors {{ request()->routeIs('tentang') ? 'text-brand-dark bg-brand-surface' : 'text-text-secondary hover:text-text-primary hover:bg-surface-container-low' }}">
                            Tentang
                        </a>
                        <a href="{{ route('fitur') }}" class="min-h-[44px] inline-flex items-center px-3 py-2 rounded-lg text-xs font-bold whitespace-nowrap transition-colors {{ request()->routeIs('fitur') ? 'text-brand-dark bg-brand-surface' : 'text-text-secondary hover:text-text-primary hover:bg-surface-container-low' }}">
                            Modul Sistem
                        </a>
                        <a href="{{ route('prestasi') }}" class="min-h-[44px] inline-flex items-center px-3 py-2 rounded-lg text-xs font-bold whitespace-nowrap transition-colors {{ request()->routeIs('prestasi') ? 'text-brand-dark bg-brand-surface' : 'text-text-secondary hover:text-text-primary hover:bg-surface-container-low' }}">
                            Prestasi Siswa
                        </a>
                        <a href="{{ route('kalender') }}" class="min-h-[44px] inline-flex items-center px-3 py-2 rounded-lg text-xs font-bold whitespace-nowrap transition-colors {{ request()->routeIs('kalender') ? 'text-brand-dark bg-brand-surface' : 'text-text-secondary hover:text-text-primary hover:bg-surface-container-low' }}">
                            Kalender Akademik
                        </a>
                        <a href="{{ route('bantuan') }}" class="min-h-[44px] inline-flex items-center px-3 py-2 rounded-lg text-xs font-bold whitespace-nowrap transition-colors {{ request()->routeIs('bantuan') ? 'text-brand-dark bg-brand-surface' : 'text-text-secondary hover:text-text-primary hover:bg-surface-container-low' }}">
                            Bantuan
                        </a>
                        <a href="{{ route('kontak') }}" class="min-h-[44px] inline-flex items-center px-3 py-2 rounded-lg text-xs font-bold whitespace-nowrap transition-colors {{ request()->routeIs('kontak') ? 'text-brand-dark bg-brand-surface' : 'text-text-secondary hover:text-text-primary hover:bg-surface-container-low' }}">
                            Kontak
                        </a>
                    @endif
                </nav>

                <div class="flex items-center gap-2 shrink-0">
                    <button
                        type="button"
                        @click="window.toggleTheme()"
                        :aria-pressed="isDark.toString()"
                        :aria-label="isDark ? 'Aktifkan mode terang' : 'Aktifkan mode gelap'"
                        :title="isDark ? 'Mode Terang' : 'Mode Gelap'"
                        class="min-w-[44px] min-h-[44px] inline-flex items-center justify-center rounded-lg text-text-secondary hover:text-brand hover:bg-brand-surface border border-border-default transition-colors"
                    >
                        <svg x-show="!isDark" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M21.752 15.002A9.72 9.72 0 0 1 18 15.75c-5.385 0-9.75-4.365-9.75-9.75 0-1.33.266-2.597.748-3.752A9.753 9.753 0 0 0 3 11.25C3 16.635 7.365 21 12.75 21a9.753 9.753 0 0 0 9.002-5.998Z" /></svg>
                        <svg x-show="isDark" x-cloak class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 3v2.25m6.364.386-1.591 1.591M21 12h-2.25m-.386 6.364-1.591-1.591M12 18.75V21m-4.773-4.227-1.591 1.591M5.25 12H3m4.227-4.773L5.636 5.636M15.75 12a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0Z" /></svg>
                    </button>

                    @auth
                        @php
                            $user = auth()->user();
                            $targetRoute = route('guru.dashboard');
                            if ($user->hasRole('admin_tu')) {
                                $targetRoute = route('admin.dashboard');
                            } elseif ($user->hasRole('waka_kurikulum')) {
                                $targetRoute = route('waka.dashboard');
                            } elseif ($user->hasRole('siswa')) {
                                $targetRoute = route('siswa.dashboard');
                            }
                        @endphp
                        <a href="{{ $targetRoute }}" class="min-h-[44px] inline-flex items-center gap-2 px-4 py-2 bg-brand text-white text-xs font-bold rounded-lg shadow-xs hover:bg-brand-hover transition-colors whitespace-nowrap">
                            <span>Buka Dashboard</span>
                        </a>
                    @else
                        <a href="{{ route('portal') }}" class="hidden sm:inline-flex min-h-[44px] items-center px-3.5 py-2 text-xs font-bold text-text-secondary hover:text-brand rounded-lg border border-border-default hover:bg-brand-surface transition-colors whitespace-nowrap">
                            Pilih Gerbang
                        </a>
                        <a href="{{ route('login') }}" class="min-h-[44px] inline-flex items-center gap-1.5 px-3.5 sm:px-5 py-2 bg-brand hover:bg-brand-hover text-white text-xs font-bold rounded-lg shadow-xs transition-colors whitespace-nowrap">
                            <span>Masuk<span class="hidden sm:inline"> Portal</span></span>
                        </a>
                    @endauth

                    <button
                        @click="mobileOpen = !mobileOpen"
                        type="button"
                        :aria-expanded="mobileOpen.toString()"
                        aria-controls="public-mobile-drawer"
                        aria-label="Buka atau tutup menu navigasi"
                        class="lg:hidden min-w-[44px] min-h-[44px] px-2.5 py-2 rounded-lg border border-border-default text-text-primary hover:bg-surface-container-low transition-colors inline-flex items-center justify-center gap-1.5 text-xs font-bold"
                    >
                        <svg x-show="!mobileOpen" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" /></svg>
                        <svg x-show="mobileOpen" x-cloak class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" /></svg>
                        <span x-text="mobileOpen ? 'Tutup' : 'Menu'">Menu</span>
                    </button>
                </div>
            </div>
        </div>

        <nav
            id="public-mobile-drawer"
            aria-label="Navigasi Mobile"
            x-show="mobileOpen"
            x-cloak
            x-transition:enter="transition ease-out duration-150"
            x-transition:enter-start="opacity-0 -translate-y-2"
            x-transition:enter-end="opacity-100 translate-y-0"
            x-transition:leave="transition ease-in duration-100"
            x-transition:leave-start="opacity-100 translate-y-0"
            x-transition:leave-end="opacity-0 -translate-y-2"
            class="lg:hidden bg-surface-container-lowest border-b border-border-default px-4 pt-2 pb-6 space-y-1.5 shadow-card"
        >
            <a @click="mobileOpen = false" href="{{ url('/') }}" class="min-h-[44px] flex items-center px-4 py-2 rounded-lg text-sm font-bold {{ request()->is('/') ? 'text-brand-dark bg-brand-surface' : 'text-text-secondary hover:bg-surface-container-low' }}">Beranda</a>
            @if(config('features.public_marketing'))
                <a @click="mobileOpen = false" href="{{ route('tentang') }}" class="min-h-[44px] flex items-center px-4 py-2 rounded-lg text-sm font-bold {{ request()->routeIs('tentang') ? 'text-brand-dark bg-brand-surface' : 'text-text-secondary hover:bg-surface-container-low' }}">Tentang Madrasah</a>
                <a @click="mobileOpen = false" href="{{ route('fitur') }}" class="min-h-[44px] flex items-center px-4 py-2 rounded-lg text-sm font-bold {{ request()->routeIs('fitur') ? 'text-brand-dark bg-brand-surface' : 'text-text-secondary hover:bg-surface-container-low' }}">Modul Sistem</a>
                <a @click="mobileOpen = false" href="{{ route('prestasi') }}" class="min-h-[44px] flex items-center px-4 py-2 rounded-lg text-sm font-bold {{ request()->routeIs('prestasi') ? 'text-brand-dark bg-brand-surface' : 'text-text-secondary hover:bg-surface-container-low' }}">Prestasi Siswa</a>
                <a @click="mobileOpen = false" href="{{ route('kalender') }}" class="min-h-[44px] flex items-center px-4 py-2 rounded-lg text-sm font-bold {{ request()->routeIs('kalender') ? 'text-brand-dark bg-brand-surface' : 'text-text-secondary hover:bg-surface-container-low' }}">Kalender Akademik</a>
                <a @click="mobileOpen = false" href="{{ route('bantuan') }}" class="min-h-[44px] flex items-center px-4 py-2 rounded-lg text-sm font-bold {{ request()->routeIs('bantuan') ? 'text-brand-dark bg-brand-surface' : 'text-text-secondary hover:bg-surface-container-low' }}">Pusat Bantuan</a>
                <a @click="mobileOpen = false" href="{{ route('kontak') }}" class="min-h-[44px] flex items-center px-4 py-2 rounded-lg text-sm font-bold {{ request()->routeIs('kontak') ? 'text-brand-dark bg-brand-surface' : 'text-text-secondary hover:bg-surface-container-low' }}">Kontak Support</a>
            @endif
            <div class="pt-3 border-t border-border-default flex gap-2">
                <a href="{{ route('portal') }}" class="flex-1 min-h-[44px] inline-flex items-center justify-center rounded-lg text-xs font-bold border border-border-default text-text-primary">Pilih Gerbang</a>
                <a href="{{ route('login') }}" class="flex-1 min-h-[44px] inline-flex items-center justify-center rounded-lg text-xs font-bold bg-brand text-white shadow-xs">Masuk Portal</a>
            </div>
        </nav>
    </header>

    <main id="main-content" tabindex="-1" class="flex-1 relative z-10 focus:outline-none">
        {{ $slot }}
    </main>

    @php
        $footerSetting = \App\Models\PengaturanAkademik::current();
    @endphp
    <footer class="bg-slate-900 text-slate-200 text-xs border-t border-slate-800 relative z-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 sm:py-12">
            <div class="grid grid-cols-1 md:grid-cols-12 gap-8 pb-8 border-b border-slate-700/80">
                <div class="md:col-span-5 space-y-3">
                    <div class="flex items-center gap-3">
                        <div class="w-11 h-11 rounded-lg bg-white p-1 flex items-center justify-center shrink-0 overflow-hidden">
                            <img src="{{ asset('images/man4jombang/logo-man4-jombang.jpg') }}" width="489" height="408" alt="Logo Resmi MAN 4 Jombang" class="w-full h-full object-contain" loading="lazy" decoding="async" />
                        </div>
                        <div>
                            <span class="text-white font-extrabold text-sm font-display block">{{ $footerSetting->nama_madrasah ?: 'MAN 4 Jombang' }}</span>
                            <span class="text-[11px] text-slate-300">SmartAkademik &bull; PP. Mamba'ul Ma'arif Denanyar</span>
                        </div>
                    </div>
                    <p class="text-xs text-slate-300 leading-relaxed max-w-md">
                        Platform operasional akademik untuk presensi kelas harian per jam pelajaran, penilaian formatif, dan rekapitulasi kurikulum resmi madrasah.
                    </p>
                </div>

                <div class="md:col-span-3 space-y-2.5">
                    <h2 class="text-white font-bold uppercase tracking-wider text-[11px]">Tautan Portal</h2>
                    <ul class="space-y-2 text-slate-300">
                        <li><a href="{{ route('portal') }}" class="hover:text-white transition-colors inline-flex items-center min-h-[36px] sm:min-h-0">Pilih Gerbang Portal</a></li>
                        <li><a href="{{ route('login') }}" class="hover:text-white transition-colors inline-flex items-center min-h-[36px] sm:min-h-0">Masuk ke Sistem</a></li>
                        @if(config('features.public_marketing'))
                            <li><a href="{{ route('tentang') }}" class="hover:text-white transition-colors inline-flex items-center min-h-[36px] sm:min-h-0">Tentang Madrasah</a></li>
                            <li><a href="{{ route('kalender') }}" class="hover:text-white transition-colors inline-flex items-center min-h-[36px] sm:min-h-0">Kalender Akademik</a></li>
                        @endif
                    </ul>
                </div>

                <div class="md:col-span-4 space-y-2.5">
                    <h2 class="text-white font-bold uppercase tracking-wider text-[11px]">Alamat &amp; Kontak Resmi</h2>
                    <ul class="space-y-2 text-slate-300">
                        <li>{{ $footerSetting->alamat_lengkap ?: "Jl. KH. Bisri Syansuri No. 21, Denanyar, Jombang" }}</li>
                        <li>Email: {{ $footerSetting->email_resmi ?: 'info@man4jombang.sch.id' }}</li>
                        <li>Telepon: {{ $footerSetting->telepon ?: '(0321) 861234' }}</li>
                    </ul>
                </div>
            </div>

            <div class="pt-6 flex flex-col sm:flex-row items-center justify-between gap-3 text-[11px] text-slate-300">
                <span>&copy; {{ date('Y') }} <strong>SmartAkademik</strong>, {{ $footerSetting->nama_madrasah ?: 'MAN 4 Jombang' }} PP. Mamba'ul Ma'arif.</span>
                <span class="tabular-nums">Semester Aktif: {{ $footerSetting->semester_aktif ?? 'Ganjil' }} {{ $footerSetting->tahun_ajaran ?? '' }}</span>
            </div>
        </div>
    </footer>

    @livewireScripts
</body>
</html>
