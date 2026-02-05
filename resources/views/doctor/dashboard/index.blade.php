<x-app-layout>
    <x-slot name="header">
        Doctor Dashboard
    </x-slot>

    <!-- Stats Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-8">
        <x-stat-card 
            title="Today's Appointments" 
            value="{{ $todaysCount }}" 
            change="" 
            desc="scheduled today"
            icon="fas fa-calendar-day" 
            color="blue" 
        />
        <x-stat-card 
            title="My Patients" 
            value="{{ $myPatientsCount }}" 
            change="" 
            desc="unique patients"
            icon="fas fa-user-injured" 
            color="green" 
        />
         <x-stat-card 
            title="Pending Reports" 
            value="{{ $pendingReportsCount }}" 
            icon="fas fa-file-medical-alt" 
            color="red" 
        />
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Today's Schedule -->
        <div class="lg:col-span-2">
            <div class="bg-white dark:bg-gray-800 rounded-2xl border border-gray-100 dark:border-gray-700 shadow-sm overflow-hidden">
                <div class="p-6 border-b border-gray-100 dark:border-gray-700">
                    <h3 class="text-lg font-bold text-gray-900 dark:text-white">Today's Schedule</h3>
                </div>
                <div class="divide-y divide-gray-100 dark:divide-gray-700">
                    @forelse($todaysAppointments as $appointment)
                    <div class="p-4 sm:p-6 flex items-start gap-4 hover:bg-gray-50 dark:hover:bg-gray-700/30 transition-colors">
                        <div class="flex flex-col items-center min-w-[4rem]">
                            <span class="text-sm font-bold text-gray-900 dark:text-white">{{ $appointment->scheduled_at->format('h:i') }}</span>
                            <span class="text-xs text-gray-500 uppercase">{{ $appointment->scheduled_at->format('A') }}</span>
                        </div>
                        <div class="flex-1">
                            <div class="flex items-center justify-between mb-1">
                                <h4 class="font-bold text-gray-900 dark:text-white">{{ $appointment->patient->name }}</h4>
                                <span class="px-2 py-1 rounded text-xs font-semibold 
                                    @if($appointment->status == 'pending') bg-orange-100 text-orange-700 dark:bg-orange-900/30 dark:text-orange-400
                                    @elseif($appointment->status == 'confirmed') bg-blue-100 text-blue-700 dark:bg-blue-900/30 dark:text-blue-400
                                    @elseif($appointment->status == 'completed') bg-green-100 text-green-700 dark:bg-green-900/30 dark:text-green-400
                                    @else bg-gray-100 text-gray-700 dark:bg-gray-900/30 dark:text-gray-400 @endif">
                                    {{ ucfirst($appointment->status) }}
                                </span>
                            </div>
                            <p class="text-sm text-gray-600 dark:text-gray-400 mb-2">{{ $appointment->service->name ?? 'Dental Service' }}</p>
                            <div class="flex items-center gap-3 text-xs text-gray-500">
                                <span class="flex items-center gap-1"><i class="fas fa-phone"></i> {{ $appointment->patient->phone }}</span>
                            </div>
                        </div>
                        <div class="flex flex-col gap-2">
                            <a href="{{ route('doctor.patients.show', $appointment->patient_id) }}" class="p-2 rounded-lg text-gray-400 hover:bg-dental-blue-50 hover:text-dental-blue-600 dark:hover:bg-dental-blue-900/20 dark:hover:text-dental-blue-400 transition-colors" title="View Patient">
                                <i class="fas fa-eye"></i>
                            </a>
                             <a href="{{ route('doctor.patients.medical-records.create', $appointment->patient_id) }}" class="p-2 rounded-lg text-gray-400 hover:bg-green-50 hover:text-green-600 dark:hover:bg-green-900/20 dark:hover:text-green-400 transition-colors" title="Start Consultation">
                                <i class="fas fa-play"></i>
                            </a>
                        </div>
                    </div>
                    @empty
                    <div class="p-8 text-center text-gray-500">
                        No appointments for today.
                    </div>
                    @endforelse
                </div>
            </div>
        </div>

        <!-- Right Side: Tasks & Notes -->
        <div class="space-y-6">
            <div class="bg-white dark:bg-gray-800 rounded-2xl border border-gray-100 dark:border-gray-700 shadow-sm p-6">
                <h3 class="text-lg font-bold text-gray-900 dark:text-white mb-4">Patient Queue</h3>
                <div class="relative pl-4 border-l-2 border-gray-200 dark:border-gray-700 space-y-6">
                    @forelse($queue as $index => $item)
                        <div class="relative">
                            <span class="absolute -left-[21px] top-1 h-3 w-3 rounded-full {{ $index === 0 ? 'bg-green-500' : 'bg-gray-300 dark:bg-gray-600' }} border-2 border-white dark:border-gray-800"></span>
                            <p class="text-sm font-semibold text-gray-900 dark:text-white">
                                {{ $index === 0 ? 'Currently Serving' : 'Next Up' }}
                            </p>
                            <p class="text-sm text-gray-500">{{ $item->patient->name }} ({{ $item->scheduled_at->format('H:i') }})</p>
                        </div>
                    @empty
                        <div class="text-sm text-gray-500 italic">No patients in queue.</div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
