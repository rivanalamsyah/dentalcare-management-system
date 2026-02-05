<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-xl font-bold text-gray-900 dark:text-white leading-tight">Register New Doctor</h2>
                <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Onboard a new medical professional</p>
            </div>
            <a href="{{ route('admin.doctors.index') }}" class="text-sm font-medium text-gray-500 hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-300 transition-colors">
                <i class="fas fa-arrow-left mr-1"></i> Back to List
            </a>
        </div>
    </x-slot>

    <div class="max-w-5xl mx-auto">
        <form method="POST" action="{{ route('admin.doctors.store') }}" enctype="multipart/form-data" class="space-y-6">
            @csrf

            <!-- Professional Profile -->
            <div class="bg-white dark:bg-gray-800 rounded-2xl border border-gray-100 dark:border-gray-700 shadow-sm p-6 sm:p-8">
                <div class="mb-8 border-b border-gray-100 dark:border-gray-700 pb-4">
                    <h3 class="text-lg font-bold text-gray-900 dark:text-white flex items-center gap-2">
                        <div class="h-8 w-8 rounded-lg bg-indigo-50 dark:bg-indigo-900/30 flex items-center justify-center text-indigo-600 dark:text-indigo-400">
                            <i class="fas fa-user-md"></i>
                        </div>
                        Professional Profile
                    </h3>
                    <p class="text-sm text-gray-500 dark:text-gray-400 mt-1 ml-10">Basic information and credentials.</p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    <!-- Photo Upload -->
                    <div class="flex flex-col items-center justify-center p-6 border-2 border-dashed border-gray-300 dark:border-gray-600 rounded-2xl hover:bg-gray-50 dark:hover:bg-gray-700/50 transition-colors group cursor-pointer text-center">
                        <div class="h-16 w-16 rounded-full bg-gray-100 dark:bg-gray-700 mb-3 flex items-center justify-center group-hover:bg-white dark:group-hover:bg-gray-600 transition-colors">
                            <i class="fas fa-camera text-gray-400 text-2xl"></i>
                        </div>
                        <p class="text-sm font-medium text-gray-900 dark:text-white">Upload Photo</p>
                        <p class="text-xs text-gray-500 mt-1">PNG, JPG up to 5MB</p>
                        <input type="file" name="photo" class="hidden">
                    </div>

                    <div class="space-y-6">
                        <!-- Name Fields -->
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <x-input-label for="first_name" :value="__('First Name')" />
                                <x-text-input id="first_name" class="block mt-1 w-full" type="text" name="first_name" :value="old('first_name')" required placeholder="e.g. Sarah" />
                                <x-input-error :messages="$errors->get('first_name')" class="mt-2" />
                            </div>
                            <div>
                                <x-input-label for="last_name" :value="__('Last Name')" />
                                <x-text-input id="last_name" class="block mt-1 w-full" type="text" name="last_name" :value="old('last_name')" required placeholder="e.g. Connor" />
                                <x-input-error :messages="$errors->get('last_name')" class="mt-2" />
                            </div>
                        </div>

                        <!-- Specialization -->
                        <div>
                            <x-input-label for="specialization" :value="__('Specialization')" />
                            <select id="specialization" name="specialization" class="block mt-1 w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-dental-blue-500 dark:focus:border-dental-blue-600 focus:ring-dental-blue-500 dark:focus:ring-dental-blue-600 rounded-xl shadow-sm">
                                <option value="">Select Specialization</option>
                                <option value="general">General Dentist</option>
                                <option value="orthodontist">Orthodontist</option>
                                <option value="periodontist">Periodontist</option>
                                <option value="oral_surgeon">Oral Surgeon</option>
                                <option value="endodontist">Endodontist</option>
                                <option value="pediatric">Pediatric Dentist</option>
                            </select>
                            <x-input-error :messages="$errors->get('specialization')" class="mt-2" />
                        </div>

                        <!-- License Number -->
                        <div>
                             <x-input-label for="license_number" :value="__('License Number')" />
                             <x-text-input id="license_number" class="block mt-1 w-full" type="text" name="license_number" :value="old('license_number')" required placeholder="e.g. MDS-882910" />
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
                         <x-input-label for="email" :value="__('Email Address (Login ID)')" />
                        <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required placeholder="doctor@clinic.com" />
                         <x-input-error :messages="$errors->get('email')" class="mt-2" />
                    </div>
                    <div>
                         <x-input-label for="phone" :value="__('Phone Number')" />
                        <x-text-input id="phone" class="block mt-1 w-full" type="tel" name="phone" :value="old('phone')" required placeholder="+1 (555) 000-0000" />
                         <x-input-error :messages="$errors->get('phone')" class="mt-2" />
                    </div>
                    <div>
                        <x-input-label for="password" :value="__('Temporary Password')" />
                        <x-text-input id="password" class="block mt-1 w-full" type="password" name="password" required autocomplete="new-password" />
                        <x-input-error :messages="$errors->get('password')" class="mt-2" />
                    </div>
                    <div>
                        <x-input-label for="password_confirmation" :value="__('Confirm Password')" />
                        <x-text-input id="password_confirmation" class="block mt-1 w-full" type="password" name="password_confirmation" required />
                        <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
                    </div>
                </div>
            </div>

             <!-- Schedule Availability (Days) -->
            <div class="bg-white dark:bg-gray-800 rounded-2xl border border-gray-100 dark:border-gray-700 shadow-sm p-6 sm:p-8">
                <div class="mb-6">
                     <h3 class="text-lg font-bold text-gray-900 dark:text-white flex items-center gap-2">
                        <div class="h-8 w-8 rounded-lg bg-amber-50 dark:bg-amber-900/30 flex items-center justify-center text-amber-600 dark:text-amber-400">
                            <i class="fas fa-calendar-alt"></i>
                        </div>
                        Working Schedule
                    </h3>
                </div>
                 
                <div class="flex flex-wrap gap-4">
                    @foreach(['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'] as $day)
                    <label class="relative flex items-start">
                        <div class="flex items-center h-5">
                            <input type="checkbox" name="working_days[]" value="{{ strtolower($day) }}" class="focus:ring-dental-blue-500 h-4 w-4 text-dental-blue-600 border-gray-300 rounded dark:bg-gray-900 dark:border-gray-600" {{ in_array($day, ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday']) ? 'checked' : '' }}>
                        </div>
                        <div class="ml-3 text-sm">
                            <label for="comments" class="font-medium text-gray-700 dark:text-gray-300">{{ $day }}</label>
                        </div>
                    </label>
                    @endforeach
                </div>
            </div>

            <div class="flex items-center justify-end gap-4 pt-4">
                <a href="{{ route('admin.doctors.index') }}" class="inline-flex items-center px-6 py-3 bg-white dark:bg-gray-800 border border-gray-300 dark:border-gray-600 rounded-xl font-bold text-sm text-gray-700 dark:text-gray-300 uppercase tracking-widest shadow-sm hover:bg-gray-50 dark:hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 disabled:opacity-25 transition ease-in-out duration-150">
                    Cancel
                </a>
                <x-primary-button class="ml-3 px-8 py-3 text-base">
                    {{ __('Create Doctor Account') }}
                </x-primary-button>
            </div>
        </form>
    </div>
</x-app-layout>
