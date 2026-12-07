<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'SmartAkademik') }} — MAN 4 Jombang</title>
        <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700,800|outfit:500,600,700,800&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        @livewireStyles
    </head>
    <body class="bg-surface-page text-text-primary antialiased min-h-screen relative font-sans selection:bg-brand selection:text-white overflow-x-clip">
        @php
            $appSetting = \App\Models\PengaturanAkademik::current();
            $periodeLabel = $appSetting ? "TP {$appSetting->tahun_ajaran} {$appSetting->semester_aktif}" : '-';
        @endphp
        <div class="min-h-screen flex flex-col md:flex-row relative">
            <livewire:layout.navigation />

            <!-- Main Content Area -->
            <div class="flex-1 md:ml-64 w-full md:w-[calc(100%-16rem)] min-h-screen flex flex-col relative z-10 transition-all">
                <!-- Top Header Bar -->
                <header class="print:hidden bg-surface-container-lowest border-b border-border-default h-16 sm:h-20 px-4 sm:px-8 md:sticky md:top-0 flex items-center justify-between z-30">
                    <div class="max-w-7xl w-full mx-auto flex items-center justify-between gap-3 min-w-0">
                        <div class="flex items-center gap-3 min-w-0 flex-1">
                            @if (isset($header))
                                <div class="text-sm sm:text-lg font-bold text-text-primary font-display truncate w-full">
                                    {{ $header }}
                                </div>
                            @else
                                <div class="text-sm sm:text-base font-bold text-text-primary font-display truncate">
                                    Portal SmartAkademik
                                </div>
                            @endif
                        </div>

                        <!-- Top Right Academic Badges & Date -->
                        <div class="flex items-center gap-2 sm:gap-3 shrink-0">
                            <span class="hidden sm:inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-brand-surface text-brand-dark text-[11px] font-bold border border-brand/20 shadow-2xs tabular-nums">
                                <span class="w-1.5 h-1.5 rounded-full bg-brand"></span>
                                <span>{{ $periodeLabel }}</span>
                            </span>

                            <span class="hidden lg:inline-flex text-[11px] text-text-secondary font-medium items-center gap-1.5 tabular-nums">
                                <svg class="w-4 h-4 text-on-surface-variant" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5" /></svg>
                                <span>{{ now()->translatedFormat('d M Y') }}</span>
                            </span>

                            @if(config('features.public_marketing'))
                                <a href="{{ url('/') }}" target="_blank" rel="noopener" title="Buka Portal Publik Madrasah" aria-label="Buka Portal Publik Madrasah" class="min-w-[44px] min-h-[44px] inline-flex items-center justify-center rounded-xl text-text-secondary hover:text-brand hover:bg-brand-surface border border-border-default transition-colors">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 6H5.25A2.25 2.25 0 0 0 3 8.25v10.5A2.25 2.25 0 0 0 5.25 21h10.5A2.25 2.25 0 0 0 18 18.75V10.5m-10.5 6L21 3m0 0h-5.25M21 3v5.25" /></svg>
                                </a>
                            @endif
                        </div>
                    </div>
                </header>

                <!-- Offline Indicator -->
                <div wire:offline role="status" aria-live="polite" class="mx-4 mt-4 sm:mx-6 lg:mx-8 bg-status-alfa/15 border border-status-alfa/30 text-status-alfa px-4 py-3 rounded-xl text-xs font-semibold flex items-center gap-2">
                    <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126ZM12 15.75h.007v.008H12v-.008Z" /></svg>
                    <span>Koneksi internet terputus. Periksa jaringan sebelum menyimpan perubahan.</span>
                </div>

                <!-- Page Canvas -->
                <main class="flex-1 p-4 pb-20 sm:p-6 sm:pb-20 md:pb-8 lg:p-8 max-w-7xl mx-auto w-full animate-fade-in space-y-6">
                    {{ $slot }}
                </main>

                <!-- App Footer -->
                <footer class="print:hidden mt-auto py-5 pb-24 md:pb-5 px-6 text-center text-xs text-text-secondary border-t border-border-default bg-surface-container-lowest">
                    <div class="max-w-7xl mx-auto flex flex-col sm:flex-row items-center justify-between gap-2">
                        <span>&copy; {{ date('Y') }} <strong>SmartAkademik</strong> — MAN 4 Jombang PP. Mamba'ul Ma'arif Denanyar.</span>
                        @if(config('features.public_marketing'))
                            <a href="{{ route('kontak') }}" class="text-brand hover:underline font-medium">Bantuan &amp; Dukungan Sistem</a>
                        @endif
                    </div>
                </footer>
            </div>
        </div>

        @livewireScripts
    </body>
</html>
