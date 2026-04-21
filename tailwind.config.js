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
            colors: {
                serene: {
                    primary: '#376382',
                    'primary-dim': '#2A5775',
                    bg: '#F8F9FA',
                    'surface-low': '#F1F4F5',
                    'surface-lowest': '#FFFFFF',
                    'surface-high': '#E5E9EB',
                    text: '#2D3335',
                    'outline-variant': '#ADB3B5',
                },
            },
            fontFamily: {
                sans: ['Inter', ...defaultTheme.fontFamily.sans],
                display: ['Manrope', ...defaultTheme.fontFamily.sans],
            },
        },
    },

    plugins: [forms],
};
