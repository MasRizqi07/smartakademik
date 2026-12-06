<div class="space-y-8">
    <div class="mb-4">
        <h2 class="font-headline-lg text-2xl md:text-3xl font-bold text-text-main">Pusat Bantuan &amp; Kontak</h2>
        <p class="font-body-lg text-body-lg text-on-surface-variant mt-1">Hubungi tim IT Support MAN 4 Jombang untuk bantuan teknis sistem atau kendala akun.</p>
    </div>

    @if (session()->has('ticket_success'))
        <div role="status" aria-live="polite" class="p-5 bg-status-hadir/15 border border-status-hadir/30 text-status-hadir rounded-2xl flex items-center gap-3 font-medium shadow-xs">
            <svg class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" /></svg>
            <div>
                <p class="font-bold text-base">Tiket Terkirim!</p>
                <p class="text-xs text-status-hadir/90">{{ session('ticket_success') }}</p>
            </div>
        </div>
    @endif

    <!-- Bento Grid Layout for Contact Info -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
        <!-- Main Contact Form (7 Cols) -->
        <div class="lg:col-span-7 bg-surface-container-lowest rounded-2xl shadow-card border border-border-default overflow-hidden">
            <div class="p-6 border-b border-border-default bg-surface flex items-center justify-between">
                <h3 class="font-headline-md text-lg font-bold text-on-surface flex items-center gap-2">
                    <svg class="w-5 h-5 text-primary" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0 1 15.75 21H5.25A2.25 2.25 0 0 1 3 18.75V8.25A2.25 2.25 0 0 1 5.25 6H10" /></svg>
                    <span>Formulir Tiket Bantuan IT</span>
                </h3>
                <span class="text-xs bg-primary/10 text-primary px-2.5 py-0.5 rounded-full font-semibold">Respon Cepat</span>
            </div>

            <form wire:submit.prevent="submitTicket" class="p-6 md:p-8 space-y-5">
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                    <div>
                        <label class="block font-label-md text-sm text-on-surface mb-1.5 font-semibold">Nama Lengkap</label>
                        <input wire:model="nama" class="w-full h-touch-target rounded-lg border border-border-default bg-surface px-4 font-input-text text-sm text-on-surface focus:border-primary focus:ring-2 focus:ring-primary/20 transition-all outline-none" placeholder="Masukkan nama Anda" type="text" required />
                    </div>
                    <div>
                        <label class="block font-label-md text-sm text-on-surface mb-1.5 font-semibold">Email / NIP / NISN</label>
                        <input wire:model="emailOrId" class="w-full h-touch-target rounded-lg border border-border-default bg-surface px-4 font-input-text text-sm text-on-surface focus:border-primary focus:ring-2 focus:ring-primary/20 transition-all outline-none" placeholder="email@contoh.com atau NIP" type="text" required />
                    </div>
                </div>

                <div>
                    <label class="block font-label-md text-sm text-on-surface mb-1.5 font-semibold">Kategori Kendala</label>
                    <div class="relative">
                        <select wire:model="kategori" class="w-full h-touch-target rounded-lg border border-border-default bg-surface px-4 font-input-text text-sm text-on-surface focus:border-primary focus:ring-2 focus:ring-primary/20 transition-all outline-none appearance-none cursor-pointer">
                            <option value="login">Masalah Login / Reset Password</option>
                            <option value="attendance">Kendala Input Presensi Kelas</option>
                            <option value="grades">Sistem Nilai Formatif</option>
                            <option value="schedule">Jadwal Mengajar / Konflik Ruang</option>
                            <option value="other">Pertanyaan Administrasi Umum</option>
                        </select>
                        <svg class="w-4 h-4 text-on-surface-variant absolute right-3 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5" /></svg>
                    </div>
                </div>

                <div>
                    <label class="block font-label-md text-sm text-on-surface mb-1.5 font-semibold">Deskripsi Kendala</label>
                    <textarea wire:model="pesan" class="w-full rounded-lg border border-border-default bg-surface p-4 font-input-text text-sm text-on-surface focus:border-primary focus:ring-2 focus:ring-primary/20 transition-all outline-none resize-none" placeholder="Jelaskan kendala Anda secara detail agar tim IT dapat langsung menindaklanjuti..." rows="4" required></textarea>
                </div>

                <div class="pt-2 flex items-center justify-between">
                    <p class="text-xs text-on-surface-variant">Data Anda aman dan ditangani oleh IT Madrasah.</p>
                    <button wire:loading.attr="disabled" class="px-8 h-touch-target bg-primary hover:bg-primary-container text-on-primary rounded-lg font-label-md text-sm font-semibold shadow-sm transition-all active:scale-[0.98] flex items-center justify-center gap-2 disabled:opacity-60" type="submit">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M6 12 3.269 3.125A59.769 59.769 0 0 1 21.485 12 59.768 59.768 0 0 1 3.27 20.875L5.999 12Zm0 0h7.5" /></svg>
                        <span>Kirim Tiket</span>
                    </button>
                </div>
            </form>
        </div>

        <!-- Info & Live Support Column (5 Cols) -->
        <div class="lg:col-span-5 space-y-6 flex flex-col">
            <!-- IT Support Contact Card -->
            <div class="bg-surface-container-lowest rounded-2xl shadow-card border border-border-default p-6 relative overflow-hidden group">
                <div class="flex items-center gap-3 mb-4">
                    <div class="w-12 h-12 bg-primary-container text-on-primary-container rounded-xl flex items-center justify-center shadow-xs">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M4.26 10.147a60.438 60.438 0 0 0-.491 6.347A48.62 48.62 0 0 1 12 20.904a48.62 48.62 0 0 1 8.232-4.41 60.46 60.46 0 0 0-.491-6.347m-15.482 0a50.636 50.636 0 0 0-2.658-.813A59.906 59.906 0 0 1 12 3.493a59.903 59.903 0 0 1 10.399 5.84c-.896.248-1.783.52-2.658.814m-15.482 0A50.717 50.717 0 0 1 12 13.489a50.702 50.702 0 0 1 7.74-3.342M6.75 15a.75.75 0 1 0 0-1.5.75.75 0 0 0 0 1.5Zm0 0v-3.675A55.378 55.378 0 0 1 12 8.443m-7.007 11.55A5.981 5.981 0 0 0 6.75 15.75v-1.5" /></svg>
                    </div>
                    <div>
                        <h3 class="font-headline-md text-lg font-bold text-on-surface">Unit IT Support Madrasah</h3>
                        <p class="text-xs text-status-hadir font-semibold flex items-center gap-1">
                            <span class="w-2 h-2 rounded-full bg-status-hadir"></span> Siaga pada Jam Operasional
                        </p>
                    </div>
                </div>

                <div class="space-y-3 pt-2 text-sm">
                    <div class="flex items-start gap-3 p-3 bg-surface rounded-xl border border-border-default/60">
                        <svg class="w-5 h-5 text-primary shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 0 0 2.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.293c-.282.376-.769.542-1.21.38a12.035 12.035 0 0 1-7.143-7.143c-.162-.441.004-.928.38-1.21l1.293-.97c.363-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 0 0-1.091-.852H4.5A2.25 2.25 0 0 0 2.25 4.5v2.25Z" /></svg>
                        <div>
                            <p class="text-xs text-on-surface-variant">Hotline IT (07.00 - 16.00 WIB)</p>
                            <p class="font-bold text-text-main">(0321) 861234 ext. 102</p>
                        </div>
                    </div>

                    <div class="flex items-start gap-3 p-3 bg-surface rounded-xl border border-border-default/60">
                        <svg class="w-5 h-5 text-primary shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 0 1-2.25 2.25h-15a2.25 2.25 0 0 1-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0 0 19.5 4.5h-15a2.25 2.25 0 0 0-2.25 2.25m19.5 0v.243a2.25 2.25 0 0 1-1.07 1.916l-7.5 4.615a2.25 2.25 0 0 1-2.36 0L3.32 8.91a2.25 2.25 0 0 1-1.07-1.916V6.75" /></svg>
                        <div>
                            <p class="text-xs text-on-surface-variant">Email Dukungan Resmi</p>
                            <p class="font-bold text-text-main">support@man4jombang.sch.id</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Ticket Tracker Widget -->
            <div class="bg-surface-container-lowest rounded-2xl shadow-card border border-border-default p-6 space-y-4">
                <h3 class="font-headline-md text-base font-bold text-text-main flex items-center gap-2">
                    <svg class="w-5 h-5 text-primary" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" /></svg>
                    <span>Cek Status Tiket Anda</span>
                </h3>
                
                <div class="flex gap-2">
                    <input wire:model="ticketSearch" wire:keydown.enter="checkTicket" class="flex-1 px-3 py-2 bg-surface rounded-lg border border-border-default text-xs font-mono" placeholder="Masukkan ID Tiket (mis: TK-8921)">
                    <button wire:click="checkTicket" class="px-4 py-2 bg-secondary text-on-secondary rounded-lg text-xs font-bold hover:bg-secondary-container hover:text-on-secondary-container transition-colors">
                        Cek
                    </button>
                </div>

                @if($searchResult)
                    <div class="p-4 bg-surface rounded-xl border border-primary/20 text-xs space-y-2 animate-fade-in">
                        <div class="flex justify-between items-center font-bold">
                            <span class="text-primary">{{ $searchResult['ticket_id'] }}</span>
                            <span class="text-status-hadir">{{ $searchResult['status'] }}</span>
                        </div>
                        <p class="text-on-surface-variant">{{ $searchResult['note'] }}</p>
                        <p class="text-[11px] text-outline">Ditangani oleh: {{ $searchResult['technician'] }} &bull; {{ $searchResult['updated_at'] }}</p>
                    </div>
                @endif
            </div>

            <!-- Live Chat Assistant Widget -->
            <div class="bg-surface-container-lowest rounded-2xl shadow-card border border-border-default overflow-hidden flex flex-col h-72">
                <div class="p-3.5 bg-primary text-on-primary flex items-center justify-between">
                    <div class="flex items-center gap-2">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M8.625 12a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Zm0 0H8.25m4.125 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Zm0 0H12m4.125 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Zm0 0h-.375M21 12c0 4.556-4.03 8.25-9 8.25a9.764 9.764 0 0 1-2.555-.337A5.972 5.972 0 0 1 5.41 20.97a5.969 5.969 0 0 1-.474-.065 4.48 4.48 0 0 0 .978-2.025c.09-.457-.133-.901-.467-1.226C3.93 16.178 3 14.189 3 12c0-4.556 4.03-8.25 9-8.25s9 3.694 9 8.25Z" /></svg>
                        <span class="text-xs font-bold">Asisten Virtual IT Support</span>
                    </div>
                    <span class="w-2 h-2 rounded-full bg-status-hadir"></span>
                </div>

                <div class="flex-1 p-3 overflow-y-auto space-y-2.5 bg-surface/30 text-xs">
                    @foreach($chatMessages as $msg)
                        <div class="flex {{ $msg['sender'] === 'user' ? 'justify-end' : 'justify-start' }}">
                            <div class="max-w-[85%] rounded-xl p-2.5 {{ $msg['sender'] === 'user' ? 'bg-primary text-on-primary rounded-br-none' : 'bg-surface-container-lowest border border-border-default text-text-main rounded-bl-none shadow-xs' }}">
                                <p>{{ $msg['text'] }}</p>
                                <span class="text-[10px] opacity-70 block text-right mt-1">{{ $msg['time'] }}</span>
                            </div>
                        </div>
                    @endforeach
                </div>

                <form wire:submit.prevent="sendChat" class="p-2 border-t border-border-default bg-surface flex gap-2">
                    <input wire:model="chatInput" class="flex-1 px-3 py-1.5 bg-surface-container-lowest rounded-lg border border-border-default text-xs outline-none focus:ring-1 focus:ring-primary" placeholder="Ketik pesan konsultasi...">
                    <button type="submit" aria-label="Kirim pesan" class="min-w-[44px] min-h-[44px] p-2 bg-primary text-on-primary rounded-lg hover:bg-primary-container transition-colors inline-flex items-center justify-center">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M6 12 3.269 3.125A59.769 59.769 0 0 1 21.485 12 59.768 59.768 0 0 1 3.27 20.875L5.999 12Zm0 0h7.5" /></svg>
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
