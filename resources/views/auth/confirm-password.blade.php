<x-guest-layout>
    <div class="text-center mb-10">
        <h1 class="text-3xl font-extrabold text-gray-900 dark:text-white tracking-tight">Security Check</h1>
        <p class="text-gray-500 dark:text-gray-400 mt-2 text-sm font-medium px-4">
            This is a secure area of the application. Please confirm your password to proceed further.
        </p>
    </div>

    <form method="POST" action="{{ route('password.confirm') }}" class="space-y-8">
        @csrf

        <!-- Password -->
        <div class="space-y-2 group">
            <x-input-label for="password" :value="__('Password')" class="font-bold text-gray-700 dark:text-gray-300 ml-1 transition-colors group-focus-within:text-dental-blue-600 dark:group-focus-within:text-dental-blue-400" />
            <div class="relative">
                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none transition-colors group-focus-within:text-dental-blue-500">
                    <i class="fa-solid fa-lock text-gray-400 group-focus-within:text-dental-blue-500 transition-colors"></i>
                </div>
                <x-text-input id="password" class="block w-full pl-11 pr-4 py-3.5 border-gray-200 dark:border-gray-700 bg-white/50 dark:bg-gray-800/50 rounded-2xl focus:border-dental-blue-500 focus:ring-4 focus:ring-dental-blue-500/10 dark:focus:border-dental-blue-400 dark:focus:ring-dental-blue-400/10 transition-all duration-300"
                    type="password" name="password" required autocomplete="current-password" 
                    placeholder="Enter your security password" />
            </div>
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Submit Button -->
        <button type="submit" 
            class="w-full relative group overflow-hidden py-4 border border-transparent rounded-2xl shadow-xl text-sm font-bold text-white bg-dental-blue-600 hover:bg-dental-blue-700 focus:outline-none focus:ring-4 focus:ring-dental-blue-500/30 transition-all duration-300 transform hover:-translate-y-1 active:scale-[0.98]">
            <div class="flex justify-center items-center relative z-10 transition-transform group-hover:scale-105">
                <i class="fa-solid fa-shield-halved mr-2 text-base"></i>
                {{ __('Confirm & Continue') }}
            </div>
            <div class="absolute inset-0 -z-0 bg-gradient-to-r from-dental-blue-700 via-blue-600 to-dental-blue-700 opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
        </button>

        <div class="p-4 bg-gray-50/50 dark:bg-gray-800/20 border border-gray-200/50 dark:border-gray-700/50 rounded-2xl text-center">
            <p class="text-xs text-gray-500 dark:text-gray-400 leading-relaxed font-medium">
                If you forgot your password, please sign out and use the 
                <a href="{{ route('password.request') }}" class="text-dental-blue-600 dark:text-dental-blue-400 hover:underline font-bold">recovery option</a>.
            </p>
        </div>
    </form>
</x-guest-layout>