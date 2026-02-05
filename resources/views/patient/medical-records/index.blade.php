<x-app-layout>
    <x-slot name="header">
        Health Records
    </x-slot>

    <div class="flex flex-col gap-6">
        <!-- Search -->
        <div class="relative">
            <i class="fas fa-search absolute left-4 top-3.5 text-gray-400"></i>
            <input type="text" placeholder="Search records, diagnoses, or doctors..." class="w-full pl-11 pr-4 py-3 rounded-xl border border-gray-200 dark:border-gray-700 dark:bg-gray-800 dark:text-white focus:ring-dental-blue-500 focus:border-dental-blue-500 shadow-sm">
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            @forelse($records as $record)
            <div class="bg-white dark:bg-gray-800 rounded-2xl p-6 border border-gray-100 dark:border-gray-700 shadow-sm hover:shadow-md transition-shadow">
                <div class="flex justify-between items-start mb-4">
                    <div class="h-10 w-10 rounded-full bg-blue-100 dark:bg-blue-900/30 flex items-center justify-center text-dental-blue-600 dark:text-dental-blue-400">
                         <i class="fas fa-file-medical-alt"></i>
                    </div>
                    <span class="text-xs text-gray-500">{{ $record->visit_date->format('M d, Y') }}</span>
                </div>
                <h4 class="text-lg font-bold text-gray-900 dark:text-white mb-2">{{ $record->diagnosis }}</h4>
                <p class="text-sm text-gray-600 dark:text-gray-400 mb-4 line-clamp-2">
                    {{ $record->treatment_plan }}
                    @if($record->notes)
                        <br><span class="text-xs text-gray-400">{{ $record->notes }}</span>
                    @endif
                </p>
                <div class="flex items-center justify-between mt-auto pt-4 border-t border-gray-100 dark:border-gray-700">
                    <span class="text-xs font-semibold text-gray-500 bg-gray-100 dark:bg-gray-700 px-2 py-1 rounded">Dr. {{ $record->doctor->user->name ?? 'Unknown' }}</span>
                    <a href="#" class="text-sm font-medium text-dental-blue-600 dark:text-dental-blue-400 hover:underline">View Details</a>
                </div>
            </div>
            @empty
            <div class="col-span-1 md:col-span-2 text-center p-12 text-gray-500">
                No medical records found.
            </div>
            @endforelse
        </div>
    </div>
</x-app-layout>
