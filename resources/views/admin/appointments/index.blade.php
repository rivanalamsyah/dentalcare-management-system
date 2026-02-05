<x-app-layout>
    <x-slot name="header">
        Appointments Management
    </x-slot>

    <x-table 
        :headers="['Patient', 'Doctor', 'Date & Time', 'Type', 'Status', 'Actions']"
        :actionLink="route('admin.appointments.create')"
        actionText="Schedule Appointment"
    >
        @foreach($appointments as $appointment)
        <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/30 transition-colors group">
            <td class="px-6 py-4 whitespace-nowrap">
                <div class="flex items-center">
                    <div class="flex-shrink-0 h-10 w-10">
                        <div class="h-10 w-10 rounded-full bg-gradient-to-br from-purple-400 to-indigo-500 flex items-center justify-center text-white font-bold shadow-sm text-sm">
                            {{ substr($appointment->patient->name ?? 'U', 0, 1) }}
                        </div>
                    </div>
                    <div class="ml-4">
                        <div class="text-sm font-medium text-gray-900 dark:text-white">{{ $appointment->patient->name ?? 'Unknown Patient' }}</div>
                        <div class="text-sm text-gray-500 dark:text-gray-400">{{ $appointment->patient->email ?? 'no-email' }}</div>
                    </div>
                </div>
            </td>
            <td class="px-6 py-4 whitespace-nowrap">
                <div class="text-sm text-gray-900 dark:text-white">{{ $appointment->doctor->user->name ?? 'Unknown Doctor' }}</div>
                <div class="text-xs text-gray-500">{{ $appointment->doctor->specialization ?? 'General' }}</div>
            </td>
            <td class="px-6 py-4 whitespace-nowrap">
                <div class="text-sm text-gray-900 dark:text-white">{{ $appointment->scheduled_at->format('M d, Y') }}</div>
                <div class="text-xs text-gray-500">{{ $appointment->scheduled_at->format('h:i A') }}</div>
            </td>
            <td class="px-6 py-4 whitespace-nowrap">
                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800 dark:bg-blue-900/30 dark:text-blue-300">
                    {{ $appointment->service->name ?? 'Consultation' }}
                </span>
            </td>
            <td class="px-6 py-4 whitespace-nowrap">
                @if($appointment->status == 'cancelled')
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800 dark:bg-red-900/30 dark:text-red-300">
                        Cancelled
                    </span>
                @elseif($appointment->status == 'confirmed')
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800 dark:bg-green-900/30 dark:text-green-300">
                        Confirmed
                    </span>
                @else
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800 dark:bg-yellow-900/30 dark:text-yellow-300">
                        {{ ucfirst($appointment->status) }}
                    </span>
                @endif
            </td>
            <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                <div class="flex items-center justify-end gap-2 opacity-0 group-hover:opacity-100 transition-opacity">
                    <a href="{{ route('admin.appointments.edit', $appointment) }}" class="p-1 text-gray-400 hover:text-dental-blue-600 dark:hover:text-dental-blue-400 transition-colors" title="Edit">
                        <i class="fas fa-edit"></i>
                    </a>
                    <form action="{{ route('admin.appointments.destroy', $appointment) }}" method="POST" class="inline">
                        @csrf
                        @method('DELETE')
                         <button type="submit" class="p-1 text-gray-400 hover:text-red-600 dark:hover:text-red-400 transition-colors" title="Delete" onclick="return confirm('Cancel this appointment?')">
                            <i class="fas fa-trash-alt"></i>
                        </button>
                    </form>
                </div>
            </td>
        </tr>
        @endforeach
    </x-table>
</x-app-layout>
