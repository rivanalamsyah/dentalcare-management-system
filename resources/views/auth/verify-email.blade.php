<x-guest-layout>
    <!-- Hero Section with Animation -->
    <div class="text-center mb-10">
        <div class="relative inline-block mb-6">
            <div class="absolute inset-0 bg-gradient-to-r from-blue-600 to-cyan-500 rounded-full blur-2xl opacity-20"></div>
            <div class="relative w-24 h-24 rounded-3xl bg-gradient-to-br from-gray-50 to-white dark:from-gray-800 dark:to-gray-900 flex items-center justify-center shadow-2xl border border-white/10">
                <i class="fas fa-envelope-open-text text-4xl bg-gradient-to-r from-blue-600 to-cyan-500 bg-clip-text text-transparent"></i>
            </div>
            <div class="absolute -bottom-2 -right-2 w-10 h-10 rounded-full bg-blue-500 flex items-center justify-center shadow-lg border-4 border-white dark:border-gray-900">
                <i class="fas fa-check text-white text-sm"></i>
            </div>
        </div>
        
        <h2 class="text-3xl font-bold text-gray-900 dark:text-white mb-3">
            Check Inbox<span class="gradient-text">.</span>
        </h2>
        <p class="text-sm text-gray-500 dark:text-gray-400 max-w-md mx-auto">
            We've sent a verification link to your email address.
        </p>
    </div>

    <!-- Status Message -->
    @if (session('status') == 'verification-link-sent')
        <div class="mb-8 p-5 rounded-2xl bg-gradient-to-r from-green-50/90 to-emerald-50/70 dark:from-green-900/20 dark:to-emerald-900/20 border border-green-100 dark:border-green-800/30 backdrop-blur-sm animate-fade-in">
            <div class="flex items-start gap-3">
                <div class="flex-shrink-0">
                    <div class="w-10 h-10 rounded-full bg-green-100 dark:bg-green-900/30 flex items-center justify-center">
                        <i class="fas fa-check-circle text-green-600 dark:text-green-400 text-lg"></i>
                    </div>
                </div>
                <div>
                    <h4 class="text-sm font-semibold text-green-800 dark:text-green-300 mb-1">
                        Link Sent Successfully!
                    </h4>
                    <p class="text-sm text-green-700/90 dark:text-green-400/90">
                        {{ __('A new verification link has been sent to the email address you provided during registration.') }}
                    </p>
                </div>
            </div>
        </div>
    @endif

    <!-- Action Cards -->
    <div class="space-y-6">
        <!-- Resend Email Card -->
        <div class="bg-gray-50/50 dark:bg-gray-800/40 rounded-2xl border border-gray-200/50 dark:border-gray-700/50 p-6 hover:scale-[1.02] transition-transform duration-300">
            <div class="flex items-center justify-between mb-4">
                <div>
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white flex items-center gap-2">
                        <i class="fas fa-paper-plane text-blue-500"></i>
                        Resend Verification Email
                    </h3>
                    <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">
                        Didn't receive the email? We'll send another one.
                    </p>
                </div>
                <div class="text-3xl text-blue-400/30">
                    <i class="fas fa-envelope"></i>
                </div>
            </div>
            
            <form method="POST" action="{{ route('verification.send') }}" id="resendForm">
                @csrf
                <button type="submit" 
                        id="resendBtn"
                        class="w-full py-3.5 px-4 rounded-xl font-bold text-white bg-gradient-to-r from-blue-600 to-cyan-500 hover:from-blue-700 hover:to-cyan-600 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 dark:focus:ring-offset-gray-900 shadow-lg hover:shadow-xl transform hover:-translate-y-0.5 transition-all duration-300 flex items-center justify-center gap-2 group relative overflow-hidden">
                    <div class="absolute inset-0 translate-x-[-100%] bg-gradient-to-r from-transparent via-white/20 to-transparent group-hover:translate-x-[100%] transition-transform duration-1000"></div>
                    
                    <i class="fas fa-redo"></i>
                    <span>Resend Email</span>
                    
                    <!-- Timer for resend -->
                    <span id="timer" class="ml-auto text-sm font-normal opacity-90"></span>
                </button>
            </form>
            
            <div class="mt-4 text-xs text-gray-500 dark:text-gray-400 flex items-center gap-2">
                <i class="fas fa-clock"></i>
                <span>Please wait 60 seconds before requesting another email</span>
            </div>
        </div>

        <!-- Update Email Card -->
        <div class="bg-gray-50/50 dark:bg-gray-800/40 rounded-2xl border border-gray-200/50 dark:border-gray-700/50 p-6 opacity-90 hover:opacity-100 transition-opacity">
            <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-3 flex items-center gap-2">
                <i class="fas fa-envelope text-purple-500"></i>
                Need to update your email?
            </h3>
            <p class="text-sm text-gray-500 dark:text-gray-400 mb-4">
                If you entered the wrong email address, please contact our support team.
            </p>
            <a href="mailto:support@dentalcare.com" 
               class="inline-flex items-center gap-2 px-4 py-2.5 rounded-lg font-medium text-gray-700 dark:text-gray-300 hover:text-gray-900 dark:hover:text-white bg-gray-100/50 dark:bg-gray-800/50 hover:bg-gray-200 dark:hover:bg-gray-700/50 transition-all duration-300">
                <i class="fas fa-headset"></i>
                Contact Support
            </a>
        </div>

        <!-- Logout Card -->
        <div class="bg-gray-50/30 dark:bg-red-900/10 rounded-2xl p-6 border border-red-100 dark:border-red-900/30">
            <form method="POST" action="{{ route('logout') }}" class="space-y-4">
                @csrf
                
                <div class="flex items-center justify-between">
                    <div>
                        <h3 class="text-lg font-semibold text-gray-900 dark:text-white flex items-center gap-2">
                            <i class="fas fa-sign-out-alt text-red-500"></i>
                            Need to Sign Out?
                        </h3>
                        <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">
                            You can sign out and return later to verify your email.
                        </p>
                    </div>
                    <div class="text-3xl text-red-400/20">
                        <i class="fas fa-door-open"></i>
                    </div>
                </div>
                
                <button type="submit" 
                        class="w-full py-3 px-4 rounded-xl font-bold text-white bg-gradient-to-r from-red-500 to-pink-500 hover:from-red-600 hover:to-pink-600 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2 dark:focus:ring-offset-gray-900 shadow-lg hover:shadow-xl transform hover:-translate-y-0.5 transition-all duration-300 flex items-center justify-center gap-2">
                    <i class="fas fa-sign-out-alt"></i>
                    <span>Sign Out</span>
                </button>
            </form>
        </div>
    </div>

    <!-- Help Section -->
    <div class="mt-8">
        <div class="p-5 rounded-2xl bg-gradient-to-r from-gray-50/50 to-gray-100/30 dark:from-gray-800/30 dark:to-gray-900/30 backdrop-blur-sm border border-gray-200/50 dark:border-gray-700/50">
            <h4 class="text-sm font-semibold text-gray-700 dark:text-gray-300 mb-4 flex items-center gap-2">
                <i class="fas fa-question-circle text-blue-500"></i>
                Verification Tips
            </h4>
            
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div class="flex items-start gap-3 p-3 rounded-lg hover:bg-white/50 dark:hover:bg-gray-800/50 transition-colors">
                    <div class="flex-shrink-0 w-8 h-8 rounded-lg bg-blue-100 dark:bg-blue-900/30 flex items-center justify-center">
                        <i class="fas fa-inbox text-blue-500 text-sm"></i>
                    </div>
                    <div>
                        <p class="text-xs font-medium text-gray-700 dark:text-gray-300">Check Spam Folder</p>
                        <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">Sometimes emails land in spam</p>
                    </div>
                </div>
                
                <div class="flex items-start gap-3 p-3 rounded-lg hover:bg-white/50 dark:hover:bg-gray-800/50 transition-colors">
                    <div class="flex-shrink-0 w-8 h-8 rounded-lg bg-green-100 dark:bg-green-900/30 flex items-center justify-center">
                        <i class="fas fa-clock text-green-500 text-sm"></i>
                    </div>
                    <div>
                        <p class="text-xs font-medium text-gray-700 dark:text-gray-300">Link Expires</p>
                        <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">Verification link is valid for 24 hours</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Resend timer functionality
        document.addEventListener('DOMContentLoaded', function() {
            const resendBtn = document.getElementById('resendBtn');
            const timerElement = document.getElementById('timer');
            let cooldownTime = 60; // 60 seconds cooldown
            let canResend = false;
            
            // Start the timer
            startTimer();
            
            function startTimer() {
                resendBtn.disabled = true;
                canResend = false;
                
                const timerInterval = setInterval(() => {
                    if (cooldownTime > 0) {
                        cooldownTime--;
                        timerElement.textContent = `(${cooldownTime}s)`;
                    } else {
                        clearInterval(timerInterval);
                        resendBtn.disabled = false;
                        canResend = true;
                        timerElement.textContent = '';
                        
                        // Add animation to indicate it's ready
                        resendBtn.classList.add('animate-pulse');
                        setTimeout(() => {
                            resendBtn.classList.remove('animate-pulse');
                        }, 2000);
                    }
                }, 1000);
            }
            
            // Handle resend form submission
            const resendForm = document.getElementById('resendForm');
            resendForm.addEventListener('submit', function(e) {
                if (!canResend) {
                    e.preventDefault();
                    return;
                }
                
                // Show loading state
                resendBtn.innerHTML = `
                    <div class="w-4 h-4 border-2 border-white border-t-transparent rounded-full animate-spin mr-2"></div>
                    Sending...
                `;
                resendBtn.disabled = true;
                
                // Reset cooldown after successful submission
                setTimeout(() => {
                    cooldownTime = 60;
                    startTimer();
                    resendBtn.innerHTML = `
                        <i class="fas fa-redo"></i>
                        <span>Resend Email</span>
                        <span id="timer" class="ml-auto text-sm font-normal opacity-90"></span>
                    `;
                }, 2000);
            });
            
            // Add floating animation to cards
            const cards = document.querySelectorAll('.glass-panel');
            cards.forEach((card, index) => {
                card.style.animationDelay = `${index * 0.1}s`;
                card.classList.add('animate-slide-up');
            });
            
            // Confetti effect on page load (subtle)
            setTimeout(() => {
                createConfetti();
            }, 1000);
        });
        
        function createConfetti() {
            const colors = ['#10b981', '#3b82f6', '#8b5cf6', '#ec4899'];
            
            for (let i = 0; i < 20; i++) {
                const confetti = document.createElement('div');
                confetti.className = 'confetti';
                confetti.style.cssText = `
                    position: fixed;
                    width: 10px;
                    height: 10px;
                    background: ${colors[Math.floor(Math.random() * colors.length)]};
                    top: -20px;
                    left: ${Math.random() * 100}vw;
                    border-radius: ${Math.random() > 0.5 ? '50%' : '0'};
                    opacity: 0.7;
                    z-index: 9999;
                    pointer-events: none;
                    animation: fall linear forwards;
                `;
                
                document.body.appendChild(confetti);
                
                // Random animation
                const duration = Math.random() * 3 + 2;
                const horizontal = Math.random() * 100 - 50;
                
                confetti.style.animation = `fall ${duration}s linear forwards, sway ${duration}s ease-in-out infinite`;
                confetti.style.setProperty('--horizontal', `${horizontal}px`);
                
                // Remove after animation
                setTimeout(() => {
                    confetti.remove();
                }, duration * 1000);
            }
        }
    </script>
    
    <style>
        .animate-fade-in {
            animation: fadeIn 0.5s ease-out;
        }
        
        .animate-slide-up {
            animation: slideUp 0.6s ease-out forwards;
            opacity: 0;
            transform: translateY(30px);
        }
        
        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }
        
        @keyframes slideUp {
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        /* Confetti animation */
        @keyframes fall {
            to {
                transform: translateY(100vh) translateX(var(--horizontal));
                opacity: 0;
            }
        }
        
        @keyframes sway {
            0%, 100% { transform: translateX(0); }
            50% { transform: translateX(10px); }
        }
        
        /* Responsive adjustments */
        @media (max-width: 640px) {
            .grid-cols-2 {
                grid-template-columns: 1fr;
            }
        }
    </style>
</x-guest-layout>