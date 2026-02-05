<x-app-layout>
    <x-slot name="header">
        Edit Prescription #{{ $prescription->id }}
    </x-slot>

    <div class="max-w-4xl mx-auto">
        <form action="{{ route('admin.prescriptions.update', $prescription->id) }}" method="POST" class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 overflow-hidden">
            @csrf
            @method('PUT')
            <div class="p-8 space-y-6">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <x-input-label for="patient_id" :value="__('Patient')" />
                        <select id="patient_id" name="patient_id" class="w-full mt-1 border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm">
                            @foreach($patients as $patient)
                                <option value="{{ $patient->id }}" {{ $prescription->patient_id == $patient->id ? 'selected' : '' }}>{{ $patient->name }}</option>
                            @endforeach
                        </select>
                        <x-input-error :messages="$errors->get('patient_id')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="doctor_id" :value="__('Assigned Doctor')" />
                        <select id="doctor_id" name="doctor_id" class="w-full mt-1 border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm">
                            @foreach($doctors as $doctor)
                                <option value="{{ $doctor->id }}" {{ $prescription->doctor_id == $doctor->id ? 'selected' : '' }}>Dr. {{ $doctor->user->name }}</option>
                            @endforeach
                        </select>
                        <x-input-error :messages="$errors->get('doctor_id')" class="mt-2" />
                    </div>
                </div>

                <div>
                    <x-input-label for="date" :value="__('Prescription Date')" />
                    <x-text-input id="date" name="date" type="date" class="mt-1 block w-full" :value="old('date', $prescription->date ? $prescription->date->format('Y-m-d') : '')" required />
                    <x-input-error :messages="$errors->get('date')" class="mt-2" />
                </div>

                <div>
                    <x-input-label for="medicines" :value="__('Medicines & Dosage')" />
                    <textarea id="medicines" name="medicines" rows="5" class="w-full mt-1 border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm">{{ old('medicines', $prescription->medicines) }}</textarea>
                    <x-input-error :messages="$errors->get('medicines')" class="mt-2" />
                </div>

                <div>
                    <x-input-label for="notes" :value="__('Additional Notes')" />
                    <textarea id="notes" name="notes" rows="3" class="w-full mt-1 border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm">{{ old('notes', $prescription->notes) }}</textarea>
                    <x-input-error :messages="$errors->get('notes')" class="mt-2" />
                </div>

                <div>
                    <x-input-label for="status" :value="__('Status')" />
                    <select id="status" name="status" class="w-full mt-1 border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm">
                        <option value="issued" {{ $prescription->status == 'issued' ? 'selected' : '' }}>Issued</option>
                        <option value="dispensed" {{ $prescription->status == 'dispensed' ? 'selected' : '' }}>Dispensed</option>
                        <option value="cancelled" {{ $prescription->status == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                    </select>
                </div>
            </div>

            <div class="px-8 py-4 bg-gray-50 dark:bg-gray-700/50 flex items-center justify-end gap-4">
                <a href="{{ route('admin.prescriptions.index') }}" class="text-sm font-medium text-gray-600 dark:text-gray-400 hover:text-gray-900">Cancel</a>
                <x-primary-button>
                    {{ __('Update Prescription') }}
                </x-primary-button>
            </div>
        </form>
    </div>
</x-app-layout>
