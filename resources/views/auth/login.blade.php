<x-guest-layout>
    <!-- Animated Header -->
    <div class="text-center mb-8">
        <div class="relative inline-block mb-4">
            <div class="absolute inset-0 bg-gradient-to-r from-blue-600 to-cyan-500 rounded-full blur-xl opacity-20"></div>
            <div class="relative w-16 h-16 rounded-2xl bg-gradient-to-br from-gray-50 to-white dark:from-gray-800 dark:to-gray-900 flex items-center justify-center shadow-lg border border-white/10">
                <i class="fas fa-user-md text-2xl bg-gradient-to-r from-blue-600 to-cyan-500 bg-clip-text text-transparent"></i>
            </div>
        </div>
        
        <h2 class="text-3xl font-bold text-gray-900 dark:text-white mb-2">
            Welcome Back<span class="gradient-text">!</span>
        </h2>
        <p class="text-sm text-gray-500 dark:text-gray-400 max-w-xs mx-auto">
            Sign in to access your dashboard
        </p>
    </div>

    <!-- Session Status -->
    <x-auth-session-status class="mb-6 p-4 rounded-xl bg-gradient-to-r from-blue-50 to-cyan-50 dark:from-blue-900/20 dark:to-cyan-900/20 border border-blue-100 dark:border-blue-800/30 text-blue-700 dark:text-blue-300 text-sm font-medium" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" class="space-y-6" id="loginForm">
        @csrf

        <!-- Email Address -->
        <div class="group">
            <div class="flex items-center justify-between mb-2">
                <label for="email" class="block text-sm font-semibold text-gray-700 dark:text-gray-300 group-focus-within:text-blue-600 dark:group-focus-within:text-blue-400 transition-colors">
                    <i class="fas fa-envelope mr-2"></i>Email Address
                </label>
                <span class="text-xs text-gray-400">Required</span>
            </div>
            <div class="relative">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                    <i class="fas fa-at text-gray-400 group-focus-within:text-blue-500 transition-colors"></i>
                </div>
                <input id="email" 
                       name="email" 
                       type="email" 
                       required 
                       autofocus 
                       autocomplete="email"
                       placeholder="you@example.com"
                       value="{{ old('email') }}"
                       class="block w-full pl-10 pr-4 py-3.5 rounded-xl border border-gray-200 dark:border-gray-700 bg-white/50 dark:bg-gray-800/50 placeholder-gray-400 dark:placeholder-gray-500 text-gray-900 dark:text-white focus:ring-2 focus:ring-blue-500 focus:border-transparent input-glow transition-all duration-300">
            </div>
            @error('email')
                <p class="mt-2 text-sm text-red-600 dark:text-red-400 flex items-center">
                    <i class="fas fa-exclamation-circle mr-2"></i>{{ $message }}
                </p>
            @enderror
        </div>

        <!-- Password -->
        <div class="group">
            <div class="flex items-center justify-between mb-2">
                <label for="password" class="block text-sm font-semibold text-gray-700 dark:text-gray-300 group-focus-within:text-blue-600 dark:group-focus-within:text-blue-400 transition-colors">
                    <i class="fas fa-lock mr-2"></i>Password
                </label>
                @if (Route::has('password.request'))
                    <a href="{{ route('password.request') }}" class="text-xs font-medium text-blue-600 dark:text-blue-400 hover:text-blue-500 dark:hover:text-blue-300 transition-colors hover:underline">
                        Forgot password?
                    </a>
                @endif
            </div>
            <div class="relative">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                    <i class="fas fa-key text-gray-400 group-focus-within:text-blue-500 transition-colors"></i>
                </div>
                <input id="password" 
                       name="password" 
                       type="password" 
                       required 
                       autocomplete="current-password"
                       placeholder="••••••••"
                       class="block w-full pl-10 pr-12 py-3.5 rounded-xl border border-gray-200 dark:border-gray-700 bg-white/50 dark:bg-gray-800/50 placeholder-gray-400 dark:placeholder-gray-500 text-gray-900 dark:text-white focus:ring-2 focus:ring-blue-500 focus:border-transparent input-glow transition-all duration-300">
                <button type="button" class="absolute inset-y-0 right-0 pr-3 flex items-center" onclick="togglePassword()">
                    <i class="fas fa-eye text-gray-400 hover:text-gray-600 dark:hover:text-gray-300 cursor-pointer" id="toggleIcon"></i>
                </button>
            </div>
            @error('password')
                <p class="mt-2 text-sm text-red-600 dark:text-red-400 flex items-center">
                    <i class="fas fa-exclamation-circle mr-2"></i>{{ $message }}
                </p>
            @enderror
        </div>

        <!-- Remember Me -->
        <div class="flex items-center">
            <label class="flex items-center cursor-pointer group select-none">
                <div class="relative">
                    <input type="checkbox" 
                           id="remember_me" 
                           name="remember" 
                           class="sr-only peer">
                    <div class="w-5 h-5 rounded border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-800 peer-checked:border-blue-500 peer-checked:bg-blue-500 transition-all duration-300 flex items-center justify-center">
                        <i class="fas fa-check text-xs text-white opacity-0 peer-checked:opacity-100 transition-opacity"></i>
                    </div>
                </div>
                <span class="ml-2 text-sm text-gray-700 dark:text-gray-300 group-hover:text-gray-900 dark:group-hover:text-white transition-colors">
                    Keep me signed in
                </span>
            </label>
        </div>

        <!-- Submit Button -->
        <button type="submit" 
                class="w-full py-3.5 px-4 rounded-xl font-bold text-white bg-gradient-to-r from-blue-600 to-cyan-500 hover:from-blue-700 hover:to-cyan-600 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 dark:focus:ring-offset-gray-900 shadow-lg hover:shadow-xl transform hover:-translate-y-0.5 transition-all duration-300 flex items-center justify-center gap-2">
            <i class="fas fa-sign-in-alt"></i>
            <span>Sign In</span>
            <i class="fas fa-arrow-right group-hover:translate-x-1 transition-transform" id="submitArrow"></i>
        </button>

        <!-- Divider -->
        <div class="relative">
            <div class="absolute inset-0 flex items-center">
                <div class="w-full border-t border-gray-200 dark:border-gray-700"></div>
            </div>
            <div class="relative flex justify-center text-sm">
                <span class="px-2 bg-transparent text-gray-500 dark:text-gray-400">
                    Don't have an account?
                </span>
            </div>
        </div>

        <!-- Register Link -->
        <div class="text-center">
            <a href="{{ route('register') }}" 
               class="inline-flex items-center gap-2 px-6 py-3 rounded-xl font-medium text-gray-700 dark:text-gray-300 bg-gray-100 dark:bg-gray-800 hover:bg-gray-200 dark:hover:bg-gray-700 transition-all duration-300 hover:shadow-md">
                <i class="fas fa-user-plus"></i>
                <span>Create New Account</span>
                <i class="fas fa-arrow-right text-sm"></i>
            </a>
        </div>
    </form>

    <!-- Additional Info -->
    <div class="mt-8 p-4 rounded-xl bg-gradient-to-r from-gray-50 to-gray-100/50 dark:from-gray-800/30 dark:to-gray-900/30 border border-gray-200 dark:border-gray-700">
        <div class="flex items-start gap-3">
            <i class="fas fa-shield-alt text-blue-500 dark:text-blue-400 mt-0.5"></i>
            <div>
                <p class="text-sm font-medium text-gray-700 dark:text-gray-300">
                    Secure Login
                </p>
                <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">
                    Your data is protected with 256-bit SSL encryption
                </p>
            </div>
        </div>
    </div>

    <script>
        function togglePassword() {
            const passwordInput = document.getElementById('password');
            const toggleIcon = document.getElementById('toggleIcon');
            
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                toggleIcon.classList.remove('fa-eye');
                toggleIcon.classList.add('fa-eye-slash');
            } else {
                passwordInput.type = 'password';
                toggleIcon.classList.remove('fa-eye-slash');
                toggleIcon.classList.add('fa-eye');
            }
        }

        // Form interaction enhancements
        document.addEventListener('DOMContentLoaded', function() {
            const form = document.getElementById('loginForm');
            const submitArrow = document.getElementById('submitArrow');
            
            form.addEventListener('submit', function(e) {
                submitArrow.classList.add('animate-pulse');
            });
            
            // Add input validation styles
            const inputs = form.querySelectorAll('input');
            inputs.forEach(input => {
                input.addEventListener('input', function() {
                    if (this.value) {
                        this.parentElement.classList.add('has-value');
                    } else {
                        this.parentElement.classList.remove('has-value');
                    }
                });
                
                // Add focus styles
                input.addEventListener('focus', function() {
                    this.parentElement.parentElement.classList.add('focused');
                });
                
                input.addEventListener('blur', function() {
                    this.parentElement.parentElement.classList.remove('focused');
                });
            });
        });
    </script>

    <style>
        .group.focused .absolute i {
            transform: scale(1.1);
            transition: transform 0.2s;
        }
        
        input:not(:placeholder-shown) {
            background: rgba(255, 255, 255, 0.6) !important;
        }
        
        .dark input:not(:placeholder-shown) {
            background: rgba(30, 41, 59, 0.7) !important;
        }
    </style>
</x-guest-layout>