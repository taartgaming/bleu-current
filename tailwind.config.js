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
            // Blue Current style guide (same tokens as components/profile-styles).
            colors: {
                brand: {
                    DEFAULT: '#01CBE1',
                    hover: '#00B7CB',
                    dark: '#0089A0',
                    light: '#CCF3FF',
                    tint: '#F2FCFD',
                },
                navy: '#003B64',
                ink: '#001B3A',
                line: '#EAEAEA',
                muted: '#8A8A8A',
            },
        },
    },

    plugins: [forms],
};
