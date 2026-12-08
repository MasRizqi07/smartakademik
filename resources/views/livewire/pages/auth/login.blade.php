<?php

use App\Livewire\Forms\LoginForm;
use Illuminate\Support\Facades\Session;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;

new #[Layout('layouts.guest')] class extends Component
{
    public LoginForm $form;
    public string $selectedRole = 'guru';

    public function mount(): void
    {
        $role = (string) request()->query('role', 'guru');
        if (in_array($role, ['guru', 'siswa', 'admin', 'waka'], true)) {
            $this->selectedRole = $role;
        }
    }

    public function setRole(string $role): void
    {
        if (! in_array($role, ['guru', 'siswa', 'admin', 'waka'], true)) {
            return;
        }

        $this->selectedRole = $role;

        // Auto fill demo credential strictly in local/testing environments
        if (app()->environment('local', 'testing')) {
            if ($role === 'guru') {
                $this->form->email = 'guru@smartakademik.test';
                $this->form->password = 'password';
            } elseif ($role === 'siswa') {
                $this->form->email = 'siswa@smartakademik.test';
                $this->form->password = 'password';
            } elseif ($role === 'admin') {
                $this->form->email = 'admin@smartakademik.test';
                $this->form->password = 'password';
            } elseif ($role === 'waka') {
                $this->form->email = 'waka@smartakademik.test';
                $this->form->password = 'password';
            }
        }
    }

    /**
     * Handle an incoming authentication request.
     */
    public function login(): void
    {
        $this->validate();

        $this->form->authenticate();

        Session::regenerate();

        $this->redirectIntended(default: route('dashboard', absolute: false), navigate: true);
    }
}; ?>

@php
    $roleMeta = match($selectedRole) {
        'siswa' => [
            'label' => 'NISN / Email Siswa',
            'placeholder' => 'Contoh: 0084123456 atau siswa@man4jombang.sch.id',
            'helper' => 'Masuk menggunakan NISN terdaftar atau alamat email siswa.',
            'inputmode' => 'text',
        ],
        'waka' => [
            'label' => 'Email / NIP Waka Kurikulum',
            'placeholder' => 'waka@man4jombang.sch.id',
            'helper' => 'Akses khusus Wakil Kepala Bidang Kurikulum MAN 4 Jombang.',
            'inputmode' => 'email',
        ],
        'admin' => [
            'label' => 'Email Administrator / TU',
            'placeholder' => 'admin@man4jombang.sch.id',
            'helper' => 'Akses Administrator dan Tata Usaha untuk pengelolaan master data.',
            'inputmode' => 'email',
        ],
        default => [
            'label' => 'NIP / NUPTK / Email Guru',
            'placeholder' => 'Contoh: 19870512... atau guru@man4jombang.sch.id',
            'helper' => 'Gunakan NIP, NUPTK, atau email resmi Tenaga Pendidik.',
            'inputmode' => 'text',
        ],
    };
@endphp

<div class="bg-surface-container-lowest rounded-2xl shadow-card p-6 sm:p-8 w-full border border-border-default relative overflow-hidden" x-data="{ showPassword: false }">
    <!-- Logo & Header -->
    <div class="text-center mb-6 flex flex-col items-center">
        <div class="w-16 h-16 mb-3 rounded-2xl bg-white border border-border-default p-1.5 flex items-center justify-center shadow-card overflow-hidden">
            <img src="{{ asset('images/man4jombang/logo-man4-jombang.jpg') }}" width="489" height="408" alt="Logo Resmi MAN 4 Jombang" class="w-full h-full object-contain" fetchpriority="high" />
        </div>
        <h1 class="text-2xl font-extrabold text-brand tracking-tight font-display">MAN 4 Jombang</h1>
        <p class="text-xs text-text-secondary mt-1">Portal Akademik Terpadu | SmartAkademik</p>
    </div>

    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <!-- Role Selection Tabs -->
    <div class="mb-6">
        <label class="block text-xs font-semibold text-text-secondary mb-2">Pilih Peran Akun</label>
        <div class="grid grid-cols-4 gap-1.5 p-1 bg-surface-page rounded-xl border border-border-default" role="tablist" aria-label="Pilih peran login">
            @foreach(['guru' => 'Guru', 'siswa' => 'Siswa', 'waka' => 'Waka', 'admin' => 'Admin'] as $key => $label)
                <button
                    type="button"
                    role="tab"
                    aria-selected="{{ $selectedRole === $key ? 'true' : 'false' }}"
                    wire:click="setRole('{{ $key }}')"
                    class="min-h-[44px] py-2 text-xs rounded-lg transition-all duration-150 font-semibold flex items-center justify-center active:scale-[0.98] {{ $selectedRole === $key ? 'bg-brand text-white shadow-xs font-bold' : 'text-text-secondary hover:text-brand hover:bg-brand-surface' }}"
                >
                    {{ $label }}
                </button>
            @endforeach
        </div>
    </div>

    <!-- Login Form -->
    <form wire:submit="login" class="space-y-4">
        <!-- Email / ID -->
        <div>
            <label class="block text-xs font-semibold text-text-primary mb-1.5" for="email">{{ $roleMeta['label'] }}</label>
            <div class="relative">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-text-secondary">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z" />
                    </svg>
                </div>
                <input
                    wire:model="form.email"
                    id="email"
                    type="text"
                    inputmode="{{ $roleMeta['inputmode'] }}"
                    name="email"
                    required
                    autofocus
                    autocomplete="username"
                    class="block w-full min-h-[44px] pl-10 pr-3 py-2.5 rounded-xl border border-border-default bg-surface-page text-sm text-text-primary placeholder:text-text-secondary focus:border-brand focus:ring-2 focus:ring-brand/20 transition-colors"
                    placeholder="{{ $roleMeta['placeholder'] }}"
                />
            </div>
            <p class="mt-1 text-[11px] text-text-secondary">{{ $roleMeta['helper'] }}</p>
            <x-input-error :messages="$errors->get('form.email')" class="mt-1" />
        </div>

        <!-- Password Field -->
        <div>
            <label class="block text-xs font-semibold text-text-primary mb-1.5" for="password">Kata Sandi</label>
            <div class="relative">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-text-secondary">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 1 0-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 0 0 2.25-2.25v-6.75a2.25 2.25 0 0 0-2.25-2.25H6.75a2.25 2.25 0 0 0-2.25 2.25v6.75a2.25 2.25 0 0 0 2.25 2.25Z" />
                    </svg>
                </div>
                <input
                    wire:model="form.password"
                    id="password"
                    :type="showPassword ? 'text' : 'password'"
                    name="password"
                    required
                    autocomplete="current-password"
                    class="block w-full min-h-[44px] pl-10 pr-12 py-2.5 rounded-xl border border-border-default bg-surface-page text-sm text-text-primary placeholder:text-text-secondary focus:border-brand focus:ring-2 focus:ring-brand/20 transition-colors"
                    placeholder="••••••••"
                />
                <button
                    type="button"
                    @click="showPassword = !showPassword"
                    :aria-pressed="showPassword.toString()"
                    aria-label="Tampilkan atau sembunyikan kata sandi"
                    class="absolute inset-y-0 right-0 min-w-[44px] min-h-[44px] px-3 flex items-center justify-center text-text-secondary hover:text-brand rounded-r-xl transition-colors focus-visible:ring-2 focus-visible:ring-brand"
                >
                    <svg x-show="!showPassword" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178Z" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                    </svg>
                    <svg x-show="showPassword" x-cloak class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 0 0 1.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.451 10.451 0 0 1 12 4.5c4.756 0 8.773 3.162 10.065 7.498a10.522 10.522 0 0 1-4.293 5.774M6.228 6.228 3 3m3.228 3.228 3.65 3.65m7.894 7.894L21 21m-3.228-3.228-3.65-3.65m0 0a3 3 0 1 0-4.243-4.243m4.242 4.242L9.88 9.88" />
                    </svg>
                </button>
            </div>
            <x-input-error :messages="$errors->get('form.password')" class="mt-1" />
        </div>

        <!-- Remember Me & Forgot Password -->
        <div class="flex items-center justify-between text-xs pt-1">
            <label class="flex items-center gap-2 cursor-pointer min-h-[44px]">
                <input wire:model="form.remember" id="remember" type="checkbox" name="remember" class="h-4 w-4 rounded border-border-default text-brand focus:ring-brand focus:ring-offset-1 bg-surface-page cursor-pointer" />
                <span class="text-text-secondary">Ingat Saya</span>
            </label>
            @if (Route::has('password.request'))
                <a class="text-brand hover:underline font-semibold min-h-[44px] inline-flex items-center" href="{{ route('password.request') }}" wire:navigate>
                    Lupa Password?
                </a>
            @endif
        </div>

        <!-- Submit Button -->
        <button type="submit" wire:loading.attr="disabled" class="w-full min-h-[44px] py-3 bg-brand hover:bg-brand-hover text-white font-bold text-sm rounded-xl shadow-md transition-all duration-150 flex items-center justify-center gap-2 active:scale-[0.98] disabled:opacity-60">
            <span wire:loading.remove wire:target="login">Masuk ke Sistem</span>
            <span wire:loading wire:target="login">Memproses...</span>
            <svg wire:loading.remove wire:target="login" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" />
            </svg>
            <svg wire:loading wire:target="login" class="w-4 h-4 animate-spin" fill="none" viewBox="0 0 24 24" aria-hidden="true">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
            </svg>
        </button>
    </form>

    <!-- Back & Support Links -->
    <div class="mt-6 pt-4 border-t border-border-default flex flex-wrap items-center justify-between gap-2 text-xs text-text-secondary">
        <a href="{{ route('portal') }}" class="hover:text-brand transition-colors inline-flex items-center gap-1 min-h-[44px]">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18" />
            </svg>
            <span>Gerbang Portal</span>
        </a>
        @if(config('features.public_marketing'))
            <a href="{{ route('kontak') }}" class="text-brand hover:underline font-medium inline-flex items-center gap-1 min-h-[44px]">
                <span>Butuh bantuan akses?</span>
            </a>
        @endif
    </div>
</div>
