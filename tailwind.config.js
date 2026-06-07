/** @type {import('tailwindcss').Config} */
export default {
    content: [
        // Penting agar styling pagination bawaan Laravel (Tailwind) ikut ter-compile.
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/**/*.blade.php',
        './resources/**/*.js',
    ],
    theme: {
        extend: {
            // Palette dark mode premium (deep, low-glare, kontras tinggi).
            colors: {
                base: '#0A0C10',
                surface: '#12151B',
                'surface-2': '#181C24',
                line: '#262C36',
                mute: '#8A93A2',
                brand: {
                    DEFAULT: '#34D399',
                    soft: '#10B981',
                    deep: '#059669',
                },
            },
            fontFamily: {
                display: ['Sora', 'sans-serif'],
                sans: ['"Plus Jakarta Sans"', 'sans-serif'],
                mono: ['"JetBrains Mono"', 'monospace'],
            },
            boxShadow: {
                glow: '0 0 0 1px rgba(52,211,153,.15), 0 8px 30px -8px rgba(52,211,153,.25)',
            },
        },
    },
    plugins: [],
};
