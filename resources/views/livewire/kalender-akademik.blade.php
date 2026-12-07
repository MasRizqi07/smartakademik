<div class="space-y-8">
    <!-- Header Controls & Actions -->
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
        <div>
            <h2 class="font-headline-lg text-2xl md:text-3xl font-bold text-text-main font-display">Kalender &amp; Jadwal Asesmen {{ $activeYear }}</h2>
            <p class="font-body-default text-sm text-on-surface-variant mt-1">
                Semester Aktif: <strong>{{ $activeSemester }}</strong>
                @if($tanggalMulai && $tanggalSelesai)
                    <span class="tabular-nums">&bull; Rentang Efektif: {{ $tanggalMulai->translatedFormat('d M Y') }} – {{ $tanggalSelesai->translatedFormat('d M Y') }}</span>
                @endif
            </p>
        </div>

        @auth
            @if(auth()->user()->hasAnyRole(['admin_tu', 'waka_kurikulum']))
                <a href="{{ auth()->user()->hasRole('admin_tu') ? route('admin.event-ujian') : route('waka.event-ujian') }}" class="min-h-[44px] px-5 py-2.5 bg-brand hover:bg-brand-hover text-white font-bold text-xs rounded-xl shadow-xs inline-flex items-center gap-2 transition-colors">
                    <span>Kelola Agenda Ujian &rarr;</span>
                </a>
            @endif
        @endauth
    </div>

    <!-- Category Filter Pills -->
    <div class="bg-surface-container-lowest p-3 rounded-2xl border border-border-default shadow-card flex flex-wrap items-center gap-1.5" role="tablist" aria-label="Filter jenis agenda asesmen">
        @foreach(['Semua', 'PTS Ganjil', 'PAS Ganjil', 'PTS Genap', 'PAT/AAT', 'Asesmen Madrasah'] as $cat)
            <button
                type="button"
                role="tab"
                aria-selected="{{ $selectedCategory === $cat ? 'true' : 'false' }}"
                wire:click="$set('selectedCategory', '{{ $cat }}')"
                class="min-h-[44px] px-4 py-2 rounded-xl text-xs font-bold transition-all {{ $selectedCategory === $cat ? 'bg-brand text-white shadow-xs' : 'text-on-surface-variant hover:bg-surface' }}"
            >
                {{ $cat }}
            </button>
        @endforeach
    </div>

    <!-- Timeline of Real DB Academic Events -->
    <div class="bg-surface-container-lowest rounded-2xl shadow-card border border-border-default p-6 md:p-8 space-y-4">
        <div class="flex items-center justify-between gap-2 pb-3 border-b border-border-default">
            <h3 class="font-headline-md text-lg font-bold text-text-main flex items-center gap-2 font-display">
                <svg class="w-5 h-5 text-brand" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5" /></svg>
                <span>Jadwal Asesmen &amp; Ujian Terdaftar</span>
            </h3>
            <span class="text-xs font-bold text-brand-dark bg-brand-surface px-3 py-1 rounded-full tabular-nums whitespace-nowrap shrink-0">
                {{ $events->count() }} Agenda
            </span>
        </div>

        <div class="divide-y divide-border-default">
            @forelse($events as $ev)
                <div class="py-4 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                    <div class="flex items-start gap-3">
                        <span class="w-2.5 h-2.5 rounded-full shrink-0 mt-1.5 {{ $ev->status === 'Terjadwal' ? 'bg-status-hadir' : 'bg-status-izin' }}"></span>
                        <div>
                            <p class="text-sm font-bold text-text-main">{{ $ev->nama }}</p>
                            <p class="text-xs text-on-surface-variant mt-0.5 tabular-nums">
                                Jenis: <strong>{{ $ev->jenis }}</strong> &bull; Ruang: {{ $ev->ruangan ?? '-' }} &bull; Pukul {{ $ev->waktu ?? '-' }}
                            </p>
                        </div>
                    </div>
                    <div class="flex items-center gap-2 shrink-0">
                        <span class="px-2.5 py-1 rounded-full text-[11px] font-bold uppercase {{ $ev->status === 'Terjadwal' ? 'bg-status-hadir/15 text-status-hadir' : 'bg-status-izin/15 text-status-izin' }}">
                            {{ $ev->status }}
                        </span>
                        <span class="text-xs font-semibold px-3 py-1 bg-surface-page border border-border-default text-text-main rounded-xl tabular-nums">
                            {{ $ev->tanggal ? $ev->tanggal->translatedFormat('d M Y') : '-' }}
                        </span>
                    </div>
                </div>
            @empty
                <x-empty-state title="Belum ada agenda asesmen" description="Belum ada jadwal ujian atau asesmen resmi yang dipublikasikan untuk kategori ini." />
            @endforelse
        </div>
    </div>
</div>
