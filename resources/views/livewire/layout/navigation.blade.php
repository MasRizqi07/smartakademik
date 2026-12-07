<?php

use App\Livewire\Actions\Logout;
use App\Models\EventUjian;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Computed;
use Livewire\Volt\Component;

new class extends Component
{
    public bool $bellOpen = false;

    /**
     * Toggle the upcoming academic events popover (lazy-loads only when opened).
     */
    public function toggleBell(): void
    {
        $this->bellOpen = ! $this->bellOpen;
    }

    /**
     * Lazily fetch upcoming events only when the bell popover is opened.
     * Keeping this behind $bellOpen adds zero SQL queries on normal page renders.
     *
     * @return Collection<int, EventUjian>
     */
    #[Computed]
    public function upcomingEvents(): Collection
    {
        return EventUjian::query()
            ->whereDate('tanggal', '>=', now()->toDateString())
            ->orderBy('tanggal')
            ->limit(4)
            ->get(['id', 'nama', 'jenis', 'tanggal', 'ruangan', 'status']);
    }

    /**
     * Log the current user out of the application.
     */
    public function logout(Logout $logout): void
    {
        $logout();

        $this->redirect('/', navigate: true);
    }

    /**
     * Switch user role for instant demonstration & testing (local/testing only).
     */
    public function switchRole(string $targetRole): void
    {
        abort_unless(app()->environment('local', 'testing'), 403);

        $email = match($targetRole) {
            'admin' => 'admin@smartakademik.test',
            'waka' => 'waka@smartakademik.test',
            'guru' => 'guru@smartakademik.test',
            'siswa' => 'siswa@smartakademik.test',
            default => 'admin@smartakademik.test',
        };

        $targetUser = User::where('email', $email)->first();
        if ($targetUser) {
            Auth::login($targetUser);
            $this->redirect(route('dashboard'), navigate: true);
        }
    }
}; ?>

@php
    $user = auth()->user();
    $iconHome = 'M2.25 12l8.954-8.955c.44-.439 1.152-.439 1.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75M8.25 21h8.25';
    $iconUsers = 'M15 19.128a9.38 9.38 0 0 0 2.625.372 9.337 9.337 0 0 0 4.121-.952 4.125 4.125 0 0 0-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 0 1 8.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0 1 11.964-3.07M12 6.375a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0Zm8.25 2.25a2.625 2.625 0 1 1-5.25 0 2.625 2.625 0 0 1 5.25 0Z';
    $iconId = 'M15 9h3.75M15 12h3.75M15 15h3.75M4.5 19.5h15a2.25 2.25 0 0 0 2.25-2.25V6.75A2.25 2.25 0 0 0 19.5 4.5h-15a2.25 2.25 0 0 0-2.25 2.25v10.5A2.25 2.25 0 0 0 4.5 19.5Zm6-10.125a1.875 1.875 0 1 1-3.75 0 1.875 1.875 0 0 1 3.75 0Zm1.294 6.336a6.721 6.721 0 0 1-3.17.789 6.721 6.721 0 0 1-3.168-.789 3.376 3.376 0 0 1 6.338 0Z';
    $iconBuilding = 'M3.75 21h16.5M4.5 3h15M5.25 3v18m13.5-18v18M9 6.75h1.5m-1.5 3h1.5m-1.5 3h1.5m3-6H15m-1.5 3H15m-1.5 3H15M9 21v-3.375c0-.621.504-1.125 1.125-1.125h3.75c.621 0 1.125.504 1.125 1.125V21';
    $iconBook = 'M12 6.042A8.967 8.967 0 0 0 6 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 0 1 6 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 0 1 6-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0 0 18 18a8.967 8.967 0 0 0-6 2.292m0-14.25v14.25';
    $iconCalendar = 'M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5';
    $iconClipboard = 'M11.35 3.836c-.065.21-.1.433-.1.664 0 .414.336.75.75.75h4.5a.75.75 0 0 0 .75-.75 2.25 2.25 0 0 0-.1-.664m-5.8 0A2.251 2.251 0 0 1 13.5 2.25H15c1.012 0 1.867.668 2.15 1.586m-5.8 0c-.376.023-.75.05-1.124.08C9.095 4.01 8.25 4.973 8.25 6.108V8.25m8.9-4.414c.376.023.75.05 1.124.08 1.131.094 1.976 1.057 1.976 2.192V16.5A2.25 2.25 0 0 1 18 18.75h-2.25m-7.5-10.5H4.875c-.621 0-1.125.504-1.125 1.125v11.25c0 .621.504 1.125 1.125 1.125h9.75c.621 0 1.125-.504 1.125-1.125V18.75m-7.5-10.5h6.375c.621 0 1.125.504 1.125 1.125v9.375m-8.25-3 1.5 1.5 3-3.75';
    $iconPencil = 'm16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0 1 15.75 21H5.25A2.25 2.25 0 0 1 3 18.75V8.25A2.25 2.25 0 0 1 5.25 6H10';
    $iconChart = 'M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 0 1 3 19.875v-6.75ZM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 0 1-1.125-1.125V8.625ZM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 0 1-1.125-1.125V4.125Z';
    $iconDoc = 'M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Z';
    $iconProfile = 'M17.982 18.725A7.488 7.488 0 0 0 12 15.75a7.488 7.488 0 0 0-5.982 2.975m11.963 0a9 9 0 1 0-11.963 0m11.963 0A8.966 8.966 0 0 1 12 21a8.966 8.966 0 0 1-5.982-2.275M15 9.75a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z';
    $iconAcademic = 'M4.26 10.147a60.438 60.438 0 0 0-.491 6.347A48.62 48.62 0 0 1 12 20.904a48.62 48.62 0 0 1 8.232-4.41 60.46 60.46 0 0 0-.491-6.347m-15.482 0a50.636 50.636 0 0 0-2.658-.813A59.906 59.906 0 0 1 12 3.493a59.903 59.903 0 0 1 10.399 5.84c-.896.248-1.783.52-2.658.814m-15.482 0A50.717 50.717 0 0 1 12 13.489a50.702 50.702 0 0 1 7.74-3.342M6.75 15a.75.75 0 1 0 0-1.5.75.75 0 0 0 0 1.5Zm0 0v-3.675A55.378 55.378 0 0 1 12 8.443m-7.007 11.55A5.981 5.981 0 0 0 6.75 15.75v-1.5';
    $iconLogout = 'M15.75 9V5.25A2.25 2.25 0 0 0 13.5 3h-6a2.25 2.25 0 0 0-2.25 2.25v13.5A2.25 2.25 0 0 0 7.5 21h6a2.25 2.25 0 0 0 2.25-2.25V15m3 0 3-3m0 0-3-3m3 3H9';
    $iconBell = 'M14.857 17.082a23.848 23.848 0 0 0 5.454-1.31A8.967 8.967 0 0 1 18 9.75V9A6 6 0 0 0 6 9v.75a8.967 8.967 0 0 1-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 0 1-5.714 0m5.714 0a3 3 0 1 1-5.714 0';
    $iconMenu = 'M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5';
    $iconImport = 'M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5m-13.5-9L12 3m0 0 4.5 4.5M12 3v13.5';
    $iconCog = 'M9.594 3.94c.09-.542.56-.94 1.11-.94h2.593c.55 0 1.02.398 1.11.94l.213 1.281c.063.374.313.686.645.87.074.04.147.083.22.127.325.196.72.257 1.075.124l1.217-.456a1.125 1.125 0 0 1 1.37.49l1.296 2.247a1.125 1.125 0 0 1-.26 1.431l-1.003.827c-.293.241-.438.613-.43.992a7.723 7.723 0 0 1 0 .255c-.008.378.137.75.43.991l1.004.827c.424.35.534.954.26 1.43l-1.298 2.247a1.125 1.125 0 0 1-1.369.491l-1.217-.456c-.355-.133-.75-.072-1.076.124a6.47 6.47 0 0 1-.22.128c-.331.183-.581.495-.644.869l-.213 1.281c-.09.543-.56.94-1.11.94h-2.594c-.55 0-1.019-.398-1.11-.94l-.213-1.281c-.062-.374-.312-.686-.644-.87a6.52 6.52 0 0 1-.22-.127c-.325-.196-.72-.257-1.076-.124l-1.217.456a1.125 1.125 0 0 1-1.369-.49l-1.297-2.247a1.125 1.125 0 0 1 .26-1.431l1.004-.827c.292-.24.437-.613.43-.991a6.932 6.932 0 0 1 0-.255c.007-.38-.138-.751-.43-.992l-1.004-.827a1.125 1.125 0 0 1-.26-1.43l1.297-2.247a1.125 1.125 0 0 1 1.37-.491l1.216.456c.356.133.751.072 1.076-.124.072-.044.146-.086.22-.128.332-.183.582-.495.644-.869l.214-1.28Z';
@endphp

<div x-data="{ mobileOpen: false, navQuery: '' }" @keydown.escape.window="mobileOpen = false" class="relative print:hidden">
    <!-- Desktop Fixed Sidebar -->
    <nav aria-label="Navigasi Utama" class="hidden md:flex bg-surface-container-lowest shadow-sm h-screen w-64 fixed left-0 top-0 flex-col p-4 border-r border-border-default z-40">
        <!-- Brand Header & Upcoming Events Bell -->
        <div class="mb-3 flex items-center justify-between px-2 pt-1 relative">
            <a href="{{ route('dashboard') }}" class="flex items-center gap-2.5 group min-w-0">
                <div class="w-9 h-9 rounded-xl bg-primary flex items-center justify-center text-on-primary font-bold shadow-xs group-hover:scale-105 transition-transform shrink-0">
                    <x-application-logo class="w-6 h-6" />
                </div>
                <div class="min-w-0">
                    <h1 class="font-headline-md text-sm leading-tight font-bold text-primary truncate">MAN 4 Jombang</h1>
                    <p class="font-label-sm text-[9px] text-on-surface-variant uppercase tracking-wider truncate">Portal Akademik</p>
                </div>
            </a>

            <button
                type="button"
                wire:click="toggleBell"
                aria-label="Agenda Ujian Terdekat"
                aria-expanded="{{ $bellOpen ? 'true' : 'false' }}"
                title="Agenda &amp; Ujian Terdekat"
                class="min-w-[44px] min-h-[44px] -mr-2 inline-flex items-center justify-center rounded-xl transition-colors {{ $bellOpen ? 'bg-brand-surface text-brand-dark' : 'text-on-surface-variant hover:bg-surface hover:text-brand' }}"
            >
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="{{ $iconBell }}" />
                </svg>
            </button>

            @if($bellOpen)
                <div class="absolute left-2 right-0 top-14 z-50 bg-surface-container-lowest border border-border-default rounded-2xl shadow-lg p-3 space-y-2">
                    <div class="flex items-center justify-between pb-1.5 border-b border-border-default">
                        <span class="text-[11px] font-bold text-text-main uppercase tracking-wider">Agenda Terdekat</span>
                        <button type="button" wire:click="toggleBell" class="text-[11px] font-semibold text-on-surface-variant hover:text-text-main px-1.5 py-0.5 rounded">Tutup</button>
                    </div>
                    @forelse($this->upcomingEvents as $ev)
                        <div class="p-2 rounded-xl bg-surface-page border border-border-default space-y-0.5">
                            <p class="text-xs font-bold text-text-main truncate">{{ $ev->nama }}</p>
                            <p class="text-[11px] text-on-surface-variant tabular-nums">
                                {{ $ev->tanggal?->translatedFormat('d M Y') ?? '-' }} · {{ $ev->ruangan ?? 'Ruang Ujian' }}
                            </p>
                        </div>
                    @empty
                        <p class="text-xs text-on-surface-variant py-2 text-center">Belum ada jadwal ujian mendatang.</p>
                    @endforelse
                    @if($user && $user->hasRole('admin_tu'))
                        <a href="{{ route('admin.event-ujian') }}" wire:navigate class="block text-center text-[11px] font-bold text-brand hover:underline pt-1">Kelola Event Ujian &rarr;</a>
                    @elseif($user && $user->hasRole('waka_kurikulum'))
                        <a href="{{ route('waka.event-ujian') }}" wire:navigate class="block text-center text-[11px] font-bold text-brand hover:underline pt-1">Lihat Semua Event &rarr;</a>
                    @elseif(config('features.public_marketing'))
                        <a href="{{ url('/kalender') }}" class="block text-center text-[11px] font-bold text-brand hover:underline pt-1">Buka Kalender Madrasah &rarr;</a>
                    @endif
                </div>
            @endif
        </div>

        <!-- Quick Module Filter (Desktop multi-module roles) -->
        @if($user && ($user->hasRole('admin_tu') || $user->hasRole('waka_kurikulum')))
            <div class="px-1 mb-2">
                <label for="desktop-nav-jump" class="sr-only">Lompat cepat ke modul</label>
                <div class="relative">
                    <svg class="w-4 h-4 text-on-surface-variant absolute left-2.5 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
                    </svg>
                    <input
                        id="desktop-nav-jump"
                        type="search"
                        x-model="navQuery"
                        placeholder="Cari menu modul..."
                        class="w-full h-9 pl-8 pr-2.5 rounded-lg border border-border-default bg-surface-page text-xs text-text-main placeholder:text-on-surface-variant focus:border-brand focus:ring-2 focus:ring-brand/20 outline-none"
                    />
                </div>
            </div>
        @endif

        <!-- Navigation Links -->
        <ul class="flex flex-col gap-1 flex-1 overflow-y-auto py-1 pr-1 space-y-0.5">
            @if($user && $user->hasRole('admin_tu'))
                <li x-show="!navQuery" class="px-3 pt-1 pb-1 text-[10px] font-bold text-outline uppercase tracking-wider">Navigasi Admin</li>
                <li data-label="Beranda Dashboard Admin" x-show="!navQuery || $el.dataset.label.toLowerCase().includes(navQuery.toLowerCase())">
                    <a href="{{ route('admin.dashboard') }}" wire:navigate class="flex items-center gap-3 px-3 min-h-[44px] py-2 rounded-lg text-xs font-semibold transition-all duration-150 {{ request()->routeIs('admin.dashboard') ? 'bg-primary text-on-primary font-bold shadow-xs' : 'text-on-surface-variant hover:bg-surface hover:text-text-main' }}">
                        <svg class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $iconHome }}" /></svg>
                        <span>Beranda Admin</span>
                    </a>
                </li>
                <li data-label="Data Siswa NISN" x-show="!navQuery || $el.dataset.label.toLowerCase().includes(navQuery.toLowerCase())">
                    <a href="{{ route('admin.siswa') }}" wire:navigate class="flex items-center gap-3 px-3 min-h-[44px] py-2 rounded-lg text-xs font-semibold transition-all duration-150 {{ request()->routeIs('admin.siswa*') ? 'bg-primary text-on-primary font-bold shadow-xs' : 'text-on-surface-variant hover:bg-surface hover:text-text-main' }}">
                        <svg class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $iconUsers }}" /></svg>
                        <span>Data Siswa</span>
                    </a>
                </li>
                <li data-label="Data Guru Pendidik" x-show="!navQuery || $el.dataset.label.toLowerCase().includes(navQuery.toLowerCase())">
                    <a href="{{ route('admin.guru') }}" wire:navigate class="flex items-center gap-3 px-3 min-h-[44px] py-2 rounded-lg text-xs font-semibold transition-all duration-150 {{ request()->routeIs('admin.guru*') ? 'bg-primary text-on-primary font-bold shadow-xs' : 'text-on-surface-variant hover:bg-surface hover:text-text-main' }}">
                        <svg class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $iconId }}" /></svg>
                        <span>Data Guru &amp; User</span>
                    </a>
                </li>
                <li data-label="Data Rombel Kelas" x-show="!navQuery || $el.dataset.label.toLowerCase().includes(navQuery.toLowerCase())">
                    <a href="{{ route('admin.kelas') }}" wire:navigate class="flex items-center gap-3 px-3 min-h-[44px] py-2 rounded-lg text-xs font-semibold transition-all duration-150 {{ request()->routeIs('admin.kelas*') ? 'bg-primary text-on-primary font-bold shadow-xs' : 'text-on-surface-variant hover:bg-surface hover:text-text-main' }}">
                        <svg class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $iconBuilding }}" /></svg>
                        <span>Data Rombel Kelas</span>
                    </a>
                </li>
                <li data-label="Mata Pelajaran Mapel" x-show="!navQuery || $el.dataset.label.toLowerCase().includes(navQuery.toLowerCase())">
                    <a href="{{ route('admin.mapel') }}" wire:navigate class="flex items-center gap-3 px-3 min-h-[44px] py-2 rounded-lg text-xs font-semibold transition-all duration-150 {{ request()->routeIs('admin.mapel*') ? 'bg-primary text-on-primary font-bold shadow-xs' : 'text-on-surface-variant hover:bg-surface hover:text-text-main' }}">
                        <svg class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $iconBook }}" /></svg>
                        <span>Mata Pelajaran</span>
                    </a>
                </li>
                <li data-label="Jadwal Pelajaran KBM" x-show="!navQuery || $el.dataset.label.toLowerCase().includes(navQuery.toLowerCase())">
                    <a href="{{ route('admin.jadwal') }}" wire:navigate class="flex items-center gap-3 px-3 min-h-[44px] py-2 rounded-lg text-xs font-semibold transition-all duration-150 {{ request()->routeIs('admin.jadwal*') ? 'bg-primary text-on-primary font-bold shadow-xs' : 'text-on-surface-variant hover:bg-surface hover:text-text-main' }}">
                        <svg class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $iconCalendar }}" /></svg>
                        <span>Jadwal Pelajaran</span>
                    </a>
                </li>
                <li data-label="Event Ujian Asesmen" x-show="!navQuery || $el.dataset.label.toLowerCase().includes(navQuery.toLowerCase())">
                    <a href="{{ route('admin.event-ujian') }}" wire:navigate class="flex items-center gap-3 px-3 min-h-[44px] py-2 rounded-lg text-xs font-semibold transition-all duration-150 {{ request()->routeIs('admin.event-ujian*') ? 'bg-primary text-on-primary font-bold shadow-xs' : 'text-on-surface-variant hover:bg-surface hover:text-text-main' }}">
                        <svg class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $iconClipboard }}" /></svg>
                        <span>Event &amp; Ujian</span>
                    </a>
                </li>
                <li data-label="Laporan Analitik Sekolah" x-show="!navQuery || $el.dataset.label.toLowerCase().includes(navQuery.toLowerCase())">
                    <a href="{{ route('admin.laporan') }}" wire:navigate class="flex items-center gap-3 px-3 min-h-[44px] py-2 rounded-lg text-xs font-semibold transition-all duration-150 {{ request()->routeIs('admin.laporan*') ? 'bg-primary text-on-primary font-bold shadow-xs' : 'text-on-surface-variant hover:bg-surface hover:text-text-main' }}">
                        <svg class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $iconChart }}" /></svg>
                        <span>Laporan Analitik</span>
                    </a>
                </li>
                <li data-label="Manajemen User RBAC" x-show="!navQuery || $el.dataset.label.toLowerCase().includes(navQuery.toLowerCase())">
                    <a href="{{ route('admin.users') }}" wire:navigate class="flex items-center gap-3 px-3 min-h-[44px] py-2 rounded-lg text-xs font-semibold transition-all duration-150 {{ request()->routeIs('admin.users*') ? 'bg-primary text-on-primary font-bold shadow-xs' : 'text-on-surface-variant hover:bg-surface hover:text-text-main' }}">
                        <svg class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $iconUsers }}" /></svg>
                        <span>Manajemen User (RBAC)</span>
                    </a>
                </li>
                <li data-label="Pengaturan Akademik KKM" x-show="!navQuery || $el.dataset.label.toLowerCase().includes(navQuery.toLowerCase())">
                    <a href="{{ route('admin.pengaturan') }}" wire:navigate class="flex items-center gap-3 px-3 min-h-[44px] py-2 rounded-lg text-xs font-semibold transition-all duration-150 {{ request()->routeIs('admin.pengaturan*') ? 'bg-primary text-on-primary font-bold shadow-xs' : 'text-on-surface-variant hover:bg-surface hover:text-text-main' }}">
                        <svg class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $iconCog }}" /><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" /></svg>
                        <span>Pengaturan Akademik</span>
                    </a>
                </li>
                <li data-label="Import Excel Massal" x-show="!navQuery || $el.dataset.label.toLowerCase().includes(navQuery.toLowerCase())">
                    <a href="{{ route('admin.import') }}" wire:navigate class="flex items-center gap-3 px-3 min-h-[44px] py-2 rounded-lg text-xs font-semibold transition-all duration-150 {{ request()->routeIs('admin.import*') ? 'bg-primary text-on-primary font-bold shadow-xs' : 'text-on-surface-variant hover:bg-surface hover:text-text-main' }}">
                        <svg class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $iconImport }}" /></svg>
                        <span>Import Excel</span>
                    </a>
                </li>

            @elseif($user && $user->hasRole('waka_kurikulum'))
                <li x-show="!navQuery" class="px-3 pt-1 pb-1 text-[10px] font-bold text-outline uppercase tracking-wider">Kurikulum</li>
                <li data-label="Dashboard Beranda Waka" x-show="!navQuery || $el.dataset.label.toLowerCase().includes(navQuery.toLowerCase())">
                    <a href="{{ route('waka.dashboard') }}" wire:navigate class="flex items-center gap-3 px-3 min-h-[44px] py-2 rounded-lg text-xs font-semibold transition-all duration-150 {{ request()->routeIs('waka.dashboard') ? 'bg-primary text-on-primary font-bold shadow-xs' : 'text-on-surface-variant hover:bg-surface hover:text-text-main' }}">
                        <svg class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $iconHome }}" /></svg>
                        <span>Dashboard Waka</span>
                    </a>
                </li>
                <li data-label="Jadwal Pelajaran" x-show="!navQuery || $el.dataset.label.toLowerCase().includes(navQuery.toLowerCase())">
                    <a href="{{ route('waka.jadwal') }}" wire:navigate class="flex items-center gap-3 px-3 min-h-[44px] py-2 rounded-lg text-xs font-semibold transition-all duration-150 {{ request()->routeIs('waka.jadwal*') ? 'bg-primary text-on-primary font-bold shadow-xs' : 'text-on-surface-variant hover:bg-surface hover:text-text-main' }}">
                        <svg class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $iconCalendar }}" /></svg>
                        <span>Jadwal Pelajaran</span>
                    </a>
                </li>
                <li data-label="Event Asesmen Ujian" x-show="!navQuery || $el.dataset.label.toLowerCase().includes(navQuery.toLowerCase())">
                    <a href="{{ route('waka.event-ujian') }}" wire:navigate class="flex items-center gap-3 px-3 min-h-[44px] py-2 rounded-lg text-xs font-semibold transition-all duration-150 {{ request()->routeIs('waka.event-ujian*') ? 'bg-primary text-on-primary font-bold shadow-xs' : 'text-on-surface-variant hover:bg-surface hover:text-text-main' }}">
                        <svg class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $iconClipboard }}" /></svg>
                        <span>Event &amp; Asesmen</span>
                    </a>
                </li>
                <li data-label="Rekap Presensi Absensi" x-show="!navQuery || $el.dataset.label.toLowerCase().includes(navQuery.toLowerCase())">
                    <a href="{{ route('waka.rekap-absensi') }}" wire:navigate class="flex items-center gap-3 px-3 min-h-[44px] py-2 rounded-lg text-xs font-semibold transition-all duration-150 {{ request()->routeIs('waka.rekap-absensi*') ? 'bg-primary text-on-primary font-bold shadow-xs' : 'text-on-surface-variant hover:bg-surface hover:text-text-main' }}">
                        <svg class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $iconDoc }}" /></svg>
                        <span>Rekap Presensi</span>
                    </a>
                </li>
                <li data-label="Rekap Nilai Formatif" x-show="!navQuery || $el.dataset.label.toLowerCase().includes(navQuery.toLowerCase())">
                    <a href="{{ route('waka.rekap-nilai') }}" wire:navigate class="flex items-center gap-3 px-3 min-h-[44px] py-2 rounded-lg text-xs font-semibold transition-all duration-150 {{ request()->routeIs('waka.rekap-nilai*') ? 'bg-primary text-on-primary font-bold shadow-xs' : 'text-on-surface-variant hover:bg-surface hover:text-text-main' }}">
                        <svg class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $iconPencil }}" /></svg>
                        <span>Rekap Nilai Formatif</span>
                    </a>
                </li>
                <li data-label="Laporan Analitik Sekolah" x-show="!navQuery || $el.dataset.label.toLowerCase().includes(navQuery.toLowerCase())">
                    <a href="{{ route('waka.laporan') }}" wire:navigate class="flex items-center gap-3 px-3 min-h-[44px] py-2 rounded-lg text-xs font-semibold transition-all duration-150 {{ request()->routeIs('waka.laporan*') ? 'bg-primary text-on-primary font-bold shadow-xs' : 'text-on-surface-variant hover:bg-surface hover:text-text-main' }}">
                        <svg class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $iconChart }}" /></svg>
                        <span>Laporan Analitik Sekolah</span>
                    </a>
                </li>

            @elseif($user && $user->hasRole('guru'))
                <li class="px-3 pt-2 pb-1 text-[10px] font-bold text-outline uppercase tracking-wider">KBM &amp; Nilai</li>
                <li>
                    <a href="{{ route('guru.dashboard') }}" wire:navigate class="flex items-center gap-3 px-3 min-h-[44px] py-2 rounded-lg text-xs font-semibold transition-all duration-150 {{ request()->routeIs('guru.dashboard') ? 'bg-primary text-on-primary font-bold shadow-xs' : 'text-on-surface-variant hover:bg-surface hover:text-text-main' }}">
                        <svg class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $iconHome }}" /></svg>
                        <span>Beranda Guru</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('guru.absensi') }}" wire:navigate class="flex items-center gap-3 px-3 min-h-[44px] py-2 rounded-lg text-xs font-semibold transition-all duration-150 {{ request()->routeIs('guru.absensi*') ? 'bg-primary text-on-primary font-bold shadow-xs' : 'text-on-surface-variant hover:bg-surface hover:text-text-main' }}">
                        <svg class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $iconClipboard }}" /></svg>
                        <span>Input Presensi</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('guru.nilai') }}" wire:navigate class="flex items-center gap-3 px-3 min-h-[44px] py-2 rounded-lg text-xs font-semibold transition-all duration-150 {{ request()->routeIs('guru.nilai*') ? 'bg-primary text-on-primary font-bold shadow-xs' : 'text-on-surface-variant hover:bg-surface hover:text-text-main' }}">
                        <svg class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $iconPencil }}" /></svg>
                        <span>Input Formatif</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('guru.jadwal') }}" wire:navigate class="flex items-center gap-3 px-3 min-h-[44px] py-2 rounded-lg text-xs font-semibold transition-all duration-150 {{ request()->routeIs('guru.jadwal*') ? 'bg-primary text-on-primary font-bold shadow-xs' : 'text-on-surface-variant hover:bg-surface hover:text-text-main' }}">
                        <svg class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $iconCalendar }}" /></svg>
                        <span>Jadwal Mengajar</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('guru.profil') }}" wire:navigate class="flex items-center gap-3 px-3 min-h-[44px] py-2 rounded-lg text-xs font-semibold transition-all duration-150 {{ request()->routeIs('guru.profil*') ? 'bg-primary text-on-primary font-bold shadow-xs' : 'text-on-surface-variant hover:bg-surface hover:text-text-main' }}">
                        <svg class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $iconProfile }}" /></svg>
                        <span>Profil Tenaga Pendidik</span>
                    </a>
                </li>

            @elseif($user && $user->hasRole('siswa'))
                <li class="px-3 pt-2 pb-1 text-[10px] font-bold text-outline uppercase tracking-wider">Portal Siswa</li>
                <li>
                    <a href="{{ route('siswa.dashboard') }}" wire:navigate class="flex items-center gap-3 px-3 min-h-[44px] py-2 rounded-lg text-xs font-semibold transition-all duration-150 {{ request()->routeIs('siswa.dashboard') ? 'bg-primary text-on-primary font-bold shadow-xs' : 'text-on-surface-variant hover:bg-surface hover:text-text-main' }}">
                        <svg class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $iconAcademic }}" /></svg>
                        <span>Portal &amp; Profil Siswa</span>
                    </a>
                </li>
            @endif

            @if(config('features.public_marketing'))
                <li x-show="!navQuery" class="px-3 pt-3 pb-1 text-[10px] font-bold text-outline uppercase tracking-wider">Publik &amp; Info</li>
                <li data-label="Kalender Madrasah" x-show="!navQuery || $el.dataset.label.toLowerCase().includes(navQuery.toLowerCase())">
                    <a href="{{ url('/kalender') }}" class="flex items-center gap-3 px-3 min-h-[44px] py-2 rounded-lg text-xs font-medium text-on-surface-variant hover:bg-surface transition-all">
                        <svg class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $iconCalendar }}" /></svg>
                        <span>Kalender Madrasah</span>
                    </a>
                </li>
                <li data-label="Pusat Bantuan" x-show="!navQuery || $el.dataset.label.toLowerCase().includes(navQuery.toLowerCase())">
                    <a href="{{ url('/bantuan') }}" class="flex items-center gap-3 px-3 min-h-[44px] py-2 rounded-lg text-xs font-medium text-on-surface-variant hover:bg-surface transition-all">
                        <svg class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M9.879 7.519c1.171-1.025 3.071-1.025 4.242 0 1.172 1.025 1.172 2.687 0 3.712-.203.179-.43.326-.67.442-.745.361-1.45.999-1.45 1.827v.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9 5.25h.008v.008H12v-.008Z" /></svg>
                        <span>Pusat Bantuan</span>
                    </a>
                </li>
                <li data-label="Hubungi IT Support" x-show="!navQuery || $el.dataset.label.toLowerCase().includes(navQuery.toLowerCase())">
                    <a href="{{ url('/kontak') }}" class="flex items-center gap-3 px-3 min-h-[44px] py-2 rounded-lg text-xs font-medium text-on-surface-variant hover:bg-surface transition-all">
                        <svg class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 0 1-2.25 2.25h-15a2.25 2.25 0 0 1-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0 0 19.5 4.5h-15a2.25 2.25 0 0 0-2.25 2.25m19.5 0v.243a2.25 2.25 0 0 1-1.07 1.916l-7.5 4.615a2.25 2.25 0 0 1-2.36 0L3.32 8.91a2.25 2.25 0 0 1-1.07-1.916V6.75" /></svg>
                        <span>Hubungi IT Support</span>
                    </a>
                </li>
            @endif
        </ul>

        <!-- Demo Role Switcher (local/testing only) -->
        <div class="pt-2 border-t border-border-default relative">
            @if(app()->environment('local', 'testing'))
            <div class="p-2 bg-surface rounded-xl border border-border-default mb-2">
                <div class="flex items-center justify-between mb-1.5">
                    <span class="text-[10px] font-bold text-primary uppercase tracking-wider">Uji Coba Peran:</span>
                </div>
                <div class="grid grid-cols-4 gap-1">
                    <button wire:click="switchRole('admin')" wire:loading.attr="disabled" class="py-1.5 px-1 rounded text-[10px] font-bold text-center transition-colors {{ $user && $user->hasRole('admin_tu') ? 'bg-primary text-on-primary' : 'bg-surface-container text-on-surface-variant hover:bg-primary/20' }}">
                        Admin
                    </button>
                    <button wire:click="switchRole('waka')" wire:loading.attr="disabled" class="py-1.5 px-1 rounded text-[10px] font-bold text-center transition-colors {{ $user && $user->hasRole('waka_kurikulum') ? 'bg-primary text-on-primary' : 'bg-surface-container text-on-surface-variant hover:bg-primary/20' }}">
                        Waka
                    </button>
                    <button wire:click="switchRole('guru')" wire:loading.attr="disabled" class="py-1.5 px-1 rounded text-[10px] font-bold text-center transition-colors {{ $user && $user->hasRole('guru') ? 'bg-primary text-on-primary' : 'bg-surface-container text-on-surface-variant hover:bg-primary/20' }}">
                        Guru
                    </button>
                    <button wire:click="switchRole('siswa')" wire:loading.attr="disabled" class="py-1.5 px-1 rounded text-[10px] font-bold text-center transition-colors {{ $user && $user->hasRole('siswa') ? 'bg-primary text-on-primary' : 'bg-surface-container text-on-surface-variant hover:bg-primary/20' }}">
                        Siswa
                    </button>
                </div>
            </div>
            @endif

            <!-- User Info & Logout Button -->
            <div class="flex items-center justify-between pt-1">
                <a href="{{ route('profile') }}" wire:navigate class="flex items-center gap-2.5 min-w-0 group rounded-lg py-1 pr-1 hover:bg-surface transition-colors">
                    <div class="w-8 h-8 rounded-full bg-primary-container text-on-primary-container flex items-center justify-center font-bold text-xs shadow-xs shrink-0">
                        {{ substr($user->name ?? 'U', 0, 1) }}
                    </div>
                    <div class="flex flex-col min-w-0 overflow-hidden">
                        <span class="text-xs text-text-main truncate font-bold group-hover:text-brand">{{ $user->name ?? 'Pengguna' }}</span>
                        <span class="text-[10px] text-on-surface-variant truncate font-semibold uppercase">{{ $user?->roles->pluck('name')->first() ?? 'User' }}</span>
                    </div>
                </a>

                <button wire:click="logout" wire:loading.attr="disabled" class="min-w-[44px] min-h-[44px] inline-flex items-center justify-center text-error hover:bg-error/10 rounded-lg transition-colors shrink-0" title="Keluar" aria-label="Keluar">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $iconLogout }}" /></svg>
                </button>
            </div>
        </div>
    </nav>

    <!-- Mobile Header Navigation Topbar -->
    <header class="md:hidden bg-surface-container-lowest border-b border-border-default px-4 h-16 sticky top-0 flex justify-between items-center z-40 shadow-xs">
        <a href="{{ route('dashboard') }}" class="flex items-center gap-3 min-w-0">
            <div class="w-8 h-8 rounded-lg bg-primary flex items-center justify-center text-on-primary font-bold shrink-0">
                <x-application-logo class="w-5 h-5" />
            </div>
            <span class="font-headline-md text-base text-primary font-extrabold truncate">MAN 4 Jombang</span>
        </a>

        <div class="flex items-center gap-1 shrink-0">
            <button
                type="button"
                wire:click="toggleBell"
                aria-label="Agenda Ujian Terdekat"
                aria-expanded="{{ $bellOpen ? 'true' : 'false' }}"
                class="min-w-[44px] min-h-[44px] inline-flex items-center justify-center rounded-lg transition-colors {{ $bellOpen ? 'bg-brand-surface text-brand-dark' : 'text-on-surface-variant hover:bg-surface-container' }}"
            >
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="{{ $iconBell }}" />
                </svg>
            </button>

            <button @click="mobileOpen = !mobileOpen" type="button" aria-label="Buka menu navigasi" class="min-w-[44px] min-h-[44px] inline-flex items-center justify-center text-on-surface-variant hover:bg-surface-container rounded-lg transition-colors">
                <svg x-show="!mobileOpen" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $iconMenu }}" /></svg>
                <svg x-show="mobileOpen" x-cloak class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" /></svg>
            </button>
        </div>

        @if($bellOpen)
            <div class="md:hidden fixed top-16 left-3 right-3 z-50 bg-surface-container-lowest border border-border-default rounded-2xl shadow-xl p-4 space-y-2.5">
                <div class="flex items-center justify-between pb-2 border-b border-border-default">
                    <span class="text-xs font-bold text-text-main uppercase tracking-wider">Agenda Terdekat</span>
                    <button type="button" wire:click="toggleBell" class="min-h-[36px] px-2 text-xs font-semibold text-on-surface-variant hover:text-text-main">Tutup</button>
                </div>
                @forelse($this->upcomingEvents as $ev)
                    <div class="p-2.5 rounded-xl bg-surface-page border border-border-default space-y-0.5">
                        <p class="text-xs font-bold text-text-main">{{ $ev->nama }}</p>
                        <p class="text-[11px] text-on-surface-variant tabular-nums">
                            {{ $ev->tanggal?->translatedFormat('d M Y') ?? '-' }} · {{ $ev->ruangan ?? 'Ruang Ujian' }}
                        </p>
                    </div>
                @empty
                    <p class="text-xs text-on-surface-variant py-2 text-center">Belum ada jadwal ujian mendatang.</p>
                @endforelse
            </div>
        @endif
    </header>

    <!-- Mobile Navigation Drawer Overlay -->
    <div x-show="mobileOpen" x-cloak x-transition class="md:hidden bg-surface-container-lowest border-b border-border-default shadow-xl fixed top-16 left-0 right-0 z-40 p-4 flex flex-col gap-1 max-h-[80vh] overflow-y-auto">
        @if($user && $user->hasRole('admin_tu'))
            <a @click="mobileOpen = false" href="{{ route('admin.dashboard') }}" wire:navigate class="flex items-center gap-3 px-3 min-h-[44px] py-2 rounded-lg text-sm {{ request()->routeIs('admin.dashboard') ? 'bg-brand-surface text-brand-dark font-bold' : 'text-text-main font-semibold' }}">
                <svg class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $iconHome }}" /></svg>
                <span>Dashboard Admin</span>
            </a>
            <a @click="mobileOpen = false" href="{{ route('admin.siswa') }}" wire:navigate class="flex items-center gap-3 px-3 min-h-[44px] py-2 rounded-lg text-sm {{ request()->routeIs('admin.siswa*') ? 'bg-brand-surface text-brand-dark font-bold' : 'text-text-main' }}">
                <svg class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $iconUsers }}" /></svg>
                <span>Data Siswa</span>
            </a>
            <a @click="mobileOpen = false" href="{{ route('admin.guru') }}" wire:navigate class="flex items-center gap-3 px-3 min-h-[44px] py-2 rounded-lg text-sm {{ request()->routeIs('admin.guru*') ? 'bg-brand-surface text-brand-dark font-bold' : 'text-text-main' }}">
                <svg class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $iconId }}" /></svg>
                <span>Data Guru &amp; User</span>
            </a>
            <a @click="mobileOpen = false" href="{{ route('admin.kelas') }}" wire:navigate class="flex items-center gap-3 px-3 min-h-[44px] py-2 rounded-lg text-sm {{ request()->routeIs('admin.kelas*') ? 'bg-brand-surface text-brand-dark font-bold' : 'text-text-main' }}">
                <svg class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $iconBuilding }}" /></svg>
                <span>Data Rombel Kelas</span>
            </a>
            <a @click="mobileOpen = false" href="{{ route('admin.mapel') }}" wire:navigate class="flex items-center gap-3 px-3 min-h-[44px] py-2 rounded-lg text-sm {{ request()->routeIs('admin.mapel*') ? 'bg-brand-surface text-brand-dark font-bold' : 'text-text-main' }}">
                <svg class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $iconBook }}" /></svg>
                <span>Mata Pelajaran</span>
            </a>
            <a @click="mobileOpen = false" href="{{ route('admin.jadwal') }}" wire:navigate class="flex items-center gap-3 px-3 min-h-[44px] py-2 rounded-lg text-sm {{ request()->routeIs('admin.jadwal*') ? 'bg-brand-surface text-brand-dark font-bold' : 'text-text-main' }}">
                <svg class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $iconCalendar }}" /></svg>
                <span>Jadwal Pelajaran</span>
            </a>
            <a @click="mobileOpen = false" href="{{ route('admin.event-ujian') }}" wire:navigate class="flex items-center gap-3 px-3 min-h-[44px] py-2 rounded-lg text-sm {{ request()->routeIs('admin.event-ujian*') ? 'bg-brand-surface text-brand-dark font-bold' : 'text-text-main' }}">
                <svg class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $iconClipboard }}" /></svg>
                <span>Event &amp; Ujian</span>
            </a>
            <a @click="mobileOpen = false" href="{{ route('admin.laporan') }}" wire:navigate class="flex items-center gap-3 px-3 min-h-[44px] py-2 rounded-lg text-sm {{ request()->routeIs('admin.laporan*') ? 'bg-brand-surface text-brand-dark font-bold' : 'text-text-main' }}">
                <svg class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $iconChart }}" /></svg>
                <span>Laporan Analitik</span>
            </a>
            <a @click="mobileOpen = false" href="{{ route('admin.users') }}" wire:navigate class="flex items-center gap-3 px-3 min-h-[44px] py-2 rounded-lg text-sm {{ request()->routeIs('admin.users*') ? 'bg-brand-surface text-brand-dark font-bold' : 'text-text-main' }}">
                <svg class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $iconUsers }}" /></svg>
                <span>Manajemen User (RBAC)</span>
            </a>
            <a @click="mobileOpen = false" href="{{ route('admin.pengaturan') }}" wire:navigate class="flex items-center gap-3 px-3 min-h-[44px] py-2 rounded-lg text-sm {{ request()->routeIs('admin.pengaturan*') ? 'bg-brand-surface text-brand-dark font-bold' : 'text-text-main' }}">
                <svg class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $iconCog }}" /><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" /></svg>
                <span>Pengaturan Akademik</span>
            </a>
            <a @click="mobileOpen = false" href="{{ route('admin.import') }}" wire:navigate class="flex items-center gap-3 px-3 min-h-[44px] py-2 rounded-lg text-sm {{ request()->routeIs('admin.import*') ? 'bg-brand-surface text-brand-dark font-bold' : 'text-text-main' }}">
                <svg class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $iconImport }}" /></svg>
                <span>Import Excel</span>
            </a>
        @elseif($user && $user->hasRole('waka_kurikulum'))
            <a @click="mobileOpen = false" href="{{ route('waka.dashboard') }}" wire:navigate class="flex items-center gap-3 px-3 min-h-[44px] py-2 rounded-lg text-sm {{ request()->routeIs('waka.dashboard') ? 'bg-brand-surface text-brand-dark font-bold' : 'text-text-main font-semibold' }}">
                <svg class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $iconHome }}" /></svg>
                <span>Dashboard Waka</span>
            </a>
            <a @click="mobileOpen = false" href="{{ route('waka.jadwal') }}" wire:navigate class="flex items-center gap-3 px-3 min-h-[44px] py-2 rounded-lg text-sm {{ request()->routeIs('waka.jadwal*') ? 'bg-brand-surface text-brand-dark font-bold' : 'text-text-main' }}">
                <svg class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $iconCalendar }}" /></svg>
                <span>Jadwal Pelajaran</span>
            </a>
            <a @click="mobileOpen = false" href="{{ route('waka.event-ujian') }}" wire:navigate class="flex items-center gap-3 px-3 min-h-[44px] py-2 rounded-lg text-sm {{ request()->routeIs('waka.event-ujian*') ? 'bg-brand-surface text-brand-dark font-bold' : 'text-text-main' }}">
                <svg class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $iconClipboard }}" /></svg>
                <span>Event &amp; Asesmen</span>
            </a>
            <a @click="mobileOpen = false" href="{{ route('waka.rekap-absensi') }}" wire:navigate class="flex items-center gap-3 px-3 min-h-[44px] py-2 rounded-lg text-sm {{ request()->routeIs('waka.rekap-absensi*') ? 'bg-brand-surface text-brand-dark font-bold' : 'text-text-main' }}">
                <svg class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $iconDoc }}" /></svg>
                <span>Rekap Presensi</span>
            </a>
            <a @click="mobileOpen = false" href="{{ route('waka.rekap-nilai') }}" wire:navigate class="flex items-center gap-3 px-3 min-h-[44px] py-2 rounded-lg text-sm {{ request()->routeIs('waka.rekap-nilai*') ? 'bg-brand-surface text-brand-dark font-bold' : 'text-text-main' }}">
                <svg class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $iconPencil }}" /></svg>
                <span>Rekap Nilai Formatif</span>
            </a>
            <a @click="mobileOpen = false" href="{{ route('waka.laporan') }}" wire:navigate class="flex items-center gap-3 px-3 min-h-[44px] py-2 rounded-lg text-sm {{ request()->routeIs('waka.laporan*') ? 'bg-brand-surface text-brand-dark font-bold' : 'text-text-main' }}">
                <svg class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $iconChart }}" /></svg>
                <span>Laporan Analitik Sekolah</span>
            </a>
        @elseif($user && $user->hasRole('guru'))
            <a @click="mobileOpen = false" href="{{ route('guru.dashboard') }}" wire:navigate class="flex items-center gap-3 px-3 min-h-[44px] py-2 rounded-lg text-sm {{ request()->routeIs('guru.dashboard') ? 'bg-brand-surface text-brand-dark font-bold' : 'text-text-main font-semibold' }}">
                <svg class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $iconHome }}" /></svg>
                <span>Beranda Guru</span>
            </a>
            <a @click="mobileOpen = false" href="{{ route('guru.absensi') }}" wire:navigate class="flex items-center gap-3 px-3 min-h-[44px] py-2 rounded-lg text-sm {{ request()->routeIs('guru.absensi*') ? 'bg-brand-surface text-brand-dark font-bold' : 'text-text-main' }}">
                <svg class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $iconClipboard }}" /></svg>
                <span>Input Presensi</span>
            </a>
            <a @click="mobileOpen = false" href="{{ route('guru.nilai') }}" wire:navigate class="flex items-center gap-3 px-3 min-h-[44px] py-2 rounded-lg text-sm {{ request()->routeIs('guru.nilai*') ? 'bg-brand-surface text-brand-dark font-bold' : 'text-text-main' }}">
                <svg class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $iconPencil }}" /></svg>
                <span>Input Formatif</span>
            </a>
            <a @click="mobileOpen = false" href="{{ route('guru.jadwal') }}" wire:navigate class="flex items-center gap-3 px-3 min-h-[44px] py-2 rounded-lg text-sm {{ request()->routeIs('guru.jadwal*') ? 'bg-brand-surface text-brand-dark font-bold' : 'text-text-main' }}">
                <svg class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $iconCalendar }}" /></svg>
                <span>Jadwal Mengajar</span>
            </a>
            <a @click="mobileOpen = false" href="{{ route('guru.profil') }}" wire:navigate class="flex items-center gap-3 px-3 min-h-[44px] py-2 rounded-lg text-sm {{ request()->routeIs('guru.profil*') ? 'bg-brand-surface text-brand-dark font-bold' : 'text-text-main' }}">
                <svg class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $iconProfile }}" /></svg>
                <span>Profil Guru</span>
            </a>
        @elseif($user && $user->hasRole('siswa'))
            <a @click="mobileOpen = false" href="{{ route('siswa.dashboard') }}" wire:navigate class="flex items-center gap-3 px-3 min-h-[44px] py-2 rounded-lg text-sm {{ request()->routeIs('siswa.dashboard') ? 'bg-brand-surface text-brand-dark font-bold' : 'text-text-main font-semibold' }}">
                <svg class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $iconAcademic }}" /></svg>
                <span>Portal Siswa</span>
            </a>
        @endif

        <div class="pt-3 border-t border-border-default flex items-center justify-between gap-3">
            <a @click="mobileOpen = false" href="{{ route('profile') }}" wire:navigate class="min-h-[44px] px-3 py-2 text-xs font-semibold text-on-surface-variant hover:text-brand inline-flex items-center gap-1.5">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $iconProfile }}" /></svg>
                <span>Akun</span>
            </a>
            <button wire:click="logout" wire:loading.attr="disabled" class="min-h-[44px] px-4 py-2 bg-error/10 hover:bg-error/20 text-error font-semibold text-xs rounded-lg transition-all flex items-center justify-center gap-1.5">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $iconLogout }}" /></svg>
                <span>Keluar</span>
            </button>
        </div>
    </div>

    <!-- Sticky Mobile Bottom Tab Bar (< md) -->
    @if($user && ($user->hasRole('admin_tu') || $user->hasRole('waka_kurikulum') || $user->hasRole('guru') || $user->hasRole('siswa')))
        <nav data-mobile-bottom-nav aria-label="Navigasi Cepat Mobile" class="md:hidden fixed bottom-0 inset-x-0 z-30 bg-surface-container-lowest border-t border-border-default px-1 shadow-lg">
            <div class="flex items-stretch justify-around max-w-md mx-auto">
                @if($user->hasRole('admin_tu'))
                    @php
                        $adminTabs = [
                            ['route' => 'admin.dashboard', 'match' => 'admin.dashboard', 'label' => 'Beranda', 'icon' => $iconHome],
                            ['route' => 'admin.siswa', 'match' => 'admin.siswa*', 'label' => 'Siswa', 'icon' => $iconUsers],
                            ['route' => 'admin.jadwal', 'match' => 'admin.jadwal*', 'label' => 'Jadwal', 'icon' => $iconCalendar],
                            ['route' => 'admin.laporan', 'match' => 'admin.laporan*', 'label' => 'Laporan', 'icon' => $iconChart],
                        ];
                    @endphp
                    @foreach($adminTabs as $tab)
                        @php $isActive = request()->routeIs($tab['match']); @endphp
                        <a href="{{ route($tab['route']) }}" wire:navigate class="relative flex-1 min-h-[52px] py-1.5 px-1 flex flex-col items-center justify-center gap-0.5 text-[10px] transition-colors {{ $isActive ? 'text-brand font-bold' : 'text-on-surface-variant font-medium' }}">
                            @if($isActive)
                                <span class="w-5 h-0.5 rounded-full bg-brand mb-0.5"></span>
                            @endif
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="{{ $isActive ? '2' : '1.5' }}" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $tab['icon'] }}" /></svg>
                            <span>{{ $tab['label'] }}</span>
                        </a>
                    @endforeach
                    <button type="button" @click="mobileOpen = !mobileOpen" class="flex-1 min-h-[52px] py-1.5 px-1 flex flex-col items-center justify-center gap-0.5 text-[10px] font-medium text-on-surface-variant hover:text-brand transition-colors">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $iconMenu }}" /></svg>
                        <span>Menu</span>
                    </button>

                @elseif($user->hasRole('waka_kurikulum'))
                    @php
                        $wakaTabs = [
                            ['route' => 'waka.dashboard', 'match' => 'waka.dashboard', 'label' => 'Beranda', 'icon' => $iconHome],
                            ['route' => 'waka.jadwal', 'match' => 'waka.jadwal*', 'label' => 'Jadwal', 'icon' => $iconCalendar],
                            ['route' => 'waka.rekap-absensi', 'match' => 'waka.rekap-absensi*', 'label' => 'Presensi', 'icon' => $iconDoc],
                            ['route' => 'waka.rekap-nilai', 'match' => 'waka.rekap-nilai*', 'label' => 'Nilai', 'icon' => $iconPencil],
                            ['route' => 'waka.laporan', 'match' => 'waka.laporan*', 'label' => 'Laporan', 'icon' => $iconChart],
                        ];
                    @endphp
                    @foreach($wakaTabs as $tab)
                        @php $isActive = request()->routeIs($tab['match']); @endphp
                        <a href="{{ route($tab['route']) }}" wire:navigate class="relative flex-1 min-h-[52px] py-1.5 px-1 flex flex-col items-center justify-center gap-0.5 text-[10px] transition-colors {{ $isActive ? 'text-brand font-bold' : 'text-on-surface-variant font-medium' }}">
                            @if($isActive)
                                <span class="w-5 h-0.5 rounded-full bg-brand mb-0.5"></span>
                            @endif
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="{{ $isActive ? '2' : '1.5' }}" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $tab['icon'] }}" /></svg>
                            <span>{{ $tab['label'] }}</span>
                        </a>
                    @endforeach

                @elseif($user->hasRole('guru'))
                    @php
                        $guruTabs = [
                            ['route' => 'guru.dashboard', 'match' => 'guru.dashboard', 'label' => 'Beranda', 'icon' => $iconHome],
                            ['route' => 'guru.absensi', 'match' => 'guru.absensi*', 'label' => 'Presensi', 'icon' => $iconClipboard],
                            ['route' => 'guru.nilai', 'match' => 'guru.nilai*', 'label' => 'Formatif', 'icon' => $iconPencil],
                            ['route' => 'guru.jadwal', 'match' => 'guru.jadwal*', 'label' => 'Jadwal', 'icon' => $iconCalendar],
                            ['route' => 'guru.profil', 'match' => 'guru.profil*', 'label' => 'Profil', 'icon' => $iconProfile],
                        ];
                    @endphp
                    @foreach($guruTabs as $tab)
                        @php $isActive = request()->routeIs($tab['match']); @endphp
                        <a href="{{ route($tab['route']) }}" wire:navigate class="relative flex-1 min-h-[52px] py-1.5 px-1 flex flex-col items-center justify-center gap-0.5 text-[10px] transition-colors {{ $isActive ? 'text-brand font-bold' : 'text-on-surface-variant font-medium' }}">
                            @if($isActive)
                                <span class="w-5 h-0.5 rounded-full bg-brand mb-0.5"></span>
                            @endif
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="{{ $isActive ? '2' : '1.5' }}" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $tab['icon'] }}" /></svg>
                            <span>{{ $tab['label'] }}</span>
                        </a>
                    @endforeach

                @elseif($user->hasRole('siswa'))
                    @php $isSiswaHome = request()->routeIs('siswa.dashboard'); @endphp
                    <a href="{{ route('siswa.dashboard') }}" wire:navigate class="flex-1 min-h-[52px] py-1.5 px-1 flex flex-col items-center justify-center gap-0.5 text-[10px] transition-colors {{ $isSiswaHome ? 'text-brand font-bold' : 'text-on-surface-variant font-medium' }}">
                        @if($isSiswaHome)
                            <span class="w-5 h-0.5 rounded-full bg-brand mb-0.5"></span>
                        @endif
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $iconAcademic }}" /></svg>
                        <span>Beranda</span>
                    </a>
                    <a href="{{ route('siswa.dashboard') }}#jadwal-hari-ini" class="flex-1 min-h-[52px] py-1.5 px-1 flex flex-col items-center justify-center gap-0.5 text-[10px] font-medium text-on-surface-variant hover:text-brand transition-colors">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $iconCalendar }}" /></svg>
                        <span>Jadwal</span>
                    </a>
                    <a href="{{ route('siswa.dashboard') }}#nilai-terbaru" class="flex-1 min-h-[52px] py-1.5 px-1 flex flex-col items-center justify-center gap-0.5 text-[10px] font-medium text-on-surface-variant hover:text-brand transition-colors">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $iconPencil }}" /></svg>
                        <span>Nilai</span>
                    </a>
                    <a href="{{ route('profile') }}" wire:navigate class="flex-1 min-h-[52px] py-1.5 px-1 flex flex-col items-center justify-center gap-0.5 text-[10px] transition-colors {{ request()->routeIs('profile') ? 'text-brand font-bold' : 'text-on-surface-variant font-medium' }}">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $iconProfile }}" /></svg>
                        <span>Akun</span>
                    </a>
                @endif
            </div>
        </nav>
    @endif
</div>
