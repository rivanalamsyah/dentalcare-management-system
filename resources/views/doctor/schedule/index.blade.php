<x-app-layout>
    <x-slot name="header">
        Weekly Schedule
    </x-slot>

    <div class="flex flex-col h-[calc(100vh-14rem)]">
        <!-- Calendar Toolbar -->
        <div class="flex flex-col sm:flex-row items-center justify-between mb-6 pb-6 border-b border-gray-100 dark:border-gray-700">
            <div class="flex items-center gap-4 mb-4 sm:mb-0">
                <h2 class="text-2xl font-bold text-gray-900 dark:text-white">{{ now()->format('F Y') }}</h2>
                <div class="flex items-center rounded-lg bg-gray-100 dark:bg-gray-700 p-1">
                    <button class="p-1.5 hover:bg-white dark:hover:bg-gray-600 rounded-md shadow-sm transition-all text-gray-500 hover:text-gray-900 dark:text-gray-400 dark:hover:text-white">
                        <i class="fas fa-chevron-left"></i>
                    </button>
                    <button class="p-1.5 hover:bg-white dark:hover:bg-gray-600 rounded-md shadow-sm transition-all text-gray-500 hover:text-gray-900 dark:text-gray-400 dark:hover:text-white">
                        <i class="fas fa-chevron-right"></i>
                    </button>
                </div>
            </div>
            
            <div class="flex items-center gap-2">
                <button class="px-4 py-2 text-sm font-medium text-gray-700 dark:text-gray-200 bg-white dark:bg-gray-800 border border-gray-300 dark:border-gray-600 rounded-xl hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors">
                    Today
                </button>
                <div class="hidden sm:flex bg-gray-100 dark:bg-gray-700 p-1 rounded-xl">
                    <button class="px-3 py-1.5 text-sm font-medium rounded-lg text-gray-500 dark:text-gray-400 hover:text-gray-900 dark:hover:text-white">Month</button>
                    <button class="px-3 py-1.5 text-sm font-medium rounded-lg bg-white dark:bg-gray-600 text-gray-900 dark:text-white shadow-sm">Week</button>
                    <button class="px-3 py-1.5 text-sm font-medium rounded-lg text-gray-500 dark:text-gray-400 hover:text-gray-900 dark:hover:text-white">Day</button>
                </div>
            </div>
        </div>

        <!-- Weekly Grid -->
        <div class="flex-1 bg-white dark:bg-gray-800 border border-gray-100 dark:border-gray-700 rounded-2xl shadow-sm flex flex-col overflow-hidden">
            <!-- Header Row -->
            <div class="grid grid-cols-8 border-b border-gray-100 dark:border-gray-700 bg-gray-50 dark:bg-gray-700/30">
                <div class="p-4 border-r border-gray-100 dark:border-gray-700 text-xs font-semibold text-gray-400 uppercase tracking-wider text-center pt-8">Time</div>
                @foreach(range(0, 6) as $dayOffset)
                    @php 
                        $date = now()->startOfWeek()->addDays($dayOffset);
                        $isToday = $date->isToday();
                    @endphp
                    <div class="p-4 border-r border-gray-100 dark:border-gray-700 text-center last:border-r-0 {{ $isToday ? 'bg-dental-blue-50/50 dark:bg-dental-blue-900/10' : '' }}">
                        <span class="block text-xs font-semibold {{ $isToday ? 'text-dental-blue-600 dark:text-dental-blue-400' : 'text-gray-400' }} uppercase tracking-wider">{{ $date->format('D') }}</span>
                        <span class="block text-xl font-bold {{ $isToday ? 'text-dental-blue-600 dark:text-dental-blue-400' : 'text-gray-900 dark:text-white' }} mt-1">{{ $date->format('d') }}</span>
                    </div>
                @endforeach
            </div>

            <!-- Scrollable Content -->
            <div class="overflow-y-auto flex-1 relative custom-scrollbar">
                <!-- Time Grid Background -->
                <div class="grid grid-cols-8 absolute inset-0 pointer-events-none">
                    <div class="border-r border-gray-100 dark:border-gray-700"></div> <!-- Time Col -->
                    @foreach(range(1, 7) as $i)
                    <div class="border-r border-gray-100 dark:border-gray-700 last:border-r-0"></div> 
                    @endforeach
                </div>

                <!-- Events Layer -->
                <div class="relative grid grid-cols-8 min-h-[880px]"> 
                    <!-- Time Column content -->
                    <div class="border-r border-gray-100 dark:border-gray-700 bg-gray-50/50 dark:bg-gray-800">
                        @foreach(range(8, 18) as $hour)
                        <div class="h-20 border-b border-gray-100 dark:border-gray-700 text-xs text-gray-400 p-2 text-right relative">
                            <span class="-top-3 relative">{{ sprintf("%02d:00", $hour) }}</span>
                        </div>
                        @endforeach
                    </div>

                    <!-- Days Content -->
                    @foreach(range(0, 6) as $dayOffset)
                        @php 
                            $date = now()->startOfWeek()->addDays($dayOffset);
                            $dayAppointments = $appointments->filter(function($app) use ($date) {
                                return $app->scheduled_at->isSameDay($date);
                            });
                        @endphp
                        <div class="relative border-r border-gray-100 dark:border-gray-700 last:border-r-0">
                            @foreach($dayAppointments as $appointment)
                                @php 
                                    $startHour = $appointment->scheduled_at->hour;
                                    $startMin = $appointment->scheduled_at->minute;
                                    $topPos = (($startHour - 8) * 80) + ($startMin / 60 * 80);
                                    // Assuming 1 hour duration if not specified
                                    $height = 80; 
                                    
                                    $colorClass = match($appointment->status) {
                                        'confirmed' => 'blue',
                                        'completed' => 'green',
                                        'cancelled' => 'red',
                                        default => 'yellow',
                                    };
                                @endphp
                                <div class="absolute left-1 right-1 bg-{{ $colorClass }}-50 dark:bg-{{ $colorClass }}-900/30 border-l-4 border-{{ $colorClass }}-500 rounded p-2 cursor-pointer hover:bg-{{ $colorClass }}-100 dark:hover:bg-{{ $colorClass }}-900/50 transition-colors group z-10 overflow-hidden" 
                                     style="top: {{ $topPos }}px; height: {{ $height }}px;"
                                     onclick="window.location.href='{{ route('doctor.patients.show', $appointment->patient_id) }}'">
                                    <p class="text-[10px] font-bold text-{{ $colorClass }}-700 dark:text-{{ $colorClass }}-300">{{ $appointment->scheduled_at->format('H:i') }}</p>
                                    <p class="text-xs font-semibold text-gray-900 dark:text-white mt-0.5 truncate">{{ $appointment->service->name ?? 'Consultation' }}</p>
                                    <p class="text-[10px] text-gray-500 dark:text-gray-400 truncate">{{ $appointment->patient->name }}</p>
                                </div>
                            @endforeach
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
