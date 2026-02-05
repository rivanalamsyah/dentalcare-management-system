<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-xl font-bold text-gray-900 dark:text-white leading-tight">Edit Patient Record</h2>
                <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Update information for {{ $patient->first_name }} {{ $patient->last_name }}</p>
            </div>
            <a href="{{ route('doctor.patients.index') }}" class="text-sm font-medium text-gray-500 hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-300 transition-colors">
                <i class="fas fa-arrow-left mr-1"></i> Back to Directory
            </a>
        </div>
    </x-slot>

    <div class="max-w-4xl mx-auto">
        <form method="POST" action="{{ route('doctor.patients.update', $patient) }}" class="space-y-6">
            @csrf
            @method('PUT')

            <!-- Personal Information Card -->
            <div class="bg-white dark:bg-gray-800 rounded-2xl border border-gray-100 dark:border-gray-700 shadow-sm p-6 sm:p-8">
                <div class="mb-6">
                    <h3 class="text-lg font-bold text-gray-900 dark:text-white flex items-center gap-2">
                        <div class="h-8 w-8 rounded-lg bg-dental-blue-50 dark:bg-dental-blue-900/30 flex items-center justify-center text-dental-blue-600 dark:text-dental-blue-400">
                            <i class="fas fa-user"></i>
                        </div>
                        Personal Information
                    </h3>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    @php
                        $names = explode(' ', $patient->name, 2);
                        $firstName = $names[0] ?? '';
                        $lastName = $names[1] ?? '';
                    @endphp
                    <!-- First Name -->
                    <div>
                        <x-input-label for="first_name" :value="__('First Name')" />
                        <x-text-input id="first_name" class="block mt-1 w-full" type="text" name="first_name" :value="old('first_name', $firstName)" required autofocus />
                        <x-input-error :messages="$errors->get('first_name')" class="mt-2" />
                    </div>

                    <!-- Last Name -->
                    <div>
                        <x-input-label for="last_name" :value="__('Last Name')" />
                        <x-text-input id="last_name" class="block mt-1 w-full" type="text" name="last_name" :value="old('last_name', $lastName)" required />
                        <x-input-error :messages="$errors->get('last_name')" class="mt-2" />
                    </div>

                    <!-- Date of Birth -->
                    <div>
                        <x-input-label for="date_of_birth" :value="__('Date of Birth')" />
                        <x-text-input id="date_of_birth" class="block mt-1 w-full" type="date" name="date_of_birth" :value="old('date_of_birth', $patient->date_of_birth)" required />
                        <x-input-error :messages="$errors->get('date_of_birth')" class="mt-2" />
                    </div>

                    <!-- Gender -->
                    <div>
                        <x-input-label for="gender" :value="__('Gender')" />
                        <select id="gender" name="gender" class="block mt-1 w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-dental-blue-500 dark:focus:border-dental-blue-600 focus:ring-dental-blue-500 dark:focus:ring-dental-blue-600 rounded-xl shadow-sm">
                            <option value="">Select Gender</option>
                            <option value="male" {{ old('gender', $patient->gender) == 'male' ? 'selected' : '' }}>Male</option>
                            <option value="female" {{ old('gender', $patient->gender) == 'female' ? 'selected' : '' }}>Female</option>
                            <option value="other" {{ old('gender', $patient->gender) == 'other' ? 'selected' : '' }}>Other</option>
                        </select>
                        <x-input-error :messages="$errors->get('gender')" class="mt-2" />
                    </div>
                </div>
            </div>

            <!-- Contact Information Card -->
            <div class="bg-white dark:bg-gray-800 rounded-2xl border border-gray-100 dark:border-gray-700 shadow-sm p-6 sm:p-8">
                <div class="mb-6">
                     <h3 class="text-lg font-bold text-gray-900 dark:text-white flex items-center gap-2">
                        <div class="h-8 w-8 rounded-lg bg-teal-50 dark:bg-teal-900/30 flex items-center justify-center text-teal-600 dark:text-teal-400">
                            <i class="fas fa-address-card"></i>
                        </div>
                        Contact Details
                    </h3>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Email -->
                    <div>
                         <x-input-label for="email" :value="__('Email Address')" />
                        <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email', $patient->email)" />
                         <x-input-error :messages="$errors->get('email')" class="mt-2" />
                    </div>

                    <!-- Phone -->
                    <div>
                         <x-input-label for="phone" :value="__('Phone Number')" />
                        <x-text-input id="phone" class="block mt-1 w-full" type="tel" name="phone" :value="old('phone', $patient->phone)" required />
                         <x-input-error :messages="$errors->get('phone')" class="mt-2" />
                    </div>

                    <!-- Address -->
                    <div class="md:col-span-2">
                         <x-input-label for="address" :value="__('Address')" />
                         <textarea id="address" name="address" rows="3" class="block mt-1 w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-dental-blue-500 dark:focus:border-dental-blue-600 focus:ring-dental-blue-500 dark:focus:ring-dental-blue-600 rounded-xl shadow-sm">{{ old('address', $patient->address) }}</textarea>
                         <x-input-error :messages="$errors->get('address')" class="mt-2" />
                    </div>
                </div>
            </div>

            <!-- Medical History (Simplified) -->
             <div class="bg-white dark:bg-gray-800 rounded-2xl border border-gray-100 dark:border-gray-700 shadow-sm p-6 sm:p-8">
                <div class="mb-6">
                     <h3 class="text-lg font-bold text-gray-900 dark:text-white flex items-center gap-2">
                        <div class="h-8 w-8 rounded-lg bg-red-50 dark:bg-red-900/30 flex items-center justify-center text-red-600 dark:text-red-400">
                            <i class="fas fa-heartbeat"></i>
                        </div>
                        Medical & Insurance
                    </h3>
                </div>
                 <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Insurance Provider -->
                    <div>
                         <x-input-label for="insurance_provider" :value="__('Insurance Provider')" />
                        <x-text-input id="insurance_provider" class="block mt-1 w-full" type="text" name="insurance_provider" :value="old('insurance_provider', $patient->insurance_provider)" />
                         <x-input-error :messages="$errors->get('insurance_provider')" class="mt-2" />
                    </div>
                     <!-- Policy Number -->
                    <div>
                         <x-input-label for="policy_number" :value="__('Policy Number')" />
                        <x-text-input id="policy_number" class="block mt-1 w-full" type="text" name="policy_number" :value="old('policy_number', $patient->policy_number)" />
                         <x-input-error :messages="$errors->get('policy_number')" class="mt-2" />
                    </div>
                    <!-- Allergies -->
                     <div class="md:col-span-2">
                         <x-input-label for="allergies" :value="__('Allergies / Medical Conditions')" />
                         <textarea id="allergies" name="allergies" rows="2" class="block mt-1 w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-dental-blue-500 dark:focus:border-dental-blue-600 focus:ring-dental-blue-500 dark:focus:ring-dental-blue-600 rounded-xl shadow-sm">{{ old('allergies', $patient->allergies) }}</textarea>
                         <x-input-error :messages="$errors->get('allergies')" class="mt-2" />
                    </div>
                 </div>
             </div>

            <div class="flex items-center justify-end gap-4">
                <a href="{{ route('doctor.patients.index') }}" class="inline-flex items-center px-4 py-2 bg-white dark:bg-gray-800 border border-gray-300 dark:border-gray-600 rounded-xl font-semibold text-xs text-gray-700 dark:text-gray-300 uppercase tracking-widest shadow-sm hover:bg-gray-50 dark:hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 disabled:opacity-25 transition ease-in-out duration-150">
                    Cancel
                </a>
                <x-primary-button class="ml-3">
                    {{ __('Update Patient') }}
                </x-primary-button>
            </div>
        </form>
    </div>
</x-app-layout>
