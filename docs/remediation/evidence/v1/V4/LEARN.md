# Phase V4 Learnings

1. **Screenshot inspection beats CSS guessing:** Visually opening `03-admin-siswa-mobile.png` at `375px` caught a button (`Buat Akun Massal`) whose label was hidden via `hidden lg:inline`, leaving an ambiguous icon-only button on mobile/tablet — something automated DOM checks did not flag.
2. **Livewire Volt SPA login in headless CDP:** Volt `/login` submits over Livewire XHR and redirects via `wire:navigate` (`history.pushState`) without firing Chrome `Page.loadEventFired`; automated browser scripts must await `window.location.pathname` transitions rather than full page load events.
3. **Global locale shifts test assertions:** Changing `.env.example` `APP_LOCALE` to `id` affects PHPUnit runs in CI directly, requiring complete Indonesian translations in `lang/id/` rather than partial strings.
