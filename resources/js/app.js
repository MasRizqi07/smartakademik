/* global window, document, localStorage, CustomEvent */

// SmartAkademik Theme Management System (Light / Dark mode)

function readSavedTheme() {
    try {
        return localStorage.getItem('theme');
    } catch {
        return null;
    }
}

function writeSavedTheme(theme) {
    try {
        localStorage.setItem('theme', theme);
    } catch {
        // Ignore storage errors in privacy-restricted browser contexts
    }
}

function getSystemPrefersDark() {
    return typeof window.matchMedia === 'function'
        && window.matchMedia('(prefers-color-scheme: dark)').matches;
}

function setDocumentDarkMode(isDark) {
    document.documentElement.classList.toggle('dark', isDark);
}

function dispatchThemeChanged(isDark) {
    window.dispatchEvent(new CustomEvent('theme-changed', {
        detail: { isDark, theme: isDark ? 'dark' : 'light' },
    }));
}

window.applyTheme = function () {
    const savedTheme = readSavedTheme();
    const isDark = savedTheme === 'dark' || (!savedTheme && getSystemPrefersDark());
    setDocumentDarkMode(isDark);
};

window.toggleTheme = function () {
    const nextIsDark = !document.documentElement.classList.contains('dark');
    setDocumentDarkMode(nextIsDark);
    writeSavedTheme(nextIsDark ? 'dark' : 'light');
    dispatchThemeChanged(nextIsDark);
};

// Initial sync
window.applyTheme();

if (!window.__smartAkademikThemeBound) {
    window.__smartAkademikThemeBound = true;

    // Livewire 3 wire:navigate persistence
    document.addEventListener('livewire:navigated', window.applyTheme);
    document.addEventListener('DOMContentLoaded', window.applyTheme);

    // Listen to OS system color scheme changes if user hasn't explicitly set a preference
    if (typeof window.matchMedia === 'function') {
        window.matchMedia('(prefers-color-scheme: dark)').addEventListener('change', (e) => {
            if (!readSavedTheme()) {
                setDocumentDarkMode(e.matches);
                dispatchThemeChanged(e.matches);
            }
        });
    }
}
