<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-xl font-bold text-gray-900 dark:text-white leading-tight">Edit Profile: Dr. {{ $doctor->last_name }}</h2>
                <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Update professional details and schedule</p>
            </div>
            <a href="{{ route('admin.doctors.index') }}" class="text-sm font-medium text-gray-500 hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-300 transition-colors">
                <i class="fas fa-arrow-left mr-1"></i> Back to List
            </a>
        </div>
    </x-slot>

    <div class="max-w-5xl mx-auto">
        <form method="POST" action="{{ route('admin.doctors.update', $doctor) }}" enctype="multipart/form-data" class="space-y-6">
            @csrf
            @method('PUT')

            <!-- Professional Profile -->
            <div class="bg-white dark:bg-gray-800 rounded-2xl border border-gray-100 dark:border-gray-700 shadow-sm p-6 sm:p-8">
                <div class="mb-8 border-b border-gray-100 dark:border-gray-700 pb-4">
                    <h3 class="text-lg font-bold text-gray-900 dark:text-white flex items-center gap-2">
                        <div class="h-8 w-8 rounded-lg bg-indigo-50 dark:bg-indigo-900/30 flex items-center justify-center text-indigo-600 dark:text-indigo-400">
                            <i class="fas fa-user-md"></i>
                        </div>
                        Professional Profile
                    </h3>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    <!-- Photo Upload -->
                    <div class="flex flex-col items-center justify-center p-6 border-2 border-dashed border-gray-300 dark:border-gray-600 rounded-2xl hover:bg-gray-50 dark:hover:bg-gray-700/50 transition-colors group cursor-pointer text-center relative">
                        <!-- Simulated Current Photo -->
                        <div class="h-24 w-24 rounded-full bg-indigo-100 dark:bg-indigo-900/50 mb-3 flex items-center justify-center group-hover:bg-white dark:group-hover:bg-gray-600 transition-colors overflow-hidden">
                             @if($doctor->photo)
                                <img src="{{ asset('storage/' . $doctor->photo) }}" class="h-full w-full object-cover">
                             @else
                                <span class="text-2xl font-bold text-indigo-600 dark:text-indigo-400">DR</span>
                             @endif
                        </div>
                         <div class="absolute inset-0 flex items-center justify-center bg-black/40 rounded-2xl opacity-0 group-hover:opacity-100 transition-opacity">
                            <span class="text-white font-medium text-sm">Change Photo</span>
                        </div>
                        <input type="file" name="photo" class="absolute inset-0 w-full h-full opacity-0 cursor-pointer">
                    </div>

                    <div class="space-y-6">
                        <!-- Name Fields -->
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <x-input-label for="first_name" :value="__('First Name')" />
                                <x-text-input id="first_name" class="block mt-1 w-full" type="text" name="first_name" :value="old('first_name', $doctor->first_name)" required />
                                <x-input-error :messages="$errors->get('first_name')" class="mt-2" />
                            </div>
                            <div>
                                <x-input-label for="last_name" :value="__('Last Name')" />
                                <x-text-input id="last_name" class="block mt-1 w-full" type="text" name="last_name" :value="old('last_name', $doctor->last_name)" required />
                                <x-input-error :messages="$errors->get('last_name')" class="mt-2" />
                            </div>
                        </div>

                        <!-- Specialization -->
                        <div>
                            <x-input-label for="specialization" :value="__('Specialization')" />
                            <select id="specialization" name="specialization" class="block mt-1 w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-dental-blue-500 dark:focus:border-dental-blue-600 focus:ring-dental-blue-500 dark:focus:ring-dental-blue-600 rounded-xl shadow-sm">
                                <option value="general" {{ old('specialization', $doctor->specialization) == 'general' ? 'selected' : '' }}>General Dentist</option>
                                <option value="orthodontist" {{ old('specialization', $doctor->specialization) == 'orthodontist' ? 'selected' : '' }}>Orthodontist</option>
                                <option value="periodontist" {{ old('specialization', $doctor->specialization) == 'periodontist' ? 'selected' : '' }}>Periodontist</option>
                                <option value="oral_surgeon" {{ old('specialization', $doctor->specialization) == 'oral_surgeon' ? 'selected' : '' }}>Oral Surgeon</option>
                                <option value="endodontist" {{ old('specialization', $doctor->specialization) == 'endodontist' ? 'selected' : '' }}>Endodontist</option>
                                <option value="pediatric" {{ old('specialization', $doctor->specialization) == 'pediatric' ? 'selected' : '' }}>Pediatric Dentist</option>
                            </select>
                            <x-input-error :messages="$errors->get('specialization')" class="mt-2" />
                        </div>

                        <!-- License Number -->
                        <div>
                             <x-input-label for="license_number" :value="__('License Number')" />
                             <x-text-input id="license_number" class="block mt-1 w-full" type="text" name="license_number" :value="old('license_number', $doctor->license_number)" required />
                             <x-input-error :messages="$errors->get('license_number')" class="mt-2" />
                        </div>
                    </div>
                </div>
            </div>

            <!-- Contact & Login Details -->
            <div class="bg-white dark:bg-gray-800 rounded-2xl border border-gray-100 dark:border-gray-700 shadow-sm p-6 sm:p-8">
                <div class="mb-6 border-b border-gray-100 dark:border-gray-700 pb-4">
                     <h3 class="text-lg font-bold text-gray-900 dark:text-white flex items-center gap-2">
                        <div class="h-8 w-8 rounded-lg bg-teal-50 dark:bg-teal-900/30 flex items-center justify-center text-teal-600 dark:text-teal-400">
                            <i class="fas fa-lock"></i>
                        </div>
                        Account & Contact
                    </h3>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                         <x-input-label for="email" :value="__('Email Address')" />
                        <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email', $doctor->email)" required />
                         <x-input-error :messages="$errors->get('email')" class="mt-2" />
                    </div>
                    <div>
                         <x-input-label for="phone" :value="__('Phone Number')" />
                        <x-text-input id="phone" class="block mt-1 w-full" type="tel" name="phone" :value="old('phone', $doctor->phone)" required />
                         <x-input-error :messages="$errors->get('phone')" class="mt-2" />
                    </div>
                    <div class="col-span-full border-t border-gray-100 dark:border-gray-700 pt-4 mt-2">
                         <h4 class="text-sm font-medium text-gray-900 dark:text-white mb-4">Reset Password (Optional)</h4>
                         <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                             <div>
                                <x-input-label for="password" :value="__('New Password')" />
                                <x-text-input id="password" class="block mt-1 w-full" type="password" name="password" autocomplete="new-password" />
                                <x-input-error :messages="$errors->get('password')" class="mt-2" />
                            </div>
                            <div>
                                <x-input-label for="password_confirmation" :value="__('Confirm New Password')" />
                                <x-text-input id="password_confirmation" class="block mt-1 w-full" type="password" name="password_confirmation" />
                                <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
                            </div>
                         </div>
                    </div>
                </div>
            </div>

            <div class="flex items-center justify-end gap-4 pt-4">
                <a href="{{ route('admin.doctors.index') }}" class="inline-flex items-center px-6 py-3 bg-white dark:bg-gray-800 border border-gray-300 dark:border-gray-600 rounded-xl font-bold text-sm text-gray-700 dark:text-gray-300 uppercase tracking-widest shadow-sm hover:bg-gray-50 dark:hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 disabled:opacity-25 transition ease-in-out duration-150">
                    Cancel
                </a>
                <x-primary-button class="ml-3 px-8 py-3 text-base">
                    {{ __('Update Profile') }}
                </x-primary-button>
            </div>
        </form>
    </div>
</x-app-layout>
