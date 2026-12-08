/* global window, document, localStorage, CustomEvent */

// Persist user theme preference; default to Academic Core light mode when unset.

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
        // Storage can throw in privacy-restricted browser contexts.
    }
}

function setDocumentDarkMode(isDark) {
    document.documentElement.classList.toggle('dark', isDark);
    document.documentElement.style.colorScheme = isDark ? 'dark' : 'light';
}

function dispatchThemeChanged(isDark) {
    window.dispatchEvent(new CustomEvent('theme-changed', {
        detail: { isDark, theme: isDark ? 'dark' : 'light' },
    }));
}

window.applyTheme = function () {
    const savedTheme = readSavedTheme();
    const isDark = savedTheme === 'dark';
    setDocumentDarkMode(isDark);
};

window.toggleTheme = function () {
    const nextIsDark = !document.documentElement.classList.contains('dark');
    setDocumentDarkMode(nextIsDark);
    writeSavedTheme(nextIsDark ? 'dark' : 'light');
    dispatchThemeChanged(nextIsDark);
};

window.applyTheme();

if (!window.__smartAkademikThemeBound) {
    window.__smartAkademikThemeBound = true;

    // Re-apply theme class after Livewire wire:navigate swaps the document body.
    document.addEventListener('livewire:navigated', window.applyTheme);
    document.addEventListener('DOMContentLoaded', window.applyTheme);
}
