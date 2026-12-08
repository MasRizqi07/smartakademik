<div class="space-y-6">
    <!-- Header & Action Controls -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-extrabold text-text-main tracking-tight font-display">Presensi Kelas Harian</h1>
            <p class="text-sm text-on-surface-variant mt-1">Pilih jadwal mengajar dan tandai status kehadiran siswa secara instan.</p>
        </div>

        <div class="flex flex-wrap items-center gap-2">
            <button wire:click="markAllHadir" wire:loading.attr="disabled" wire:confirm="Isi semua siswa yang belum ditandai sebagai Hadir? Anda tetap perlu memeriksa lalu menekan Simpan." type="button" class="inline-flex items-center gap-1.5 px-4 min-h-[44px] py-2 bg-brand-surface text-brand-dark border border-brand/40 font-semibold text-xs rounded-xl hover:bg-brand/20 transition-all active:scale-[0.98] disabled:opacity-60">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" /></svg>
                <span>Isi Sisa Hadir</span>
            </button>
            <button wire:click="resetAll" wire:loading.attr="disabled" wire:confirm="Yakin ingin mereset seluruh status presensi kelas ini?" type="button" class="inline-flex items-center gap-1.5 px-3 min-h-[44px] py-2 bg-surface-container-lowest text-on-surface-variant border border-border-default font-semibold text-xs rounded-xl hover:bg-surface-container transition-all active:scale-[0.98] disabled:opacity-60">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M16.023 9.348h4.992v-.001M2.985 19.644v-4.992m0 0h4.992m-4.993 0 3.181 3.183a8.25 8.25 0 0 0 13.803-3.7M4.031 9.865a8.25 8.25 0 0 1 13.803-3.7l3.181 3.182m0-4.991v4.99" /></svg>
                <span>Reset</span>
            </button>
            <button wire:click="save" wire:loading.attr="disabled" wire:target="save" type="button" class="inline-flex items-center gap-1.5 px-4 min-h-[44px] py-2 bg-brand text-white font-semibold text-xs rounded-xl shadow-xs hover:bg-brand-hover transition-colors disabled:opacity-60">
                <svg wire:loading.remove wire:target="save" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" /></svg>
                <span wire:loading.remove wire:target="save">Simpan Presensi</span>
                <span wire:loading wire:target="save">Menyimpan...</span>
            </button>
        </div>
    </div>

    <!-- Alert / Messages -->
    @if (session()->has('message'))
        <div role="status" aria-live="polite" class="p-4 bg-status-hadir/10 border border-status-hadir/30 text-status-hadir text-xs font-semibold rounded-xl flex items-center gap-2 shadow-xs">
            <svg class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" /></svg>
            <span>{{ session('message') }}</span>
        </div>
    @endif
    @if (session()->has('error'))
        <div role="alert" aria-live="assertive" class="p-4 bg-status-alfa/10 border border-status-alfa/30 text-status-alfa text-xs font-semibold rounded-xl flex items-center gap-2 shadow-xs">
            <svg class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9 3.75h.008v.008H12v-.008Z" /></svg>
            <span>{{ session('error') }}</span>
        </div>
    @endif

    <!-- Selector Bar & Live KPI Counters -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-4">
        <!-- Jadwal & Tanggal Picker (7 Cols) -->
        <div class="lg:col-span-7 bg-surface-container-lowest rounded-2xl p-5 border border-border-default shadow-card flex flex-col sm:flex-row gap-4 items-end">
            <div class="flex-1 w-full">
                <label for="absensi-jadwal" class="block text-xs font-bold text-text-main mb-1.5">Pilih Jadwal Mengajar</label>
                <select id="absensi-jadwal" wire:model.live="selectedJadwalId" class="w-full min-h-[44px] text-xs font-semibold py-2.5 px-3 rounded-xl border border-border-default bg-surface-page text-text-main focus:ring-2 focus:ring-brand/20 focus:border-brand transition-colors">
                    @forelse($jadwals as $j)
                        <option value="{{ $j->id }}">
                            {{ $j->hari }} (Jam ke-{{ $j->jam_ke }}) | {{ $j->kelas->nama_kelas ?? 'Kelas' }} &bull; {{ $j->mapel->nama_mapel ?? 'Mapel' }}
                        </option>
                    @empty
                        <option value="">Belum ada jadwal mengajar terdaftar</option>
                    @endforelse
                </select>
            </div>

            <div class="w-full sm:w-56">
                <div class="block text-xs font-bold text-text-main mb-1.5">Tanggal Presensi</div>
                <div class="w-full min-h-[44px] flex items-center text-xs font-semibold py-2.5 px-3 rounded-xl border border-border-default bg-surface-page text-text-main tabular-nums">
                    {{ $tanggal ? \Carbon\Carbon::parse($tanggal)->translatedFormat('l, d F Y') : '-' }}
                </div>
            </div>
        </div>

        <!-- KPI Mini Counters (5 Cols) -->
        <div class="lg:col-span-5 grid grid-cols-4 gap-2">
            <div class="bg-surface-container-lowest rounded-xl p-3 border border-border-default shadow-xs text-center">
                <div class="text-[10px] font-bold text-status-hadir uppercase">Hadir</div>
                <div class="text-xl font-extrabold text-status-hadir mt-1 tabular-nums">{{ $hadirCount }}</div>
                <div class="text-[10px] text-on-surface-variant tabular-nums">dari {{ $totalSiswa }}</div>
            </div>
            <div class="bg-surface-container-lowest rounded-xl p-3 border border-border-default shadow-xs text-center">
                <div class="text-[10px] font-bold text-status-izin uppercase">Izin</div>
                <div class="text-xl font-extrabold text-status-izin mt-1 tabular-nums">{{ $izinCount }}</div>
                <div class="text-[10px] text-on-surface-variant">siswa</div>
            </div>
            <div class="bg-surface-container-lowest rounded-xl p-3 border border-border-default shadow-xs text-center">
                <div class="text-[10px] font-bold text-status-sakit uppercase">Sakit</div>
                <div class="text-xl font-extrabold text-status-sakit mt-1 tabular-nums">{{ $sakitCount }}</div>
                <div class="text-[10px] text-on-surface-variant">siswa</div>
            </div>
            <div class="bg-surface-container-lowest rounded-xl p-3 border border-border-default shadow-xs text-center">
                <div class="text-[10px] font-bold text-status-alfa uppercase">Alfa</div>
                <div class="text-xl font-extrabold text-status-alfa mt-1 tabular-nums">{{ $alfaCount }}</div>
                <div class="text-[10px] text-on-surface-variant">siswa</div>
            </div>
        </div>
    </div>

    <!-- Active Class Context Pill Bar -->
    @if($activeJadwal)
        <div class="bg-surface-container-lowest border border-border-default rounded-2xl px-4 py-3 flex flex-wrap items-center justify-between gap-3 shadow-xs">
            <div class="flex flex-wrap items-center gap-2 text-xs">
                <span class="px-2.5 py-1 rounded-lg bg-brand-surface text-brand-dark font-bold">{{ $activeJadwal->kelas->nama_kelas ?? '-' }}</span>
                <span class="font-bold text-text-main">{{ $activeJadwal->mapel->nama_mapel ?? '-' }}</span>
                <span class="text-on-surface-variant tabular-nums">&bull; Jam ke-{{ $activeJadwal->jam_ke }} ({{ substr((string) ($activeJadwal->waktu_mulai ?? '-'), 0, 5) }}–{{ substr((string) ($activeJadwal->waktu_selesai ?? '-'), 0, 5) }})</span>
            </div>
            <div class="flex items-center gap-2 text-xs">
                <span class="font-semibold text-on-surface-variant tabular-nums">Progres: <strong class="text-text-main">{{ $markedCount }} / {{ $totalSiswa }}</strong> siswa ditandai</span>
            </div>
        </div>
    @endif

    <!-- Student Attendance List -->
    <div class="bg-surface-container-lowest rounded-2xl border border-border-default shadow-card overflow-hidden">
        <div class="p-4 border-b border-border-default bg-surface flex items-center justify-between gap-2">
            <span class="text-xs font-bold text-text-main uppercase tracking-wider tabular-nums">Daftar Kehadiran Siswa ({{ count($siswas) }} Siswa)</span>
            <span class="text-xs text-on-surface-variant font-medium">Periksa lalu tekan Simpan</span>
        </div>

        <div class="divide-y divide-border-default">
            @forelse($siswas as $idx => $siswa)
                @php
                    $currentStatus = $absensiData[$siswa->id] ?? '';
                @endphp
                <div wire:key="siswa-row-{{ $siswa->id }}" class="p-4 sm:px-6 flex flex-col sm:flex-row sm:items-center justify-between gap-3 hover:bg-surface-container-low transition-colors">
                    <!-- Student Info -->
                    <div class="flex items-center gap-3 min-w-0">
                        <span class="text-xs font-bold text-on-surface-variant w-6 tabular-nums shrink-0">{{ $idx + 1 }}.</span>
                        <div class="w-9 h-9 rounded-full bg-brand-surface text-brand-dark font-bold text-xs flex items-center justify-center shrink-0 border border-brand/20">
                            {{ substr($siswa->nama, 0, 1) }}
                        </div>
                        <div class="min-w-0">
                            <div class="text-sm font-bold text-text-main truncate">{{ $siswa->nama }}</div>
                            <div class="text-xs text-on-surface-variant flex flex-wrap items-center gap-2">
                                <span class="font-mono tabular-nums">NISN: {{ $siswa->nisn }}</span>
                                @if(!empty($keteranganData[$siswa->id]))
                                    <span class="text-status-izin font-medium">&bull; Ket: "{{ $keteranganData[$siswa->id] }}"</span>
                                @endif
                            </div>
                        </div>
                    </div>

                    <!-- Attendance Status Buttons Group (>= 44px touch targets) -->
                    <div class="flex items-center gap-1.5 self-end sm:self-auto shrink-0">
                        <button
                            type="button"
                            wire:click="setPresence({{ $siswa->id }}, 'hadir')"
                            aria-pressed="{{ $currentStatus === 'hadir' ? 'true' : 'false' }}"
                            aria-label="Tandai Hadir untuk {{ $siswa->nama }}"
                            class="min-w-[44px] min-h-[44px] px-2.5 sm:px-3 py-1.5 rounded-xl text-xs font-bold transition-colors flex items-center justify-center {{ $currentStatus === 'hadir' ? 'bg-status-hadir text-white shadow-xs' : 'bg-surface-page text-on-surface-variant border border-border-default hover:border-status-hadir hover:text-status-hadir' }}"
                        >
                            <span class="sm:hidden">H</span>
                            <span class="hidden sm:inline">Hadir</span>
                        </button>

                        <button
                            type="button"
                            wire:click="setPresence({{ $siswa->id }}, 'izin')"
                            aria-pressed="{{ $currentStatus === 'izin' ? 'true' : 'false' }}"
                            aria-label="Tandai Izin untuk {{ $siswa->nama }}"
                            class="min-w-[44px] min-h-[44px] px-2.5 sm:px-3 py-1.5 rounded-xl text-xs font-bold transition-colors flex items-center justify-center {{ $currentStatus === 'izin' ? 'bg-status-izin text-white shadow-xs' : 'bg-surface-page text-on-surface-variant border border-border-default hover:border-status-izin hover:text-status-izin' }}"
                        >
                            <span class="sm:hidden">I</span>
                            <span class="hidden sm:inline">Izin</span>
                        </button>

                        <button
                            type="button"
                            wire:click="setPresence({{ $siswa->id }}, 'sakit')"
                            aria-pressed="{{ $currentStatus === 'sakit' ? 'true' : 'false' }}"
                            aria-label="Tandai Sakit untuk {{ $siswa->nama }}"
                            class="min-w-[44px] min-h-[44px] px-2.5 sm:px-3 py-1.5 rounded-xl text-xs font-bold transition-colors flex items-center justify-center {{ $currentStatus === 'sakit' ? 'bg-status-sakit text-white shadow-xs' : 'bg-surface-page text-on-surface-variant border border-border-default hover:border-status-sakit hover:text-status-sakit' }}"
                        >
                            <span class="sm:hidden">S</span>
                            <span class="hidden sm:inline">Sakit</span>
                        </button>

                        <button
                            type="button"
                            wire:click="setPresence({{ $siswa->id }}, 'alfa')"
                            aria-pressed="{{ $currentStatus === 'alfa' ? 'true' : 'false' }}"
                            aria-label="Tandai Alfa untuk {{ $siswa->nama }}"
                            class="min-w-[44px] min-h-[44px] px-2.5 sm:px-3 py-1.5 rounded-xl text-xs font-bold transition-colors flex items-center justify-center {{ $currentStatus === 'alfa' ? 'bg-status-alfa text-white shadow-xs' : 'bg-surface-page text-on-surface-variant border border-border-default hover:border-status-alfa hover:text-status-alfa' }}"
                        >
                            <span class="sm:hidden">A</span>
                            <span class="hidden sm:inline">Alfa</span>
                        </button>

                        <button
                            type="button"
                            wire:click="openNoteModal({{ $siswa->id }}, '{{ addslashes($siswa->nama) }}')"
                            title="Tambah Catatan / Keterangan"
                            aria-label="Catatan untuk {{ $siswa->nama }}"
                            class="min-w-[44px] min-h-[44px] px-2.5 py-1.5 rounded-xl text-xs transition-all duration-150 active:scale-[0.97] border flex items-center justify-center {{ !empty($keteranganData[$siswa->id]) ? 'bg-status-izin/15 text-status-izin border-status-izin/50' : 'text-on-surface-variant border-border-default hover:text-brand hover:bg-brand-surface' }}"
                        >
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0 1 15.75 21H5.25A2.25 2.25 0 0 1 3 18.75V8.25A2.25 2.25 0 0 1 5.25 6H10" /></svg>
                        </button>
                    </div>
                </div>
            @empty
                <div class="p-6">
                    <x-empty-state title="Belum ada siswa" description="Tidak ada siswa pada rombel jadwal yang dipilih atau belum ada jadwal hari ini." />
                </div>
            @endforelse
        </div>
    </div>

    <!-- Sticky Bottom Action Bar (floats cleanly above mobile bottom tab bar) -->
    @if(count($siswas) > 0)
        <div class="sticky bottom-16 md:bottom-4 z-20 bg-surface-container-lowest p-4 rounded-2xl border border-border-default shadow-lg flex flex-col sm:flex-row items-center justify-between gap-3">
            <span class="text-xs text-on-surface-variant font-medium tabular-nums">
                Terisi <strong class="text-text-main">{{ $markedCount }}</strong> dari <strong class="text-text-main">{{ $totalSiswa }}</strong> siswa. Periksa kembali lalu tekan Simpan.
            </span>
            <button wire:click="save" wire:loading.attr="disabled" wire:target="save" type="button" class="w-full sm:w-auto min-h-[44px] inline-flex items-center justify-center gap-2 px-6 py-2.5 bg-brand text-white font-bold text-xs rounded-xl shadow-xs hover:bg-brand-hover transition-colors disabled:opacity-60">
                <svg wire:loading.remove wire:target="save" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" /></svg>
                <span wire:loading.remove wire:target="save">Simpan Presensi Kelas</span>
                <span wire:loading wire:target="save">Menyimpan presensi...</span>
            </button>
        </div>
    @endif

    <!-- Note Modal -->
    @if($isNoteModalOpen)
        <div
            @keydown.escape.window="$wire.set('isNoteModalOpen', false)"
            @click.self="$wire.set('isNoteModalOpen', false)"
            class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/60"
            role="dialog"
            aria-modal="true"
            aria-labelledby="note-modal-title"
        >
            <div class="bg-surface-container-lowest rounded-2xl p-6 border border-border-default shadow-xl max-w-md w-full space-y-4">
                <div class="flex items-center justify-between pb-3 border-b border-border-default">
                    <h2 id="note-modal-title" class="font-bold text-sm text-text-main">Catatan Presensi: {{ $activeSiswaName }}</h2>
                    <button wire:click="$set('isNoteModalOpen', false)" type="button" aria-label="Tutup modal catatan" class="min-w-[44px] min-h-[44px] inline-flex items-center justify-center text-on-surface-variant hover:text-text-main rounded-lg">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" /></svg>
                    </button>
                </div>
                <div>
                    <label for="absensi-note-text" class="block text-xs font-semibold text-on-surface-variant mb-1.5">Keterangan / Alasan Ketidakhadiran</label>
                    <textarea id="absensi-note-text" wire:model="noteText" rows="3" class="w-full text-xs p-3 rounded-xl border border-border-default bg-surface-page text-text-main focus:ring-2 focus:ring-brand/20 focus:border-brand" placeholder="Contoh: Sakit demam surat dokter terlampir..."></textarea>
                </div>
                <div class="flex justify-end gap-2 pt-2">
                    <button wire:click="$set('isNoteModalOpen', false)" type="button" class="min-h-[44px] px-4 py-2 text-xs font-semibold rounded-xl border border-border-default text-on-surface-variant hover:bg-surface-container transition-colors">Batal</button>
                    <button wire:click="saveNote" wire:loading.attr="disabled" type="button" class="min-h-[44px] px-5 py-2 text-xs font-bold rounded-xl bg-brand text-white hover:bg-brand-hover shadow-xs transition-all active:scale-[0.98]">Simpan Catatan</button>
                </div>
            </div>
        </div>
    @endif
</div>
