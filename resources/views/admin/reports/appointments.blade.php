<x-app-layout>
    <x-slot name="header">
        Reports & Analytics
    </x-slot>

    <!-- Stats Overview -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
        <div class="bg-white dark:bg-gray-800 p-6 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700">
            <p class="text-sm text-gray-500 dark:text-gray-400 font-medium">Total Visits (Monthly)</p>
            <h3 class="text-3xl font-bold text-gray-900 dark:text-white mt-1">{{ number_format($totalVisits) }}</h3>
        </div>
        <div class="bg-white dark:bg-gray-800 p-6 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700">
            <p class="text-sm text-gray-500 dark:text-gray-400 font-medium">New Patients</p>
            <h3 class="text-3xl font-bold text-dental-blue-600 mt-1">{{ number_format($newPatients) }}</h3>
        </div>
        <div class="bg-white dark:bg-gray-800 p-6 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700">
            <p class="text-sm text-gray-500 dark:text-gray-400 font-medium">Cancellations</p>
            <h3 class="text-3xl font-bold text-red-500 mt-1">{{ $cancelledCount }}</h3>
            <p class="text-xs text-red-400">{{ $cancellationRate }}% rate</p>
        </div>
        <div class="bg-white dark:bg-gray-800 p-6 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700">
            <p class="text-sm text-gray-500 dark:text-gray-400 font-medium">Avg. Wait Time</p>
            <h3 class="text-3xl font-bold text-gray-900 dark:text-white mt-1">14m</h3>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-8">
        <!-- Visits by Type -->
        <div class="bg-white dark:bg-gray-800 rounded-2xl p-6 shadow-sm border border-gray-100 dark:border-gray-700">
            <h3 class="text-lg font-bold text-gray-900 dark:text-white mb-6">Appointments by Type</h3>
            <div class="space-y-4">
                @foreach($visitsByType as $item)
                <div>
                    <div class="flex justify-between text-sm mb-1">
                        <span class="font-medium text-gray-700 dark:text-gray-300">{{ $item['label'] }}</span>
                        <span class="text-gray-500">{{ $item['percent'] }}%</span>
                    </div>
                    <div class="w-full bg-gray-100 dark:bg-gray-700 rounded-full h-2.5">
                        <div class="bg-dental-blue-500 h-2.5 rounded-full" style="width: {{ $item['percent'] }}%"></div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>

        <!-- Doctor Performance -->
        <div class="bg-white dark:bg-gray-800 rounded-2xl p-6 shadow-sm border border-gray-100 dark:border-gray-700">
            <h3 class="text-lg font-bold text-gray-900 dark:text-white mb-6">Doctor Workload</h3>
            <div class="overflow-hidden">
                <table class="w-full text-sm text-left">
                    <thead class="bg-gray-50 dark:bg-gray-700/50 text-gray-500 uppercase font-semibold">
                        <tr>
                            <th class="py-3 px-4">Doctor</th>
                            <th class="py-3 px-4">Patients</th>
                            <th class="py-3 px-4 text-right">Rating</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 dark:divide-gray-700">
                        @foreach($doctorWorkload as $doc)
                        <tr>
                            <td class="py-3 px-4 font-medium text-gray-900 dark:text-white">{{ $doc->user->name }}</td>
                            <td class="py-3 px-4">{{ $doc->appointments_count }}</td>
                            <td class="py-3 px-4 text-right text-yellow-500"><i class="fas fa-star"></i> 4.9</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
