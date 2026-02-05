<x-app-layout>
    <x-slot name="header">
        Book New Appointment
    </x-slot>

    <div class="max-w-3xl mx-auto">
        <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 overflow-hidden">
            <div class="p-6 border-b border-gray-100 dark:border-gray-700 bg-gray-50/50 dark:bg-gray-700/20">
                <h3 class="text-lg font-bold text-gray-900 dark:text-white">Appointment Details</h3>
                <p class="text-sm text-gray-500 dark:text-gray-400">Fill in the information to schedule a new visit.</p>
            </div>
            
            <form action="{{ route('admin.appointments.store') }}" method="POST" class="p-6 space-y-6">
                @csrf
                
                <!-- Patient Selection -->
                <div>
                    <x-input-label for="patient_id" value="Patient" />
                    <div class="mt-1 relative">
                        <select id="patient_id" name="patient_id" class="block w-full pl-3 pr-10 py-3 text-base border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white focus:outline-none focus:ring-dental-blue-500 focus:border-dental-blue-500 sm:text-sm rounded-xl shadow-sm">
                            <option value="">Select a patient...</option>
                            <option value="1">Patient One</option>
                            <option value="2">Patient Two</option>
                        </select>
                        <div class="absolute inset-y-0 right-0 flex items-center px-2 pointer-events-none">
                            <i class="fas fa-chevron-down text-gray-400 text-xs"></i>
                        </div>
                    </div>
                </div>

                <!-- Doctor Selection -->
                <div>
                    <x-input-label for="doctor_id" value="Doctor" />
                    <div class="mt-1 relative">
                         <select id="doctor_id" name="doctor_id" class="block w-full pl-3 pr-10 py-3 text-base border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white focus:outline-none focus:ring-dental-blue-500 focus:border-dental-blue-500 sm:text-sm rounded-xl shadow-sm">
                            <option value="">Select a doctor...</option>
                            <option value="1">Dr. Smith (Orthodontist)</option>
                            <option value="2">Dr. Jones (General Dentist)</option>
                        </select>
                         <div class="absolute inset-y-0 right-0 flex items-center px-2 pointer-events-none">
                            <i class="fas fa-chevron-down text-gray-400 text-xs"></i>
                        </div>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Date -->
                    <div>
                        <x-input-label for="date" value="Date" />
                        <x-text-input id="date" type="date" name="date" class="mt-1 block w-full" />
                    </div>

                    <!-- Time -->
                    <div>
                        <x-input-label for="time" value="Time" />
                        <x-text-input id="time" type="time" name="time" class="mt-1 block w-full" />
                    </div>
                </div>

                <!-- Type/Reason -->
                <div>
                    <x-input-label for="type" value="Reason for Visit" />
                     <div class="mt-1 relative">
                        <select id="type" name="type" class="block w-full pl-3 pr-10 py-3 text-base border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white focus:outline-none focus:ring-dental-blue-500 focus:border-dental-blue-500 sm:text-sm rounded-xl shadow-sm">
                            <option value="checkup">Regular Checkup</option>
                            <option value="cleaning">Cleaning</option>
                            <option value="emergency">Emergency</option>
                            <option value="surgery">Surgery</option>
                        </select>
                         <div class="absolute inset-y-0 right-0 flex items-center px-2 pointer-events-none">
                            <i class="fas fa-chevron-down text-gray-400 text-xs"></i>
                        </div>
                    </div>
                </div>

                <!-- Notes -->
                <div>
                    <x-input-label for="notes" value="Notes (Optional)" />
                    <textarea id="notes" name="notes" rows="3" class="mt-1 block w-full border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white rounded-xl shadow-sm focus:border-dental-blue-500 focus:ring-dental-blue-500 sm:text-sm" placeholder="Add any specific instructions or symptoms..."></textarea>
                </div>

                <!-- Actions -->
                <div class="flex items-center justify-end gap-3 pt-4 border-t border-gray-100 dark:border-gray-700">
                    <a href="{{ route('admin.appointments.index') }}" class="px-4 py-2 text-sm font-medium text-gray-700 dark:text-gray-300 bg-white dark:bg-gray-800 border border-gray-300 dark:border-gray-600 rounded-xl hover:bg-gray-50 dark:hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-dental-blue-500 transition-colors">
                        Cancel
                    </a>
                    <button type="submit" class="inline-flex items-center px-6 py-2 border border-transparent text-sm font-medium rounded-xl shadow-sm text-white bg-dental-blue-600 hover:bg-dental-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-dental-blue-500 transition-all hover:shadow-md">
                        <i class="fas fa-check mr-2"></i>
                        Confirm Booking
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
