<x-app-layout>
    <x-slot name="header">
        My Appointments
    </x-slot>

    <div class="space-y-6">
        <!-- Upcoming -->
        <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 p-6">
            <h3 class="text-lg font-bold text-gray-900 dark:text-white mb-4">Upcoming Appointments</h3>
            <div class="space-y-4">
                @forelse($upcomingAppointments as $appointment)
                 <div class="flex flex-col sm:flex-row gap-4 p-4 rounded-xl bg-dental-blue-50/50 dark:bg-dental-blue-900/10 border border-dental-blue-100 dark:border-dental-blue-800">
                    <div class="flex-shrink-0 h-16 w-16 bg-white dark:bg-gray-800 rounded-lg flex flex-col items-center justify-center text-dental-blue-600 dark:text-dental-blue-400 shadow-sm">
                        <span class="text-xs font-bold uppercase">{{ $appointment->scheduled_at->format('M') }}</span>
                        <span class="text-xl font-bold">{{ $appointment->scheduled_at->format('d') }}</span>
                    </div>
                    <div class="flex-1">
                        <div class="flex items-center justify-between">
                            <h4 class="font-bold text-gray-900 dark:text-white">{{ $appointment->service->name ?? 'Consultation' }}</h4>
                            @if($appointment->status == 'confirmed')
                                <span class="px-2 py-1 rounded text-xs font-semibold bg-green-100 text-green-700 dark:bg-green-900/30 dark:text-green-300">Confirmed</span>
                            @elseif($appointment->status == 'pending')
                                <span class="px-2 py-1 rounded text-xs font-semibold bg-yellow-100 text-yellow-700 dark:bg-yellow-900/30 dark:text-yellow-300">Pending</span>
                            @else
                                <span class="px-2 py-1 rounded text-xs font-semibold bg-gray-100 text-gray-700 dark:bg-gray-900/30 dark:text-gray-300">{{ ucfirst($appointment->status) }}</span>
                            @endif
                        </div>
                        <p class="text-sm text-gray-600 dark:text-gray-400 mt-1">with {{ $appointment->doctor->user->name ?? 'Doctor' }}</p>
                        <div class="flex items-center gap-4 mt-2 text-xs text-gray-500">
                            <span><i class="far fa-clock mr-1"></i> {{ $appointment->scheduled_at->format('h:i A') }}</span>
                        </div>
                    </div>
                    <div class="flex sm:flex-col justify-center gap-2">
                         <button class="px-4 py-2 text-sm font-medium text-red-600 bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-600 rounded-lg hover:bg-red-50 dark:hover:bg-red-900/20 transition-colors">
                            Reschedule
                        </button>
                    </div>
                </div>
                @empty
                <div class="text-center p-8 text-gray-500">
                    No upcoming appointments.
                </div>
                @endforelse
            </div>
        </div>

        <!-- Past -->
        <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 p-6">
            <h3 class="text-lg font-bold text-gray-900 dark:text-white mb-4">Past Visits</h3>
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="bg-gray-50 dark:bg-gray-700/50 text-gray-500 uppercase text-xs">
                        <tr>
                            <th class="px-6 py-3">Date</th>
                            <th class="px-6 py-3">Type</th>
                            <th class="px-6 py-3">Doctor</th>
                            <th class="px-6 py-3">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 dark:divide-gray-700">
                        @foreach($pastAppointments as $appointment)
                        <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/30">
                            <td class="px-6 py-4 text-gray-900 dark:text-white">{{ $appointment->scheduled_at->format('M d, Y') }}</td>
                            <td class="px-6 py-4">{{ $appointment->service->name ?? 'Checkup' }}</td>
                            <td class="px-6 py-4 text-gray-600 dark:text-gray-400">{{ $appointment->doctor->user->name ?? 'N/A' }}</td>
                            <td class="px-6 py-4">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800 dark:bg-gray-700 dark:text-gray-300">
                                    {{ ucfirst($appointment->status) }}
                                </span>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
