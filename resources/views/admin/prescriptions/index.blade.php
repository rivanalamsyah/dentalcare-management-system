<x-app-layout>
    <x-slot name="header">
        Prescription Management
    </x-slot>

    <div class="bg-white dark:bg-gray-800 rounded-2xl border border-gray-100 dark:border-gray-700 shadow-sm overflow-hidden">
        <div class="p-6 border-b border-gray-100 dark:border-gray-700 flex justify-between items-center">
            <h3 class="font-bold text-gray-900 dark:text-white">All Prescriptions</h3>
            <a href="{{ route('admin.prescriptions.create') }}" class="bg-dental-blue-600 text-white px-4 py-2 rounded-lg text-sm font-bold hover:bg-dental-blue-700 transition-colors">
                <i class="fas fa-plus mr-2"></i> New Prescription
            </a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-gray-50 dark:bg-gray-700/50 text-gray-500 dark:text-gray-400 uppercase text-xs">
                    <tr>
                        <th class="px-6 py-4 font-semibold">Date</th>
                        <th class="px-6 py-4 font-semibold">Patient</th>
                        <th class="px-6 py-4 font-semibold">Doctor</th>
                        <th class="px-6 py-4 font-semibold">Medicines</th>
                        <th class="px-6 py-4 font-semibold">Status</th>
                        <th class="px-6 py-4 font-semibold text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 dark:divide-gray-700">
                    @forelse($prescriptions as $prescription)
                    <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/30 transition-colors">
                        <td class="px-6 py-4 whitespace-nowrap text-gray-900 dark:text-white">
                            {{ $prescription->date ? $prescription->date->format('M d, Y') : 'N/A' }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap font-medium text-gray-900 dark:text-white">
                            {{ $prescription->patient->name ?? 'Unknown' }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-gray-600 dark:text-gray-400">
                            Dr. {{ $prescription->doctor->user->name ?? 'N/A' }}
                        </td>
                        <td class="px-6 py-4 text-gray-600 dark:text-gray-400 max-w-xs truncate">
                            {{ $prescription->medicines }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium 
                                {{ $prescription->status === 'dispensed' ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800' }}">
                                {{ ucfirst($prescription->status) }}
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                            <div class="flex items-center justify-end gap-2">
                                <a href="{{ route('admin.prescriptions.show', $prescription->id) }}" class="p-1 text-gray-400 hover:text-dental-blue-600 transition-colors">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="{{ route('doctor.prescriptions.show', $prescription->id) }}" target="_blank" class="p-1 text-gray-400 hover:text-dental-blue-600 transition-colors">
                                    <i class="fas fa-print"></i>
                                </a>
                            </div>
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
        @if($prescriptions->hasPages())
        <div class="p-6 border-t border-gray-100 dark:border-gray-700">
            {{ $prescriptions->links() }}
        </div>
        @endif
    </div>
</x-app-layout>
