<x-guest-layout>
    <!-- Animated Header -->
    <div class="text-center mb-8">
        <div class="relative inline-block mb-4">
            <div class="absolute inset-0 bg-gradient-to-r from-blue-600 to-cyan-500 rounded-full blur-xl opacity-20"></div>
            <div class="relative w-16 h-16 rounded-2xl bg-gradient-to-br from-gray-50 to-white dark:from-gray-800 dark:to-gray-900 flex items-center justify-center shadow-lg border border-white/10">
                <i class="fas fa-key text-2xl bg-gradient-to-r from-blue-600 to-cyan-500 bg-clip-text text-transparent"></i>
            </div>
        </div>
        
        <h2 class="text-3xl font-bold text-gray-900 dark:text-white mb-2">
            Reset Password<span class="gradient-text">?</span>
        </h2>
        <p class="text-sm text-gray-500 dark:text-gray-400 max-w-xs mx-auto">
            We'll send a recovery link to your email
        </p>
    </div>

    <!-- Session Status -->
    <x-auth-session-status class="mb-6 p-4 rounded-2xl bg-gradient-to-r from-blue-50/80 to-purple-50/80 dark:from-blue-900/20 dark:to-purple-900/20 border border-blue-100 dark:border-blue-800/30 text-blue-700 dark:text-blue-300 text-sm font-medium backdrop-blur-sm" :status="session('status')" />

    <!-- Main Form -->
    <div class="space-y-6">
        <form method="POST" action="{{ route('password.email') }}" class="space-y-6" id="forgotForm">
            @csrf

            <!-- Email Input with Floating Label -->
            <div class="relative group">
                <div class="absolute -inset-0.5 bg-gradient-to-r from-blue-500 to-purple-500 rounded-2xl blur opacity-0 group-hover:opacity-20 transition duration-500"></div>
                <div class="relative">
                    <label for="email" class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2 ml-1">
                        <i class="fas fa-envelope mr-2 text-blue-500"></i>
                        Email Address
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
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
                               class="block w-full pl-12 pr-4 py-4 rounded-xl border-2 border-gray-200/50 dark:border-gray-700/50 bg-white/60 dark:bg-gray-800/60 placeholder-gray-400 dark:placeholder-gray-500 text-gray-900 dark:text-white focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 focus:ring-offset-2 dark:focus:ring-offset-gray-900 transition-all duration-300 backdrop-blur-sm">
                    </div>
                    @error('email')
                        <div class="mt-3 p-3 rounded-lg bg-red-50/80 dark:bg-red-900/20 border border-red-100 dark:border-red-800/30">
                            <p class="text-sm text-red-600 dark:text-red-400 flex items-center">
                                <i class="fas fa-exclamation-circle mr-2"></i>{{ $message }}
                            </p>
                        </div>
                    @enderror
                </div>
            </div>

            <!-- Submit Button with Loading State -->
            <button type="submit" 
                    id="submitBtn"
                    class="w-full py-4 px-6 rounded-xl font-bold text-white bg-gradient-to-r from-blue-600 to-purple-600 hover:from-blue-700 hover:to-purple-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 dark:focus:ring-offset-gray-900 shadow-lg hover:shadow-xl transform hover:-translate-y-0.5 active:translate-y-0 transition-all duration-300 group relative overflow-hidden">
                <!-- Shine effect -->
                <div class="absolute inset-0 translate-x-[-100%] bg-gradient-to-r from-transparent via-white/20 to-transparent group-hover:translate-x-[100%] transition-transform duration-1000"></div>
                
                <span class="relative flex items-center justify-center gap-3">
                    <i class="fas fa-paper-plane"></i>
                    <span>Send Reset Link</span>
                    <i class="fas fa-arrow-right group-hover:translate-x-1 transition-transform"></i>
                </span>
                
                <!-- Loading Spinner -->
                <div id="loadingSpinner" class="absolute inset-0 hidden items-center justify-center bg-gradient-to-r from-blue-600 to-purple-600 rounded-xl">
                    <div class="w-6 h-6 border-2 border-white border-t-transparent rounded-full animate-spin"></div>
                </div>
            </button>

            <!-- Back to Login -->
            <div class="text-center pt-4">
                <a href="{{ route('login') }}" 
                   class="inline-flex items-center gap-2 px-4 py-2.5 rounded-lg font-medium text-gray-700 dark:text-gray-300 hover:text-gray-900 dark:hover:text-white bg-gray-100/50 dark:bg-gray-800/50 hover:bg-gray-200 dark:hover:bg-gray-700/50 transition-all duration-300 group">
                    <i class="fas fa-arrow-left group-hover:-translate-x-0.5 transition-transform"></i>
                    <span>Back to Login</span>
                </a>
            </div>
        </form>

        <!-- Additional Information -->
        <div class="mt-8 pt-6 border-t border-gray-200/50 dark:border-gray-700/50">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 text-center">
                <div class="p-3 rounded-lg bg-gradient-to-b from-gray-50 to-gray-100/30 dark:from-gray-800/30 dark:to-gray-900/30">
                    <i class="fas fa-shield-alt text-blue-500 text-lg mb-2"></i>
                    <p class="text-xs font-medium text-gray-700 dark:text-gray-300">Secure</p>
                    <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">256-bit encryption</p>
                </div>
                <div class="p-3 rounded-lg bg-gradient-to-b from-gray-50 to-gray-100/30 dark:from-gray-800/30 dark:to-gray-900/30">
                    <i class="fas fa-clock text-purple-500 text-lg mb-2"></i>
                    <p class="text-xs font-medium text-gray-700 dark:text-gray-300">Fast</p>
                    <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">Instant delivery</p>
                </div>
                <div class="p-3 rounded-lg bg-gradient-to-b from-gray-50 to-gray-100/30 dark:from-gray-800/30 dark:to-gray-900/30">
                    <i class="fas fa-history text-cyan-500 text-lg mb-2"></i>
                    <p class="text-xs font-medium text-gray-700 dark:text-gray-300">24h Valid</p>
                    <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">Link expires in 24 hours</p>
                </div>
        </div>
    </div>

    <!-- FAQ Section -->
    <div class="mt-8 w-full max-w-md">
        <div class="p-4 rounded-2xl bg-gradient-to-r from-gray-50/50 to-gray-100/30 dark:from-gray-800/30 dark:to-gray-900/30 backdrop-blur-sm border border-gray-200/50 dark:border-gray-700/50">
            <h4 class="text-sm font-semibold text-gray-700 dark:text-gray-300 mb-3 flex items-center gap-2">
                <i class="fas fa-question-circle text-blue-500"></i>
                Need Help?
            </h4>
            <div class="space-y-3">
                <details class="group">
                    <summary class="flex items-center justify-between cursor-pointer text-sm text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-gray-300">
                        <span>Didn't receive the email?</span>
                        <i class="fas fa-chevron-down group-open:rotate-180 transition-transform"></i>
                    </summary>
                    <p class="mt-2 text-xs text-gray-500 dark:text-gray-400 pl-4">
                        Check your spam folder or try resending after 5 minutes.
                    </p>
                </details>
                <details class="group">
                    <summary class="flex items-center justify-between cursor-pointer text-sm text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-gray-300">
                        <span>Using a different email?</span>
                        <i class="fas fa-chevron-down group-open:rotate-180 transition-transform"></i>
                    </summary>
                    <p class="mt-2 text-xs text-gray-500 dark:text-gray-400 pl-4">
                        Contact support if you no longer have access to your registered email.
                    </p>
                </details>
            </div>
        </div>
    </div>

    <script>
        // Form submission with loading state
        document.addEventListener('DOMContentLoaded', function() {
            const form = document.getElementById('forgotForm');
            const submitBtn = document.getElementById('submitBtn');
            const loadingSpinner = document.getElementById('loadingSpinner');
            
            form.addEventListener('submit', function(e) {
                // Only show loading if form is valid
                if (form.checkValidity()) {
                    submitBtn.disabled = true;
                    loadingSpinner.classList.remove('hidden');
                    loadingSpinner.classList.add('flex');
                    
                    // Add a small delay for UX
                    setTimeout(() => {
                        // Form will submit normally after showing loading state
                    }, 1500);
                }
            });
            
            // Add input validation feedback
            const emailInput = document.getElementById('email');
            emailInput.addEventListener('input', function() {
                const isValid = this.checkValidity();
                if (this.value) {
                    if (isValid) {
                        this.classList.remove('border-red-300');
                        this.classList.add('border-green-300');
                    } else {
                        this.classList.remove('border-green-300');
                        this.classList.add('border-red-300');
                    }
                } else {
                    this.classList.remove('border-red-300', 'border-green-300');
                }
            });
            
            // Add floating animation to elements
            const elements = document.querySelectorAll('.glass-panel, .relative.inline-block');
            elements.forEach((el, index) => {
                el.style.animationDelay = `${index * 0.1}s`;
                el.classList.add('animate-float-in');
            });
        });
        
        // Animation styles
        const style = document.createElement('style');
        style.textContent = `
            .animate-spin-slow {
                animation: spin 8s linear infinite;
            }
            
            @keyframes spin {
                from { transform: rotate(0deg); }
                to { transform: rotate(360deg); }
            }
            
            .animate-float-in {
                animation: floatIn 0.6s ease-out forwards;
                opacity: 0;
                transform: translateY(20px);
            }
            
            @keyframes floatIn {
                to {
                    opacity: 1;
                    transform: translateY(0);
                }
            }
            
            /* Smooth transitions for details element */
            details[open] summary ~ * {
                animation: sweep 0.3s ease-in-out;
            }
            
            @keyframes sweep {
                from {
                    opacity: 0;
                    transform: translateY(-10px);
                }
                to {
                    opacity: 1;
                    transform: translateY(0);
                }
            }
            
            /* Custom scrollbar */
            ::-webkit-scrollbar {
                width: 6px;
            }
            
            ::-webkit-scrollbar-track {
                background: rgba(0, 0, 0, 0.05);
                border-radius: 3px;
            }
            
            ::-webkit-scrollbar-thumb {
                background: rgba(59, 130, 246, 0.3);
                border-radius: 3px;
            }
            
            ::-webkit-scrollbar-thumb:hover {
                background: rgba(59, 130, 246, 0.5);
            }
        `;
        document.head.appendChild(style);
    </script>
</x-guest-layout>