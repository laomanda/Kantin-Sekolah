/** @type {import('tailwindcss').Config} */
import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

export default {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
        './resources/js/**/*.js',
    ],

    theme: {
        extend: {
            fontFamily: {
                sans: ['Poppins', ...defaultTheme.fontFamily.sans],
            },
            // Menambahkan palet warna kustom sesuai kunci desain Anda
            colors: {
                // Primary: Sky
                sky: {
                    50: '#f0f9ff',
                    100: '#e0f2fe',
                    200: '#bae6fd',
                    300: '#7dd3fc',
                    400: '#38bdf8',
                    500: '#0ea5e9', // Warna Primary Anda
                    600: '#0284c7',
                    700: '#0369a1',
                    800: '#075985',
                    900: '#0c4a6e',
                },
                // Secondary: Emerald
                emerald: {
                    400: '#34d399', // Warna Secondary Anda
                },
                // Accent: Amber
                amber: {
                    400: '#facc15', // Warna Accent Anda
                },
                // Slate untuk Text & Background
                slate: {
                    100: '#f1f5f9', // Warna Background Anda
                    800: '#1e293b', // Warna Text Utama Anda
                }
            }
        },
    },

    plugins: [
        forms,
    ],
};
