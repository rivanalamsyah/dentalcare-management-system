<x-app-layout>
    <x-slot name="header">
        Prescriptions
    </x-slot>

    <div class="flex justify-between items-center mb-6">
        <h2 class="text-xl font-bold text-gray-900 dark:text-white">Prescription Management</h2>
        <a href="{{ route('doctor.prescriptions.create') }}" class="px-5 py-2.5 bg-dental-blue-600 hover:bg-dental-blue-700 text-white font-medium rounded-xl shadow-lg shadow-dental-blue-500/20 transition-all flex items-center gap-2">
            <i class="fas fa-plus"></i> New Prescription
        </a>
    </div>

    <!-- Search/Filter -->
    <div class="bg-white dark:bg-gray-800 rounded-2xl p-4 mb-6 border border-gray-100 dark:border-gray-700 shadow-sm flex flex-col sm:flex-row gap-4">
        <div class="flex-1 relative">
            <i class="fas fa-search absolute left-4 top-3.5 text-gray-400"></i>
            <input type="text" placeholder="Search by patient name or ID..." class="w-full pl-11 pr-4 py-3 rounded-xl border border-gray-200 dark:border-gray-600 dark:bg-gray-700 dark:text-white focus:ring-2 focus:ring-dental-blue-500 focus:border-transparent outline-none transition-all">
        </div>
        <select class="px-4 py-3 rounded-xl border border-gray-200 dark:border-gray-600 dark:bg-gray-700 dark:text-white focus:ring-2 focus:ring-dental-blue-500 focus:border-transparent outline-none transition-all">
            <option>All Statuses</option>
            <option>Active</option>
            <option>Expired</option>
        </select>
    </div>

    <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-gray-50 dark:bg-gray-700/50 text-gray-500 uppercase font-semibold">
                    <tr>
                        <th class="px-6 py-4">Prescription ID</th>
                        <th class="px-6 py-4">Patient</th>
                        <th class="px-6 py-4">Medications</th>
                        <th class="px-6 py-4">Date Prescribed</th>
                        <th class="px-6 py-4">Status</th>
                        <th class="px-6 py-4 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 dark:divide-gray-700">
                    @forelse($prescriptions as $prescription)
                    <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/30 transition-colors">
                        <td class="px-6 py-4 font-mono text-gray-500">RX-{{ str_pad($prescription->id, 4, '0', STR_PAD_LEFT) }}</td>
                        <td class="px-6 py-4">
                             <div class="flex items-center gap-3">
                                 <div class="h-8 w-8 rounded-full bg-teal-100 dark:bg-teal-900/30 flex items-center justify-center text-teal-600 dark:text-teal-400 font-bold text-xs">
                                     {{ substr($prescription->patient->name ?? 'P', 0, 1) }}
                                 </div>
                                 <span class="font-medium text-gray-900 dark:text-white">{{ $prescription->patient->name ?? 'Unknown Patient' }}</span>
                            </div>
                        </td>
                        <td class="px-6 py-4 text-gray-600 dark:text-gray-300">
                            {{ $prescription->medicines }}
                        </td>
                        <td class="px-6 py-4 text-gray-600 dark:text-gray-300">{{ $prescription->date ? $prescription->date->format('M d, Y') : 'N/A' }}</td>
                        <td class="px-6 py-4">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium 
                                {{ $prescription->status === 'dispensed' ? 'bg-green-100 text-green-700 dark:bg-green-900/30 dark:text-green-300' : 'bg-yellow-100 text-yellow-700 dark:bg-yellow-900/30 dark:text-yellow-300' }}">
                                {{ ucfirst($prescription->status) }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-right">
                            <a href="{{ route('doctor.prescriptions.show', $prescription) }}" class="text-gray-400 hover:text-dental-blue-600 dark:hover:text-dental-blue-400 mx-1" title="View / Print">
                                <i class="fas fa-print"></i>
                            </a>
                            <form action="{{ route('doctor.prescriptions.destroy', $prescription) }}" method="POST" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-gray-400 hover:text-red-600 dark:hover:text-red-400 mx-1" title="Delete" onclick="return confirm('Delete this prescription?')">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-6 py-8 text-center text-gray-500">
                            No prescriptions found.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>
