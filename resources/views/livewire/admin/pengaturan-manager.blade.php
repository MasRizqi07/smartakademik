<div class="space-y-6">
    <!-- Header Title & Action Bar -->
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
        <div>
            <h1 class="font-headline-lg text-2xl md:text-3xl font-bold text-primary">Pengaturan Akademik &amp; Profil Madrasah</h1>
            <p class="font-body-default text-body-default text-on-surface-variant mt-1">Kelola parameter operasional madrasah, periode tahun ajaran aktif, dan standar kurikulum.</p>
        </div>
        <button type="button" wire:click="saveSettings" wire:loading.attr="disabled" wire:target="saveSettings" class="px-6 h-touch-target bg-primary hover:bg-primary-container text-on-primary font-label-md text-sm font-semibold rounded-lg shadow-sm transition-all flex items-center gap-2 active:scale-95 disabled:opacity-60">
            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" /></svg>
            <span wire:loading.remove wire:target="saveSettings">Simpan Pengaturan</span>
            <span wire:loading wire:target="saveSettings">Menyimpan...</span>
        </button>
    </div>

    <!-- Alert Flash Message -->
    @if (session()->has('message'))
        <div role="status" aria-live="polite" class="bg-status-hadir/10 border border-status-hadir/30 text-status-hadir rounded-xl p-4 flex items-center gap-3 animate-fade-in shadow-xs">
            <svg class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" /></svg>
            <span class="font-label-md text-sm font-semibold">{{ session('message') }}</span>
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 items-start">
        <!-- Col 1: Academic Period & System Status -->
        <div class="space-y-6">
            <!-- Active Semester Card -->
            <div class="bg-surface-container-lowest rounded-2xl p-6 shadow-card border border-border-default space-y-4">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-primary/10 text-primary flex items-center justify-center">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5" /></svg>
                    </div>
                    <div>
                        <h2 class="font-headline-md text-base font-bold text-text-main">Periode Aktif</h2>
                        <p class="text-xs text-on-surface-variant">Tahun Pelajaran &amp; Semester</p>
                    </div>
                </div>

                <div class="space-y-4 pt-2">
                    <div>
                        <label for="cfg-tahun-ajaran" class="block text-xs font-semibold text-on-surface-variant mb-1">Tahun Ajaran</label>
                        <select id="cfg-tahun-ajaran" wire:model="tahunAjaran" class="w-full h-touch-target rounded-lg border border-border-default bg-surface text-sm">
                            <option value="2025/2026">2025/2026</option>
                            <option value="2026/2027">2026/2027</option>
                            <option value="2027/2028">2027/2028</option>
                        </select>
                    </div>

                    <div>
                        <span id="cfg-semester-label" class="block text-xs font-semibold text-on-surface-variant mb-1">Semester</span>
                        <div role="group" aria-labelledby="cfg-semester-label" class="grid grid-cols-2 gap-2 p-1 bg-surface rounded-xl border border-border-default">
                            <button type="button" wire:click="$set('semesterAktif', 'Ganjil')" aria-pressed="{{ $semesterAktif === 'Ganjil' ? 'true' : 'false' }}" class="min-h-[44px] py-2 rounded-lg text-xs font-bold transition-all {{ $semesterAktif === 'Ganjil' ? 'bg-primary text-on-primary shadow-xs' : 'text-on-surface-variant hover:bg-surface-container' }}">
                                Ganjil
                            </button>
                            <button type="button" wire:click="$set('semesterAktif', 'Genap')" aria-pressed="{{ $semesterAktif === 'Genap' ? 'true' : 'false' }}" class="min-h-[44px] py-2 rounded-lg text-xs font-bold transition-all {{ $semesterAktif === 'Genap' ? 'bg-primary text-on-primary shadow-xs' : 'text-on-surface-variant hover:bg-surface-container' }}">
                                Genap
                            </button>
                        </div>
                    </div>

                    <div>
                        <label for="cfg-tanggal-mulai" class="block text-xs font-semibold text-on-surface-variant mb-1">Tanggal Mulai Semester</label>
                        <input id="cfg-tanggal-mulai" wire:model="tanggalMulai" type="date" class="w-full h-touch-target rounded-lg border border-border-default bg-surface text-sm px-3">
                        @error('tanggalMulai') <span class="text-xs text-status-alfa mt-1 block">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label for="cfg-tanggal-selesai" class="block text-xs font-semibold text-on-surface-variant mb-1">Tanggal Selesai Semester</label>
                        <input id="cfg-tanggal-selesai" wire:model="tanggalSelesai" type="date" class="w-full h-touch-target rounded-lg border border-border-default bg-surface text-sm px-3">
                        @error('tanggalSelesai') <span class="text-xs text-status-alfa mt-1 block">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label for="cfg-kkm" class="block text-xs font-semibold text-on-surface-variant mb-1">Standar KKM Nasional</label>
                        <div class="relative">
                            <input id="cfg-kkm" wire:model="kkmDefault" type="number" min="50" max="100" class="w-full h-touch-target rounded-lg border border-border-default bg-surface text-sm font-bold pr-12 tabular-nums">
                            <span class="absolute right-3 top-1/2 -translate-y-1/2 text-xs font-bold text-on-surface-variant">Poin</span>
                        </div>
                    </div>

                    <div>
                        <label for="cfg-durasi" class="block text-xs font-semibold text-on-surface-variant mb-1">Durasi 1 Jam KBM</label>
                        <div class="relative">
                            <input id="cfg-durasi" wire:model="durasiJamKbm" type="number" min="30" max="60" class="w-full h-touch-target rounded-lg border border-border-default bg-surface text-sm font-bold pr-14 tabular-nums">
                            <span class="absolute right-3 top-1/2 -translate-y-1/2 text-xs font-bold text-on-surface-variant">Menit</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- System Config Info -->
            <div class="bg-surface-container-lowest rounded-2xl p-5 shadow-card border border-border-default flex items-center justify-between">
                <div>
                    <p class="font-bold text-xs text-text-main">Zona Waktu &amp; Lokal Sistem</p>
                    <p class="text-[11px] text-on-surface-variant font-medium mt-0.5">{{ config('app.timezone') }} &bull; {{ strtoupper(app()->getLocale()) }}</p>
                </div>
                <svg class="w-5 h-5 text-on-surface-variant shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" /></svg>
            </div>
        </div>

        <!-- Col 2 & 3: School Profile & Identity Form -->
        <div class="lg:col-span-2 bg-surface-container-lowest rounded-2xl p-6 md:p-8 shadow-card border border-border-default space-y-6">
            <div class="flex items-center gap-3 pb-4 border-b border-border-default">
                <div class="w-10 h-10 rounded-xl bg-secondary-container text-on-secondary-container flex items-center justify-center">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M4.26 10.147a60.438 60.438 0 0 0-.491 6.347A48.62 48.62 0 0 1 12 20.904a48.62 48.62 0 0 1 8.232-4.41 60.46 60.46 0 0 0-.491-6.347m-15.482 0a50.636 50.636 0 0 0-2.658-.813A59.906 59.906 0 0 1 12 3.493a59.903 59.903 0 0 1 10.399 5.84c-.896.248-1.783.52-2.658.814m-15.482 0A50.717 50.717 0 0 1 12 13.489a50.702 50.702 0 0 1 7.74-3.342M6.75 15a.75.75 0 1 0 0-1.5.75.75 0 0 0 0 1.5Zm0 0v-3.675A55.378 55.378 0 0 1 12 8.443m-7.007 11.55A5.981 5.981 0 0 0 6.75 15.75v-1.5" /></svg>
                </div>
                <div>
                    <h2 class="font-headline-md text-base font-bold text-text-main">Identitas Satuan Pendidikan</h2>
                    <p class="text-xs text-on-surface-variant">Data profil resmi MAN 4 Jombang pada laporan dan rekapitulasi akademik.</p>
                </div>
            </div>

            <form wire:submit.prevent="saveSettings" class="space-y-4 text-sm">
                <div>
                    <label for="cfg-nama-madrasah" class="block text-xs font-semibold text-on-surface-variant mb-1">Nama Resmi Madrasah</label>
                    <input id="cfg-nama-madrasah" wire:model="namaMadrasah" type="text" class="w-full h-touch-target rounded-lg border border-border-default bg-surface text-sm font-bold">
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="cfg-npsn" class="block text-xs font-semibold text-on-surface-variant mb-1">NPSN</label>
                        <input id="cfg-npsn" wire:model="npsn" type="text" class="w-full h-touch-target rounded-lg border border-border-default bg-surface text-sm font-mono">
                    </div>
                    <div>
                        <label for="cfg-nsm" class="block text-xs font-semibold text-on-surface-variant mb-1">NSM (Nomor Statistik Madrasah)</label>
                        <input id="cfg-nsm" wire:model="nsm" type="text" class="w-full h-touch-target rounded-lg border border-border-default bg-surface text-sm font-mono">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="cfg-kepala" class="block text-xs font-semibold text-on-surface-variant mb-1">Kepala Madrasah</label>
                        <input id="cfg-kepala" wire:model="kepalaSekolah" type="text" class="w-full h-touch-target rounded-lg border border-border-default bg-surface text-sm font-semibold">
                    </div>
                    <div>
                        <label for="cfg-nip-kepsek" class="block text-xs font-semibold text-on-surface-variant mb-1">NIP Kepala Madrasah</label>
                        <input id="cfg-nip-kepsek" wire:model="nipKepsek" type="text" class="w-full h-touch-target rounded-lg border border-border-default bg-surface text-sm font-mono">
                    </div>
                </div>

                <div>
                    <label for="cfg-alamat" class="block text-xs font-semibold text-on-surface-variant mb-1">Alamat Lengkap</label>
                    <textarea id="cfg-alamat" wire:model="alamatMadrasah" rows="2" class="w-full rounded-lg border border-border-default bg-surface p-3 text-sm resize-none"></textarea>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="cfg-email" class="block text-xs font-semibold text-on-surface-variant mb-1">Email Resmi</label>
                        <input id="cfg-email" wire:model="emailMadrasah" type="email" class="w-full h-touch-target rounded-lg border border-border-default bg-surface text-sm">
                    </div>
                    <div>
                        <label for="cfg-telepon" class="block text-xs font-semibold text-on-surface-variant mb-1">Nomor Telepon</label>
                        <input id="cfg-telepon" wire:model="teleponMadrasah" type="text" class="w-full h-touch-target rounded-lg border border-border-default bg-surface text-sm">
                    </div>
                </div>

                <div class="pt-4 flex justify-end">
                    <button type="submit" wire:loading.attr="disabled" wire:target="saveSettings" class="px-8 h-touch-target bg-primary hover:bg-primary-container text-on-primary font-label-md text-sm font-semibold rounded-lg shadow-sm transition-all flex items-center gap-2 active:scale-95 disabled:opacity-60">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" /></svg>
                        <span wire:loading.remove wire:target="saveSettings">Perbarui Data Madrasah</span>
                        <span wire:loading wire:target="saveSettings">Menyimpan...</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
