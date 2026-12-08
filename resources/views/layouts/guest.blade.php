<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'SmartAkademik') }} | MAN 4 Jombang</title>
        <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">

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
    </head>
    <body class="bg-surface-page text-text-primary antialiased min-h-screen relative font-sans flex flex-col items-center justify-center py-10 px-4 sm:px-6 lg:px-8">
        <a href="#main-content" class="skip-link">Langsung ke konten utama</a>

        <div
            class="fixed top-4 right-4 z-20"
            x-data="{
                isDark: document.documentElement.classList.contains('dark'),
                init() { window.addEventListener('theme-changed', (e) => { this.isDark = !!e.detail.isDark; }); }
            }"
        >
            <button
                type="button"
                @click="window.toggleTheme()"
                :aria-pressed="isDark.toString()"
                :aria-label="isDark ? 'Aktifkan mode terang' : 'Aktifkan mode gelap'"
                class="min-w-[44px] min-h-[44px] inline-flex items-center justify-center rounded-xl bg-surface-container-lowest text-text-secondary hover:text-brand border border-border-default shadow-xs transition-colors"
            >
                <svg x-show="!isDark" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M21.752 15.002A9.72 9.72 0 0 1 18 15.75c-5.385 0-9.75-4.365-9.75-9.75 0-1.33.266-2.597.748-3.752A9.753 9.753 0 0 0 3 11.25C3 16.635 7.365 21 12.75 21a9.753 9.753 0 0 0 9.002-5.998Z" /></svg>
                <svg x-show="isDark" x-cloak class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 3v2.25m6.364.386-1.591 1.591M21 12h-2.25m-.386 6.364-1.591-1.591M12 18.75V21m-4.773-4.227-1.591 1.591M5.25 12H3m4.227-4.773L5.636 5.636M15.75 12a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0Z" /></svg>
            </button>
        </div>

        <main id="main-content" tabindex="-1" class="relative z-10 w-full max-w-md focus:outline-none">
            {{ $slot }}
        </main>
    </body>
</html>
