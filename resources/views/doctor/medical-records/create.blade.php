<x-app-layout>
    <div class="flex items-center justify-between mb-6">
        <h2 class="text-xl font-bold text-gray-800 dark:text-white">
            {{ __('New Medical Record') }}
        </h2>
        <a href="{{ url()->previous() }}" class="px-4 py-2 bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-300 rounded-xl text-sm font-medium hover:bg-gray-200 dark:hover:bg-gray-600 transition-colors">
            <i class="fas fa-arrow-left mr-2"></i> Cancel
        </a>
    </div>

    <div class="bg-white dark:bg-gray-800 rounded-2xl p-6 border border-gray-100 dark:border-gray-700 shadow-sm max-w-4xl mx-auto">
        <form action="{{ route('doctor.patients.medical-records.store', $patient) }}" method="POST" class="space-y-6">
            @csrf
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Patient Info (Read Only/Select) -->
                <div>
                    <x-input-label for="patient" :value="__('Patient')" />
                    <x-text-input class="block mt-1 w-full bg-gray-50 dark:bg-gray-900" type="text" :value="$patient->name" readonly />
                </div>

                <!-- Date -->
                <div>
                    <x-input-label for="visit_date" :value="__('Date of Visit')" />
                    <x-text-input id="visit_date" class="block mt-1 w-full" type="date" name="visit_date" :value="date('Y-m-d')" required />
                </div>
            </div>

            <div class="border-t border-gray-100 dark:border-gray-700 pt-6">
                 <h3 class="text-lg font-bold text-gray-900 dark:text-white mb-4">Clinical Notes</h3>
                 
                 <!-- Chief Complaint -->
                 <div class="mb-4">
                    <x-input-label for="complaint" :value="__('Chief Complaint')" />
                    <textarea id="complaint" name="complaint" rows="2" class="block mt-1 w-full border-gray-200 dark:border-gray-700 dark:bg-gray-800 dark:text-white rounded-xl shadow-sm focus:border-dental-blue-500 focus:ring-dental-blue-500" placeholder="e.g. Toothache in lower right quadrant..."></textarea>
                 </div>

                 <!-- Diagnosis -->
                 <div class="mb-4">
                    <x-input-label for="diagnosis" :value="__('Diagnosis')" />
                    <textarea id="diagnosis" name="diagnosis" rows="3" class="block mt-1 w-full border-gray-200 dark:border-gray-700 dark:bg-gray-800 dark:text-white rounded-xl shadow-sm focus:border-dental-blue-500 focus:ring-dental-blue-500" placeholder="e.g. Irreversible Pulpitis on tooth #46..."></textarea>
                 </div>

                 <div class="mb-4">
                    <x-input-label for="treatment" :value="__('Treatment Performed')" />
                    <textarea id="treatment" name="treatment" rows="4" class="block mt-1 w-full border-gray-100 dark:border-gray-700 dark:bg-gray-900 dark:text-white rounded-xl shadow-sm focus:border-dental-blue-500 focus:ring-dental-blue-500" placeholder="e.g. Local anesthesia administered..."></textarea>
                 </div>

                 <!-- Additional Notes -->
                 <div class="mb-4">
                    <x-input-label for="notes" :value="__('Additional Notes')" />
                    <textarea id="notes" name="notes" rows="2" class="block mt-1 w-full border-gray-100 dark:border-gray-700 dark:bg-gray-900 dark:text-white rounded-xl shadow-sm focus:border-dental-blue-500 focus:ring-dental-blue-500" placeholder="e.g. Patient advised to return in 6 months..."></textarea>
                 </div>
            </div>

            <!-- Attachments / Dental Chart Integration Placeholder -->
            <div class="border-t border-gray-100 dark:border-gray-700 pt-6">
                <h3 class="text-lg font-bold text-gray-900 dark:text-white mb-4">Attachments</h3>
                <div class="border-2 border-dashed border-gray-300 dark:border-gray-600 rounded-xl p-8 text-center hover:bg-gray-50 dark:hover:bg-gray-800 transition-colors cursor-pointer">
                    <i class="fas fa-cloud-upload-alt text-3xl text-gray-400 mb-2"></i>
                    <p class="text-gray-500 dark:text-gray-400 font-medium">Click to upload X-Rays or Images</p>
                    <p class="text-xs text-gray-400 mt-1">PNG, JPG up to 10MB</p>
                    <input type="file" class="hidden" multiple>
                </div>
            </div>

            <div class="flex items-center justify-end pt-4 bg-gray-50 dark:bg-gray-700/30 -mx-6 -mb-6 p-6 rounded-b-2xl">
                <button type="submit" class="inline-flex items-center px-6 py-3 border border-transparent text-sm font-bold rounded-xl shadow-sm text-white bg-dental-blue-600 hover:bg-dental-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-dental-blue-500 transition-all hover:shadow-lg">
                    <i class="fas fa-save mr-2"></i> Save Record
                </button>
            </div>
        </form>
    </div>
</x-app-layout>
