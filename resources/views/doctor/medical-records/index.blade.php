<x-app-layout>
    <x-slot name="header">
        Medical Records
    </x-slot>

    <!-- Patient Header Summary -->
    <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 p-6 mb-8 flex flex-col md:flex-row items-center gap-6">
        <div class="h-20 w-20 rounded-full bg-gradient-to-br from-dental-blue-500 to-teal-400 flex items-center justify-center text-white text-3xl font-bold shadow-lg">
            {{ substr($patient->name, 0, 1) }}
        </div>
        <div class="flex-1 text-center md:text-left">
            <h2 class="text-xl font-bold text-gray-900 dark:text-white">{{ $patient->name }}</h2>
            <p class="text-sm text-gray-500 dark:text-gray-400">DOB: {{ $patient->date_of_birth ? $patient->date_of_birth->format('d M Y') : 'N/A' }} • Phone: {{ $patient->phone }}</p>
            <div class="flex flex-wrap items-center justify-center md:justify-start gap-4 mt-2">
                @if($patient->allergies)
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800 dark:bg-red-900/30 dark:text-red-300">
                        <i class="fas fa-allergies mr-1"></i> {{ $patient->allergies }}
                    </span>
                @endif
                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800 dark:bg-blue-900/30 dark:text-blue-300">
                    <i class="fas fa-user mr-1"></i> Patient ID: #{{ $patient->id }}
                </span>
            </div>
        </div>
        <div>
            <a href="{{ route('doctor.patients.medical-records.create', $patient) }}" class="inline-flex items-center px-4 py-2 border border-transparent rounded-xl shadow-sm text-sm font-medium text-white bg-dental-blue-600 hover:bg-dental-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-dental-blue-500 transition-all hover:shadow-md">
                <i class="fas fa-plus mr-2"></i> Add Record
            </a>
        </div>
    </div>

    <!-- Timeline of Records -->
    <div class="space-y-8">
        @forelse($records as $record)
        <div class="relative pl-8 md:pl-0">
            <!-- Mobile Timeline Line -->
            <div class="md:hidden absolute top-0 left-3 bottom-0 w-0.5 bg-gray-200 dark:bg-gray-700"></div>
            
            <div class="flex flex-col md:flex-row md:gap-8">
                <!-- Date (Desktop Left) -->
                <div class="hidden md:block md:w-1/4 text-right pt-2">
                    <p class="text-lg font-bold text-gray-900 dark:text-white">{{ $record->visit_date->format('M d, Y') }}</p>
                    <p class="text-sm text-gray-500">Visit Record</p>
                </div>

                <!-- Timeline Dot (Desktop) -->
                <div class="hidden md:flex flex-col items-center relative">
                    <div class="h-full w-0.5 bg-gray-200 dark:bg-gray-700 pointer-events-none"></div>
                    <div class="absolute top-3 w-4 h-4 rounded-full bg-dental-blue-500 border-4 border-white dark:border-gray-900 shadow-sm z-10"></div>
                </div>

                <!-- Content Card -->
                <div class="flex-1">
                    <div class="bg-white dark:bg-gray-800 rounded-2xl border border-gray-100 dark:border-gray-700 shadow-sm p-6 relative group hover:border-dental-blue-300 dark:hover:border-dental-blue-700 transition-colors">
                        
                        <!-- Mobile Dot -->
                        <div class="md:hidden absolute top-6 -left-8 w-4 h-4 rounded-full bg-dental-blue-500 border-4 border-white dark:border-gray-900 shadow-sm z-10"></div>
                        <div class="md:hidden mb-2">
                            <span class="text-sm font-bold text-gray-900 dark:text-white">{{ $record->visit_date->format('M d, Y') }}</span>
                        </div>

                        <div class="flex items-start justify-between">
                            <div>
                                <h3 class="text-lg font-bold text-gray-900 dark:text-white mb-1">{{ $record->diagnosis }}</h3>
                                <p class="text-sm text-gray-500 dark:text-gray-400 mb-4">Doctor: <span class="text-gray-900 dark:text-white font-medium">Dr. {{ $record->doctor->user->name ?? 'Unknown' }}</span></p>
                            </div>
                        </div>

                        <div class="prose prose-sm dark:prose-invert max-w-none text-gray-600 dark:text-gray-300 bg-gray-50 dark:bg-gray-700/30 p-4 rounded-xl">
                            <p class="font-bold text-xs uppercase tracking-wider text-gray-400 mb-1">Treatment Performed</p>
                            <p>{{ $record->treatment }}</p>
                            @if($record->notes)
                                <p class="font-bold text-xs uppercase tracking-wider text-gray-400 mt-4 mb-1">Clinical Notes</p>
                                <p>{{ $record->notes }}</p>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @empty
            <div class="text-center py-12 bg-white dark:bg-gray-800 rounded-2xl border border-dashed border-gray-300 dark:border-gray-700">
                <i class="fas fa-file-medical text-gray-300 text-5xl mb-4 block"></i>
                <p class="text-gray-500">No medical records found for this patient.</p>
            </div>
        @endforelse

        <div class="mt-8"> 
            {{ $records->links() }}
        </div>
    </div>
</x-app-layout>
