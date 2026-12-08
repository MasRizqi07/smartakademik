<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-2">
            <span class="font-headline-md text-headline-md text-primary font-bold truncate">
                Pengaturan Profil Akun
            </span>
            <span class="font-label-sm text-on-surface-variant bg-surface-container-high px-3 py-1 rounded-full shrink-0">
                Akun Saya
            </span>
        </div>
    </x-slot>

    <div class="flex flex-col gap-6">
        <div>
            <h1 class="font-headline-lg text-2xl font-bold text-text-main font-display">Pengaturan Akun &amp; Keamanan</h1>
            <p class="text-sm text-on-surface-variant mt-1">Perbarui informasi profil, kata sandi, dan pengelolaan akun Anda.</p>
        </div>

        <div class="bg-surface-container-lowest p-6 rounded-xl border border-border-default shadow-card">
            <div class="max-w-xl">
                <livewire:profile.update-profile-information-form />
            </div>
        </div>

        <div class="bg-surface-container-lowest p-6 rounded-xl border border-border-default shadow-card">
            <div class="max-w-xl">
                <livewire:profile.update-password-form />
            </div>
        </div>

        <div class="bg-surface-container-lowest p-6 rounded-xl border border-border-default shadow-card">
            <div class="max-w-xl">
                <livewire:profile.delete-user-form />
            </div>
        </div>
    </div>
</x-app-layout>
