<x-app-layout>
    <x-slot name="header">
        My Health Overview
    </x-slot>

    <!-- Welcome Banner with a bit of glassmorphism feel via gradient -->
    <div class="relative rounded-2xl overflow-hidden mb-8 bg-gradient-to-r from-dental-blue-600 to-dental-teal-500 shadow-lg shadow-dental-blue-500/20">
        <div class="absolute inset-0 bg-white/10 backdrop-blur-[1px]"></div>
        <div class="relative p-8 text-white z-10">
            <h2 class="text-2xl font-bold mb-2">Welcome Back, {{ Auth::user()->name }}!</h2>
            @php 
                $nextApp = $stats ? $stats['upcoming_appointments']->first() : null; 
            @endphp
            @if($nextApp)
                <p class="text-dental-blue-100 max-w-xl">
                    Keep up with your dental health. Your next visit is scheduled for 
                    <span class="font-bold text-white">{{ $nextApp->scheduled_at->format('l, M d') }}</span> 
                    at <span class="font-bold text-white">{{ $nextApp->scheduled_at->format('h:i A') }}</span>.
                </p>
            @else
                <p class="text-dental-blue-100 max-w-xl">Routine check-ups are key to a bright smile. Don't forget to brush twice a day!</p>
            @endif
        </div>
    </div>

    <!-- Stats Grid -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        <div class="bg-white dark:bg-gray-800 rounded-2xl p-6 border border-gray-100 dark:border-gray-700 shadow-sm flex items-center gap-4">
             <div class="h-12 w-12 rounded-xl bg-purple-50 dark:bg-purple-900/20 text-purple-600 dark:text-purple-400 flex items-center justify-center text-xl">
                <i class="fas fa-calendar-alt"></i>
            </div>
            <div>
                <p class="text-sm text-gray-500 dark:text-gray-400">Next Appointment</p>
                <p class="text-lg font-bold text-gray-900 dark:text-white">
                    {{ ($stats && $stats['upcoming_appointments']->first()) ? $stats['upcoming_appointments']->first()->scheduled_at->format('M d, h:i A') : 'No upcoming' }}
                </p>
            </div>
        </div>

        <div class="bg-white dark:bg-gray-800 rounded-2xl p-6 border border-gray-100 dark:border-gray-700 shadow-sm flex items-center gap-4">
             <div class="h-12 w-12 rounded-xl bg-green-50 dark:bg-green-900/20 text-green-600 dark:text-green-400 flex items-center justify-center text-xl">
                <i class="fas fa-file-prescription"></i>
            </div>
            <div>
                <p class="text-sm text-gray-500 dark:text-gray-400">Total Invoices</p>
                <p class="text-lg font-bold text-gray-900 dark:text-white">{{ $stats ? $stats['total_invoices'] : 0 }} History</p>
            </div>
        </div>

        <div class="bg-white dark:bg-gray-800 rounded-2xl p-6 border border-gray-100 dark:border-gray-700 shadow-sm flex items-center gap-4">
             <div class="h-12 w-12 rounded-xl bg-orange-50 dark:bg-orange-900/20 text-orange-600 dark:text-orange-400 flex items-center justify-center text-xl">
                <i class="fas fa-wallet"></i>
            </div>
            <div>
                <p class="text-sm text-gray-500 dark:text-gray-400">Balance Due</p>
                <p class="text-lg font-bold text-gray-900 dark:text-white">Rp{{ number_format($stats ? $stats['outstanding_balance'] : 0, 0, ',', '.') }}</p>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        <!-- Upcoming Appointments -->
        <div class="bg-white dark:bg-gray-800 rounded-2xl border border-gray-100 dark:border-gray-700 shadow-sm p-6">
            <div class="flex items-center justify-between mb-6">
                <h3 class="text-lg font-bold text-gray-900 dark:text-white">Upcoming Visits</h3>
                <a href="{{ route('patient.appointments.index') }}" class="text-sm text-dental-blue-600 hover:text-dental-blue-700 dark:text-dental-blue-400">View All</a>
            </div>
            
            <div class="space-y-4">
                @if($stats)
                @forelse($stats['upcoming_appointments'] as $app)
                <div class="p-4 rounded-xl border border-gray-100 dark:border-gray-700 bg-gray-50 dark:bg-gray-700/30">
                    <div class="flex items-start gap-4">
                         <div class="h-16 w-16 rounded-lg bg-dental-blue-100 dark:bg-dental-blue-900/30 flex flex-col items-center justify-center text-dental-blue-600 dark:text-dental-blue-400">
                            <span class="text-xs font-bold uppercase">{{ $app->scheduled_at->format('M') }}</span>
                            <span class="text-xl font-bold">{{ $app->scheduled_at->format('d') }}</span>
                        </div>
                        <div class="flex-1">
                            <h4 class="font-bold text-gray-900 dark:text-white">{{ $app->service->name ?? 'Dental Service' }}</h4>
                            <p class="text-sm text-gray-600 dark:text-gray-400 mb-2">with Dr. {{ $app->doctor->user->name ?? 'TBA' }}</p>
                            <div class="flex gap-2">
                                <span class="text-xs px-2 py-1 rounded bg-white dark:bg-gray-600 shadow-sm text-gray-600 dark:text-gray-300">
                                    <i class="far fa-clock mr-1"></i> {{ $app->scheduled_at->format('h:i A') }}
                                </span>
                                <span class="text-xs px-2 py-1 rounded bg-green-100 dark:bg-green-900/30 text-green-700 dark:text-green-300">
                                    {{ ucfirst($app->status) }}
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
                @empty
                    <p class="text-sm text-gray-500 text-center py-4">No upcoming appointments.</p>
                @endforelse
                @else
                    <p class="text-sm text-gray-500 text-center py-4">Please complete your profile.</p>
                @endif
            </div>
        </div>

        <!-- Treatment History -->
         <div class="bg-white dark:bg-gray-800 rounded-2xl border border-gray-100 dark:border-gray-700 shadow-sm p-6">
            <h3 class="text-lg font-bold text-gray-900 dark:text-white mb-6">Treatment History</h3>
            <div class="space-y-6">
                @if($stats)
                @forelse($stats['recent_records'] as $record)
                <div class="relative pl-6 border-l w-full border-gray-200 dark:border-gray-700 hover:border-dental-blue-300 dark:hover:border-dental-blue-700 transition-colors">
                    <span class="absolute -left-[5px] top-1.5 h-2.5 w-2.5 rounded-full bg-dental-blue-500 ring-4 ring-white dark:ring-gray-800"></span>
                    <div class="flex justify-between items-start">
                        <div>
                            <h4 class="text-sm font-bold text-gray-900 dark:text-white">{{ $record->diagnosis }}</h4>
                            <p class="text-xs text-gray-500">Dr. {{ $record->doctor->user->name ?? 'Unknown' }} • {{ $record->visit_date->diffForHumans() }}</p>
                        </div>
                         <a href="{{ route('patient.medical-records.index') }}" class="text-dental-blue-500 hover:text-dental-blue-600 text-xs font-medium">View</a>
                    </div>
                     <p class="text-sm text-gray-600 dark:text-gray-400 mt-1 lines-clamp-2">{{ $record->treatment_plan }}</p>
                </div>
                @empty
                    <p class="text-sm text-gray-500 text-center py-4">No medical records yet.</p>
                @endforelse
                @else
                    <p class="text-sm text-gray-500 text-center py-4">No history available.</p>
                @endif
            </div>
             <div class="mt-6 text-center">
                 <a href="{{ route('patient.medical-records.index') }}" class="text-sm font-medium text-gray-500 hover:text-gray-900 dark:text-gray-400 dark:hover:text-white transition-colors">View All History</a>
             </div>
        </div>
    </div>
</x-app-layout>
