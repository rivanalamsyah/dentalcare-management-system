<x-app-layout>
    <x-slot name="header">
        Patient Management
    </x-slot>

    <x-table 
        :headers="['Patient', 'Contact', 'Date of Birth', 'Gender', 'Actions']"
        :actionLink="route('admin.patients.create')"
        actionText="Add New Patient"
        :pagination="$patients->links()"
    >
        @foreach($patients as $patient)
        <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/30 transition-colors group">
            <td class="px-6 py-4 whitespace-nowrap">
                <div class="flex items-center">
                    <div class="h-10 w-10 rounded-full bg-gray-200 flex items-center justify-center text-gray-500 font-bold overflow-hidden">
                        {{ substr($patient->name, 0, 1) }}
                    </div>
                    <div class="ml-4">
                        <div class="text-sm font-medium text-gray-900 dark:text-white">{{ $patient->name }}</div>
                        <div class="text-sm text-gray-500 dark:text-gray-400">{{ $patient->email }}</div>
                    </div>
                </div>
            </td>
            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-400">
                {{ $patient->phone }}
            </td>
            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-400">
                {{ $patient->date_of_birth ? $patient->date_of_birth->format('M d, Y') : 'N/A' }}
            </td>
            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-400 capitalize">
                {{ $patient->gender }}
            </td>
            <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                <div class="flex items-center justify-end gap-2 opacity-0 group-hover:opacity-100 transition-opacity">
                    <a href="{{ route('admin.patients.show', $patient) }}" class="p-1 text-gray-400 hover:text-dental-blue-600 dark:hover:text-dental-blue-400 transition-colors" title="View Detail">
                        <i class="fas fa-eye"></i>
                    </a>
                    <a href="{{ route('admin.patients.edit', $patient) }}" class="p-1 text-gray-400 hover:text-amber-500 transition-colors" title="Edit">
                        <i class="fas fa-edit"></i>
                    </a>
                    <form action="{{ route('admin.patients.destroy', $patient) }}" method="POST" class="inline" onsubmit="return confirm('Are you sure you want to delete this patient?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="p-1 text-gray-400 hover:text-red-600 dark:hover:text-red-400 transition-colors" title="Delete">
                            <i class="fas fa-trash"></i>
                        </button>
                    </form>
                </div>
            </td>
        </tr>
        @endforeach
    </x-table>
</x-app-layout>
