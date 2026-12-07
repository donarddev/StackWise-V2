import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
    ],

    theme: {
        extend: {
            fontFamily: {
                sans: ['Figtree', ...defaultTheme.fontFamily.sans],
            },
            borderRadius: {
                control: '0.75rem',
                card: '1rem',
            },
            boxShadow: {
                panel: '0 12px 32px -18px rgba(2, 6, 23, 0.85)',
            },
            transitionDuration: {
                DEFAULT: '200ms',
            },
        },
    },

    plugins: [forms],
};
