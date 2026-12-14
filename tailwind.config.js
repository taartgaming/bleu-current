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
                // Blog + admin screens (Figma: blog-post-simple, blog-category, admin-new-post).
                ocean: {
                    deep: '#0F3D4C',
                    DEFAULT: '#1C8FA6',
                    bright: '#3BB8D0',
                    sky: '#A9DCE6',
                    mist: '#E6F6FA',
                    foam: '#F5FBFD',
                },
                copy: {
                    strong: '#111111',
                    DEFAULT: '#555555',
                    faint: '#A3A3A3',
                },
                sun: '#F28C28',
                warning: '#F2B233',
                danger: '#D14343',
                hairline: {
                    DEFAULT: '#E5E5E5',
                    soft: '#EFEFEF',
                },
                canvas: '#FAFAFA',
            },
        },
    },

    plugins: [forms],
};
