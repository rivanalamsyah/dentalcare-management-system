<x-app-layout>
    <div class="flex items-center justify-between mb-6">
        <h2 class="text-xl font-bold text-gray-800 dark:text-white">
            {{ __('Write Prescription') }}
        </h2>
        <a href="{{ route('doctor.prescriptions.index') }}" class="px-4 py-2 bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-300 rounded-xl text-sm font-medium hover:bg-gray-200 dark:hover:bg-gray-600 transition-colors">
            <i class="fas fa-arrow-left mr-2"></i> Cancel
        </a>
    </div>

    <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 p-8 max-w-4xl mx-auto">
        <!-- Rx Header Symbol -->
        <div class="flex justify-between items-start mb-8 border-b border-gray-100 dark:border-gray-700 pb-4">
            <div class="flex items-center gap-4">
                 <div class="h-16 w-16 bg-blue-50 dark:bg-blue-900/20 rounded-xl flex items-center justify-center text-4xl font-serif font-bold text-dental-blue-600 dark:text-dental-blue-400 italic">
                    Rx
                </div>
                <div>
                    <h3 class="font-bold text-gray-900 dark:text-white text-lg">New Prescription</h3>
                    <p class="text-sm text-gray-500">Dr. {{ auth()->user()->name }} • License #{{ auth()->user()->doctor->license_number ?? 'N/A' }}</p>
                </div>
            </div>
            <div class="text-right">
                <p class="text-sm text-gray-500">Date</p>
                <p class="font-bold text-gray-900 dark:text-white">{{ date('M d, Y') }}</p>
            </div>
        </div>

        <form action="{{ route('doctor.prescriptions.store') }}" method="POST" class="space-y-8">
            @csrf
            <!-- Patient Selector -->
            <div>
                <x-input-label for="patient" :value="__('Patient')" />
                <select id="patient" name="patient_id" class="mt-1 block w-full border-gray-200 dark:border-gray-700 dark:bg-gray-800 dark:text-white rounded-xl shadow-sm focus:border-dental-blue-500 focus:ring-dental-blue-500 p-3" required>
                    <option value="">Select Patient...</option>
                    @foreach($patients as $patient)
                        <option value="{{ $patient->id }}">{{ $patient->name }} - {{ $patient->date_of_birth->age }} Y/O</option>
                    @endforeach
                </select>
                <x-input-error :messages="$errors->get('patient_id')" class="mt-2" />
            </div>

            <!-- Medications -->
            <div>
                <x-input-label for="medicines" :value="__('Medications')" />
                <textarea id="medicines" name="medicines" rows="4" class="mt-1 block w-full border-gray-200 dark:border-gray-700 dark:bg-gray-800 dark:text-white rounded-xl shadow-sm focus:border-dental-blue-500 focus:ring-dental-blue-500" placeholder="e.g. Amoxicillin 500mg (3x1 for 7 days)..." required>{{ old('medicines') }}</textarea>
                <x-input-error :messages="$errors->get('medicines')" class="mt-2" />
            </div>

            <!-- Notes -->
            <div>
                 <x-input-label for="notes" :value="__('Pharmacist Notes / Instructions')" />
                 <textarea id="notes" name="notes" rows="3" class="mt-1 block w-full border-gray-200 dark:border-gray-700 dark:bg-gray-800 dark:text-white rounded-xl shadow-sm focus:border-dental-blue-500 focus:ring-dental-blue-500" placeholder="e.g. Take with food..."></textarea>
            </div>

            <!-- Warning -->
             <div class="flex items-start gap-3 p-4 bg-yellow-50 dark:bg-yellow-900/20 rounded-xl border border-yellow-100 dark:border-yellow-800">
                <i class="fas fa-exclamation-triangle text-yellow-600 dark:text-yellow-400 mt-0.5"></i>
                <div class="text-sm text-yellow-800 dark:text-yellow-200">
                    <span class="font-bold block mb-1">Allergy Warning</span>
                    Patient has a known allergy to <span class="font-bold">Penicillin</span>. Please verify prescriptions.
                </div>
            </div>

            <div class="flex items-center justify-end pt-8 gap-4">
                 <x-secondary-button>Save Draft</x-secondary-button>
                <button type="submit" class="inline-flex items-center px-6 py-3 border border-transparent text-sm font-bold rounded-xl shadow-sm text-white bg-dental-blue-600 hover:bg-dental-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-dental-blue-500 transition-all hover:shadow-lg">
                    <i class="fas fa-print mr-2"></i> Save & Print
                </button>
            </div>
        </form>
    </div>
</x-app-layout>
