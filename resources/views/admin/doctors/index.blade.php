<x-app-layout>
    <x-slot name="header">
        Doctor Management
    </x-slot>

    <x-table 
        :headers="['Doctor', 'Specialization', 'Contact', 'Schedule', 'Status', 'Actions']"
        :actionLink="route('admin.doctors.create')"
        actionText="Add New Doctor"
    >
        @foreach($doctors as $doctor)
        <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/30 transition-colors group">
            <td class="px-6 py-4 whitespace-nowrap">
                <div class="flex items-center">
                    <div class="h-10 w-10 rounded-full bg-indigo-100 flex items-center justify-center text-indigo-600 font-bold overflow-hidden">
                        {{ substr($doctor->user->name, 0, 1) }}
                    </div>
                    <div class="ml-4">
                        <div class="text-sm font-medium text-gray-900 dark:text-white">{{ $doctor->user->name }}</div>
                        <div class="text-xs text-gray-500">License: {{ $doctor->license_number }}</div>
                    </div>
                </div>
            </td>
            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-white font-medium">
                {{ $doctor->specialization }}
            </td>
            <td class="px-6 py-4 whitespace-nowrap text-xs text-gray-500">
                <div>{{ $doctor->user->email }}</div>
                <div>{{ $doctor->user->phone ?? 'N/A' }}</div>
            </td>
            <td class="px-6 py-4 whitespace-nowrap">
                <div class="flex items-center gap-1">
                    @if(is_array($doctor->availability_schedule))
                        @foreach($doctor->availability_schedule as $day)
                            <span class="w-5 h-5 flex items-center justify-center rounded text-[10px] font-bold bg-green-100 text-green-700 dark:bg-green-900/30 dark:text-green-400">
                                {{ substr($day, 0, 1) }}
                            </span>
                        @endforeach
                    @else
                        <span class="text-xs text-gray-400">No schedule</span>
                    @endif
                </div>
            </td>
            <td class="px-6 py-4 whitespace-nowrap">
                <span class="px-2.5 py-0.5 inline-flex text-xs leading-5 font-semibold rounded-full {{ $doctor->is_active ?? true ? 'bg-emerald-100 text-emerald-800 dark:bg-emerald-900/30 dark:text-emerald-400' : 'bg-gray-100 text-gray-800 dark:bg-gray-700 dark:text-gray-300' }}">
                    {{ $doctor->is_active ?? true ? 'Available' : 'Unavailable' }}
                </span>
            </td>
            <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                <div class="flex items-center justify-end gap-2 opacity-0 group-hover:opacity-100 transition-opacity">
                    <a href="{{ route('admin.doctors.edit', $doctor) }}" class="p-1 text-gray-400 hover:text-amber-500 transition-colors" title="Edit">
                        <i class="fas fa-edit"></i>
                    </a>
                </div>
            </td>
        </tr>
        @endforeach
    </x-table>
</x-app-layout>
