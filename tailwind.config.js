/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
        './resources/js/**/*.vue',
        './resources/js/**/*.js',
    ],

    theme: {
        extend: {
            colors: {
                // SiPeTiket brand palette — warm Indonesian red + deep navy
                primary: {
                    50:  '#fff1f1',
                    100: '#ffe1e1',
                    200: '#ffc7c7',
                    300: '#ffa0a0',
                    400: '#ff6b6b',
                    500: '#f83838',
                    600: '#e51919',  // ← Brand primary
                    700: '#c11010',
                    800: '#a01212',
                    900: '#841515',
                    950: '#480505',
                },
                navy: {
                    50:  '#f0f4ff',
                    100: '#dce6ff',
                    200: '#c0d0ff',
                    300: '#92b0ff',
                    400: '#5c84ff',
                    500: '#3557ff',
                    600: '#1a34f5',
                    700: '#1220e1',
                    800: '#151cb6',
                    900: '#171d8f',  // ← Brand secondary
                    950: '#0d1154',
                },
                accent: {
                    yellow: '#FFB800',
                    green:  '#00C853',
                    orange: '#FF6D00',
                },
                surface: {
                    light: '#FAFAFA',
                    card:  '#FFFFFF',
                    dark:  '#0F172A',
                },
            },

            fontFamily: {
                sans:    ['Plus Jakarta Sans', 'sans-serif'],
                display: ['Sora', 'sans-serif'],
                mono:    ['JetBrains Mono', 'monospace'],
            },

            fontSize: {
                '2xs': ['0.625rem', { lineHeight: '1rem' }],
            },

            borderRadius: {
                '4xl': '2rem',
                '5xl': '2.5rem',
            },

            boxShadow: {
                'card':    '0 2px 16px 0 rgba(0, 0, 0, 0.08)',
                'card-lg': '0 8px 40px 0 rgba(0, 0, 0, 0.12)',
                'primary': '0 4px 24px 0 rgba(229, 25, 25, 0.25)',
                'navy':    '0 4px 24px 0 rgba(23, 29, 143, 0.20)',
                'glow':    '0 0 40px 0 rgba(229, 25, 25, 0.15)',
            },

            animation: {
                'fade-in':        'fadeIn 0.3s ease-out',
                'slide-up':       'slideUp 0.4s ease-out',
                'slide-in-right': 'slideInRight 0.3s ease-out',
                'pulse-soft':     'pulseSoft 2s ease-in-out infinite',
            },

            keyframes: {
                fadeIn: {
                    '0%':   { opacity: '0' },
                    '100%': { opacity: '1' },
                },
                slideUp: {
                    '0%':   { opacity: '0', transform: 'translateY(16px)' },
                    '100%': { opacity: '1', transform: 'translateY(0)' },
                },
                slideInRight: {
                    '0%':   { opacity: '0', transform: 'translateX(16px)' },
                    '100%': { opacity: '1', transform: 'translateX(0)' },
                },
                pulseSoft: {
                    '0%, 100%': { opacity: '1' },
                    '50%':      { opacity: '0.7' },
                },
            },

            backgroundImage: {
                'batik-pattern': "url('/images/batik-pattern.svg')",
                'hero-gradient': 'linear-gradient(135deg, #c11010 0%, #171d8f 100%)',
            },
        },
    },

    plugins: [
        require('@tailwindcss/forms'),
        require('@tailwindcss/typography'),
        require('@tailwindcss/aspect-ratio'),
    ],
};
