<x-app-layout>
    <x-slot name="header">
        My Prescriptions
    </x-slot>

    <div class="space-y-6">
        @forelse($prescriptions as $prescription)
        <div class="bg-white dark:bg-gray-800 rounded-2xl p-6 border border-gray-100 dark:border-gray-700 shadow-sm">
            <div class="flex items-start justify-between mb-4">
                <div class="flex items-center gap-4">
                    <div class="h-12 w-12 rounded-xl bg-green-50 dark:bg-green-900/20 text-green-600 dark:text-green-400 flex items-center justify-center text-xl">
                        <i class="fas fa-prescription"></i>
                    </div>
                    <div>
                        <h3 class="font-bold text-gray-900 dark:text-white">Prescription from Dr. {{ $prescription->doctor->user->name ?? 'Unknown' }}</h3>
                        <p class="text-sm text-gray-500">{{ $prescription->date->format('M d, Y') }}</p>
                    </div>
                </div>
                <span class="px-3 py-1 rounded-full text-xs font-semibold {{ $prescription->status === 'dispensed' ? 'bg-blue-100 text-blue-700' : 'bg-green-100 text-green-700' }}">
                    {{ ucfirst($prescription->status) }}
                </span>
            </div>
            
            <div class="p-4 bg-gray-50 dark:bg-gray-700/30 rounded-xl mb-4">
                <h4 class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-2">Medicines</h4>
                <p class="text-gray-700 dark:text-gray-300 whitespace-pre-line">{{ $prescription->medicines }}</p>
            </div>

            @if($prescription->notes)
            <div class="mb-4">
                <h4 class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-1">Notes</h4>
                <p class="text-sm text-gray-600 dark:text-gray-400">{{ $prescription->notes }}</p>
            </div>
            @endif

            <div class="flex justify-end">
                <a href="{{ route('patient.prescriptions.show', $prescription->id) }}" class="text-sm font-bold text-dental-blue-600 hover:text-dental-blue-700 bg-dental-blue-50 dark:bg-dental-blue-900/10 px-4 py-2 rounded-lg transition-colors">
                    View Details
                </a>
            </div>
        </div>
        @empty
        <div class="bg-white dark:bg-gray-800 rounded-2xl p-12 text-center border border-dashed border-gray-300 dark:border-gray-700">
            <div class="h-16 w-16 bg-gray-50 dark:bg-gray-900/50 rounded-full flex items-center justify-center mx-auto mb-4 text-gray-400">
                <i class="fas fa-prescription text-2xl"></i>
            </div>
            <h3 class="text-lg font-bold text-gray-700 dark:text-gray-300">No prescriptions found</h3>
            <p class="text-gray-500 max-w-xs mx-auto mt-1">When your doctor issues a prescription, it will appear here.</p>
        </div>
        @endforelse

        <div class="mt-4">
            {{ $prescriptions->links() }}
        </div>
    </div>
</x-app-layout>
