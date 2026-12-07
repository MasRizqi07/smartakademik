<div class="space-y-8">
    <div class="mb-4">
        <h2 class="font-headline-lg text-2xl md:text-3xl font-bold text-text-main font-display">Pusat Bantuan &amp; Kontak IT Support</h2>
        <p class="font-body-default text-sm sm:text-base text-on-surface-variant mt-1">Kirim tiket kendala operasional portal atau cek status tiket Anda langsung dari sistem.</p>
    </div>

    @if (session()->has('ticket_success'))
        <div role="status" aria-live="polite" class="p-5 bg-status-hadir/15 border border-status-hadir/30 text-status-hadir rounded-2xl flex items-start gap-3 font-medium shadow-xs">
            <svg class="w-5 h-5 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" /></svg>
            <div>
                <p class="font-bold text-sm">Tiket Bantuan Tersimpan</p>
                <p class="text-xs mt-0.5">{{ session('ticket_success') }}</p>
            </div>
        </div>
    @endif

    @error('rateLimit')
        <div role="alert" aria-live="assertive" class="p-4 bg-status-alfa/15 border border-status-alfa/30 text-status-alfa rounded-2xl text-xs font-semibold">
            {{ $message }}
        </div>
    @enderror

    <!-- Bento Grid Layout for Contact Info -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
        <!-- Main Contact Form (7 Cols) -->
        <div class="lg:col-span-7 bg-surface-container-lowest rounded-2xl shadow-card border border-border-default overflow-hidden">
            <div class="p-6 border-b border-border-default bg-surface flex items-center justify-between">
                <h3 class="font-headline-md text-lg font-bold text-text-main flex items-center gap-2 font-display">
                    <svg class="w-5 h-5 text-primary" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0 1 15.75 21H5.25A2.25 2.25 0 0 1 3 18.75V8.25A2.25 2.25 0 0 1 5.25 6H10" /></svg>
                    <span>Formulir Tiket Bantuan IT</span>
                </h3>
                <span class="text-xs bg-brand-surface text-brand-dark px-2.5 py-0.5 rounded-full font-bold">Tercatat di DB</span>
            </div>

            <form wire:submit.prevent="submitTicket" class="p-6 md:p-8 space-y-5">
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                    <div>
                        <label for="ticket-nama" class="block font-label-md text-xs text-text-main mb-1.5 font-semibold">Nama Lengkap</label>
                        <input id="ticket-nama" wire:model="nama" class="w-full h-touch-target rounded-xl border border-border-default bg-surface-page px-4 text-sm text-text-main focus:border-brand focus:ring-2 focus:ring-brand/20 transition-all outline-none" placeholder="Masukkan nama Anda" type="text" required />
                        @error('nama') <span class="text-xs text-status-alfa mt-1 block">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label for="ticket-id" class="block font-label-md text-xs text-text-main mb-1.5 font-semibold">Email / NIP / NISN</label>
                        <input id="ticket-id" wire:model="emailOrId" class="w-full h-touch-target rounded-xl border border-border-default bg-surface-page px-4 text-sm text-text-main focus:border-brand focus:ring-2 focus:ring-brand/20 transition-all outline-none" placeholder="email@contoh.com atau NIP/NISN" type="text" required />
                        @error('emailOrId') <span class="text-xs text-status-alfa mt-1 block">{{ $message }}</span> @enderror
                    </div>
                </div>

                <div>
                    <label for="ticket-kategori" class="block font-label-md text-xs text-text-main mb-1.5 font-semibold">Kategori Kendala</label>
                    <select id="ticket-kategori" wire:model="kategori" class="w-full h-touch-target rounded-xl border border-border-default bg-surface-page px-4 text-sm text-text-main focus:border-brand focus:ring-2 focus:ring-brand/20 transition-all outline-none">
                        <option value="login">Masalah Login / Reset Password</option>
                        <option value="attendance">Kendala Input Presensi Kelas</option>
                        <option value="grades">Sistem Nilai Formatif</option>
                        <option value="schedule">Jadwal Mengajar / Konflik Ruang</option>
                        <option value="other">Pertanyaan Administrasi Umum</option>
                    </select>
                    @error('kategori') <span class="text-xs text-status-alfa mt-1 block">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label for="ticket-pesan" class="block font-label-md text-xs text-text-main mb-1.5 font-semibold">Deskripsi Kendala (min. 10 karakter)</label>
                    <textarea id="ticket-pesan" wire:model="pesan" class="w-full rounded-xl border border-border-default bg-surface-page p-4 text-sm text-text-main focus:border-brand focus:ring-2 focus:ring-brand/20 transition-all outline-none resize-none" placeholder="Jelaskan kendala Anda secara detail..." rows="4" required></textarea>
                    @error('pesan') <span class="text-xs text-status-alfa mt-1 block">{{ $message }}</span> @enderror
                </div>

                <div class="pt-2 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                    <p class="text-xs text-on-surface-variant">Permintaan Anda akan dicatat untuk ditindaklanjuti oleh Admin TU.</p>
                    <button wire:loading.attr="disabled" wire:target="submitTicket" class="px-8 h-touch-target bg-brand hover:bg-brand-hover text-white rounded-xl text-sm font-bold shadow-xs transition-all duration-150 active:scale-[0.98] flex items-center justify-center gap-2 disabled:opacity-60" type="submit">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M6 12 3.269 3.125A59.769 59.769 0 0 1 21.485 12 59.768 59.768 0 0 1 3.27 20.875L5.999 12Zm0 0h7.5" /></svg>
                        <span>Kirim Tiket</span>
                    </button>
                </div>
            </form>
        </div>

        <!-- Info & Ticket Tracker Column (5 Cols) -->
        <div class="lg:col-span-5 space-y-6 flex flex-col">
            <!-- Madrasah Support Info Card -->
            <div class="bg-surface-container-lowest rounded-2xl shadow-card border border-border-default p-6 space-y-4">
                <div>
                    <h3 class="font-headline-md text-lg font-bold text-text-main font-display">Unit Layanan IT &amp; Tata Usaha</h3>
                    <p class="text-xs text-on-surface-variant mt-0.5">{{ $alamatMadrasah }}</p>
                </div>

                <div class="space-y-3 text-sm">
                    <div class="flex items-start gap-3 p-3 bg-surface-page rounded-xl border border-border-default">
                        <svg class="w-5 h-5 text-brand shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 0 0 2.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.293c-.282.376-.769.542-1.21.38a12.035 12.035 0 0 1-7.143-7.143c-.162-.441.004-.928.38-1.21l1.293-.97c.363-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 0 0-1.091-.852H4.5A2.25 2.25 0 0 0 2.25 4.5v2.25Z" /></svg>
                        <div>
                            <p class="text-xs text-on-surface-variant">Telepon Madrasah</p>
                            <p class="font-bold text-text-main tabular-nums">{{ $teleponMadrasah }}</p>
                        </div>
                    </div>

                    <div class="flex items-start gap-3 p-3 bg-surface-page rounded-xl border border-border-default">
                        <svg class="w-5 h-5 text-brand shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 0 1-2.25 2.25h-15a2.25 2.25 0 0 1-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0 0 19.5 4.5h-15a2.25 2.25 0 0 0-2.25 2.25m19.5 0v.243a2.25 2.25 0 0 1-1.07 1.916l-7.5 4.615a2.25 2.25 0 0 1-2.36 0L3.32 8.91a2.25 2.25 0 0 1-1.07-1.916V6.75" /></svg>
                        <div>
                            <p class="text-xs text-on-surface-variant">Email Resmi Madrasah</p>
                            <p class="font-bold text-text-main">{{ $emailMadrasah }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Real Database Ticket Tracker Widget -->
            <div class="bg-surface-container-lowest rounded-2xl shadow-card border border-border-default p-6 space-y-4">
                <h3 class="font-headline-md text-base font-bold text-text-main flex items-center gap-2 font-display">
                    <svg class="w-5 h-5 text-brand" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" /></svg>
                    <span>Lacak Status Tiket</span>
                </h3>

                <div class="flex gap-2">
                    <label for="ticket-search" class="sr-only">Masukkan kode tiket</label>
                    <input id="ticket-search" wire:model="ticketSearch" wire:keydown.enter="checkTicket" class="flex-1 min-h-[44px] px-3 py-2 bg-surface-page rounded-xl border border-border-default text-xs font-mono uppercase focus:ring-2 focus:ring-brand/20 focus:border-brand outline-none" placeholder="Kode tiket (mis: TK-XXXXXX)">
                    <button wire:click="checkTicket" type="button" class="min-h-[44px] px-4 py-2 bg-brand text-white rounded-xl text-xs font-bold hover:bg-brand-hover transition-colors">
                        Cek
                    </button>
                </div>

                @if($searchResult)
                    <div class="p-4 bg-surface-page rounded-xl border border-brand/40 text-xs space-y-1.5 animate-fade-in">
                        <div class="flex justify-between items-center font-bold">
                            <span class="text-brand font-mono">{{ $searchResult['ticket_code'] }}</span>
                            <span class="px-2 py-0.5 rounded-full bg-brand-surface text-brand-dark text-[10px] uppercase">{{ $searchResult['status_label'] }}</span>
                        </div>
                        <p class="text-on-surface-variant capitalize">Kategori: <strong>{{ $searchResult['kategori'] }}</strong></p>
                        <p class="text-[11px] text-outline">Diajukan {{ $searchResult['created_at'] }}</p>
                    </div>
                @elseif($ticketNotFound)
                    <div class="p-3 bg-surface-page rounded-xl border border-border-default text-xs text-on-surface-variant">
                        Kode tiket tidak ditemukan. Periksa kembali penulisan kode tiket Anda.
                    </div>
                @endif
            </div>

            <!-- Quick Guidance Shortcuts -->
            <div class="bg-surface-container-lowest rounded-2xl shadow-card border border-border-default p-6 space-y-3">
                <h3 class="font-headline-md text-base font-bold text-text-main font-display">Langkah Cepat Kendala Umum</h3>
                <ul class="space-y-2 text-xs text-on-surface-variant">
                    <li class="flex items-start gap-2">
                        <span class="w-1.5 h-1.5 rounded-full bg-brand mt-1.5 shrink-0"></span>
                        <span><strong>Lupa kata sandi:</strong> Hubungi Admin TU di ruang tata usaha dengan membawa NIP atau NISN aktif.</span>
                    </li>
                    <li class="flex items-start gap-2">
                        <span class="w-1.5 h-1.5 rounded-full bg-brand mt-1.5 shrink-0"></span>
                        <span><strong>Jadwal belum muncul:</strong> Pastikan Waka Kurikulum telah memetakan jadwal kelas di modul Jadwal Pelajaran.</span>
                    </li>
                </ul>
                <a href="{{ \Illuminate\Support\Facades\Route::has('bantuan') ? route('bantuan') : url('/bantuan') }}" class="min-h-[44px] inline-flex items-center gap-1.5 text-xs font-bold text-brand hover:underline pt-1">
                    <span>Baca FAQ Pusat Bantuan &rarr;</span>
                </a>
            </div>
        </div>
    </div>
</div>
