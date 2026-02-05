<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-xl font-bold text-gray-900 dark:text-white leading-tight">Patient Directory</h2>
                <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Manage your patient records and history</p>
            </div>
            <a href="{{ route('doctor.patients.create') }}" class="inline-flex items-center px-5 py-2.5 border border-transparent rounded-xl shadow-sm text-sm font-bold text-white bg-dental-blue-600 hover:bg-dental-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-dental-blue-500 transition-all hover:shadow-lg hover:shadow-dental-blue-500/30">
                <i class="fas fa-plus mr-2"></i>
                Add Patient
            </a>
        </div>
    </x-slot>

    <!-- Table Component -->
    <x-table :headers="['Patient', 'Contact Info', 'Gender/Age', 'Last Visit', 'Status', 'Actions']">
        @foreach($patients as $patient)
        <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/30 transition-colors group">
            <td class="px-6 py-4 whitespace-nowrap">
                <div class="flex items-center">
                    <div class="flex-shrink-0 h-10 w-10">
                        <div class="h-10 w-10 rounded-full bg-gradient-to-br from-dental-blue-100 to-dental-teal-100 dark:from-dental-blue-900/30 dark:to-dental-teal-900/30 flex items-center justify-center text-dental-blue-600 dark:text-dental-blue-400 font-bold text-sm">
                             {{ substr($patient->name, 0, 1) }}
                        </div>
                    </div>
                    <div class="ml-4">
                        <div class="text-sm font-bold text-gray-900 dark:text-white group-hover:text-dental-blue-600 transition-colors">{{ $patient->name }}</div>
                        <div class="text-xs text-gray-500">ID: #{{ str_pad($patient->id, 5, '0', STR_PAD_LEFT) }}</div>
                    </div>
                </div>
            </td>
            <td class="px-6 py-4 whitespace-nowrap">
                <div class="text-sm text-gray-900 dark:text-white">{{ $patient->phone }}</div>
                <div class="text-xs text-gray-500">{{ $patient->email }}</div>
            </td>
            <td class="px-6 py-4 whitespace-nowrap">
                <div class="text-sm text-gray-900 dark:text-white capitalize">{{ $patient->gender }}</div>
                <div class="text-xs text-gray-500">{{ $patient->date_of_birth ? $patient->date_of_birth->age . ' years' : 'N/A' }}</div>
            </td>
            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-400">
                @php $lastVisit = $patient->appointments()->where('status', 'completed')->latest()->first(); @endphp
                {{ $lastVisit ? $lastVisit->scheduled_at->format('M d, Y') : 'No past visits' }}
            </td>
            <td class="px-6 py-4 whitespace-nowrap">
                <span class="px-2.5 py-0.5 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800 dark:bg-green-900/30 dark:text-green-300">
                    Active
                </span>
            </td>
            <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                <div class="flex items-center justify-end gap-2">
                    <a href="{{ route('doctor.patients.show', $patient->id) }}" class="text-gray-400 hover:text-dental-blue-600 dark:hover:text-dental-blue-400 transition-colors" title="View Records">
                        <i class="fas fa-folder-open"></i>
                    </a>
                    <a href="{{ route('doctor.patients.edit', $patient->id) }}" class="text-gray-400 hover:text-amber-500 transition-colors" title="Edit">
                        <i class="fas fa-edit"></i>
                    </a>
                    <form action="{{ route('doctor.patients.destroy', $patient->id) }}" method="POST" class="inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-gray-400 hover:text-red-500 transition-colors" onclick="return confirm('Are you sure you want to delete this patient?')" title="Delete">
                            <i class="fas fa-trash-alt"></i>
                        </button>
                    </form>
                </div>
            </td>
        </tr>
        @endforeach
    </x-table>
</x-app-layout>
