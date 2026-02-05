<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=5, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title') | {{ config('app.name', 'DentalCare') }}</title>
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        :root {
            --glass-bg-dark: rgba(15, 23, 42, 0.65);
            --glass-border-dark: rgba(255, 255, 255, 0.05);
            --glass-shadow-dark: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
        }

        body {
            font-family: 'Inter', 'Plus Jakarta Sans', sans-serif;
            background-attachment: fixed;
            background-size: cover;
        }

        .glass-panel {
            background: var(--glass-bg-dark);
            backdrop-filter: blur(24px) saturate(180%);
            -webkit-backdrop-filter: blur(24px) saturate(180%);
            border: 1px solid var(--glass-border-dark);
            box-shadow: var(--glass-shadow-dark);
            border-radius: 32px;
        }

        .gradient-text {
            background: linear-gradient(135deg, #60a5fa 0%, #22d3ee 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .floating-element {
            animation: float 6s ease-in-out infinite;
        }

        @keyframes float {
            0%, 100% { transform: translateY(0px) rotate(0deg); }
            50% { transform: translateY(-20px) rotate(1deg); }
        }
    </style>
</head>
<body class="antialiased min-h-screen bg-gradient-to-br from-gray-950 via-gray-900 to-gray-950 text-white overflow-hidden flex items-center justify-center p-4">
    <!-- Background Elements -->
    <div class="fixed inset-0 -z-10 overflow-hidden pointer-events-none">
        <div class="absolute inset-0 bg-gradient-to-br from-blue-600/10 via-transparent to-cyan-600/5"></div>
        <div class="absolute top-1/4 left-1/4 w-96 h-96 bg-blue-500/10 rounded-full blur-[100px] floating-element"></div>
        <div class="absolute bottom-1/4 right-1/4 w-[500px] h-[500px] bg-cyan-500/10 rounded-full blur-[120px] floating-element" style="animation-delay: -2s;"></div>
    </div>

    <main class="w-full max-w-lg">
        <div class="glass-panel p-8 sm:p-12 text-center relative overflow-hidden">
            <!-- Branding Overlay -->
            <div class="absolute top-0 left-0 w-full h-1 bg-gradient-to-r from-blue-600 to-cyan-500"></div>
            
            <div class="mb-8">
                <div class="relative inline-block">
                    <div class="absolute inset-0 bg-blue-500 rounded-full blur-2xl opacity-20"></div>
                    <div class="relative w-20 h-20 rounded-2xl bg-gradient-to-br from-gray-800 to-gray-900 flex items-center justify-center shadow-2xl border border-white/5 mx-auto mb-6">
                        @yield('icon')
                    </div>
                </div>
                <h1 class="text-6xl font-black mb-4 tracking-tighter">
                    @yield('code')
                </h1>
                <h2 class="text-2xl font-bold dark:text-white mb-4">
                    @yield('title')
                </h2>
                <p class="text-gray-400 max-w-sm mx-auto leading-relaxed">
                    @yield('message')
                </p>
            </div>

            <div class="flex flex-col sm:flex-row items-center justify-center gap-4">
                <a href="{{ url('/') }}" class="w-full sm:w-auto px-8 py-3.5 rounded-xl font-bold text-white bg-gradient-to-r from-blue-600 to-cyan-500 hover:from-blue-700 hover:to-cyan-600 shadow-lg shadow-blue-500/20 transform hover:-translate-y-0.5 transition-all">
                    <i class="fas fa-home mr-2"></i> Back Home
                </a>
                <button onclick="window.history.back()" class="w-full sm:w-auto px-8 py-3.5 rounded-xl font-bold text-gray-300 bg-white/5 hover:bg-white/10 border border-white/10 transition-all">
                    Go Back
                </button>
            </div>

            <div class="mt-12 flex items-center justify-center gap-3">
                <div class="w-8 h-8 bg-gradient-to-br from-blue-600 to-cyan-500 rounded-lg flex items-center justify-center shadow-lg">
                    <i class="fa-solid fa-tooth text-white text-[10px]"></i>
                </div>
                <span class="text-sm font-black tracking-tight">
                    Dental<span class="gradient-text">Care</span>
                </span>
            </div>
        </div>
    </main>
</body>
</html>
