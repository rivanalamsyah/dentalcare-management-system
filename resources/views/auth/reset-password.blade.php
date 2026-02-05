<x-guest-layout>
    <!-- Header with Animation -->
    <div class="text-center mb-8">
        <div class="relative inline-block mb-4">
            <div class="absolute inset-0 bg-gradient-to-r from-blue-600 to-cyan-500 rounded-full blur-xl opacity-20"></div>
            <div class="relative w-16 h-16 rounded-2xl bg-gradient-to-br from-gray-50 to-white dark:from-gray-800 dark:to-gray-900 flex items-center justify-center shadow-lg border border-white/10">
                <i class="fas fa-lock-open text-2xl bg-gradient-to-r from-blue-600 to-cyan-500 bg-clip-text text-transparent"></i>
            </div>
        </div>
        
        <h2 class="text-3xl font-bold text-gray-900 dark:text-white mb-2">
            New Password<span class="gradient-text">!</span>
        </h2>
        <p class="text-sm text-gray-500 dark:text-gray-400 max-w-xs mx-auto">
            Set your new secure access code
        </p>
    </div>

    <form method="POST" action="{{ route('password.store') }}" class="space-y-6" id="resetForm">
        @csrf

        <!-- Hidden Token -->
        <input type="hidden" name="token" value="{{ $request->route('token') }}">

        <!-- Email -->
        <div class="group">
            <label for="email" class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2 flex items-center gap-2">
                <i class="fas fa-envelope text-blue-500"></i>
                Email Address
            </label>
            <div class="relative">
                <input id="email" 
                       name="email" 
                       type="email" 
                       required 
                       autofocus 
                       autocomplete="email"
                       placeholder="you@example.com"
                       value="{{ old('email', $request->email) }}"
                       class="block w-full pl-12 pr-4 py-3.5 rounded-xl border border-gray-200 dark:border-gray-700 bg-white/50 dark:bg-gray-800/50 placeholder-gray-400 dark:placeholder-gray-500 text-gray-900 dark:text-white focus:ring-2 focus:ring-blue-500 focus:border-transparent input-glow transition-all duration-300"
                       readonly>
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                    <i class="fas fa-at text-gray-400"></i>
                </div>
            </div>
            @error('email')
                <p class="mt-2 text-sm text-red-600 dark:text-red-400 flex items-center">
                    <i class="fas fa-exclamation-circle mr-2"></i>{{ $message }}
                </p>
            @enderror
        </div>

        <!-- Password -->
        <div class="group">
            <label for="password" class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2 flex items-center gap-2">
                <i class="fas fa-lock text-green-500"></i>
                New Password
                <span class="text-xs font-normal text-gray-500 ml-auto" id="strengthInfo">Enter password</span>
            </label>
            <div class="relative">
                <input id="password" 
                       name="password" 
                       type="password" 
                       required 
                       autocomplete="new-password"
                       placeholder="••••••••"
                       oninput="updatePasswordStrength(this.value)"
                       class="block w-full pl-12 pr-12 py-3.5 rounded-xl border border-gray-200 dark:border-gray-700 bg-white/50 dark:bg-gray-800/50 placeholder-gray-400 dark:placeholder-gray-500 text-gray-900 dark:text-white focus:ring-2 focus:ring-green-500 focus:border-transparent input-glow transition-all duration-300">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                    <i class="fas fa-key text-gray-400 group-focus-within:text-green-500 transition-colors"></i>
                </div>
                <button type="button" class="absolute inset-y-0 right-0 pr-3 flex items-center" onclick="togglePassword('password')">
                    <i class="fas fa-eye text-gray-400 hover:text-gray-600 dark:hover:text-gray-300 cursor-pointer" id="togglePasswordIcon"></i>
                </button>
            </div>
            
            <!-- Strength Indicators -->
            <div class="mt-3 space-y-2">
                <div class="flex items-center justify-between text-xs">
                    <span class="text-gray-500 dark:text-gray-400">Strength</span>
                    <span class="font-medium" id="strengthText">None</span>
                </div>
                <div class="h-2 w-full bg-gray-200 dark:bg-gray-700 rounded-full overflow-hidden">
                    <div id="strengthMeter" class="h-full bg-gradient-to-r from-red-500 via-yellow-500 to-green-500 transition-all duration-500" style="width: 0%"></div>
                </div>
            </div>
            
            @error('password')
                <p class="mt-2 text-sm text-red-600 dark:text-red-400 flex items-center">
                    <i class="fas fa-exclamation-circle mr-2"></i>{{ $message }}
                </p>
            @enderror
        </div>

        <!-- Confirm Password -->
        <div class="group">
            <label for="password_confirmation" class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2 flex items-center gap-2">
                <i class="fas fa-lock text-green-500"></i>
                Confirm Password
            </label>
            <div class="relative">
                <input id="password_confirmation" 
                       name="password_confirmation" 
                       type="password" 
                       required 
                       autocomplete="new-password"
                       placeholder="••••••••"
                       oninput="checkPasswordsMatch()"
                       class="block w-full pl-12 pr-12 py-3.5 rounded-xl border border-gray-200 dark:border-gray-700 bg-white/50 dark:bg-gray-800/50 placeholder-gray-400 dark:placeholder-gray-500 text-gray-900 dark:text-white focus:ring-2 focus:ring-green-500 focus:border-transparent input-glow transition-all duration-300">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                    <i class="fas fa-key text-gray-400 group-focus-within:text-green-500 transition-colors"></i>
                </div>
                <button type="button" class="absolute inset-y-0 right-0 pr-3 flex items-center" onclick="togglePassword('password_confirmation')">
                    <i class="fas fa-eye text-gray-400 hover:text-gray-600 dark:hover:text-gray-300 cursor-pointer" id="toggleConfirmIcon"></i>
                </button>
            </div>
            <div id="matchMessage" class="mt-2 text-sm flex items-center gap-1"></div>
            @error('password_confirmation')
                <p class="mt-2 text-sm text-red-600 dark:text-red-400 flex items-center">
                    <i class="fas fa-exclamation-circle mr-2"></i>{{ $message }}
                </p>
            @enderror
        </div>

        <!-- Submit Button -->
        <button type="submit" 
                id="submitBtn"
                class="w-full py-3.5 px-4 rounded-xl font-bold text-white bg-gradient-to-r from-green-600 to-emerald-500 hover:from-green-700 hover:to-emerald-600 focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-2 dark:focus:ring-offset-gray-900 shadow-lg hover:shadow-xl transform hover:-translate-y-0.5 transition-all duration-300 disabled:opacity-50 disabled:cursor-not-allowed disabled:hover:transform-none disabled:hover:shadow-lg flex items-center justify-center gap-2 group"
                disabled>
            <i class="fas fa-key"></i>
            <span>Reset Password</span>
            <i class="fas fa-arrow-right group-hover:translate-x-1 transition-transform"></i>
        </button>

        <!-- Back to Login -->
        <div class="text-center mt-6">
            <a href="{{ route('login') }}" 
               class="inline-flex items-center gap-2 px-4 py-2.5 rounded-lg font-medium text-gray-700 dark:text-gray-300 hover:text-gray-900 dark:hover:text-white bg-gray-100/50 dark:bg-gray-800/50 hover:bg-gray-200 dark:hover:bg-gray-700/50 transition-all duration-300">
                <i class="fas fa-arrow-left"></i>
                <span>Back to Login</span>
            </a>
        </div>
    </form>

    <!-- Password Tips -->
    <div class="mt-8 p-4 rounded-xl bg-gradient-to-r from-blue-50 to-cyan-50/50 dark:from-blue-900/20 dark:to-cyan-900/20 border border-blue-100 dark:border-blue-800/30">
        <h4 class="text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2 flex items-center gap-2">
            <i class="fas fa-lightbulb text-yellow-500"></i>
            Password Tips
        </h4>
        <ul class="text-xs text-gray-600 dark:text-gray-400 space-y-1">
            <li class="flex items-center gap-2">
                <i class="fas fa-check-circle text-green-500 text-xs"></i>
                Use at least 8 characters
            </li>
            <li class="flex items-center gap-2">
                <i class="fas fa-check-circle text-green-500 text-xs"></i>
                Mix letters, numbers, and symbols
            </li>
            <li class="flex items-center gap-2">
                <i class="fas fa-check-circle text-green-500 text-xs"></i>
                Avoid common words and patterns
            </li>
        </ul>
    </div>

    <script>
        let passwordStrength = 0;
        
        function togglePassword(fieldId) {
            const field = document.getElementById(fieldId);
            const icon = fieldId === 'password' ? 
                document.getElementById('togglePasswordIcon') : 
                document.getElementById('toggleConfirmIcon');
            
            if (field.type === 'password') {
                field.type = 'text';
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
            } else {
                field.type = 'password';
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
            }
        }
        
        function updatePasswordStrength(password) {
            let strength = 0;
            const checks = {
                length: password.length >= 8,
                uppercase: /[A-Z]/.test(password),
                lowercase: /[a-z]/.test(password),
                number: /\d/.test(password),
                special: /[!@#$%^&*(),.?":{}|<>]/.test(password)
            };
            
            strength = Object.values(checks).filter(Boolean).length;
            passwordStrength = strength;
            
            const meter = document.getElementById('strengthMeter');
            const text = document.getElementById('strengthText');
            const info = document.getElementById('strengthInfo');
            
            let width = strength * 20;
            let color = 'from-red-500 via-red-500 to-red-500';
            let strengthText = 'Weak';
            let infoText = 'Add more characters and complexity';
            
            if (strength >= 5) {
                color = 'from-green-500 via-green-500 to-green-500';
                strengthText = 'Excellent';
                infoText = 'Strong password!';
            } else if (strength >= 4) {
                color = 'from-green-400 via-green-400 to-green-400';
                strengthText = 'Strong';
                infoText = 'Good password';
            } else if (strength >= 3) {
                color = 'from-yellow-500 via-yellow-500 to-yellow-500';
                strengthText = 'Fair';
                infoText = 'Could be stronger';
            } else if (strength >= 2) {
                color = 'from-orange-500 via-orange-500 to-orange-500';
                strengthText = 'Weak';
                infoText = 'Needs improvement';
            }
            
            meter.className = `h-full bg-gradient-to-r ${color} transition-all duration-500`;
            meter.style.width = `${width}%`;
            text.textContent = strengthText;
            text.className = `font-medium ${strength >= 4 ? 'text-green-600 dark:text-green-400' : strength >= 3 ? 'text-yellow-600 dark:text-yellow-400' : 'text-red-600 dark:text-red-400'}`;
            info.textContent = infoText;
            
            checkPasswordsMatch();
        }
        
        function checkPasswordsMatch() {
            const password = document.getElementById('password').value;
            const confirm = document.getElementById('password_confirmation').value;
            const message = document.getElementById('matchMessage');
            const submitBtn = document.getElementById('submitBtn');
            
            if (!password) {
                message.innerHTML = '';
                submitBtn.disabled = true;
                return;
            }
            
            if (password === confirm) {
                message.innerHTML = `
                    <i class="fas fa-check-circle text-green-500"></i>
                    <span class="text-green-600 dark:text-green-400">Passwords match</span>
                `;
                // Only enable if password is strong enough (>= 3 strength)
                submitBtn.disabled = passwordStrength < 3;
            } else if (confirm) {
                message.innerHTML = `
                    <i class="fas fa-times-circle text-red-500"></i>
                    <span class="text-red-600 dark:text-red-400">Passwords do not match</span>
                `;
                submitBtn.disabled = true;
            } else {
                message.innerHTML = '';
                submitBtn.disabled = true;
            }
        }
        
        // Initialize
        document.addEventListener('DOMContentLoaded', function() {
            // Auto-focus password field
            document.getElementById('password').focus();
            
            // Add animation to form
            const form = document.getElementById('resetForm');
            form.classList.add('animate-fade-in-up');
        });
    </script>
    
    <style>
        .animate-fade-in-up {
            animation: fadeInUp 0.6s ease-out;
        }
        
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
    </style>
</x-guest-layout>