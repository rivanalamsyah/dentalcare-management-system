<x-guest-layout>
    <!-- Header -->
    <div class="text-center mb-8">
        <div class="relative inline-block mb-4">
            <div class="absolute inset-0 bg-gradient-to-r from-blue-600 to-cyan-500 rounded-full blur-xl opacity-20"></div>
            <div class="relative w-16 h-16 rounded-2xl bg-gradient-to-br from-gray-50 to-white dark:from-gray-800 dark:to-gray-900 flex items-center justify-center shadow-lg border border-white/10">
                <i class="fas fa-user-plus text-2xl bg-gradient-to-r from-blue-600 to-cyan-500 bg-clip-text text-transparent"></i>
            </div>
        </div>
        
        <h2 class="text-3xl font-bold text-gray-900 dark:text-white mb-2">
            Create Account<span class="gradient-text">.</span>
        </h2>
        <p class="text-sm text-gray-500 dark:text-gray-400 max-w-xs mx-auto">
            Join DentalCare community today
        </p>
    </div>

    <!-- Progress Steps -->
    <div class="mb-8">
        <div class="flex items-center justify-between relative">
            <div class="absolute top-1/2 left-0 right-0 h-0.5 bg-gray-200 dark:bg-gray-700 -translate-y-1/2"></div>
            <div class="absolute top-1/2 left-0 h-0.5 bg-gradient-to-r from-blue-500 to-cyan-400 -translate-y-1/2 w-full transition-all duration-500"></div>
            
            <div class="relative z-10 w-8 h-8 rounded-full bg-gradient-to-r from-blue-600 to-cyan-500 flex items-center justify-center shadow-lg">
                <i class="fas fa-user text-xs text-white"></i>
            </div>
            <div class="relative z-10 w-8 h-8 rounded-full bg-gradient-to-r from-blue-400 to-cyan-300 flex items-center justify-center shadow-lg">
                <i class="fas fa-lock text-xs text-white"></i>
            </div>
            <div class="relative z-10 w-8 h-8 rounded-full bg-gray-200 dark:bg-gray-700 flex items-center justify-center">
                <i class="fas fa-check text-xs text-gray-500"></i>
            </div>
        </div>
        <div class="flex justify-between mt-2">
            <span class="text-xs font-medium text-blue-600 dark:text-blue-400">Personal</span>
            <span class="text-xs font-medium text-blue-600 dark:text-blue-400">Security</span>
            <span class="text-xs font-medium text-gray-500">Complete</span>
        </div>
    </div>

    <form method="POST" action="{{ route('register') }}" class="space-y-5" id="registerForm">
        @csrf

        <!-- Name -->
        <div class="group">
            <label for="name" class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2 flex items-center gap-2">
                <i class="fas fa-id-card text-blue-500"></i>
                Full Name
            </label>
            <div class="relative">
                <input id="name" 
                       name="name" 
                       type="text" 
                       required 
                       autofocus 
                       autocomplete="name"
                       placeholder="John Doe"
                       value="{{ old('name') }}"
                       class="block w-full pl-12 pr-4 py-3.5 rounded-xl border border-gray-200 dark:border-gray-700 bg-white/50 dark:bg-gray-800/50 placeholder-gray-400 dark:placeholder-gray-500 text-gray-900 dark:text-white focus:ring-2 focus:ring-blue-500 focus:border-transparent input-glow transition-all duration-300">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                    <i class="fas fa-user text-gray-400 group-focus-within:text-blue-500 transition-colors"></i>
                </div>
            </div>
            @error('name')
                <p class="mt-2 text-sm text-red-600 dark:text-red-400 flex items-center">
                    <i class="fas fa-exclamation-circle mr-2"></i>{{ $message }}
                </p>
            @enderror
        </div>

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
                       autocomplete="email"
                       placeholder="you@example.com"
                       value="{{ old('email') }}"
                       class="block w-full pl-12 pr-4 py-3.5 rounded-xl border border-gray-200 dark:border-gray-700 bg-white/50 dark:bg-gray-800/50 placeholder-gray-400 dark:placeholder-gray-500 text-gray-900 dark:text-white focus:ring-2 focus:ring-blue-500 focus:border-transparent input-glow transition-all duration-300">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                    <i class="fas fa-at text-gray-400 group-focus-within:text-blue-500 transition-colors"></i>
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
                <i class="fas fa-lock text-blue-500"></i>
                Password
                <span class="text-xs font-normal text-gray-500 ml-auto">
                    <span id="strengthText" class="font-medium">Weak</span>
                    <span id="strengthScore" class="ml-1">0/4</span>
                </span>
            </label>
            <div class="relative">
                <input id="password" 
                       name="password" 
                       type="password" 
                       required 
                       autocomplete="new-password"
                       placeholder="••••••••"
                       oninput="checkPasswordStrength(this.value)"
                       class="block w-full pl-12 pr-12 py-3.5 rounded-xl border border-gray-200 dark:border-gray-700 bg-white/50 dark:bg-gray-800/50 placeholder-gray-400 dark:placeholder-gray-500 text-gray-900 dark:text-white focus:ring-2 focus:ring-blue-500 focus:border-transparent input-glow transition-all duration-300">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                    <i class="fas fa-key text-gray-400 group-focus-within:text-blue-500 transition-colors"></i>
                </div>
                <button type="button" class="absolute inset-y-0 right-0 pr-3 flex items-center" onclick="togglePassword('password')">
                    <i class="fas fa-eye text-gray-400 hover:text-gray-600 dark:hover:text-gray-300 cursor-pointer" id="togglePasswordIcon"></i>
                </button>
            </div>
            
            <!-- Password Strength Meter -->
            <div class="mt-2">
                <div class="h-1.5 w-full bg-gray-200 dark:bg-gray-700 rounded-full overflow-hidden">
                    <div id="strengthMeter" class="h-full bg-gradient-to-r from-red-500 via-yellow-500 to-green-500 transition-all duration-500" style="width: 0%"></div>
                </div>
                <div class="mt-2 grid grid-cols-2 gap-2 text-xs">
                    <span class="text-gray-500 dark:text-gray-400 flex items-center gap-1">
                        <i class="fas fa-check-circle text-green-500 opacity-0" id="lengthCheck"></i>
                        8+ characters
                    </span>
                    <span class="text-gray-500 dark:text-gray-400 flex items-center gap-1">
                        <i class="fas fa-check-circle text-green-500 opacity-0" id="uppercaseCheck"></i>
                        Uppercase
                    </span>
                    <span class="text-gray-500 dark:text-gray-400 flex items-center gap-1">
                        <i class="fas fa-check-circle text-green-500 opacity-0" id="numberCheck"></i>
                        Number
                    </span>
                    <span class="text-gray-500 dark:text-gray-400 flex items-center gap-1">
                        <i class="fas fa-check-circle text-green-500 opacity-0" id="specialCheck"></i>
                        Special char
                    </span>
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
                <i class="fas fa-lock text-blue-500"></i>
                Confirm Password
            </label>
            <div class="relative">
                <input id="password_confirmation" 
                       name="password_confirmation" 
                       type="password" 
                       required 
                       autocomplete="new-password"
                       placeholder="••••••••"
                       oninput="checkPasswordMatch()"
                       class="block w-full pl-12 pr-12 py-3.5 rounded-xl border border-gray-200 dark:border-gray-700 bg-white/50 dark:bg-gray-800/50 placeholder-gray-400 dark:placeholder-gray-500 text-gray-900 dark:text-white focus:ring-2 focus:ring-blue-500 focus:border-transparent input-glow transition-all duration-300">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                    <i class="fas fa-key text-gray-400 group-focus-within:text-blue-500 transition-colors"></i>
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

        <!-- Terms Agreement -->
        <div class="mt-6">
            <label class="flex items-start gap-3 cursor-pointer group select-none">
                <div class="relative mt-0.5">
                    <input type="checkbox" 
                           id="terms" 
                           name="terms" 
                           required
                           class="sr-only peer">
                    <div class="w-5 h-5 rounded border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-800 peer-checked:border-blue-500 peer-checked:bg-blue-500 transition-all duration-300 flex items-center justify-center">
                        <i class="fas fa-check text-xs text-white opacity-0 peer-checked:opacity-100 transition-opacity"></i>
                    </div>
                </div>
                <span class="text-sm text-gray-700 dark:text-gray-300">
                    I agree to the 
                    <a href="#" class="text-blue-600 dark:text-blue-400 hover:underline font-medium">Terms of Service</a> 
                    and 
                    <a href="#" class="text-blue-600 dark:text-blue-400 hover:underline font-medium">Privacy Policy</a>
                </span>
            </label>
        </div>

        <!-- Submit Button -->
        <button type="submit" 
                id="submitBtn"
                class="w-full py-3.5 px-4 rounded-xl font-bold text-white bg-gradient-to-r from-blue-600 to-cyan-500 hover:from-blue-700 hover:to-cyan-600 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 dark:focus:ring-offset-gray-900 shadow-lg hover:shadow-xl transform hover:-translate-y-0.5 transition-all duration-300 disabled:opacity-50 disabled:cursor-not-allowed disabled:hover:transform-none disabled:hover:shadow-lg flex items-center justify-center gap-2"
                disabled>
            <i class="fas fa-user-plus"></i>
            <span>Create Account</span>
            <i class="fas fa-arrow-right group-hover:translate-x-1 transition-transform"></i>
        </button>

        <!-- Login Link -->
        <div class="text-center mt-6">
            <p class="text-sm text-gray-600 dark:text-gray-400">
                Already have an account?
                <a href="{{ route('login') }}" class="font-bold text-blue-600 dark:text-blue-400 hover:text-blue-500 dark:hover:text-blue-300 hover:underline transition-colors ml-1">
                    Sign In
                </a>
            </p>
        </div>
    </form>

    <!-- Security Note -->
    <div class="mt-8 p-4 rounded-xl bg-gradient-to-r from-green-50 to-emerald-50/50 dark:from-green-900/20 dark:to-emerald-900/20 border border-green-100 dark:border-green-800/30">
        <div class="flex items-start gap-3">
            <i class="fas fa-shield-check text-green-500 dark:text-green-400 mt-0.5"></i>
            <div>
                <p class="text-sm font-medium text-gray-700 dark:text-gray-300">
                    Your Security Matters
                </p>
                <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">
                    We use bank-level encryption and never store your password in plain text
                </p>
            </div>
        </div>
    </div>

    <script>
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

        function checkPasswordStrength(password) {
            let strength = 0;
            const checks = {
                length: password.length >= 8,
                uppercase: /[A-Z]/.test(password),
                number: /\d/.test(password),
                special: /[!@#$%^&*(),.?":{}|<>]/.test(password)
            };

            // Update check icons
            Object.keys(checks).forEach(key => {
                const checkIcon = document.getElementById(`${key}Check`);
                if (checks[key]) {
                    checkIcon.classList.remove('opacity-0');
                    checkIcon.classList.add('opacity-100');
                    strength++;
                } else {
                    checkIcon.classList.remove('opacity-100');
                    checkIcon.classList.add('opacity-0');
                }
            });

            // Update strength meter and text
            const meter = document.getElementById('strengthMeter');
            const text = document.getElementById('strengthText');
            const score = document.getElementById('strengthScore');
            
            let width = strength * 25;
            let color = 'from-red-500 via-red-500 to-red-500';
            let strengthText = 'Weak';
            
            if (strength >= 4) {
                color = 'from-green-500 via-green-500 to-green-500';
                strengthText = 'Strong';
            } else if (strength >= 3) {
                color = 'from-green-500 via-green-500 to-green-500';
                strengthText = 'Good';
            } else if (strength >= 2) {
                color = 'from-yellow-500 via-yellow-500 to-yellow-500';
                strengthText = 'Fair';
            }
            
            meter.className = `h-full bg-gradient-to-r ${color} transition-all duration-500`;
            meter.style.width = `${width}%`;
            text.textContent = strengthText;
            score.textContent = `${strength}/4`;
            
            checkPasswordMatch();
        }

        function checkPasswordMatch() {
            const password = document.getElementById('password').value;
            const confirm = document.getElementById('password_confirmation').value;
            const message = document.getElementById('matchMessage');
            const submitBtn = document.getElementById('submitBtn');
            
            if (!password || !confirm) {
                message.innerHTML = '';
                submitBtn.disabled = true;
                return;
            }
            
            if (password === confirm) {
                message.innerHTML = `
                    <i class="fas fa-check-circle text-green-500"></i>
                    <span class="text-green-600 dark:text-green-400">Passwords match</span>
                `;
                submitBtn.disabled = false;
            } else {
                message.innerHTML = `
                    <i class="fas fa-times-circle text-red-500"></i>
                    <span class="text-red-600 dark:text-red-400">Passwords do not match</span>
                `;
                submitBtn.disabled = true;
            }
        }

        // Initialize form validation
        document.addEventListener('DOMContentLoaded', function() {
            const termsCheckbox = document.getElementById('terms');
            const submitBtn = document.getElementById('submitBtn');
            
            termsCheckbox.addEventListener('change', function() {
                const password = document.getElementById('password').value;
                const confirm = document.getElementById('password_confirmation').value;
                const isPasswordMatch = password && confirm && password === confirm;
                
                submitBtn.disabled = !(this.checked && isPasswordMatch);
            });
            
            // Real-time validation
            ['password', 'password_confirmation'].forEach(id => {
                document.getElementById(id).addEventListener('input', function() {
                    const termsChecked = document.getElementById('terms').checked;
                    checkPasswordMatch();
                    
                    if (termsChecked) {
                        const password = document.getElementById('password').value;
                        const confirm = document.getElementById('password_confirmation').value;
                        submitBtn.disabled = !(password && confirm && password === confirm);
                    }
                });
            });
        });
    </script>
</x-guest-layout>