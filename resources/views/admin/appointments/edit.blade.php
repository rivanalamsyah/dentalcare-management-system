<x-app-layout>
    <div class="flex items-center justify-between mb-6">
        <h2 class="text-xl font-bold text-gray-800 dark:text-white">
            {{ __('Edit Appointment') }}
        </h2>
        <a href="{{ route('admin.appointments.index') }}" class="px-4 py-2 bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-300 rounded-xl text-sm font-medium hover:bg-gray-200 dark:hover:bg-gray-600 transition-colors">
            <i class="fas fa-arrow-left mr-2"></i> Back
        </a>
    </div>

    <div class="bg-white dark:bg-gray-800 rounded-2xl p-6 border border-gray-100 dark:border-gray-700 shadow-sm max-w-2xl mx-auto">
        <form action="{{ route('admin.appointments.update', 1) }}" method="POST" class="space-y-6">
            @csrf
            @method('PUT')
            
            <!-- Patient -->
            <div>
                <x-input-label for="patient_id" :value="__('Patient')" />
                <select id="patient_id" name="patient_id" class="block mt-1 w-full border-gray-200 dark:border-gray-700 dark:bg-gray-800 dark:text-white rounded-xl shadow-sm">
                    <option value="1" selected>John Doe</option>
                    <option value="2">Jane Smith</option>
                </select>
                <x-input-error :messages="$errors->get('patient_id')" class="mt-2" />
            </div>

            <!-- Doctor -->
            <div>
                <x-input-label for="doctor_id" :value="__('Doctor')" />
                <select id="doctor_id" name="doctor_id" class="block mt-1 w-full border-gray-200 dark:border-gray-700 dark:bg-gray-800 dark:text-white rounded-xl shadow-sm">
                    <option value="1" selected>Dr. Sarah Smith</option>
                    <option value="2">Dr. John Doe</option>
                </select>
                <x-input-error :messages="$errors->get('doctor_id')" class="mt-2" />
            </div>

            <!-- Date & Time -->
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <x-input-label for="appointment_date" :value="__('Date')" />
                    <x-text-input id="appointment_date" class="block mt-1 w-full" type="date" name="appointment_date" :value="old('appointment_date', '2023-10-24')" required />
                </div>
                <div>
                    <x-input-label for="appointment_time" :value="__('Time')" />
                    <x-text-input id="appointment_time" class="block mt-1 w-full" type="time" name="appointment_time" :value="old('appointment_time', '09:00')" required />
                </div>
            </div>

            <!-- Status -->
            <div>
                <x-input-label for="status" :value="__('Status')" />
                <select id="status" name="status" class="block mt-1 w-full border-gray-200 dark:border-gray-700 dark:bg-gray-800 dark:text-white rounded-xl shadow-sm">
                    <option value="scheduled">Scheduled</option>
                    <option value="confirmed" selected>Confirmed</option>
                    <option value="completed">Completed</option>
                    <option value="cancelled">Cancelled</option>
                </select>
            </div>

            <!-- Notes -->
            <div>
                <x-input-label for="notes" :value="__('Notes')" />
                <textarea id="notes" name="notes" rows="3" class="block mt-1 w-full border-gray-200 dark:border-gray-700 dark:bg-gray-800 dark:text-white rounded-xl shadow-sm">Mild toothache reported.</textarea>
            </div>

            <div class="flex items-center justify-end pt-4">
                <x-primary-button>
                    {{ __('Update Appointment') }}
                </x-primary-button>
            </div>
        </form>
    </div>
</x-app-layout>
