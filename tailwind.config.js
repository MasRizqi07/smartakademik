import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

/** @type {import('tailwindcss').Config} */
export default {
    darkMode: 'class',
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
        './app/Livewire/**/*.php',
    ],
    safelist: [
        'bg-brand/20',
        'border-brand/40',
        'border-brand/50',
        'border-status-izin/50',
        'border-status-sakit/50',
        'ring-brand/20',
    ],

    theme: {
        extend: {
            fontFamily: {
                sans: ['Inter', 'Plus Jakarta Sans', ...defaultTheme.fontFamily.sans],
                display: ['Outfit', 'Inter', ...defaultTheme.fontFamily.sans],
            },
            fontSize: {
                'body-default': ['14px', { lineHeight: '20px', fontWeight: '400' }],
                'headline-lg': ['24px', { lineHeight: '32px', fontWeight: '600' }],
                'headline-md': ['20px', { lineHeight: '28px', fontWeight: '600' }],
                'input-text': ['16px', { lineHeight: '24px', fontWeight: '400' }],
                'label-sm': ['12px', { lineHeight: '16px', fontWeight: '500' }],
                'label-md': ['14px', { lineHeight: '20px', fontWeight: '500' }],
                'body-lg': ['16px', { lineHeight: '24px', fontWeight: '400' }],
            },
            colors: {
                // 3-tier canonical tokens
                brand: {
                    DEFAULT: 'rgb(var(--color-brand-rgb) / <alpha-value>)',
                    hover: 'rgb(var(--color-brand-hover-rgb) / <alpha-value>)',
                    dark: 'rgb(var(--color-brand-dark-rgb) / <alpha-value>)',
                    surface: 'rgb(var(--color-brand-surface-rgb) / <alpha-value>)',
                },
                status: {
                    hadir: 'rgb(var(--color-status-hadir-rgb) / <alpha-value>)',
                    izin: 'rgb(var(--color-status-izin-rgb) / <alpha-value>)',
                    sakit: 'rgb(var(--color-status-sakit-rgb) / <alpha-value>)',
                    alfa: 'rgb(var(--color-status-alfa-rgb) / <alpha-value>)',
                },
                danger: {
                    DEFAULT: 'rgb(var(--color-danger-rgb) / <alpha-value>)',
                },
                info: {
                    DEFAULT: 'rgb(var(--color-info-rgb) / <alpha-value>)',
                    hover: 'rgb(var(--color-info-hover-rgb) / <alpha-value>)',
                    surface: 'rgb(var(--color-info-surface-rgb) / <alpha-value>)',
                    border: 'rgb(var(--color-info-border-rgb) / <alpha-value>)',
                },
                surface: {
                    page: 'var(--color-bg-page)',
                    DEFAULT: 'var(--color-bg-surface)',
                },
                border: {
                    DEFAULT: 'var(--color-border-default)',
                },
                text: {
                    primary: 'var(--color-text-primary)',
                    secondary: 'var(--color-text-secondary)',
                },

                // Backward-compatible semantic aliases
                'surface-container-lowest': 'rgb(var(--color-surface-container-lowest) / <alpha-value>)',
                'surface-container-low': 'rgb(var(--color-surface-container-low) / <alpha-value>)',
                'surface-container': 'rgb(var(--color-surface-container) / <alpha-value>)',
                'surface-container-high': 'rgb(var(--color-surface-container-high) / <alpha-value>)',
                'surface-container-highest': 'rgb(var(--color-surface-container-highest) / <alpha-value>)',
                'surface-bright': 'rgb(var(--color-surface-bright) / <alpha-value>)',
                'surface-dim': 'rgb(var(--color-surface-dim) / <alpha-value>)',
                'surface-variant': 'rgb(var(--color-surface-variant) / <alpha-value>)',
                'on-surface': 'rgb(var(--color-on-surface) / <alpha-value>)',
                'on-surface-variant': 'rgb(var(--color-on-surface-variant) / <alpha-value>)',
                'outline': 'rgb(var(--color-outline) / <alpha-value>)',
                'outline-variant': 'rgb(var(--color-outline-variant) / <alpha-value>)',
                'primary': 'rgb(var(--color-primary) / <alpha-value>)',
                'on-primary': 'rgb(var(--color-on-primary) / <alpha-value>)',
                'primary-container': 'rgb(var(--color-primary-container) / <alpha-value>)',
                'on-primary-container': 'rgb(var(--color-on-primary-container) / <alpha-value>)',
                'inverse-primary': 'rgb(var(--color-inverse-primary) / <alpha-value>)',
                'secondary': 'rgb(var(--color-secondary) / <alpha-value>)',
                'on-secondary': 'rgb(var(--color-on-secondary) / <alpha-value>)',
                'secondary-container': 'rgb(var(--color-secondary-container) / <alpha-value>)',
                'on-secondary-container': 'rgb(var(--color-on-secondary-container) / <alpha-value>)',
                'tertiary': 'rgb(var(--color-tertiary) / <alpha-value>)',
                'on-tertiary': 'rgb(var(--color-on-tertiary) / <alpha-value>)',
                'tertiary-container': 'rgb(var(--color-tertiary-container) / <alpha-value>)',
                'on-tertiary-container': 'rgb(var(--color-on-tertiary-container) / <alpha-value>)',
                'surface-tint': 'rgb(var(--color-surface-tint) / <alpha-value>)',
                'error': 'rgb(var(--color-danger-rgb) / <alpha-value>)',
                'on-error': '#ffffff',
                'error-container': '#ffdad6',
                'on-error-container': '#93000a',
                'background': 'rgb(var(--color-surface) / <alpha-value>)',
                'on-background': 'rgb(var(--color-on-surface) / <alpha-value>)',
                'status-hadir': 'rgb(var(--color-status-hadir-rgb) / <alpha-value>)',
                'status-izin': 'rgb(var(--color-status-izin-rgb) / <alpha-value>)',
                'status-sakit': 'rgb(var(--color-status-sakit-rgb) / <alpha-value>)',
                'status-alfa': 'rgb(var(--color-status-alfa-rgb) / <alpha-value>)',
                'border-default': 'rgb(var(--color-border-default-rgb) / <alpha-value>)',
                'text-main': 'rgb(var(--color-text-main) / <alpha-value>)',
            },
            boxShadow: {
                'card': 'var(--shadow-card)',
                'card-hover': 'var(--shadow-card-hover)',
                'soft': '0 8px 20px -6px rgba(15, 23, 42, 0.08), 0 2px 6px -2px rgba(15, 23, 42, 0.04)',
            },
            spacing: {
                'touch-target': '44px',
                'container-padding-mobile': '1rem',
                'list-gap': '0.5rem',
                'section-margin': '1.5rem',
                'grid-gutter': '1rem',
            },
            borderRadius: {
                'DEFAULT': '0.5rem',
            },
            animation: {
                'fade-in': 'fadeIn 0.25s ease-out',
                'slide-up': 'slideUp 0.25s ease-out',
            },
            keyframes: {
                fadeIn: {
                    '0%': { opacity: '0', transform: 'translateY(4px)' },
                    '100%': { opacity: '1', transform: 'translateY(0)' },
                },
                slideUp: {
                    '0%': { opacity: '0', transform: 'translateY(10px)' },
                    '100%': { opacity: '1', transform: 'translateY(0)' },
                },
            },
        },
    },

    plugins: [forms],
};
