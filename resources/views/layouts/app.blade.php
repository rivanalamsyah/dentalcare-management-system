<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full bg-gray-50 dark:bg-gray-900">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ isset($header) ? trim(strip_tags($header)) . ' - ' : '' }}{{ config('app.name', 'DentalCare') }}</title>
        <meta name="description" content="Professional Dental Clinic Management System for efficient practice administration.">
        <link rel="icon" type="image/png" href="{{ asset('images/logo.png') }}">

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
        
        <!-- Font Awesome -->
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" integrity="sha512-iecdLmaskl7CVkqkXNQ/ZH/XLlvWZOJyj7Yy7tcenmpD1ypASozpmT/E0iPtmFIB46ZmdtAc9eNBvH0H/ZpiBw==" crossorigin="anonymous" referrerpolicy="no-referrer" />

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
            
            /* Content Fade In */
            main {
                opacity: 0;
                transform: translateY(10px);
                transition: opacity 0.4s ease-out, transform 0.4s ease-out;
            }
            main.loaded {
                opacity: 1;
                transform: translateY(0);
            }

            /* Custom Scrollbar for Admin/Doctor/Patient Panel */
            ::-webkit-scrollbar {
                width: 8px;
            }
            ::-webkit-scrollbar-track {
                background: transparent;
            }
            ::-webkit-scrollbar-thumb {
                background: rgba(156, 163, 175, 0.3);
                border-radius: 4px;
            }
            ::-webkit-scrollbar-thumb:hover {
                background: rgba(59, 130, 246, 0.5);
            }
        </style>
    </head>
    <body class="font-sans antialiased h-full scroll-smooth" x-data="{ 
        sidebarOpen: false,
        profileDropdownOpen: false,
        mobileSidebarOpen: false 
    }" @keydown.escape="sidebarOpen = false; profileDropdownOpen = false">
        <div class="min-h-screen flex bg-gray-50 dark:bg-gray-900">
            
            <!-- Mobile sidebar backdrop -->
            <div x-show="sidebarOpen" 
                 x-transition.opacity
                 class="fixed inset-0 bg-gray-900/80 backdrop-blur-sm z-40 lg:hidden" 
                 @click="sidebarOpen = false"
                 x-cloak></div>

            <!-- Mobile sidebar -->
            <div x-show="sidebarOpen" 
                 x-transition:enter="transition ease-in-out duration-300"
                 x-transition:enter-start="-translate-x-full"
                 x-transition:enter-end="translate-x-0"
                 x-transition:leave="transition ease-in-out duration-300"
                 x-transition:leave-start="translate-x-0"
                 x-transition:leave-end="-translate-x-full"
                 class="fixed inset-y-0 left-0 z-50 w-72 bg-slate-900 text-white shadow-2xl lg:hidden flex flex-col border-r border-gray-800"
                 x-cloak>
                <div class="flex items-center justify-between px-6 py-4 border-b border-gray-800 bg-slate-900">
                    <div class="flex items-center gap-3">
                        <img src="{{ asset('images/logo.png') }}" alt="Logo" class="h-8 w-auto">
                        <span class="text-lg font-bold text-white tracking-wide">Dental<span class="text-dental-blue-400">Care</span></span>
                    </div>
                    <button @click="sidebarOpen = false" 
                            class="text-gray-400 hover:text-white transition-colors p-2 rounded-lg hover:bg-slate-800 focus:outline-none focus:ring-2 focus:ring-dental-blue-500">
                        <i class="fas fa-times text-xl"></i>
                    </button>
                </div>
                <div class="flex-1 overflow-y-auto py-4 px-4 scrollbar-thin scrollbar-thumb-gray-700 scrollbar-track-transparent">
                     @include('layouts.sidebar')
                </div>
                <!-- User Profile in Mobile Sidebar -->
                <div class="p-4 border-t border-gray-800 bg-slate-900">
                    <div class="flex items-center gap-3 p-3 rounded-xl bg-slate-800/50 border border-gray-700">
                        <img class="h-10 w-10 rounded-full object-cover border-2 border-gray-600 shadow-md" 
                             src="{{ Auth::user()->profile_photo_url ?? 'https://ui-avatars.com/api/?name='.urlencode(Auth::user()->name).'&background=3b82f6&color=ffffff' }}" 
                             alt="{{ Auth::user()->name }}">
                        <div class="flex-1 min-w-0">
                            <p class="text-sm font-semibold text-white truncate">
                                {{ Auth::user()->name }}
                            </p>
                            <p class="text-xs text-gray-400 truncate">
                                {{ ucfirst(Auth::user()->role) }}
                            </p>
                        </div>
                        <a href="{{ route('profile.edit') }}" 
                           class="p-2 text-gray-400 hover:text-white hover:bg-slate-700 rounded-lg transition-colors">
                            <i class="fas fa-cog"></i>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Desktop sidebar -->
            <div class="hidden lg:fixed lg:inset-y-0 lg:flex lg:w-72 lg:flex-col">
                <div class="flex flex-col flex-grow border-r border-gray-800 bg-slate-900 text-white overflow-y-auto [&::-webkit-scrollbar]:hidden [-ms-overflow-style:none] [scrollbar-width:none]">
                    <div class="flex items-center px-6 h-16 border-b border-gray-800 shrink-0 bg-slate-900 sticky top-0 z-10">
                        <img src="{{ asset('images/logo.png') }}" alt="Logo" class="h-9 w-auto">
                        <span class="ml-3 text-xl font-bold text-white tracking-wide">Dental<span class="text-dental-blue-400">Clinic</span></span>
                    </div>
                    <nav class="flex-1 px-4 py-6 space-y-1">
                        @include('layouts.sidebar')
                    </nav>

                </div>
            </div>

            <!-- Main Content -->
            <div class="lg:pl-72 flex flex-col flex-1 min-h-screen transition-all duration-300">
                <!-- Top Header -->
                <header class="sticky top-0 z-30 flex items-center justify-between h-16 px-4 bg-white/80 dark:bg-gray-900/80 backdrop-blur-md border-b border-gray-200 dark:border-gray-800 sm:px-6 lg:px-8 shadow-sm">
                    <button @click="sidebarOpen = true" 
                            class="text-gray-500 hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-300 focus:outline-none lg:hidden p-2 rounded-md hover:bg-gray-100 dark:hover:bg-gray-800 transition-colors focus:ring-2 focus:ring-dental-blue-500">
                        <i class="fas fa-bars text-xl"> </i>
                    </button>

                    <div class="flex items-center gap-4 ml-auto">
                        <!-- Notifications -->
                        <div class="relative" x-data="{ notificationsOpen: false }">
                            <button @click="notificationsOpen = !notificationsOpen" 
                                    @click.away="notificationsOpen = false"
                                    class="relative p-2 text-gray-400 hover:text-gray-500 dark:text-gray-400 dark:hover:text-gray-300 transition-colors rounded-full hover:bg-gray-100 dark:hover:bg-gray-800 focus:outline-none focus:ring-2 focus:ring-dental-blue-500">
                                <span class="absolute top-2 right-2 h-2 w-2 rounded-full bg-red-500 ring-2 ring-white dark:ring-gray-900 animate-pulse"></span>
                                <i class="far fa-bell text-xl"></i>
                            </button>
                            
                            <!-- Notifications Dropdown -->
                            <div x-show="notificationsOpen" 
                                 x-transition:enter="transition ease-out duration-200"
                                 x-transition:enter-start="transform opacity-0 scale-95"
                                 x-transition:enter-end="transform opacity-100 scale-100"
                                 x-transition:leave="transition ease-in duration-150"
                                 x-transition:leave-start="transform opacity-100 scale-100"
                                 x-transition:leave-end="transform opacity-0 scale-95"
                                 class="absolute right-0 mt-2 w-80 bg-white dark:bg-gray-800 rounded-xl shadow-xl ring-1 ring-black ring-opacity-5 py-2 z-40"
                                 x-cloak>
                                <div class="px-4 py-3 border-b border-gray-100 dark:border-gray-700">
                                    <p class="font-semibold text-gray-900 dark:text-white">Notifications</p>
                                    <p class="text-xs text-gray-500 dark:text-gray-400">You have 3 unread messages</p>
                                </div>
                                <div class="max-h-96 overflow-y-auto">
                                    <!-- Notification items would go here -->
                                </div>
                            </div>
                        </div>

                        <!-- Profile Dropdown -->
                        <div class="relative" x-data="{ profileDropdownOpen: false }">
                            <button @click="profileDropdownOpen = !profileDropdownOpen" 
                                    @click.away="profileDropdownOpen = false"
                                    class="flex items-center gap-3 focus:outline-none group pl-2 py-1 pr-1 rounded-full hover:bg-gray-50 dark:hover:bg-gray-800 transition-all focus:ring-2 focus:ring-dental-blue-500">
                                <span class="hidden md:block text-right">
                                    <p class="text-sm font-semibold text-gray-700 dark:text-gray-200 group-hover:text-dental-blue-600 transition-colors">{{ Auth::user()->name }}</p>
                                    <p class="text-xs text-gray-500 dark:text-gray-400 font-medium">{{ ucfirst(Auth::user()->role) }}</p>
                                </span>
                                <img class="h-9 w-9 rounded-full object-cover border-2 border-white dark:border-gray-700 shadow-sm group-hover:border-dental-blue-200 transition-colors" 
                                     src="{{ Auth::user()->profile_photo_url ?? 'https://ui-avatars.com/api/?name='.urlencode(Auth::user()->name).'&background=3b82f6&color=ffffff' }}" 
                                     alt="{{ Auth::user()->name }}">
                                <i class="fas fa-chevron-down text-xs text-gray-400 transition-transform duration-200 pr-2" 
                                   :class="{'rotate-180': profileDropdownOpen}"></i>
                            </button>
                            
                            <!-- Dropdown Menu -->
                            <div x-show="profileDropdownOpen" 
                                 x-transition:enter="transition ease-out duration-200"
                                 x-transition:enter-start="transform opacity-0 scale-95"
                                 x-transition:enter-end="transform opacity-100 scale-100"
                                 x-transition:leave="transition ease-in duration-150"
                                 x-transition:leave-start="transform opacity-100 scale-100"
                                 x-transition:leave-end="transform opacity-0 scale-95"
                                 class="absolute right-0 mt-3 w-56 bg-white dark:bg-gray-800 rounded-2xl shadow-xl ring-1 ring-black ring-opacity-5 py-2 focus:outline-none z-50"
                                 x-cloak>
                                
                                <div class="px-4 py-3 border-b border-gray-100 dark:border-gray-700 bg-gray-50/50 dark:bg-gray-800/50">
                                    <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Signed in as</p>
                                    <p class="text-sm font-bold text-gray-900 dark:text-white truncate">{{ Auth::user()->name }}</p>
                                </div>

                                <div class="py-1">
                                    <a href="{{ route('profile.edit') }}" 
                                       class="flex items-center px-4 py-2.5 text-sm text-gray-700 dark:text-gray-300 hover:bg-dental-blue-50 dark:hover:bg-dental-blue-900/20 hover:text-dental-blue-700 dark:hover:text-dental-blue-400 transition-colors group"
                                       @click="profileDropdownOpen = false">
                                        <div class="w-8 h-8 rounded-lg bg-gray-100 dark:bg-gray-700 flex items-center justify-center mr-3 group-hover:bg-dental-blue-100 dark:group-hover:bg-dental-blue-900 group-hover:text-dental-blue-600 transition-colors">
                                            <i class="fas fa-user-circle text-gray-500 dark:text-gray-400 group-hover:text-dental-blue-600"></i>
                                        </div>
                                        Profile Settings
                                    </a>
                                </div>
                                
                                <div class="border-t border-gray-100 dark:border-gray-700 my-1"></div>
                                
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" 
                                            class="w-full text-left px-4 py-2.5 text-sm text-red-600 hover:bg-red-50 dark:hover:bg-red-900/20 transition-colors flex items-center group"
                                            @click="profileDropdownOpen = false">
                                        <div class="w-8 h-8 rounded-lg bg-red-50 dark:bg-red-900/30 flex items-center justify-center mr-3 group-hover:bg-red-100 dark:group-hover:bg-red-900/50 transition-colors">
                                            <i class="fas fa-sign-out-alt text-red-500 group-hover:text-red-600"></i>
                                        </div>
                                        Log Out
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </header>

                <!-- Page Content -->
                <main class="flex-1 p-4 sm:p-6 lg:p-8 overflow-y-auto w-full max-w-7xl mx-auto">
                    <!-- Page Header if needed -->
                    @if (isset($header))
                        <div class="mb-8 flex items-center justify-between">
                            <div class="text-2xl font-bold text-gray-900 dark:text-white tracking-tight">
                                {{ $header }}
                            </div>
                        </div>
                    @endif

                    <!-- Flash Messages -->
                    @if (session('success'))
                        <div x-data="{ show: true }" 
                             x-show="show" 
                             x-init="setTimeout(() => show = false, 5000)" 
                             x-transition:leave="transition ease-in duration-300 transform" 
                             x-transition:leave-start="opacity-100 scale-100" 
                             x-transition:leave-end="opacity-0 scale-95" 
                             class="mb-6 p-4 rounded-xl bg-green-50 dark:bg-green-900/30 border border-green-200 dark:border-green-800 text-green-700 dark:text-green-300 flex items-center gap-3 shadow-sm relative" 
                             role="alert">
                            <i class="fas fa-check-circle text-lg shrink-0"></i>
                            <span class="font-medium">{{ session('success') }}</span>
                            <button @click="show = false" 
                                    class="absolute top-4 right-4 text-green-500 hover:text-green-700 focus:outline-none">
                                <i class="fas fa-times"></i>
                            </button>
                        </div>
                    @endif

                    @if (session('error'))
                         <div x-data="{ show: true }" 
                              x-show="show" 
                              x-init="setTimeout(() => show = false, 5000)" 
                              x-transition:leave="transition ease-in duration-300 transform" 
                              x-transition:leave-start="opacity-100 scale-100" 
                              x-transition:leave-end="opacity-0 scale-95" 
                              class="mb-6 p-4 rounded-xl bg-red-50 dark:bg-red-900/30 border border-red-200 dark:border-red-800 text-red-700 dark:text-red-300 flex items-center gap-3 shadow-sm relative" 
                              role="alert">
                            <i class="fas fa-exclamation-circle text-lg shrink-0"></i>
                            <span class="font-medium">{{ session('error') }}</span>
                             <button @click="show = false" 
                                     class="absolute top-4 right-4 text-red-500 hover:text-red-700 focus:outline-none">
                                <i class="fas fa-times"></i>
                            </button>
                        </div>
                    @endif

                    {{ $slot }}
                </main>
            </div>
        </div>

        <style>
            [x-cloak] { display: none !important; }
        </style>
        <script>
            // Initialize NProgress
            NProgress.configure({ showSpinner: true, trickleSpeed: 200 });
            
            // Show progress bar on page load
            window.addEventListener('load', function() {
                NProgress.done();
                const main = document.querySelector('main');
                if (main) {
                    main.classList.add('loaded');
                }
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