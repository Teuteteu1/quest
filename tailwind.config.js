import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';
import typography from '@tailwindcss/typography';

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './vendor/laravel/jetstream/**/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
    ],

    theme: {
        extend: {
            fontFamily: {
                sans: ['Inter' ,'Roboto', 'sans-serif'],
            },
            colors: {
                primary: {

                        100: '#cce4ff',
                        200: '#99c9ff',
                        300: '#66adff',
                        400: '#338fff',
                        500: '#0057B8',
                },
            }
        },
    },

    plugins: [forms, typography],
};
