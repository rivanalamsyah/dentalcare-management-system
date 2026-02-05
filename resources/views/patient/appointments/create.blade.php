<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-xl font-bold text-gray-900 dark:text-white leading-tight">Book Appointment</h2>
                <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Schedule your next visit</p>
            </div>
            <a href="{{ route('patient.appointments.index') }}" class="text-sm font-medium text-gray-500 hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-300 transition-colors">
                <i class="fas fa-arrow-left mr-1"></i> My Appointments
            </a>
        </div>
    </x-slot>

    <div class="max-w-4xl mx-auto" x-data="{ step: 1, type: '', date: '', doctor: '' }">
        <!-- Progress Steps -->
        <div class="mb-8">
            <div class="flex items-center justify-between w-full relative">
                <div class="absolute left-0 top-1/2 transform -translate-y-1/2 w-full h-1 bg-gray-200 dark:bg-gray-700 -z-10"></div>
                <div class="absolute left-0 top-1/2 transform -translate-y-1/2 h-1 bg-dental-blue-500 -z-10 transition-all duration-300" :style="'width: ' + ((step - 1) / 2 * 100) + '%'"></div>

                <div class="flex flex-col items-center gap-2 bg-gray-50 dark:bg-gray-900 px-2" :class="step >= 1 ? 'text-dental-blue-600 dark:text-dental-blue-400' : 'text-gray-400'">
                    <div class="w-8 h-8 rounded-full flex items-center justify-center font-bold text-sm border-2 transition-all duration-300" 
                        :class="step >= 1 ? 'bg-dental-blue-500 border-dental-blue-500 text-white' : 'bg-white dark:bg-gray-800 border-gray-300 dark:border-gray-600'">
                        1
                    </div>
                    <span class="text-xs font-semibold">Service</span>
                </div>
                <div class="flex flex-col items-center gap-2 bg-gray-50 dark:bg-gray-900 px-2" :class="step >= 2 ? 'text-dental-blue-600 dark:text-dental-blue-400' : 'text-gray-400'">
                    <div class="w-8 h-8 rounded-full flex items-center justify-center font-bold text-sm border-2 transition-all duration-300"
                        :class="step >= 2 ? 'bg-dental-blue-500 border-dental-blue-500 text-white' : 'bg-white dark:bg-gray-800 border-gray-300 dark:border-gray-600'">
                        2
                    </div>
                    <span class="text-xs font-semibold">Date & Doctor</span>
                </div>
                <div class="flex flex-col items-center gap-2 bg-gray-50 dark:bg-gray-900 px-2" :class="step >= 3 ? 'text-dental-blue-600 dark:text-dental-blue-400' : 'text-gray-400'">
                    <div class="w-8 h-8 rounded-full flex items-center justify-center font-bold text-sm border-2 transition-all duration-300"
                        :class="step >= 3 ? 'bg-dental-blue-500 border-dental-blue-500 text-white' : 'bg-white dark:bg-gray-800 border-gray-300 dark:border-gray-600'">
                        3
                    </div>
                    <span class="text-xs font-semibold">Confirm</span>
                </div>
            </div>
        </div>

        <form method="POST" action="{{ route('patient.appointments.store') }}">
            @csrf
            
            <!-- Step 1: Select Service Type -->
            <div x-show="step === 1" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-x-4" x-transition:enter-end="opacity-100 translate-x-0">
                <h3 class="text-lg font-bold text-gray-900 dark:text-white mb-6">What type of appointment do you need?</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    @foreach($services as $service)
                    <label class="cursor-pointer">
                        <input type="radio" name="service_id" value="{{ $service->id }}" class="peer sr-only" x-model="type" data-name="{{ $service->name }}">
                        <div class="p-6 rounded-2xl border-2 border-gray-200 dark:border-gray-700 hover:border-dental-blue-300 dark:hover:border-dental-blue-700 peer-checked:border-dental-blue-500 peer-checked:bg-dental-blue-50 dark:peer-checked:bg-dental-blue-900/20 transition-all h-full">
                            <i class="fas fa-stethoscope text-3xl text-gray-400 peer-checked:text-dental-blue-500 mb-4"></i>
                            <h4 class="font-bold text-gray-900 dark:text-white">{{ $service->name }}</h4>
                            <p class="text-sm text-gray-500 mt-2">{{ $service->description }}</p>
                            <p class="text-sm font-bold text-dental-blue-600 mt-2">Rp{{ number_format($service->price, 0, ',', '.') }}</p>
                        </div>
                    </label>
                    @endforeach
                </div>
            </div>

            <!-- Step 2: Date & Doctor -->
            <div x-show="step === 2" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-x-4" x-transition:enter-end="opacity-100 translate-x-0" style="display: none;">
                 <h3 class="text-lg font-bold text-gray-900 dark:text-white mb-6">Choose Date and Doctor</h3>
                 
                 <div class="space-y-6">
                    <div>
                        <x-input-label for="appointment_date" :value="__('Preferred Date')" />
                        <x-text-input id="appointment_date" class="block mt-1 w-full" type="date" name="date" x-model="date" required />
                    </div>

                    <div>
                        <x-input-label for="doctor" :value="__('Preferred Doctor (Optional)')" />
                        <select id="doctor" name="doctor_id" x-model="doctor" class="block mt-1 w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-dental-blue-500 dark:focus:border-dental-blue-600 focus:ring-dental-blue-500 dark:focus:ring-dental-blue-600 rounded-xl shadow-sm">
                            <option value="">Any Available Doctor</option>
                            @foreach($doctors as $doc)
                                <option value="{{ $doc->id }}">Dr. {{ $doc->user->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                         <x-input-label for="notes" :value="__('Notes / Symptoms')" />
                        <textarea id="notes" name="notes" rows="3" class="block mt-1 w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-dental-blue-500 dark:focus:border-dental-blue-600 focus:ring-dental-blue-500 dark:focus:ring-dental-blue-600 rounded-xl shadow-sm" placeholder="Describe your issue..."></textarea>
                    </div>
                 </div>
            </div>

             <!-- Step 3: Confirmation -->
            <div x-show="step === 3" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-x-4" x-transition:enter-end="opacity-100 translate-x-0" style="display: none;">
                <div class="text-center py-8">
                     <div class="h-20 w-20 bg-dental-blue-100 dark:bg-dental-blue-900/30 rounded-full flex items-center justify-center text-dental-blue-600 dark:text-dental-blue-400 text-3xl mx-auto mb-6">
                        <i class="fas fa-check"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 dark:text-white">Confirm Booking</h3>
                    <p class="text-gray-500 mt-2">Please review your appointment details.</p>

                    <div class="bg-gray-50 dark:bg-gray-800 rounded-xl p-6 max-w-md mx-auto mt-8 text-left space-y-4">
                        <div class="flex justify-between">
                            <span class="text-gray-500 text-sm">Service Type</span>
                            <span class="font-bold text-gray-900 dark:text-white capitalize" x-text="type"></span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-500 text-sm">Date</span>
                            <span class="font-bold text-gray-900 dark:text-white" x-text="date"></span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-500 text-sm">Doctor</span>
                            <span class="font-bold text-gray-900 dark:text-white" x-text="doctor ? 'Selected Doctor' : 'Any Available'"></span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Navigation Buttons -->
            <div class="flex justify-between mt-8 pt-6 border-t border-gray-100 dark:border-gray-700">
                <button type="button" x-show="step > 1" @click="step--" class="px-6 py-2.5 rounded-xl border border-gray-300 dark:border-gray-600 text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-700 font-medium transition-colors">
                    Back
                </button>
                <div x-show="step === 1" class="ml-auto"></div> <!-- Spacer -->

                <button type="button" x-show="step < 3" @click="if(step === 1 && !type) { alert('Please select a service'); return; } step++" class="ml-auto px-6 py-2.5 rounded-xl bg-dental-blue-600 text-white hover:bg-dental-blue-700 font-bold shadow-lg shadow-dental-blue-500/30 transition-all">
                    Next Step
                </button>

                <button type="submit" x-show="step === 3" class="ml-auto px-8 py-2.5 rounded-xl bg-dental-blue-600 text-white hover:bg-dental-blue-700 font-bold shadow-lg shadow-dental-blue-500/30 transition-all">
                    Confirm Booking
                </button>
            </div>
        </form>
    </div>
</x-app-layout>
