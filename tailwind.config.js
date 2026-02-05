import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';
import typography from '@tailwindcss/typography';
import aspectRatio from '@tailwindcss/aspect-ratio';
import containerQueries from '@tailwindcss/container-queries';
import tailwindcssAnimate from 'tailwindcss-animate';
import tailwindScrollbarHide from 'tailwind-scrollbar-hide';
import tailwindcssRadix from 'tailwindcss-radix';

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
        './resources/js/**/*.js',
        './resources/js/**/*.vue',
        './resources/js/**/*.tsx',
    ],

    darkMode: ['class', '[data-mode="dark"]'],

    theme: {
        container: {
            center: true,
            padding: '1rem',
            screens: {
                sm: '640px',
                md: '768px',
                lg: '1024px',
                xl: '1280px',
                '2xl': '1536px',
            },
        },

        extend: {
            fontFamily: {
                sans: ['Inter', 'system-ui', '-apple-system', 'BlinkMacSystemFont', 'Segoe UI', 'Roboto', ...defaultTheme.fontFamily.sans],
                display: ['Inter', 'system-ui', ...defaultTheme.fontFamily.sans],
                mono: ['JetBrains Mono', 'monospace'],
            },

            colors: {
                // Modern Healthcare Color Palette with Dental Theme
                primary: {
                    25: '#f5fbff',
                    50: '#f0f9ff',
                    100: '#e0f2fe',
                    200: '#bae6fd',
                    300: '#7dd3fc',
                    400: '#38bdf8',
                    500: '#0ea5e9',
                    600: '#0284c7',
                    700: '#0369a1',
                    800: '#075985',
                    900: '#0c4a6e',
                    950: '#082f49',
                },
                secondary: {
                    25: '#f6fef9',
                    50: '#ecfdf3',
                    100: '#d1fae5',
                    200: '#a7f3d0',
                    300: '#6ee7b7',
                    400: '#34d399',
                    500: '#10b981',
                    600: '#059669',
                    700: '#047857',
                    800: '#065f46',
                    900: '#064e3b',
                    950: '#022c22',
                },
                accent: {
                    25: '#fffcf5',
                    50: '#fffbeb',
                    100: '#fef3c7',
                    200: '#fde68a',
                    300: '#fcd34d',
                    400: '#fbbf24',
                    500: '#f59e0b',
                    600: '#d97706',
                    700: '#b45309',
                    800: '#92400e',
                    900: '#78350f',
                    950: '#451a03',
                },
                neutral: {
                    25: '#fcfcfd',
                    50: '#f9fafb',
                    100: '#f3f4f6',
                    200: '#e5e7eb',
                    300: '#d1d5db',
                    400: '#9ca3af',
                    500: '#6b7280',
                    600: '#4b5563',
                    700: '#374151',
                    800: '#1f2937',
                    900: '#111827',
                    950: '#030712',
                },

                // Healthcare Semantic Colors
                success: {
                    DEFAULT: '#10b981',
                    50: '#ecfdf5',
                    100: '#d1fae5',
                    200: '#a7f3d0',
                    300: '#6ee7b7',
                    400: '#34d399',
                    500: '#10b981',
                    600: '#059669',
                    700: '#047857',
                    800: '#065f46',
                    900: '#064e3b',
                },
                warning: {
                    DEFAULT: '#f59e0b',
                    50: '#fffbeb',
                    100: '#fef3c7',
                    200: '#fde68a',
                    300: '#fcd34d',
                    400: '#fbbf24',
                    500: '#f59e0b',
                    600: '#d97706',
                    700: '#b45309',
                    800: '#92400e',
                    900: '#78350f',
                },
                error: {
                    DEFAULT: '#ef4444',
                    50: '#fef2f2',
                    100: '#fee2e2',
                    200: '#fecaca',
                    300: '#fca5a5',
                    400: '#f87171',
                    500: '#ef4444',
                    600: '#dc2626',
                    700: '#b91c1c',
                    800: '#991b1b',
                    900: '#7f1d1d',
                },
                info: {
                    DEFAULT: '#3b82f6',
                    50: '#eff6ff',
                    100: '#dbeafe',
                    200: '#bfdbfe',
                    300: '#93c5fd',
                    400: '#60a5fa',
                    500: '#3b82f6',
                    600: '#2563eb',
                    700: '#1d4ed8',
                    800: '#1e40af',
                    900: '#1e3a8a',
                },

                // Dental Specific Colors
                dental: {
                    blue: {
                        25: '#eef8ff',
                        50: '#e0f1ff',
                        100: '#c6e2ff',
                        200: '#a5d1ff',
                        300: '#7db9ff',
                        400: '#4d9cff',
                        500: '#1d7eff',
                        600: '#0c6ae0',
                        700: '#0958b8',
                        800: '#0a4994',
                        900: '#0d3b75',
                        950: '#0a264c',
                    },
                    teal: {
                        25: '#f0fdfb',
                        50: '#ccfbf3',
                        100: '#99f6e8',
                        200: '#5eead8',
                        300: '#2dd4c2',
                        400: '#14b8a9',
                        500: '#0d9488',
                        600: '#0f766e',
                        700: '#115e59',
                        800: '#134e4a',
                        900: '#0c3d39',
                        950: '#052e2a',
                    },
                    purple: {
                        25: '#faf5ff',
                        50: '#f3e8ff',
                        100: '#e9d5ff',
                        200: '#d8b4fe',
                        300: '#c084fc',
                        400: '#a855f7',
                        500: '#9333ea',
                        600: '#7e22ce',
                        700: '#6b21a8',
                        800: '#581c87',
                        900: '#3b0764',
                        950: '#2d054d',
                    },
                },

                // Chart Colors for Analytics
                chart: {
                    1: '#3b82f6',
                    2: '#10b981',
                    3: '#f59e0b',
                    4: '#ef4444',
                    5: '#8b5cf6',
                    6: '#06b6d4',
                    7: '#84cc16',
                    8: '#f97316',
                    9: '#ec4899',
                    10: '#6366f1',
                },

                // Status Colors
                status: {
                    scheduled: '#3b82f6',
                    confirmed: '#10b981',
                    completed: '#059669',
                    cancelled: '#ef4444',
                    pending: '#f59e0b',
                    no_show: '#6b7280',
                    in_progress: '#8b5cf6',
                    urgent: '#dc2626',
                    follow_up: '#06b6d4',
                    referral: '#ec4899',
                },
            },

            // Enhanced Box Shadows
            boxShadow: {
                'xs': '0 1px 2px 0 rgb(0 0 0 / 0.05)',
                'sm': '0 1px 3px 0 rgb(0 0 0 / 0.1), 0 1px 2px -1px rgb(0 0 0 / 0.1)',
                'DEFAULT': '0 4px 6px -1px rgb(0 0 0 / 0.1), 0 2px 4px -2px rgb(0 0 0 / 0.1)',
                'md': '0 6px 12px -2px rgb(0 0 0 / 0.1), 0 3px 6px -3px rgb(0 0 0 / 0.1)',
                'lg': '0 10px 20px -3px rgb(0 0 0 / 0.1), 0 4px 6px -4px rgb(0 0 0 / 0.1)',
                'xl': '0 20px 25px -5px rgb(0 0 0 / 0.1), 0 8px 10px -6px rgb(0 0 0 / 0.1)',
                '2xl': '0 25px 50px -12px rgb(0 0 0 / 0.25)',
                'inner': 'inset 0 2px 4px 0 rgb(0 0 0 / 0.05)',
                'soft': '0 2px 15px -3px rgba(0, 0, 0, 0.07), 0 10px 20px -2px rgba(0, 0, 0, 0.04)',
                'medium': '0 4px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04)',
                'large': '0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04)',
                'glow': '0 0 20px rgba(14, 165, 233, 0.15)',
                'glow-success': '0 0 20px rgba(16, 185, 129, 0.15)',
                'glow-error': '0 0 20px rgba(239, 68, 68, 0.15)',
                'glow-warning': '0 0 20px rgba(245, 158, 11, 0.15)',
                'card': '0 1px 3px 0 rgba(0, 0, 0, 0.1), 0 1px 2px 0 rgba(0, 0, 0, 0.06)',
                'card-hover': '0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05)',
                'dropdown': '0 10px 30px rgba(0, 0, 0, 0.1), 0 5px 15px rgba(0, 0, 0, 0.05)',
                'sidebar': '4px 0 20px rgba(0, 0, 0, 0.05), 2px 0 10px rgba(0, 0, 0, 0.03)',
                'elevation-1': '0 1px 2px rgba(0, 0, 0, 0.04), 0 1px 2px rgba(0, 0, 0, 0.06)',
                'elevation-2': '0 3px 6px rgba(0, 0, 0, 0.07), 0 3px 6px rgba(0, 0, 0, 0.06)',
                'elevation-3': '0 10px 20px rgba(0, 0, 0, 0.07), 0 6px 6px rgba(0, 0, 0, 0.06)',
                'elevation-4': '0 14px 28px rgba(0, 0, 0, 0.07), 0 10px 10px rgba(0, 0, 0, 0.06)',
                'elevation-5': '0 19px 38px rgba(0, 0, 0, 0.07), 0 15px 12px rgba(0, 0, 0, 0.06)',
                'neumorphic': '5px 5px 10px #d1d9e6, -5px -5px 10px #ffffff',
                'neumorphic-inset': 'inset 2px 2px 5px #d1d9e6, inset -2px -2px 5px #ffffff',
            },

            // Advanced Border Radius
            borderRadius: {
                'none': '0',
                'xs': '0.125rem',
                'sm': '0.25rem',
                'DEFAULT': '0.375rem',
                'md': '0.5rem',
                'lg': '0.75rem',
                'xl': '1rem',
                '2xl': '1.25rem',
                '3xl': '1.5rem',
                '4xl': '2rem',
                'full': '9999px',
                'card': '1rem',
                'button': '0.75rem',
                'input': '0.75rem',
                'pill': '9999px',
            },

            // Extended Spacing Scale
            spacing: {
                '0.5': '0.125rem',
                '1.5': '0.375rem',
                '2.5': '0.625rem',
                '3.5': '0.875rem',
                '4.5': '1.125rem',
                '5.5': '1.375rem',
                '6.5': '1.625rem',
                '7.5': '1.875rem',
                '8.5': '2.125rem',
                '9.5': '2.375rem',
                '13': '3.25rem',
                '15': '3.75rem',
                '17': '4.25rem',
                '18': '4.5rem',
                '19': '4.75rem',
                '21': '5.25rem',
                '22': '5.5rem',
                '23': '5.75rem',
                '25': '6.25rem',
                '26': '6.5rem',
                '27': '6.75rem',
                '28': '7rem',
                '29': '7.25rem',
                '30': '7.5rem',
                '31': '7.75rem',
                '32': '8rem',
                '36': '9rem',
                '40': '10rem',
                '44': '11rem',
                '48': '12rem',
                '52': '13rem',
                '56': '14rem',
                '60': '15rem',
                '64': '16rem',
                '72': '18rem',
                '80': '20rem',
                '88': '22rem',
                '96': '24rem',
                '100': '25rem',
                '104': '26rem',
                '108': '27rem',
                '112': '28rem',
                '116': '29rem',
                '120': '30rem',
                '124': '31rem',
                '128': '32rem',
                '132': '33rem',
                '136': '34rem',
                '140': '35rem',
                '144': '36rem',
                '148': '37rem',
                '152': '38rem',
                '156': '39rem',
                '160': '40rem',
                'sidebar': '18rem',
                'sidebar-collapsed': '5rem',
                'header': '4rem',
                'nav': '3.5rem',
                'footer': '3rem',
                'modal': '28rem',
                'drawer': '24rem',
            },

            // Advanced Typography
            fontSize: {
                '2xs': ['0.625rem', { lineHeight: '0.875rem' }],
                'xs': ['0.75rem', { lineHeight: '1rem' }],
                'sm': ['0.875rem', { lineHeight: '1.25rem' }],
                'base': ['0.9375rem', { lineHeight: '1.5rem' }],
                'lg': ['1.125rem', { lineHeight: '1.75rem' }],
                'xl': ['1.25rem', { lineHeight: '1.75rem' }],
                '2xl': ['1.5rem', { lineHeight: '2rem' }],
                '3xl': ['1.875rem', { lineHeight: '2.25rem' }],
                '4xl': ['2.25rem', { lineHeight: '2.5rem' }],
                '5xl': ['3rem', { lineHeight: '1' }],
                '6xl': ['3.75rem', { lineHeight: '1' }],
                '7xl': ['4.5rem', { lineHeight: '1' }],
                '8xl': ['6rem', { lineHeight: '1' }],
                '9xl': ['8rem', { lineHeight: '1' }],
                '10xl': ['10rem', { lineHeight: '1' }],
            },

            fontWeight: {
                thin: '100',
                extralight: '200',
                light: '300',
                normal: '400',
                medium: '500',
                semibold: '600',
                bold: '700',
                extrabold: '800',
                black: '900',
            },

            // Advanced Animations
            animation: {
                'fade-in': 'fadeIn 0.5s ease-in-out',
                'fade-out': 'fadeOut 0.5s ease-in-out',
                'slide-in-right': 'slideInRight 0.3s ease-out',
                'slide-in-left': 'slideInLeft 0.3s ease-out',
                'slide-in-up': 'slideInUp 0.3s ease-out',
                'slide-in-down': 'slideInDown 0.3s ease-out',
                'scale-in': 'scaleIn 0.2s ease-out',
                'scale-out': 'scaleOut 0.2s ease-out',
                'spin-slow': 'spin 3s linear infinite',
                'pulse-slow': 'pulse 3s cubic-bezier(0.4, 0, 0.6, 1) infinite',
                'bounce-slow': 'bounce 2s infinite',
                'ping-slow': 'ping 2s cubic-bezier(0, 0, 0.2, 1) infinite',
                'float': 'float 3s ease-in-out infinite',
                'shimmer': 'shimmer 2s infinite',
                'progress': 'progress 1.5s ease-in-out infinite',
                'breathe': 'breathe 4s ease-in-out infinite',
                'marquee': 'marquee 25s linear infinite',
                'wave': 'wave 1.5s ease-in-out infinite',
                'jump': 'jump 0.5s ease-in-out',
                'shake': 'shake 0.5s ease-in-out',
                'blink': 'blink 1s step-end infinite',
                'gradient-x': 'gradient-x 3s ease infinite',
                'gradient-y': 'gradient-y 3s ease infinite',
                'gradient-xy': 'gradient-xy 3s ease infinite',
                'enter': 'enter 0.2s ease-out',
                'exit': 'exit 0.15s ease-in',
                'accordion-down': 'accordion-down 0.2s ease-out',
                'accordion-up': 'accordion-up 0.2s ease-out',
            },

            keyframes: {
                fadeIn: {
                    '0%': { opacity: '0', transform: 'translateY(10px)' },
                    '100%': { opacity: '1', transform: 'translateY(0)' },
                },
                fadeOut: {
                    '0%': { opacity: '1', transform: 'translateY(0)' },
                    '100%': { opacity: '0', transform: 'translateY(10px)' },
                },
                slideInRight: {
                    '0%': { transform: 'translateX(100%)' },
                    '100%': { transform: 'translateX(0)' },
                },
                slideInLeft: {
                    '0%': { transform: 'translateX(-100%)' },
                    '100%': { transform: 'translateX(0)' },
                },
                slideInUp: {
                    '0%': { transform: 'translateY(100%)' },
                    '100%': { transform: 'translateY(0)' },
                },
                slideInDown: {
                    '0%': { transform: 'translateY(-100%)' },
                    '100%': { transform: 'translateY(0)' },
                },
                scaleIn: {
                    '0%': { transform: 'scale(0.95)', opacity: '0' },
                    '100%': { transform: 'scale(1)', opacity: '1' },
                },
                scaleOut: {
                    '0%': { transform: 'scale(1)', opacity: '1' },
                    '100%': { transform: 'scale(0.95)', opacity: '0' },
                },
                float: {
                    '0%, 100%': { transform: 'translateY(0)' },
                    '50%': { transform: 'translateY(-10px)' },
                },
                shimmer: {
                    '0%': { backgroundPosition: '-200px 0' },
                    '100%': { backgroundPosition: 'calc(200px + 100%) 0' },
                },
                progress: {
                    '0%': { transform: 'translateX(-100%)' },
                    '100%': { transform: 'translateX(100%)' },
                },
                breathe: {
                    '0%, 100%': { transform: 'scale(1)', opacity: '1' },
                    '50%': { transform: 'scale(1.05)', opacity: '0.8' },
                },
                marquee: {
                    '0%': { transform: 'translateX(0%)' },
                    '100%': { transform: 'translateX(-100%)' },
                },
                wave: {
                    '0%, 100%': { transform: 'rotate(0deg)' },
                    '25%': { transform: 'rotate(-5deg)' },
                    '75%': { transform: 'rotate(5deg)' },
                },
                jump: {
                    '0%, 100%': { transform: 'translateY(0)' },
                    '50%': { transform: 'translateY(-20%)' },
                },
                shake: {
                    '0%, 100%': { transform: 'translateX(0)' },
                    '10%, 30%, 50%, 70%, 90%': { transform: 'translateX(-5px)' },
                    '20%, 40%, 60%, 80%': { transform: 'translateX(5px)' },
                },
                blink: {
                    '0%, 100%': { opacity: '1' },
                    '50%': { opacity: '0' },
                },
                'gradient-x': {
                    '0%, 100%': { backgroundPosition: '0% 50%' },
                    '50%': { backgroundPosition: '100% 50%' },
                },
                'gradient-y': {
                    '0%, 100%': { backgroundPosition: '50% 0%' },
                    '50%': { backgroundPosition: '50% 100%' },
                },
                'gradient-xy': {
                    '0%, 100%': { backgroundPosition: '0% 0%' },
                    '50%': { backgroundPosition: '100% 100%' },
                },
                enter: {
                    '0%': { transform: 'scale(0.95)', opacity: '0' },
                    '100%': { transform: 'scale(1)', opacity: '1' },
                },
                exit: {
                    '0%': { transform: 'scale(1)', opacity: '1' },
                    '100%': { transform: 'scale(0.95)', opacity: '0' },
                },
                'accordion-down': {
                    from: { height: '0' },
                    to: { height: 'var(--radix-accordion-content-height)' },
                },
                'accordion-up': {
                    from: { height: 'var(--radix-accordion-content-height)' },
                    to: { height: '0' },
                },
            },

            // Advanced Transitions
            transitionProperty: {
                'height': 'height',
                'spacing': 'margin, padding',
                'width': 'width',
                'size': 'width, height',
                'transform': 'transform',
                'opacity': 'opacity',
                'colors': 'color, background-color, border-color, text-decoration-color, fill, stroke',
                'shadow': 'box-shadow',
                'filter': 'filter',
                'backdrop': 'backdrop-filter',
                'all': 'all',
                'none': 'none',
                'all-in-out': 'all 0.3s ease-in-out',
                'transform-opacity': 'transform, opacity',
            },

            transitionDuration: {
                '0': '0ms',
                '25': '25ms',
                '50': '50ms',
                '75': '75ms',
                '100': '100ms',
                '150': '150ms',
                '200': '200ms',
                '250': '250ms',
                '300': '300ms',
                '350': '350ms',
                '400': '400ms',
                '450': '450ms',
                '500': '500ms',
                '600': '600ms',
                '700': '700ms',
                '800': '800ms',
                '900': '900ms',
                '1000': '1000ms',
                '1500': '1500ms',
                '2000': '2000ms',
                '3000': '3000ms',
            },

            transitionTimingFunction: {
                'linear': 'linear',
                'in': 'cubic-bezier(0.4, 0, 1, 1)',
                'out': 'cubic-bezier(0, 0, 0.2, 1)',
                'in-out': 'cubic-bezier(0.4, 0, 0.2, 1)',
                'bounce-in': 'cubic-bezier(0.68, -0.55, 0.265, 1.55)',
                'bounce-out': 'cubic-bezier(0.175, 0.885, 0.32, 1.275)',
                'smooth': 'cubic-bezier(0.4, 0, 0.2, 1)',
                'accelerate': 'cubic-bezier(0.4, 0, 1, 1)',
                'decelerate': 'cubic-bezier(0, 0, 0.2, 1)',
                'spring': 'cubic-bezier(0.175, 0.885, 0.32, 1.275)',
                'elastic': 'cubic-bezier(0.68, -0.55, 0.265, 1.55)',
            },

            // Background Images and Gradients
            backgroundImage: {
                'gradient-radial': 'radial-gradient(var(--tw-gradient-stops))',
                'gradient-conic': 'conic-gradient(from 180deg at 50% 50%, var(--tw-gradient-stops))',
                'gradient-sidebar': 'linear-gradient(135deg, #f0f9ff 0%, #e0f2fe 100%)',
                'gradient-card': 'linear-gradient(135deg, #ffffff 0%, #f8fafc 100%)',
                'gradient-primary': 'linear-gradient(135deg, #0ea5e9 0%, #3b82f6 100%)',
                'gradient-success': 'linear-gradient(135deg, #10b981 0%, #34d399 100%)',
                'gradient-error': 'linear-gradient(135deg, #ef4444 0%, #f87171 100%)',
                'gradient-warning': 'linear-gradient(135deg, #f59e0b 0%, #fbbf24 100%)',
                'gradient-dental': 'linear-gradient(135deg, #0ea5e9 0%, #14b8a6 100%)',
                'gradient-chart-1': 'linear-gradient(180deg, rgba(59, 130, 246, 0.1) 0%, rgba(59, 130, 246, 0) 100%)',
                'gradient-chart-2': 'linear-gradient(180deg, rgba(16, 185, 129, 0.1) 0%, rgba(16, 185, 129, 0) 100%)',
                'gradient-chart-3': 'linear-gradient(180deg, rgba(245, 158, 11, 0.1) 0%, rgba(245, 158, 11, 0) 100%)',
                'gradient-glass': 'linear-gradient(135deg, rgba(255, 255, 255, 0.1) 0%, rgba(255, 255, 255, 0.05) 100%)',
                'gradient-dark': 'linear-gradient(135deg, rgba(17, 24, 39, 0.8) 0%, rgba(17, 24, 39, 0.6) 100%)',
                'checkerboard': 'repeating-linear-gradient(45deg, #f3f4f6 25%, transparent 25%, transparent 75%, #f3f4f6 75%, #f3f4f6), repeating-linear-gradient(45deg, #f3f4f6 25%, #ffffff 25%, #ffffff 75%, #f3f4f6 75%, #f3f4f6)',
                'stripes': 'repeating-linear-gradient(45deg, transparent, transparent 10px, rgba(255,255,255,0.05) 10px, rgba(255,255,255,0.05) 20px)',
            },

            // Advanced Z-Index Scale
            zIndex: {
                'auto': 'auto',
                '0': '0',
                '10': '10',
                '20': '20',
                '30': '30',
                '40': '40',
                '50': '50',
                'dropdown': '1000',
                'sticky': '1020',
                'fixed': '1030',
                'modal-backdrop': '1040',
                'modal': '1050',
                'popover': '1060',
                'tooltip': '1070',
                'toast': '1080',
                'notification': '1090',
                'max': '9999',
            },

            // Aspect Ratios
            aspectRatio: {
                'square': '1 / 1',
                'video': '16 / 9',
                'card': '3 / 2',
                'banner': '5 / 2',
                'portrait': '3 / 4',
                'landscape': '4 / 3',
                'ultrawide': '21 / 9',
                'golden': '1.618 / 1',
            },

            // Line Heights
            lineHeight: {
                'none': '1',
                'tight': '1.25',
                'snug': '1.375',
                'normal': '1.5',
                'relaxed': '1.625',
                'loose': '2',
                '3': '.75rem',
                '4': '1rem',
                '5': '1.25rem',
                '6': '1.5rem',
                '7': '1.75rem',
                '8': '2rem',
                '9': '2.25rem',
                '10': '2.5rem',
            },

            // Letter Spacing
            letterSpacing: {
                'tighter': '-0.05em',
                'tight': '-0.025em',
                'normal': '0em',
                'wide': '0.025em',
                'wider': '0.05em',
                'widest': '0.1em',
            },

            // Min/Max Width/Height
            minWidth: {
                '0': '0px',
                'full': '100%',
                'min': 'min-content',
                'max': 'max-content',
                'fit': 'fit-content',
                'sidebar': '18rem',
                'button': '2.5rem',
                'input': '12rem',
                'modal': '20rem',
                'screen': '100vw',
            },

            maxWidth: {
                'xs': '20rem',
                'sm': '24rem',
                'md': '28rem',
                'lg': '32rem',
                'xl': '36rem',
                '2xl': '42rem',
                '3xl': '48rem',
                '4xl': '56rem',
                '5xl': '64rem',
                '6xl': '72rem',
                '7xl': '80rem',
                'screen': '100vw',
                'sidebar': '18rem',
                'container': '1280px',
                'prose': '65ch',
            },

            minHeight: {
                '0': '0px',
                'full': '100%',
                'screen': '100vh',
                'min': 'min-content',
                'max': 'max-content',
                'fit': 'fit-content',
                'button': '2.5rem',
                'input': '2.5rem',
                'modal': '10rem',
            },

            maxHeight: {
                '0': '0px',
                'full': '100%',
                'screen': '100vh',
                'min': 'min-content',
                'max': 'max-content',
                'fit': 'fit-content',
                'modal': 'calc(100vh - 4rem)',
                'drawer': 'calc(100vh - 3rem)',
                'sidebar': 'calc(100vh - 4rem)',
                '96': '24rem',
                '128': '32rem',
            },

            // Backdrop Blur
            backdropBlur: {
                'none': '0',
                'xs': '2px',
                'sm': '4px',
                'DEFAULT': '8px',
                'md': '12px',
                'lg': '16px',
                'xl': '24px',
                '2xl': '40px',
                '3xl': '64px',
            },

            // Backdrop Opacity
            backdropOpacity: {
                '0': '0',
                '5': '0.05',
                '10': '0.1',
                '20': '0.2',
                '25': '0.25',
                '30': '0.3',
                '40': '0.4',
                '50': '0.5',
                '60': '0.6',
                '70': '0.7',
                '75': '0.75',
                '80': '0.8',
                '90': '0.9',
                '95': '0.95',
                '100': '1',
            },

            // Backdrop Brightness
            backdropBrightness: {
                '0': '0',
                '50': '.5',
                '75': '.75',
                '90': '.9',
                '95': '.95',
                '100': '1',
                '105': '1.05',
                '110': '1.1',
                '125': '1.25',
                '150': '1.5',
                '200': '2',
            },

            // Backdrop Grayscale
            backdropGrayscale: {
                '0': '0',
                'DEFAULT': '100%',
            },

            // Backdrop Invert
            backdropInvert: {
                '0': '0',
                'DEFAULT': '100%',
            },

            // Backdrop Sepia
            backdropSepia: {
                '0': '0',
                'DEFAULT': '100%',
            },

            // Grid Configuration
            gridTemplateColumns: {
                '13': 'repeat(13, minmax(0, 1fr))',
                '14': 'repeat(14, minmax(0, 1fr))',
                '15': 'repeat(15, minmax(0, 1fr))',
                '16': 'repeat(16, minmax(0, 1fr))',
                '24': 'repeat(24, minmax(0, 1fr))',
                'calendar': 'repeat(7, minmax(0, 1fr))',
                'auto-fit': 'repeat(auto-fit, minmax(250px, 1fr))',
                'auto-fill': 'repeat(auto-fill, minmax(250px, 1fr))',
            },

            gridTemplateRows: {
                '8': 'repeat(8, minmax(0, 1fr))',
                '9': 'repeat(9, minmax(0, 1fr))',
                '10': 'repeat(10, minmax(0, 1fr))',
                '11': 'repeat(11, minmax(0, 1fr))',
                '12': 'repeat(12, minmax(0, 1fr))',
            },

            gridColumn: {
                'span-13': 'span 13 / span 13',
                'span-14': 'span 14 / span 14',
                'span-15': 'span 15 / span 15',
                'span-16': 'span 16 / span 16',
            },

            gridRow: {
                'span-7': 'span 7 / span 7',
                'span-8': 'span 8 / span 8',
                'span-9': 'span 9 / span 9',
                'span-10': 'span 10 / span 10',
                'span-11': 'span 11 / span 11',
                'span-12': 'span 12 / span 12',
            },

            // Border Width
            borderWidth: {
                '0': '0',
                '1': '1px',
                '2': '2px',
                '3': '3px',
                '4': '4px',
                '5': '5px',
                '6': '6px',
                '8': '8px',
            },

            // Outline Width
            outlineWidth: {
                '0': '0',
                '1': '1px',
                '2': '2px',
                '4': '4px',
                '8': '8px',
            },

            // Ring Width
            ringWidth: {
                '0': '0',
                '1': '1px',
                '2': '2px',
                '4': '4px',
                '8': '8px',
                'DEFAULT': '3px',
            },

            // Ring Offset Width
            ringOffsetWidth: {
                '0': '0',
                '1': '1px',
                '2': '2px',
                '4': '4px',
                '8': '8px',
            },

            // Stroke Width
            strokeWidth: {
                '0': '0',
                '1': '1',
                '2': '2',
                '3': '3',
                '4': '4',
            },

            // List Style Type
            listStyleType: {
                none: 'none',
                disc: 'disc',
                decimal: 'decimal',
                square: 'square',
                roman: 'upper-roman',
                circle: 'circle',
            },

            // Content
            content: {
                'empty': '""',
                'check': '"✓"',
                'cross': '"✕"',
                'arrow': '"→"',
                'chevron': '"›"',
            },

            // Scroll Margin
            scrollMargin: theme => theme('spacing'),
            scrollPadding: theme => theme('spacing'),
        },
    },

    plugins: [
        forms,
        typography,
        aspectRatio,
        containerQueries,
        tailwindcssAnimate,
        tailwindScrollbarHide,
        tailwindcssRadix(),

        function ({ addUtilities, addComponents, theme }) {
            const newUtilities = {
                // Scrollbar styling
                '.scrollbar-thin': {
                    'scrollbar-width': 'thin',
                    'scrollbar-color': `${theme('colors.neutral.300')} transparent`,
                },
                '.scrollbar-thin::-webkit-scrollbar': {
                    width: '8px',
                    height: '8px',
                },
                '.scrollbar-thin::-webkit-scrollbar-track': {
                    background: 'transparent',
                    borderRadius: '4px',
                },
                '.scrollbar-thin::-webkit-scrollbar-thumb': {
                    backgroundColor: theme('colors.neutral.300'),
                    borderRadius: '20px',
                    border: '2px solid transparent',
                    backgroundClip: 'padding-box',
                },
                '.scrollbar-thin::-webkit-scrollbar-thumb:hover': {
                    backgroundColor: theme('colors.neutral.400'),
                },
                '.scrollbar-thin::-webkit-scrollbar-corner': {
                    background: 'transparent',
                },

                // Text gradient
                '.text-gradient': {
                    background: `linear-gradient(135deg, ${theme('colors.primary.500')} 0%, ${theme('colors.secondary.500')} 100%)`,
                    '-webkit-background-clip': 'text',
                    '-webkit-text-fill-color': 'transparent',
                    'background-clip': 'text',
                },
                '.text-gradient-primary': {
                    background: `linear-gradient(135deg, ${theme('colors.primary.600')} 0%, ${theme('colors.primary.400')} 100%)`,
                    '-webkit-background-clip': 'text',
                    '-webkit-text-fill-color': 'transparent',
                    'background-clip': 'text',
                },
                '.text-gradient-success': {
                    background: `linear-gradient(135deg, ${theme('colors.success.600')} 0%, ${theme('colors.success.400')} 100%)`,
                    '-webkit-background-clip': 'text',
                    '-webkit-text-fill-color': 'transparent',
                    'background-clip': 'text',
                },

                // Glass effect
                '.glass': {
                    background: 'rgba(255, 255, 255, 0.7)',
                    backdropFilter: 'blur(10px) saturate(180%)',
                    border: '1px solid rgba(255, 255, 255, 0.2)',
                    boxShadow: '0 8px 32px 0 rgba(31, 38, 135, 0.07)',
                },

                '.glass-dark': {
                    background: 'rgba(17, 24, 39, 0.7)',
                    backdropFilter: 'blur(10px) saturate(180%)',
                    border: '1px solid rgba(255, 255, 255, 0.1)',
                    boxShadow: '0 8px 32px 0 rgba(0, 0, 0, 0.2)',
                },

                // Hide scrollbar
                '.no-scrollbar': {
                    '-ms-overflow-style': 'none',
                    'scrollbar-width': 'none',
                },
                '.no-scrollbar::-webkit-scrollbar': {
                    display: 'none',
                },

                // Text truncate with ellipsis for multiple lines
                '.line-clamp-2': {
                    display: '-webkit-box',
                    '-webkit-line-clamp': '2',
                    '-webkit-box-orient': 'vertical',
                    overflow: 'hidden',
                },
                '.line-clamp-3': {
                    display: '-webkit-box',
                    '-webkit-line-clamp': '3',
                    '-webkit-box-orient': 'vertical',
                    overflow: 'hidden',
                },
                '.line-clamp-4': {
                    display: '-webkit-box',
                    '-webkit-line-clamp': '4',
                    '-webkit-box-orient': 'vertical',
                    overflow: 'hidden',
                },

                // Smooth transitions
                '.transition-all-smooth': {
                    transition: 'all 0.3s cubic-bezier(0.4, 0, 0.2, 1)',
                },

                // Card hover effects
                '.card-hover': {
                    transition: 'transform 0.2s ease, box-shadow 0.2s ease',
                },
                '.card-hover:hover': {
                    transform: 'translateY(-2px)',
                    boxShadow: theme('boxShadow.lg'),
                },

                // Gradient border
                '.gradient-border': {
                    position: 'relative',
                    '&::before': {
                        content: '""',
                        position: 'absolute',
                        inset: '-1px',
                        padding: '1px',
                        background: `linear-gradient(135deg, ${theme('colors.primary.500')}, ${theme('colors.secondary.500')})`,
                        '-webkit-mask': 'linear-gradient(#fff 0 0) content-box, linear-gradient(#fff 0 0)',
                        '-webkit-mask-composite': 'xor',
                        'mask-composite': 'exclude',
                        borderRadius: 'inherit',
                        pointerEvents: 'none',
                    },
                },

                // Shimmer effect
                '.shimmer': {
                    background: `linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.4), transparent)`,
                    backgroundSize: '200% 100%',
                    animation: 'shimmer 2s infinite',
                },

                // Loading skeleton
                '.skeleton': {
                    background: `linear-gradient(90deg, ${theme('colors.neutral.200')} 25%, ${theme('colors.neutral.300')} 50%, ${theme('colors.neutral.200')} 75%)`,
                    backgroundSize: '200% 100%',
                    animation: 'shimmer 1.5s infinite',
                },

                // Gradient text animation
                '.gradient-text-animate': {
                    background: `linear-gradient(90deg, ${theme('colors.primary.500')}, ${theme('colors.secondary.500')}, ${theme('colors.accent.500')})`,
                    backgroundSize: '200% auto',
                    '-webkit-background-clip': 'text',
                    'background-clip': 'text',
                    '-webkit-text-fill-color': 'transparent',
                    animation: 'gradient-x 3s linear infinite',
                },

                // Blurred background
                '.backdrop-blur-md': {
                    backdropFilter: 'blur(12px)',
                },

                // Highlight text
                '.highlight': {
                    background: `linear-gradient(120deg, ${theme('colors.primary.100')} 0%, ${theme('colors.primary.100')} 100%)`,
                    backgroundRepeat: 'no-repeat',
                    backgroundSize: '100% 0.2em',
                    backgroundPosition: '0 88%',
                    transition: 'background-size 0.25s ease-in',
                },
                '.highlight:hover': {
                    backgroundSize: '100% 88%',
                },

                // Underline animation
                '.underline-animate': {
                    position: 'relative',
                    '&::after': {
                        content: '""',
                        position: 'absolute',
                        width: '100%',
                        height: '2px',
                        bottom: '-2px',
                        left: '0',
                        backgroundColor: theme('colors.primary.500'),
                        transform: 'scaleX(0)',
                        transformOrigin: 'bottom right',
                        transition: 'transform 0.3s ease',
                    },
                    '&:hover::after': {
                        transform: 'scaleX(1)',
                        transformOrigin: 'bottom left',
                    },
                },

                // Pulse animation
                '.pulse-ring': {
                    '&::before': {
                        content: '""',
                        position: 'absolute',
                        top: '0',
                        left: '0',
                        right: '0',
                        bottom: '0',
                        borderRadius: 'inherit',
                        animation: 'ping 1.5s cubic-bezier(0, 0, 0.2, 1) infinite',
                        border: `2px solid ${theme('colors.primary.500')}`,
                        opacity: '0.75',
                    },
                },

                // Tooltip
                '.tooltip': {
                    position: 'relative',
                    '&:hover::before': {
                        content: 'attr(data-tooltip)',
                        position: 'absolute',
                        bottom: '100%',
                        left: '50%',
                        transform: 'translateX(-50%)',
                        padding: '0.5rem 0.75rem',
                        background: theme('colors.neutral.800'),
                        color: theme('colors.white'),
                        fontSize: theme('fontSize.xs'),
                        borderRadius: theme('borderRadius.md'),
                        whiteSpace: 'nowrap',
                        zIndex: theme('zIndex.tooltip'),
                        pointerEvents: 'none',
                        marginBottom: '0.5rem',
                    },
                    '&:hover::after': {
                        content: '""',
                        position: 'absolute',
                        bottom: '100%',
                        left: '50%',
                        transform: 'translateX(-50%)',
                        border: '5px solid transparent',
                        borderTopColor: theme('colors.neutral.800'),
                        marginBottom: '-5px',
                        pointerEvents: 'none',
                    },
                },

                // Status indicators
                '.status-dot': {
                    position: 'relative',
                    '&::before': {
                        content: '""',
                        position: 'absolute',
                        top: '2px',
                        right: '2px',
                        width: '8px',
                        height: '8px',
                        borderRadius: '50%',
                        border: '2px solid white',
                    },
                },
                '.status-dot-online::before': {
                    backgroundColor: theme('colors.success.500'),
                },
                '.status-dot-offline::before': {
                    backgroundColor: theme('colors.neutral.400'),
                },
                '.status-dot-busy::before': {
                    backgroundColor: theme('colors.error.500'),
                },
                '.status-dot-away::before': {
                    backgroundColor: theme('colors.warning.500'),
                },

                // Focus styles
                '.focus-ring': {
                    '&:focus': {
                        outline: '2px solid transparent',
                        outlineOffset: '2px',
                        '--tw-ring-offset-shadow': `var(--tw-ring-inset) 0 0 0 var(--tw-ring-offset-width) var(--tw-ring-offset-color)`,
                        '--tw-ring-shadow': `var(--tw-ring-inset) 0 0 0 calc(3px + var(--tw-ring-offset-width)) var(--tw-ring-color)`,
                        boxShadow: `var(--tw-ring-offset-shadow), var(--tw-ring-shadow), var(--tw-shadow, 0 0 #0000)`,
                        '--tw-ring-color': theme('colors.primary.500'),
                    },
                    '&:focus-visible': {
                        outline: '2px solid transparent',
                        outlineOffset: '2px',
                        '--tw-ring-offset-shadow': `var(--tw-ring-inset) 0 0 0 var(--tw-ring-offset-width) var(--tw-ring-offset-color)`,
                        '--tw-ring-shadow': `var(--tw-ring-inset) 0 0 0 calc(3px + var(--tw-ring-offset-width)) var(--tw-ring-color)`,
                        boxShadow: `var(--tw-ring-offset-shadow), var(--tw-ring-shadow), var(--tw-shadow, 0 0 #0000)`,
                        '--tw-ring-color': theme('colors.primary.500'),
                    },
                },

                // Print styles
                '.print\:hidden': {
                    '@media print': {
                        display: 'none !important',
                    },
                },
                '.print\:block': {
                    '@media print': {
                        display: 'block !important',
                    },
                },
            };

            const components = {
                // Button variants
                '.btn': {
                    display: 'inline-flex',
                    alignItems: 'center',
                    justifyContent: 'center',
                    padding: '0.5rem 1rem',
                    fontSize: '0.875rem',
                    fontWeight: '500',
                    borderRadius: theme('borderRadius.button'),
                    transition: 'all 0.2s ease',
                    cursor: 'pointer',
                    border: '1px solid transparent',
                    '&:disabled': {
                        opacity: '0.5',
                        cursor: 'not-allowed',
                    },
                },
                '.btn-primary': {
                    backgroundColor: theme('colors.primary.600'),
                    color: 'white',
                    '&:hover': {
                        backgroundColor: theme('colors.primary.700'),
                    },
                    '&:focus': {
                        ring: '2px',
                        ringColor: theme('colors.primary.500'),
                    },
                },
                '.btn-secondary': {
                    backgroundColor: theme('colors.neutral.100'),
                    color: theme('colors.neutral.700'),
                    '&:hover': {
                        backgroundColor: theme('colors.neutral.200'),
                    },
                },
                '.btn-outline': {
                    backgroundColor: 'transparent',
                    borderColor: theme('colors.neutral.300'),
                    color: theme('colors.neutral.700'),
                    '&:hover': {
                        backgroundColor: theme('colors.neutral.50'),
                    },
                },
                '.btn-ghost': {
                    backgroundColor: 'transparent',
                    color: theme('colors.neutral.700'),
                    '&:hover': {
                        backgroundColor: theme('colors.neutral.100'),
                    },
                },
                '.btn-success': {
                    backgroundColor: theme('colors.success.600'),
                    color: 'white',
                    '&:hover': {
                        backgroundColor: theme('colors.success.700'),
                    },
                },
                '.btn-error': {
                    backgroundColor: theme('colors.error.600'),
                    color: 'white',
                    '&:hover': {
                        backgroundColor: theme('colors.error.700'),
                    },
                },
                '.btn-warning': {
                    backgroundColor: theme('colors.warning.600'),
                    color: 'white',
                    '&:hover': {
                        backgroundColor: theme('colors.warning.700'),
                    },
                },

                // Card components
                '.card': {
                    backgroundColor: 'white',
                    borderRadius: theme('borderRadius.card'),
                    boxShadow: theme('boxShadow.card'),
                    border: `1px solid ${theme('colors.neutral.200')}`,
                },
                '.card-header': {
                    padding: '1rem 1.5rem',
                    borderBottom: `1px solid ${theme('colors.neutral.200')}`,
                },
                '.card-body': {
                    padding: '1.5rem',
                },
                '.card-footer': {
                    padding: '1rem 1.5rem',
                    borderTop: `1px solid ${theme('colors.neutral.200')}`,
                },

                // Badge components
                '.badge': {
                    display: 'inline-flex',
                    alignItems: 'center',
                    padding: '0.25rem 0.5rem',
                    fontSize: '0.75rem',
                    fontWeight: '500',
                    borderRadius: theme('borderRadius.full'),
                    lineHeight: '1',
                },
                '.badge-primary': {
                    backgroundColor: theme('colors.primary.100'),
                    color: theme('colors.primary.800'),
                },
                '.badge-success': {
                    backgroundColor: theme('colors.success.100'),
                    color: theme('colors.success.800'),
                },
                '.badge-warning': {
                    backgroundColor: theme('colors.warning.100'),
                    color: theme('colors.warning.800'),
                },
                '.badge-error': {
                    backgroundColor: theme('colors.error.100'),
                    color: theme('colors.error.800'),
                },
                '.badge-info': {
                    backgroundColor: theme('colors.info.100'),
                    color: theme('colors.info.800'),
                },

                // Alert components
                '.alert': {
                    padding: '1rem',
                    borderRadius: theme('borderRadius.lg'),
                    border: '1px solid',
                },
                '.alert-info': {
                    backgroundColor: theme('colors.info.50'),
                    borderColor: theme('colors.info.200'),
                    color: theme('colors.info.800'),
                },
                '.alert-success': {
                    backgroundColor: theme('colors.success.50'),
                    borderColor: theme('colors.success.200'),
                    color: theme('colors.success.800'),
                },
                '.alert-warning': {
                    backgroundColor: theme('colors.warning.50'),
                    borderColor: theme('colors.warning.200'),
                    color: theme('colors.warning.800'),
                },
                '.alert-error': {
                    backgroundColor: theme('colors.error.50'),
                    borderColor: theme('colors.error.200'),
                    color: theme('colors.error.800'),
                },

                // Form components
                '.form-label': {
                    display: 'block',
                    fontSize: theme('fontSize.sm'),
                    fontWeight: '500',
                    color: theme('colors.neutral.700'),
                    marginBottom: '0.5rem',
                },
                '.form-input': {
                    display: 'block',
                    width: '100%',
                    padding: '0.5rem 0.75rem',
                    fontSize: theme('fontSize.sm'),
                    lineHeight: '1.5',
                    color: theme('colors.neutral.900'),
                    backgroundColor: 'white',
                    border: `1px solid ${theme('colors.neutral.300')}`,
                    borderRadius: theme('borderRadius.input'),
                    transition: 'border-color 0.15s ease-in-out, box-shadow 0.15s ease-in-out',
                    '&:focus': {
                        borderColor: theme('colors.primary.500'),
                        outline: '0',
                        boxShadow: `0 0 0 3px ${theme('colors.primary.100')}`,
                    },
                    '&:disabled': {
                        backgroundColor: theme('colors.neutral.100'),
                        cursor: 'not-allowed',
                    },
                },
                '.form-select': {
                    display: 'block',
                    width: '100%',
                    padding: '0.5rem 2.5rem 0.5rem 0.75rem',
                    fontSize: theme('fontSize.sm'),
                    lineHeight: '1.5',
                    color: theme('colors.neutral.900'),
                    backgroundColor: 'white',
                    backgroundImage: `url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 20 20'%3e%3cpath stroke='%236b7280' stroke-linecap='round' stroke-linejoin='round' stroke-width='1.5' d='M6 8l4 4 4-4'/%3e%3c/svg%3e")`,
                    backgroundRepeat: 'no-repeat',
                    backgroundPosition: 'right 0.5rem center',
                    backgroundSize: '1.5em 1.5em',
                    border: `1px solid ${theme('colors.neutral.300')}`,
                    borderRadius: theme('borderRadius.input'),
                    appearance: 'none',
                    '&:focus': {
                        borderColor: theme('colors.primary.500'),
                        outline: '0',
                        boxShadow: `0 0 0 3px ${theme('colors.primary.100')}`,
                    },
                },
                '.form-checkbox': {
                    width: '1rem',
                    height: '1rem',
                    color: theme('colors.primary.600'),
                    backgroundColor: 'white',
                    border: `1px solid ${theme('colors.neutral.300')}`,
                    borderRadius: theme('borderRadius.sm'),
                    '&:focus': {
                        borderColor: theme('colors.primary.500'),
                        ring: '2px',
                        ringColor: theme('colors.primary.500'),
                    },
                },
                '.form-radio': {
                    width: '1rem',
                    height: '1rem',
                    color: theme('colors.primary.600'),
                    backgroundColor: 'white',
                    border: `1px solid ${theme('colors.neutral.300')}`,
                    borderRadius: '50%',
                    '&:focus': {
                        borderColor: theme('colors.primary.500'),
                        ring: '2px',
                        ringColor: theme('colors.primary.500'),
                    },
                },

                // Table components
                '.table': {
                    width: '100%',
                    borderCollapse: 'collapse',
                },
                '.table th': {
                    padding: '0.75rem 1rem',
                    textAlign: 'left',
                    fontSize: '0.75rem',
                    fontWeight: '500',
                    color: theme('colors.neutral.500'),
                    textTransform: 'uppercase',
                    letterSpacing: '0.05em',
                    borderBottom: `1px solid ${theme('colors.neutral.200')}`,
                },
                '.table td': {
                    padding: '0.75rem 1rem',
                    fontSize: '0.875rem',
                    color: theme('colors.neutral.700'),
                    borderBottom: `1px solid ${theme('colors.neutral.100')}`,
                },
                '.table tr:hover td': {
                    backgroundColor: theme('colors.neutral.50'),
                },
                '.table-striped tbody tr:nth-child(odd)': {
                    backgroundColor: theme('colors.neutral.50'),
                },

                // Avatar components
                '.avatar': {
                    display: 'inline-flex',
                    alignItems: 'center',
                    justifyContent: 'center',
                    borderRadius: '50%',
                    overflow: 'hidden',
                    backgroundColor: theme('colors.neutral.200'),
                },
                '.avatar-xs': {
                    width: '1.5rem',
                    height: '1.5rem',
                    fontSize: '0.75rem',
                },
                '.avatar-sm': {
                    width: '2rem',
                    height: '2rem',
                    fontSize: '0.875rem',
                },
                '.avatar-md': {
                    width: '2.5rem',
                    height: '2.5rem',
                    fontSize: '1rem',
                },
                '.avatar-lg': {
                    width: '3rem',
                    height: '3rem',
                    fontSize: '1.125rem',
                },
                '.avatar-xl': {
                    width: '4rem',
                    height: '4rem',
                    fontSize: '1.5rem',
                },

                // Modal backdrop
                '.modal-backdrop': {
                    position: 'fixed',
                    inset: '0',
                    backgroundColor: 'rgba(0, 0, 0, 0.5)',
                    backdropFilter: 'blur(4px)',
                    zIndex: '50',
                },

                // Modal content
                '.modal-content': {
                    position: 'fixed',
                    top: '50%',
                    left: '50%',
                    transform: 'translate(-50%, -50%)',
                    backgroundColor: 'white',
                    borderRadius: theme('borderRadius.lg'),
                    boxShadow: theme('boxShadow.xl'),
                    zIndex: '50',
                    maxWidth: '90vw',
                    maxHeight: '90vh',
                    overflow: 'auto',
                },

                // Drawer
                '.drawer': {
                    position: 'fixed',
                    top: '0',
                    right: '0',
                    bottom: '0',
                    width: '24rem',
                    backgroundColor: 'white',
                    boxShadow: theme('boxShadow.xl'),
                    zIndex: '40',
                    transform: 'translateX(100%)',
                    transition: 'transform 0.3s ease',
                },
                '.drawer-open': {
                    transform: 'translateX(0)',
                },

                // Toast
                '.toast': {
                    position: 'fixed',
                    bottom: '1rem',
                    right: '1rem',
                    padding: '1rem',
                    backgroundColor: 'white',
                    borderRadius: theme('borderRadius.lg'),
                    boxShadow: theme('boxShadow.xl'),
                    border: `1px solid ${theme('colors.neutral.200')}`,
                    zIndex: '50',
                    maxWidth: '24rem',
                },

                // Progress bar
                '.progress': {
                    width: '100%',
                    height: '0.5rem',
                    backgroundColor: theme('colors.neutral.200'),
                    borderRadius: theme('borderRadius.full'),
                    overflow: 'hidden',
                },
                '.progress-bar': {
                    height: '100%',
                    backgroundColor: theme('colors.primary.600'),
                    borderRadius: 'inherit',
                    transition: 'width 0.3s ease',
                },

                // Loading spinner
                '.spinner': {
                    display: 'inline-block',
                    width: '1rem',
                    height: '1rem',
                    border: '2px solid currentColor',
                    borderRightColor: 'transparent',
                    borderRadius: '50%',
                    animation: 'spin 0.75s linear infinite',
                },
                '.spinner-lg': {
                    width: '2rem',
                    height: '2rem',
                    borderWidth: '3px',
                },
                '.spinner-sm': {
                    width: '0.75rem',
                    height: '0.75rem',
                    borderWidth: '1px',
                },

                // Divider
                '.divider': {
                    height: '1px',
                    backgroundColor: theme('colors.neutral.200'),
                    margin: '1rem 0',
                },
                '.divider-vertical': {
                    width: '1px',
                    height: 'auto',
                    backgroundColor: theme('colors.neutral.200'),
                    margin: '0 1rem',
                },

                // Loading skeleton
                '.skeleton-box': {
                    position: 'relative',
                    overflow: 'hidden',
                    backgroundColor: theme('colors.neutral.200'),
                    '&::after': {
                        position: 'absolute',
                        top: '0',
                        right: '0',
                        bottom: '0',
                        left: '0',
                        transform: 'translateX(-100%)',
                        backgroundImage: `linear-gradient(90deg, rgba(255, 255, 255, 0) 0, rgba(255, 255, 255, 0.2) 20%, rgba(255, 255, 255, 0.5) 60%, rgba(255, 255, 255, 0))`,
                        animation: 'shimmer 2s infinite',
                        content: '""',
                    },
                },
            };

            addUtilities(newUtilities);
            addComponents(components);
        }
    ],

    // Variants configuration
    variants: {
        extend: {
            opacity: ['disabled'],
            cursor: ['disabled'],
            backgroundColor: ['active', 'disabled', 'group-hover', 'group-focus'],
            textColor: ['group-hover', 'group-focus'],
            borderColor: ['focus-within', 'group-hover', 'group-focus'],
            boxShadow: ['focus-within', 'group-hover', 'group-focus'],
            scale: ['group-hover', 'group-focus'],
            translate: ['group-hover', 'group-focus'],
            animation: ['motion-safe', 'motion-reduce'],
            transform: ['hover', 'focus', 'group-hover'],
            transition: ['motion-safe', 'motion-reduce'],
            backdropBlur: ['hover', 'focus'],
            backdropOpacity: ['hover', 'focus'],
            ringWidth: ['focus-visible'],
            ringColor: ['focus-visible'],
        },
    },

    // Core plugins configuration
    corePlugins: {
        preflight: true,
        container: true,
        accessibility: true,
        alignContent: true,
        alignItems: true,
        alignSelf: true,
        animation: true,
        appearance: true,
        backdropBlur: true,
        backdropBrightness: true,
        backdropContrast: true,
        backdropFilter: true,
        backdropGrayscale: true,
        backdropHueRotate: true,
        backdropInvert: true,
        backdropOpacity: true,
        backdropSaturate: true,
        backdropSepia: true,
        backgroundAttachment: true,
        backgroundBlendMode: true,
        backgroundClip: true,
        backgroundColor: true,
        backgroundImage: true,
        backgroundOpacity: true,
        backgroundPosition: true,
        backgroundRepeat: true,
        backgroundSize: true,
        blur: true,
        borderCollapse: true,
        borderColor: true,
        borderOpacity: true,
        borderRadius: true,
        borderStyle: true,
        borderWidth: true,
        boxDecorationBreak: true,
        boxShadow: true,
        boxSizing: true,
        breakAfter: true,
        breakBefore: true,
        breakInside: true,
        brightness: true,
        clear: true,
        columns: true,
        content: true,
        contrast: true,
        cursor: true,
        display: true,
        divideColor: true,
        divideOpacity: true,
        divideStyle: true,
        divideWidth: true,
        dropShadow: true,
        fill: true,
        filter: true,
        flex: true,
        flexBasis: true,
        flexDirection: true,
        flexGrow: true,
        flexShrink: true,
        flexWrap: true,
        float: true,
        fontFamily: true,
        fontSize: true,
        fontSmoothing: true,
        fontStyle: true,
        fontVariantNumeric: true,
        fontWeight: true,
        gap: true,
        gradientColorStops: true,
        grayscale: true,
        gridAutoColumns: true,
        gridAutoFlow: true,
        gridAutoRows: true,
        gridColumn: true,
        gridColumnEnd: true,
        gridColumnStart: true,
        gridRow: true,
        gridRowEnd: true,
        gridRowStart: true,
        gridTemplateColumns: true,
        gridTemplateRows: true,
        height: true,
        hueRotate: true,
        inset: true,
        invert: true,
        isolation: true,
        justifyContent: true,
        justifyItems: true,
        justifySelf: true,
        letterSpacing: true,
        lineHeight: true,
        listStylePosition: true,
        listStyleType: true,
        margin: true,
        maxHeight: true,
        maxWidth: true,
        minHeight: true,
        minWidth: true,
        mixBlendMode: true,
        objectFit: true,
        objectPosition: true,
        opacity: true,
        order: true,
        outline: true,
        overflow: true,
        overscrollBehavior: true,
        padding: true,
        placeContent: true,
        placeItems: true,
        placeSelf: true,
        pointerEvents: true,
        position: true,
        resize: true,
        ringColor: true,
        ringOffsetColor: true,
        ringOffsetWidth: true,
        ringOpacity: true,
        ringWidth: true,
        rotate: true,
        saturate: true,
        scale: true,
        scrollBehavior: true,
        scrollMargin: true,
        scrollPadding: true,
        scrollSnapAlign: true,
        scrollSnapStop: true,
        scrollSnapType: true,
        sepia: true,
        skew: true,
        space: true,
        stroke: true,
        strokeWidth: true,
        tableLayout: true,
        textAlign: true,
        textColor: true,
        textDecoration: true,
        textOpacity: true,
        textOverflow: true,
        textTransform: true,
        transform: true,
        transformOrigin: true,
        transitionDelay: true,
        transitionDuration: true,
        transitionProperty: true,
        transitionTimingFunction: true,
        translate: true,
        userSelect: true,
        verticalAlign: true,
        visibility: true,
        whitespace: true,
        width: true,
        wordBreak: true,
        zIndex: true,
    },
}