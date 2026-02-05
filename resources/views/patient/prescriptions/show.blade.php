<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-4">
            <a href="{{ route('patient.prescriptions.index') }}" class="h-8 w-8 rounded-full bg-gray-100 dark:bg-gray-800 flex items-center justify-center hover:bg-gray-200 dark:hover:bg-gray-700 transition-colors">
                <i class="fas fa-arrow-left text-sm text-gray-500"></i>
            </a>
            Prescription Details
        </div>
    </x-slot>

    <div class="max-w-3xl mx-auto">
        <div class="bg-white dark:bg-gray-800 rounded-3xl overflow-hidden border border-gray-100 dark:border-gray-700 shadow-xl overflow-hidden relative">
            <!-- Header Pattern -->
            <div class="absolute top-0 inset-x-0 h-2 bg-gradient-to-r from-dental-blue-600 to-dental-teal-500"></div>
            
            <div class="p-8 sm:p-12">
                <!-- Prescription Header -->
                <div class="flex justify-between items-start mb-10 pb-8 border-b border-gray-100 dark:border-gray-700">
                    <div>
                        <h2 class="text-3xl font-black text-gray-900 dark:text-white mb-1">PRESCRIPTION</h2>
                        <p class="text-sm font-medium text-gray-500 uppercase tracking-widest">NO: #RX-{{ str_pad($prescription->id, 6, '0', STR_PAD_LEFT) }}</p>
                    </div>
                    <div class="text-right">
                        <p class="text-sm font-bold text-gray-900 dark:text-white">DENTAL CARE CLINIC</p>
                        <p class="text-xs text-gray-500">123 Health Avenue, Dental City</p>
                        <p class="text-xs text-gray-500">+1 (234) 567-890</p>
                    </div>
                </div>

                <!-- Info Grid -->
                <div class="grid grid-cols-2 gap-8 mb-12">
                    <div>
                        <h4 class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-2">Patient</h4>
                        <p class="text-lg font-bold text-gray-900 dark:text-white">{{ $prescription->patient->name }}</p>
                        <p class="text-sm text-gray-500">Email: {{ $prescription->patient->email ?? 'N/A' }}</p>
                    </div>
                    <div class="text-right">
                        <h4 class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-2">Doctor</h4>
                        <p class="text-lg font-bold text-gray-900 dark:text-white">Dr. {{ $prescription->doctor->user->name ?? 'Unknown' }}</p>
                        <p class="text-sm text-gray-500">{{ $prescription->doctor->specialization ?? 'General Dentist' }}</p>
                    </div>
                </div>

                <!-- The "Rx" Symbol and Date -->
                <div class="flex items-center justify-between mb-6">
                    <span class="text-5xl font-serif italic text-gray-900 dark:text-white opacity-20">Rx</span>
                    <div class="text-right">
                        <h4 class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-1">Date Issued</h4>
                        <p class="text-sm font-bold text-gray-900 dark:text-white">{{ $prescription->date->format('F d, Y') }}</p>
                    </div>
                </div>

                <!-- Medicines List -->
                <div class="bg-gray-50 dark:bg-gray-900/40 rounded-2xl p-6 mb-8 border border-gray-100 dark:border-gray-800">
                    <h3 class="text-sm font-bold text-gray-900 dark:text-white mb-4 flex items-center gap-2">
                        <i class="fas fa-pills text-dental-blue-500"></i>
                        Prescribed Medication
                    </h3>
                    <div class="text-gray-700 dark:text-primary-300 text-lg leading-relaxed whitespace-pre-line font-medium italic">
                        {{ $prescription->medicines }}
                    </div>
                </div>

                <!-- Additional Instructions -->
                @if($prescription->notes)
                <div class="mb-12">
                    <h4 class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-2">Additional Instructions</h4>
                    <p class="text-sm text-gray-600 dark:text-gray-400 bg-blue-50/50 dark:bg-blue-900/10 p-4 rounded-xl border border-blue-100/50 dark:border-blue-900/20">
                        {{ $prescription->notes }}
                    </p>
                </div>
                @endif

                <!-- Footer Signature Area -->
                <div class="mt-16 pt-8 border-t border-gray-100 dark:border-gray-700 flex justify-between items-end">
                    <div class="text-xs text-gray-400">
                        <p>This is a digital prescription.</p>
                        <p>Generated on {{ now()->format('Y-m-d H:i') }}</p>
                    </div>
                    <div class="text-center w-48">
                        <div class="h-1 bg-gray-200 dark:bg-gray-700 mb-2"></div>
                        <p class="text-xs font-bold text-gray-900 dark:text-white">AUTHORIZED SIGNATURE</p>
                        <p class="text-[10px] text-gray-500">Dr. {{ $prescription->doctor->user->name ?? 'Unknown' }}</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Action Buttons -->
        <div class="flex justify-center gap-4 mt-8 pb-12">
             <button onclick="window.print()" class="inline-flex items-center gap-2 px-6 py-3 bg-gray-900 dark:bg-gray-700 text-white rounded-2xl font-bold hover:bg-gray-800 transition-all">
                <i class="fas fa-print"></i>
                Print Prescription
            </button>
            <a href="mailto:?subject=Prescription #{{ $prescription->id }}&body=My Prescription" class="inline-flex items-center gap-2 px-6 py-3 bg-white dark:bg-gray-800 text-gray-700 dark:text-white border border-gray-200 dark:border-gray-700 rounded-2xl font-bold hover:bg-gray-50 transition-all">
                <i class="fas fa-envelope"></i>
                Email Me
            </a>
        </div>
    </div>

    @push('styles')
    <style>
        @media print {
            body * {
                visibility: hidden;
            }
            .max-w-3xl, .max-w-3xl * {
                visibility: visible;
            }
            .max-w-3xl {
                position: absolute;
                left: 0;
                top: 0;
                width: 100%;
            }
            .action-buttons, button, a {
                display: none !important;
            }
        }
    </style>
    @endpush
</x-app-layout>
