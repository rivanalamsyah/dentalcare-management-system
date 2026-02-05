<x-app-layout>
    <div class="flex items-center justify-between mb-6">
        <h2 class="text-xl font-bold text-gray-800 dark:text-white">
            {{ __('Appointment Details') }}
        </h2>
        <a href="{{ route('admin.appointments.index') }}" class="px-4 py-2 bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-300 rounded-xl text-sm font-medium hover:bg-gray-200 dark:hover:bg-gray-600 transition-colors">
            <i class="fas fa-arrow-left mr-2"></i> Back to Schedule
        </a>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Main Details -->
        <div class="lg:col-span-2 space-y-6">
            <div class="bg-white dark:bg-gray-800 rounded-2xl p-6 border border-gray-100 dark:border-gray-700 shadow-sm">
                <div class="flex items-start justify-between mb-6">
                    <div>
                        <h3 class="text-lg font-bold text-gray-900 dark:text-white">General Checkup & Cleaning</h3>
                        <p class="text-sm text-gray-500">Ref: #APT-2023-8492</p>
                    </div>
                    <span class="px-3 py-1 bg-green-100 text-green-700 dark:bg-green-900/30 dark:text-green-300 rounded-full text-sm font-bold">
                        Confirmed
                    </span>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                    <div class="flex items-start gap-4">
                        <div class="h-10 w-10 rounded-lg bg-blue-50 dark:bg-blue-900/20 text-dental-blue-600 dark:text-dental-blue-400 flex items-center justify-center">
                            <i class="fas fa-calendar-alt text-lg"></i>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500 dark:text-gray-400">Date & Time</p>
                            <p class="font-semibold text-gray-900 dark:text-white">Oct 24, 2023</p>
                            <p class="text-sm text-gray-600 dark:text-gray-300">09:00 AM - 10:00 AM</p>
                        </div>
                    </div>
                    <div class="flex items-start gap-4">
                        <div class="h-10 w-10 rounded-lg bg-purple-50 dark:bg-purple-900/20 text-purple-600 dark:text-purple-400 flex items-center justify-center">
                            <i class="fas fa-user-md text-lg"></i>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500 dark:text-gray-400">Doctor</p>
                            <p class="font-semibold text-gray-900 dark:text-white">Dr. Sarah Smith</p>
                            <p class="text-sm text-gray-600 dark:text-gray-300">Orthodontist</p>
                        </div>
                    </div>
                </div>

                <div class="border-t border-gray-100 dark:border-gray-700 pt-6">
                    <h4 class="font-semibold text-gray-900 dark:text-white mb-2">Patient Notes</h4>
                    <p class="text-gray-600 dark:text-gray-400 text-sm leading-relaxed">
                        Patient has experienced mild toothache in the lower left molar for 2 days. Requesting x-ray if possible.
                    </p>
                </div>
            </div>

            <!-- Actions -->
            <div class="flex gap-4">
                <button class="flex-1 py-3 bg-dental-blue-600 hover:bg-dental-blue-700 text-white rounded-xl font-semibold shadow-lg shadow-dental-blue-500/20 transition-all">
                    Start Consultation
                </button>
                <button class="flex-1 py-3 bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-700 text-gray-700 dark:text-gray-300 rounded-xl font-semibold transition-all">
                    Reschedule
                </button>
                <button class="px-6 py-3 bg-red-50 hover:bg-red-100 text-red-600 dark:bg-red-900/20 dark:hover:bg-red-900/30 dark:text-red-400 rounded-xl font-semibold transition-all">
                    Cancel
                </button>
            </div>
        </div>

        <!-- Sidebar Patient Info -->
        <div class="space-y-6">
            <div class="bg-white dark:bg-gray-800 rounded-2xl p-6 border border-gray-100 dark:border-gray-700 shadow-sm text-center">
                <div class="h-20 w-20 mx-auto rounded-full bg-gray-200 dark:bg-gray-700 flex items-center justify-center text-2xl font-bold text-gray-500 dark:text-gray-400 mb-4">
                    JD
                </div>
                <h3 class="text-lg font-bold text-gray-900 dark:text-white">John Doe</h3>
                <p class="text-sm text-gray-500 mb-4">Male, 34 Years</p>
                
                <div class="flex justify-center gap-3 mb-6">
                    <button class="p-2 rounded-lg bg-gray-100 dark:bg-gray-700 text-gray-600 dark:text-gray-300 hover:text-dental-blue-600 dark:hover:text-dental-blue-400 transition-colors">
                        <i class="fas fa-phone"></i>
                    </button>
                    <button class="p-2 rounded-lg bg-gray-100 dark:bg-gray-700 text-gray-600 dark:text-gray-300 hover:text-dental-blue-600 dark:hover:text-dental-blue-400 transition-colors">
                        <i class="fas fa-envelope"></i>
                    </button>
                    <button class="p-2 rounded-lg bg-gray-100 dark:bg-gray-700 text-gray-600 dark:text-gray-300 hover:text-dental-blue-600 dark:hover:text-dental-blue-400 transition-colors">
                        <i class="fas fa-comment-alt"></i>
                    </button>
                </div>

                <a href="#" class="block w-full py-2 bg-gray-50 dark:bg-gray-700/50 hover:bg-gray-100 dark:hover:bg-gray-700 rounded-xl text-sm font-medium text-dental-blue-600 dark:text-dental-blue-400 transition-colors">
                    View Full Profile
                </a>
            </div>
        </div>
    </div>
</x-app-layout>
