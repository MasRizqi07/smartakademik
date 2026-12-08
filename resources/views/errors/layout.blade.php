<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') | SmartAkademik MAN 4 Jombang</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <script>
        try {
            if (localStorage.getItem('theme') === 'dark') {
                document.documentElement.classList.add('dark');
            }
        } catch (e) {}
    </script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-surface-page text-text-primary antialiased min-h-screen flex items-center justify-center p-4 font-sans">
    <main class="w-full max-w-md bg-surface-container-lowest border border-border-default rounded-2xl shadow-card p-6 sm:p-8 text-center space-y-5">
        <div class="w-14 h-14 mx-auto rounded-2xl bg-status-alfa/10 text-status-alfa flex items-center justify-center">
            <svg class="w-7 h-7" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126ZM12 15.75h.007v.008H12v-.008Z" />
            </svg>
        </div>
        <div class="space-y-1.5">
            <p class="font-mono text-xs font-bold uppercase tracking-widest text-primary">@yield('code')</p>
            <h1 class="font-headline-md text-xl font-bold text-text-main">@yield('title')</h1>
            <p class="text-sm text-on-surface-variant leading-relaxed">@yield('message')</p>
        </div>
        <div class="pt-2 flex flex-col sm:flex-row gap-3 justify-center">
            <a href="{{ url('/') }}" class="inline-flex items-center justify-center min-h-[44px] px-5 bg-primary hover:bg-primary-container text-on-primary text-sm font-semibold rounded-xl transition-colors">
                Kembali ke Beranda
            </a>
        </div>
        <p class="text-xs text-on-surface-variant">SmartAkademik, MAN 4 Jombang</p>
    </main>
</body>
</html>
