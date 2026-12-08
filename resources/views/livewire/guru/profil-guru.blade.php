<div class="space-y-6">
    <!-- Breadcrumb -->
    <div class="flex items-center gap-2 text-xs text-on-surface-variant font-medium">
        <a href="{{ route('guru.dashboard') }}" wire:navigate class="hover:text-primary transition-colors">Dashboard Guru</a>
        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5" /></svg>
        <span class="text-text-main font-semibold">Profil Tenaga Pendidik</span>
    </div>

    <!-- Alert Flash -->
    @if (session()->has('message'))
        <div role="status" aria-live="polite" class="bg-status-hadir/10 border border-status-hadir/30 text-status-hadir rounded-xl p-4 flex items-center gap-3 animate-fade-in shadow-xs">
            <svg class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" /></svg>
            <span class="font-label-md text-sm font-semibold">{{ session('message') }}</span>
        </div>
    @endif

    <!-- Identity & Teaching Load Layout -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        <!-- Identity Card (8 Cols) -->
        <div class="lg:col-span-8 bg-surface-container-lowest rounded-2xl shadow-card p-6 md:p-8 border border-border-default relative overflow-hidden">
            <div class="flex flex-col sm:flex-row items-start sm:items-center gap-6 relative z-10">
                <div class="w-24 h-24 sm:w-28 sm:h-28 rounded-2xl bg-primary-container text-on-primary-container flex items-center justify-center font-bold text-3xl shrink-0 shadow-md">
                    {{ substr($nama, 0, 1) }}
                </div>
                <div class="flex-1 w-full space-y-2">
                    <div class="flex flex-wrap justify-between items-start gap-2">
                        <div>
                            <h1 class="font-headline-lg text-2xl font-bold text-text-main">{{ $nama }}</h1>
                            <p class="text-xs text-on-surface-variant flex items-center gap-1.5 mt-0.5 font-mono">
                                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M15 9h3.75M15 12h3.75M15 15h3.75M4.5 19.5h15a2.25 2.25 0 0 0 2.25-2.25V6.75A2.25 2.25 0 0 0 19.5 4.5h-15a2.25 2.25 0 0 0-2.25 2.25v10.5A2.25 2.25 0 0 0 4.5 19.5Zm6-10.125a1.875 1.875 0 1 1-3.75 0 1.875 1.875 0 0 1 3.75 0Zm1.294 6.336a6.721 6.721 0 0 1-3.17.789 6.721 6.721 0 0 1-3.168-.789 3.376 3.376 0 0 1 6.338 0Z" /></svg>
                                <span>NIP/NUPTK: {{ $nip }}</span>
                            </p>
                        </div>
                        <span class="bg-primary/10 text-primary px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider border border-primary/20">
                            {{ $golongan }}
                        </span>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 pt-3 border-t border-border-default text-xs">
                        <div class="flex items-center gap-2">
                            <svg class="w-5 h-5 text-on-surface-variant shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 0 1-2.25 2.25h-15a2.25 2.25 0 0 1-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0 0 19.5 4.5h-15a2.25 2.25 0 0 0-2.25 2.25m19.5 0v.243a2.25 2.25 0 0 1-1.07 1.916l-7.5 4.615a2.25 2.25 0 0 1-2.36 0L3.32 8.91a2.25 2.25 0 0 1-1.07-1.916V6.75" /></svg>
                            <div>
                                <p class="text-on-surface-variant text-[11px]">Email Resmi</p>
                                <p class="font-semibold text-text-main">{{ $email }}</p>
                            </div>
                        </div>
                        <div class="flex items-center gap-2">
                            <svg class="w-5 h-5 text-on-surface-variant shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 0 0 2.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.293c-.282.376-.769.542-1.21.38a12.035 12.035 0 0 1-7.143-7.143c-.162-.441.004-.928.38-1.21l1.293-.97c.363-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 0 0-1.091-.852H4.5A2.25 2.25 0 0 0 2.25 4.5v2.25Z" /></svg>
                            <div>
                                <p class="text-on-surface-variant text-[11px]">Telepon / WhatsApp</p>
                                <p class="font-semibold text-text-main">{{ $phone ?: '-' }}</p>
                            </div>
                        </div>
                    </div>

                    @php
                        $uniqueMapels = $jadwals->pluck('mapel.nama_mapel')->filter()->unique()->values();
                        $todayHari = \App\Models\JadwalPelajaran::hariSekarang();
                        $todayScheds = $todayHari ? $jadwals->where('hari', $todayHari)->sortBy('jam_ke') : collect();
                    @endphp
                    @if($uniqueMapels->isNotEmpty())
                        <div class="pt-3 border-t border-border-default flex flex-wrap items-center gap-1.5">
                            <span class="text-[11px] font-bold text-on-surface-variant uppercase tracking-wider mr-1">Bidang Ajar:</span>
                            @foreach($uniqueMapels as $mNama)
                                <span class="px-2.5 py-1 rounded-lg bg-brand-surface text-brand-dark text-xs font-semibold border border-brand/20">{{ $mNama }}</span>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Quick Stats & Edit Trigger (4 Cols) -->
        <div class="lg:col-span-4 flex flex-col gap-4">
            <div class="bg-surface-container-lowest rounded-2xl shadow-card p-5 border border-border-default flex items-center justify-between">
                <div>
                    <p class="text-xs text-on-surface-variant uppercase tracking-wider mb-1 font-semibold">Total Rombel Diajar</p>
                    <p class="font-headline-md text-2xl font-bold text-text-main">{{ $jadwals->count() }} <span class="text-xs font-normal text-outline">Rombel</span></p>
                </div>
                <div class="w-11 h-11 rounded-xl bg-secondary-container text-on-secondary-container flex items-center justify-center">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M4.26 10.147a60.438 60.438 0 0 0-.491 6.347A48.62 48.62 0 0 1 12 20.904a48.62 48.62 0 0 1 8.232-4.41 60.46 60.46 0 0 0-.491-6.347m-15.482 0a50.636 50.636 0 0 0-2.658-.813A59.906 59.906 0 0 1 12 3.493a59.903 59.903 0 0 1 10.399 5.84c-.896.248-1.783.52-2.658.814m-15.482 0A50.717 50.717 0 0 1 12 13.489a50.702 50.702 0 0 1 7.74-3.342M6.75 15a.75.75 0 1 0 0-1.5.75.75 0 0 0 0 1.5Zm0 0v-3.675A55.378 55.378 0 0 1 12 8.443m-7.007 11.55A5.981 5.981 0 0 0 6.75 15.75v-1.5" /></svg>
                </div>
            </div>

            <div class="bg-surface-container-lowest rounded-2xl shadow-card p-5 border border-border-default flex items-center justify-between">
                <div>
                    <p class="text-xs text-on-surface-variant uppercase tracking-wider mb-1 font-semibold">Beban Mengajar</p>
                    <p class="font-headline-md text-2xl font-bold text-text-main">- <span class="text-xs font-normal text-outline">Jam / Minggu</span></p>
                </div>
                <div class="w-11 h-11 rounded-xl bg-primary/10 text-primary flex items-center justify-center">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" /></svg>
                </div>
            </div>

            <button wire:click="openEdit" class="w-full h-touch-target bg-surface hover:bg-surface-container text-text-main rounded-xl font-label-md text-sm font-semibold shadow-xs flex items-center justify-center gap-2 border border-border-default transition-colors">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0 1 15.75 21H5.25A2.25 2.25 0 0 1 3 18.75V8.25A2.25 2.25 0 0 1 5.25 6H10" /></svg>
                <span>Edit Profil Guru</span>
            </button>
        </div>

        <!-- Subjects Taught List (12 Cols) -->
        <div class="lg:col-span-12 bg-surface-container-lowest rounded-2xl shadow-card p-6 md:p-8 border border-border-default space-y-4">
            <h2 class="font-headline-md text-base font-bold text-text-main flex items-center gap-2">
                <svg class="w-5 h-5 text-primary" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5" /></svg>
                <span>Mata Pelajaran &amp; Jadwal Mengajar Aktif</span>
            </h2>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                @forelse($jadwals as $j)
                    <div wire:key="profil-jadwal-{{ $j->id }}" class="p-4 rounded-xl bg-surface-page border border-border-default flex justify-between items-center">
                        <div>
                            <h3 class="font-label-md text-sm font-bold text-text-main">{{ $j->mapel->nama_mapel ?? 'Mapel' }}</h3>
                            <p class="text-xs text-on-surface-variant mt-0.5">Kelas {{ $j->kelas->tingkat ?? '' }} {{ $j->kelas->nama_kelas ?? '' }} &bull; Hari {{ $j->hari }}</p>
                        </div>
                        <span class="bg-surface-container-high px-2.5 py-1 rounded-md text-xs font-bold text-on-surface-variant tabular-nums">Jam {{ $j->jam_ke }}</span>
                    </div>
                @empty
                    <div class="col-span-full">
                        <x-empty-state title="Belum ada jadwal mengajar" description="Belum ada data jadwal mengajar aktif terhubung ke akun Anda." />
                    </div>
                @endforelse
            </div>
        </div>

        @if($todayScheds->isNotEmpty())
            <div class="lg:col-span-12 bg-surface-container-lowest rounded-2xl shadow-card p-6 md:p-8 border border-border-default space-y-4">
                <h2 class="font-headline-md text-base font-bold text-text-main">
                    Timeline Mengajar Hari Ini ({{ $todayHari }})
                </h2>
                <div class="space-y-3">
                    @foreach($todayScheds as $ts)
                        @php $sess = $ts->sessionStatus(); @endphp
                        <div wire:key="today-sched-{{ $ts->id }}" class="flex flex-wrap items-center justify-between gap-3 p-3.5 rounded-xl bg-surface-page border border-border-default">
                            <div class="flex items-center gap-3">
                                <span class="font-mono text-xs font-bold text-brand tabular-nums">{{ substr((string) $ts->waktu_mulai, 0, 5) }}-{{ substr((string) $ts->waktu_selesai, 0, 5) }}</span>
                                <div>
                                    <p class="text-sm font-bold text-text-main">{{ $ts->mapel->nama_mapel ?? '-' }}</p>
                                    <p class="text-xs text-on-surface-variant">Kelas {{ $ts->kelas->nama_kelas ?? '-' }} &bull; Jam ke-{{ $ts->jam_ke }}</p>
                                </div>
                            </div>
                            <div class="flex items-center gap-2">
                                <span class="px-2.5 py-1 rounded-full text-[10px] font-bold uppercase {{ $sess['key'] === 'berlangsung' ? 'bg-status-hadir/15 text-status-hadir' : 'bg-surface-container text-on-surface-variant' }}">{{ $sess['label'] }}</span>
                                <a href="{{ route('guru.absensi', ['jadwal' => $ts->id]) }}" wire:navigate class="min-h-[44px] inline-flex items-center px-3.5 py-2 rounded-lg bg-brand text-white text-xs font-bold hover:bg-brand-hover transition-colors">Presensi</a>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif
    </div>

    <!-- Edit Profile Modal -->
    @if($isEditOpen)
        <div
            @keydown.escape.window="$wire.set('isEditOpen', false)"
            @click.self="$wire.set('isEditOpen', false)"
            class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/60 animate-fade-in"
            role="dialog"
            aria-modal="true"
            aria-labelledby="profil-modal-title"
        >
            <div class="bg-surface-container-lowest rounded-2xl max-w-md w-full p-6 shadow-2xl border border-border-default flex flex-col gap-4">
                <div class="flex justify-between items-center border-b border-border-default pb-3">
                    <h2 id="profil-modal-title" class="font-headline-md text-lg font-bold text-text-main">Edit Profil Guru</h2>
                    <button type="button" wire:click="$set('isEditOpen', false)" aria-label="Tutup modal edit profil" class="min-w-[44px] min-h-[44px] inline-flex items-center justify-center text-on-surface-variant hover:bg-surface-container rounded-lg">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" /></svg>
                    </button>
                </div>

                <form wire:submit.prevent="updateProfile" class="space-y-4 text-sm">
                    <div>
                        <label for="profil-guru-nama" class="block text-xs font-semibold text-on-surface-variant mb-1">Nama Lengkap &amp; Gelar</label>
                        <input id="profil-guru-nama" wire:model="nama" type="text" required class="w-full min-h-[44px] px-3 py-2 rounded-lg border border-border-default bg-surface-page text-text-main text-sm">
                    </div>
                    <div>
                        <label for="profil-guru-nip" class="block text-xs font-semibold text-on-surface-variant mb-1">NIP / NUPTK</label>
                        <input id="profil-guru-nip" wire:model="nip" type="text" required class="w-full min-h-[44px] px-3 py-2 rounded-lg border border-border-default bg-surface-page text-text-main text-sm font-mono">
                    </div>
                    <div>
                        <label for="profil-guru-phone" class="block text-xs font-semibold text-on-surface-variant mb-1">Telepon / HP</label>
                        <input id="profil-guru-phone" wire:model="phone" type="text" required class="w-full min-h-[44px] px-3 py-2 rounded-lg border border-border-default bg-surface-page text-text-main text-sm">
                    </div>

                    <div class="flex justify-end gap-2 pt-3 border-t border-border-default">
                        <button type="button" wire:click="$set('isEditOpen', false)" class="min-h-[44px] px-4 py-2 bg-surface-page text-on-surface-variant border border-border-default rounded-lg font-label-md hover:bg-surface-container">
                            Batal
                        </button>
                        <button type="submit" wire:loading.attr="disabled" wire:target="updateProfile" class="min-h-[44px] px-5 py-2 bg-primary text-on-primary rounded-lg font-label-md hover:bg-primary-container disabled:opacity-60">
                            <span wire:loading.remove wire:target="updateProfile">Simpan Perubahan</span>
                            <span wire:loading wire:target="updateProfile">Menyimpan...</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif
</div>
