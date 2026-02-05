<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full bg-gray-50 dark:bg-gray-900">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'DentalCare') }}</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo.png') }}">

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- Alpine.js -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- NProgress -->
    <link href="https://unpkg.com/nprogress@0.2.0/nprogress.css" rel="stylesheet">
    <script src="https://unpkg.com/nprogress@0.2.0/nprogress.js"></script>

    <style>
        #nprogress .bar {
            background: #3b82f6 !important;
            height: 3px !important;
        }
        #nprogress .spinner-icon {
            border-top-color: #3b82f6 !important;
            border-left-color: #3b82f6 !important;
        }
    </style>
</head>
<body class="font-sans antialiased text-gray-900 bg-gray-50 dark:bg-gray-900">
    <div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0 relative overflow-hidden">
        
        <!-- Background Pattern -->
        <div class="absolute inset-0 z-0">
             <div class="absolute inset-0 bg-[url('https://grainy-gradients.vercel.app/noise.svg')] opacity-20"></div>
             <div class="absolute top-0 -left-4 w-72 h-72 bg-dental-blue-400 rounded-full mix-blend-multiply filter blur-xl opacity-20 animate-blob"></div>
             <div class="absolute top-0 -right-4 w-72 h-72 bg-teal-400 rounded-full mix-blend-multiply filter blur-xl opacity-20 animate-blob animation-delay-2000"></div>
             <div class="absolute -bottom-8 left-20 w-72 h-72 bg-purple-400 rounded-full mix-blend-multiply filter blur-xl opacity-20 animate-blob animation-delay-4000"></div>
        </div>

        <div class="w-full sm:max-w-md mt-6 px-8 py-10 bg-white/80 dark:bg-gray-800/80 backdrop-blur-xl shadow-2xl overflow-hidden sm:rounded-3xl z-10 border border-white/20 dark:border-gray-700 transform transition-all hover:scale-[1.005]">
            <!-- Header -->
            <div class="flex flex-col items-center mb-8">
                <a href="/" class="flex items-center gap-3 mb-2">
                    <img src="{{ asset('images/logo.png') }}" class="w-12 h-12" alt="Logo">
                </a>
                <h2 class="text-2xl font-bold text-gray-900 dark:text-white tracking-tight">
                    Welcome Back
                </h2>
                <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">
                    Sign in to manage your dental practice
                </p>
            </div>

            <div class="space-y-6">
                {{ $slot }}
            </div>
        </div>

        <!-- Footer -->
        <div class="mt-8 text-center text-xs text-gray-500 dark:text-gray-400 z-10">
            <p>&copy; {{ date('Y') }} {{ config('app.name', 'DentalCare') }}. All rights reserved.</p>
            <div class="mt-2 space-x-4">
                <a href="#" class="hover:text-dental-blue-600 transition-colors">Privacy Policy</a>
                <a href="#" class="hover:text-dental-blue-600 transition-colors">Terms of Service</a>
            </div>
        </div>
    </div>

    <style>
        .animate-blob {
            animation: blob 7s infinite;
        }
        .animation-delay-2000 {
            animation-delay: 2s;
        }
        .animation-delay-4000 {
            animation-delay: 4s;
        }
        @keyframes blob {
            0% { transform: translate(0px, 0px) scale(1); }
            33% { transform: translate(30px, -50px) scale(1.1); }
            66% { transform: translate(-20px, 20px) scale(0.9); }
            100% { transform: translate(0px, 0px) scale(1); }
        }
        [x-cloak] { display: none !important; }
    </style>
    <script>
        // Initialize NProgress
        NProgress.configure({ showSpinner: true, trickleSpeed: 200 });
        
        // Show progress bar on page load
        window.addEventListener('load', function() {
            NProgress.done();
        });

        // Show progress bar on link clicks
        document.querySelectorAll('a').forEach(link => {
            link.addEventListener('click', function(e) {
                const href = this.getAttribute('href');
                if (href && !href.startsWith('#') && !href.startsWith('javascript:') && this.target !== '_blank') {
                    NProgress.start();
                }
            });
        });

        // Start progress bar on beforeunload
        window.addEventListener('beforeunload', function() {
            NProgress.start();
        });
    </script>
</body>
</html>