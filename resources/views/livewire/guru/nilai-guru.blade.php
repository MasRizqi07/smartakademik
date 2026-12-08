<div class="flex flex-col gap-6">
    <!-- Header Title -->
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
        <div>
            <h1 class="text-2xl md:text-3xl font-bold text-brand font-display">Input Nilai Formatif Siswa</h1>
            <p class="text-sm text-on-surface-variant mt-1">Pencatatan nilai tugas dan ulangan harian formatif dengan indikator ambang batas KKM.</p>
        </div>
    </div>

    <!-- Alert Flash Message -->
    @if (session()->has('message'))
        <div role="status" aria-live="polite" class="bg-status-hadir/10 border border-status-hadir/30 text-status-hadir rounded-xl p-4 flex items-center gap-3 animate-fade-in">
            <svg class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" /></svg>
            <span class="font-medium text-sm">{{ session('message') }}</span>
        </div>
    @endif

    <!-- Selection Bar Card -->
    <div class="bg-surface-container-lowest p-5 sm:p-6 rounded-2xl border border-border-default shadow-card grid grid-cols-1 md:grid-cols-3 gap-4 sm:gap-6">
        <div>
            <label for="nilai-kombinasi" class="block text-xs text-on-surface-variant mb-1.5 font-semibold">Kelas &amp; Mata Pelajaran</label>
            @if(count($kombinasiKelasMapel) > 0)
                <select id="nilai-kombinasi" wire:model.live="selectedKombinasi" class="w-full min-h-[44px] rounded-xl border border-border-default bg-surface-page px-3 text-sm focus:ring-2 focus:ring-brand/20 focus:border-brand transition-colors outline-none">
                    <option value="">-- Pilih Kelas &amp; Mapel --</option>
                    @foreach($kombinasiKelasMapel as $item)
                        @php $optionKey = $item['kelas_id'].'_'.$item['mapel_id']; @endphp
                        <option value="{{ $optionKey }}">
                            {{ $item['kelas_nama'] }} - {{ $item['mapel_nama'] }}
                        </option>
                    @endforeach
                </select>
            @else
                <div class="min-h-[44px] px-4 bg-status-izin/10 border border-status-izin/30 text-status-izin rounded-xl flex items-center gap-2 text-xs font-semibold">
                    <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126ZM12 15.75h.007v.008H12v-.008Z" /></svg>
                    <span>Belum ada jadwal mengajar.</span>
                </div>
            @endif
        </div>

        <div>
            <label for="nilai-jenis" class="block text-xs text-on-surface-variant mb-1.5 font-semibold">Jenis Penilaian</label>
            <select id="nilai-jenis" wire:model.live="jenis" class="w-full min-h-[44px] rounded-xl border border-border-default bg-surface-page px-3 text-sm focus:ring-2 focus:ring-brand/20 focus:border-brand transition-colors outline-none">
                <option value="tugas">Tugas Formatif</option>
                <option value="ulangan_harian">Ulangan Harian</option>
            </select>
        </div>

        <div>
            <label for="nilai-tanggal" class="block text-xs text-on-surface-variant mb-1.5 font-semibold">Tanggal Penilaian</label>
            <div class="relative">
                <svg class="w-5 h-5 absolute left-3 top-1/2 -translate-y-1/2 text-on-surface-variant pointer-events-none" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5" /></svg>
                <input id="nilai-tanggal" type="date" wire:model.live="tanggal" class="w-full pl-10 pr-4 min-h-[44px] rounded-xl border border-border-default bg-surface-page text-sm focus:ring-2 focus:ring-brand/20 focus:border-brand transition-colors outline-none">
            </div>
            @error('tanggal') <span class="text-xs text-status-alfa mt-1 block">{{ $message }}</span> @enderror
        </div>
    </div>

    <!-- Live Class Context & Stats (3 Cards) -->
    @if($selectedKombinasi && $tanggal && $jenis && count($siswas) > 0)
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div class="bg-surface-container-lowest rounded-2xl p-4 border border-border-default shadow-xs">
                <p class="text-[11px] font-bold text-on-surface-variant uppercase tracking-wider">Rombel &amp; Mapel</p>
                <p class="text-sm font-bold text-text-main mt-1">{{ $activeMeta['mapel_nama'] ?? '-' }}</p>
                <p class="text-xs text-brand font-semibold mt-0.5">Kelas {{ $activeMeta['kelas_nama'] ?? '-' }} &bull; {{ str_replace('_', ' ', ucfirst($jenis)) }}</p>
            </div>

            <div class="bg-surface-container-lowest rounded-2xl p-4 border border-border-default shadow-xs">
                <p class="text-[11px] font-bold text-on-surface-variant uppercase tracking-wider">Progres Pengisian</p>
                <p class="text-xl font-extrabold text-text-main mt-1 font-display tabular-nums">{{ $filledCount }} / {{ count($siswas) }} <span class="text-xs font-normal text-on-surface-variant">Siswa</span></p>
                <p class="text-xs text-on-surface-variant mt-0.5 tabular-nums">Ambang Batas KKM: <strong class="text-text-main">{{ $kkm }}</strong></p>
            </div>

            <div class="bg-surface-container-lowest rounded-2xl p-4 border border-border-default shadow-xs">
                <p class="text-[11px] font-bold text-on-surface-variant uppercase tracking-wider">Rata-rata Kelas</p>
                <div class="flex items-baseline gap-2 mt-1">
                    <p class="text-xl font-extrabold font-display tabular-nums {{ $classAverage !== null ? ($classAverage >= $kkm ? 'text-status-hadir' : 'text-status-alfa') : 'text-text-main' }}">
                        {{ $classAverage ?? '-' }}
                    </p>
                    @if($classAverage !== null)
                        <span class="px-2 py-0.5 rounded-full text-[10px] font-bold uppercase {{ $classAverage >= $kkm ? 'bg-status-hadir/15 text-status-hadir' : 'bg-status-alfa/15 text-status-alfa' }}">
                            {{ $passedCount }}/{{ $filledCount }} Tuntas
                        </span>
                    @endif
                </div>
                <p class="text-xs text-on-surface-variant mt-0.5">Skala 0 – 100</p>
            </div>
        </div>

        <form wire:submit="save" class="animate-fade-in relative flex flex-col gap-6">
            <div wire:loading wire:target="save" role="status" aria-live="polite" class="absolute inset-0 z-30 bg-surface-page/80 rounded-2xl flex items-center justify-center">
                <div class="flex items-center gap-3 p-4 bg-surface-container-lowest rounded-xl shadow-card border border-border-default">
                    <svg class="w-6 h-6 text-brand animate-spin" fill="none" viewBox="0 0 24 24" aria-hidden="true"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                    <span class="text-sm font-semibold text-text-main">Menyimpan data nilai...</span>
                </div>
            </div>

            <div class="bg-surface-container-lowest rounded-2xl border border-border-default shadow-card p-5 sm:p-6 flex flex-col gap-4">
                <div class="flex items-center justify-between pb-4 border-b border-border-default">
                    <h2 class="text-base font-bold text-text-main flex items-center gap-2 font-display">
                        <svg class="w-5 h-5 text-brand" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0 1 15.75 21H5.25A2.25 2.25 0 0 1 3 18.75V8.25A2.25 2.25 0 0 1 5.25 6H10" /></svg>
                        <span class="tabular-nums">Daftar Nilai Siswa (Skala 0 sampai 100 &bull; KKM {{ $kkm }})</span>
                    </h2>
                    <span class="text-xs font-bold text-brand-dark bg-brand-surface px-3 py-1 rounded-full tabular-nums">
                        {{ count($siswas) }} Siswa
                    </span>
                </div>

                <div class="flex flex-col gap-3">
                    @foreach($siswas as $index => $siswa)
                        @php
                            $rawVal = $nilaiData[$siswa->id] ?? '';
                            $hasScore = trim((string) $rawVal) !== '' && is_numeric($rawVal);
                            $score = $hasScore ? (float) $rawVal : 0.0;
                            $isPassed = $hasScore && $score >= $kkm;
                            $isOutOfRange = $hasScore && ($score > 100 || $score < 0);
                        @endphp
                        <div wire:key="nilai-{{ $siswa->id }}" class="flex flex-col sm:flex-row items-start sm:items-center justify-between p-4 rounded-xl border border-border-default bg-surface-container-lowest hover:bg-surface-container-low transition-colors gap-4">
                            <div class="flex items-center gap-3.5 min-w-0">
                                <div class="w-10 h-10 rounded-full bg-brand-surface text-brand-dark font-bold text-xs flex items-center justify-center shrink-0 tabular-nums">
                                    {{ $index + 1 }}
                                </div>
                                <div class="flex flex-col min-w-0">
                                    <span class="text-sm font-bold text-text-main truncate">{{ $siswa->nama }}</span>
                                    <span class="text-xs text-on-surface-variant font-mono tabular-nums">NISN: {{ $siswa->nisn }}</span>
                                </div>
                            </div>

                            <div class="flex items-center justify-end gap-3 w-full sm:w-auto">
                                @if($hasScore)
                                    <span class="px-2.5 py-1 rounded-full text-xs font-bold uppercase {{ $isPassed ? 'bg-status-hadir/15 text-status-hadir' : 'bg-status-alfa/15 text-status-alfa' }}">
                                        {{ $isPassed ? 'Tuntas' : 'Remedial' }}
                                    </span>
                                @endif
                                <div class="w-full sm:w-36">
                                    <label for="score-{{ $siswa->id }}" class="sr-only">Nilai untuk {{ $siswa->nama }}</label>
                                    <div class="relative">
                                        <span class="absolute right-3 top-1/2 -translate-y-1/2 font-mono font-bold text-on-surface-variant text-xs pointer-events-none">/ 100</span>
                                        <input id="score-{{ $siswa->id }}"
                                               type="number"
                                               inputmode="decimal"
                                               step="0.01"
                                               min="0"
                                               max="100"
                                               wire:model.live.debounce.300ms="nilaiData.{{ $siswa->id }}"
                                               class="w-full min-h-[44px] pr-12 pl-4 rounded-xl border bg-surface-page font-bold text-base text-text-main focus:ring-2 focus:ring-brand/20 focus:border-brand text-right transition-colors outline-none tabular-nums
                                                      {{ ($isOutOfRange || $errors->has('nilaiData.'.$siswa->id)) ? 'border-status-alfa' : ($hasScore ? ($isPassed ? 'border-status-hadir' : 'border-status-alfa') : 'border-border-default') }}"
                                               placeholder="0">
                                    </div>
                                    @error("nilaiData.{$siswa->id}") <span class="text-xs text-status-alfa mt-1 block text-right">{{ $message }}</span> @enderror
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Sticky Bottom Save Action Bar (floats cleanly above mobile bottom tab bar) -->
            <div class="sticky bottom-16 md:bottom-4 z-20 bg-surface-container-lowest p-4 rounded-2xl border border-border-default shadow-lg flex flex-col sm:flex-row items-center justify-between gap-3">
                <span class="text-xs text-on-surface-variant tabular-nums">
                    Total Siswa Rombel: <strong class="text-text-main text-sm">{{ count($siswas) }}</strong> &bull; Terisi: <strong class="text-text-main">{{ $filledCount }}</strong>
                </span>
                <button type="submit" wire:loading.attr="disabled" wire:target="save" class="w-full sm:w-auto min-h-[44px] px-8 bg-brand hover:bg-brand-hover text-white font-bold text-sm rounded-xl shadow-xs transition-colors flex items-center justify-center gap-2 shrink-0 disabled:opacity-60">
                    <svg wire:loading.remove wire:target="save" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" /></svg>
                    <span wire:loading.remove wire:target="save">Simpan Nilai Formatif</span>
                    <span wire:loading wire:target="save">Menyimpan nilai...</span>
                </button>
            </div>
        </form>
    @elseif($selectedKombinasi && $tanggal && $jenis && count($siswas) == 0)
        <x-empty-state title="Rombel Kosong" description="Belum ada siswa yang terdaftar di rombel kelas ini." />
    @else
        <x-empty-state title="Pilih Kelas & Mata Pelajaran" description="Pilih rombel kelas, mata pelajaran, jenis penilaian, dan tanggal untuk mulai memasukkan nilai formatif." />
    @endif
</div>
