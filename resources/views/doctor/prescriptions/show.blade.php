<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between no-print">
            <h2 class="font-bold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                View Prescription
            </h2>
            <div class="flex gap-3">
                <a href="{{ route('doctor.prescriptions.index') }}" class="px-4 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-xl transition-all font-medium">
                    Back to List
                </a>
                <button onclick="window.print()" class="px-4 py-2 bg-dental-blue-600 hover:bg-dental-blue-700 text-white rounded-xl transition-all font-medium flex items-center gap-2">
                    <i class="fas fa-print"></i> Print Prescription
                </button>
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <!-- Prescription Paper -->
            <div class="bg-white rounded-none shadow-2xl p-12 relative overflow-hidden text-gray-900 border-t-8 border-dental-blue-600 print:shadow-none print:border-t-0" id="prescription-paper">
                
                <!-- Header -->
                <div class="flex justify-between items-start mb-12 border-b-2 border-gray-100 pb-8">
                    <div class="flex items-center gap-4">
                        <img src="{{ asset('images/logo.png') }}" class="h-16 w-auto opacity-80" alt="Clinic Logo">
                        <div>
                            <h1 class="text-2xl font-black tracking-tighter uppercase text-dental-blue-600">Dental<span class="text-gray-900">Care</span> Clinic</h1>
                            <p class="text-xs text-gray-500 font-medium">Jl. Kaliurang km 14, Sleman, Yogyakarta</p>
                            <p class="text-xs text-gray-500 font-medium">Tel: +62 855-9114-2923 | info@dentalcare.com</p>
                        </div>
                    </div>
                    <div class="text-right">
                        <div class="font-mono text-sm text-gray-400 mb-1">RX-{{ str_pad($prescription->id, 4, '0', STR_PAD_LEFT) }}</div>
                        <div class="text-sm font-bold text-gray-900">{{ $prescription->date ? $prescription->date->format('d M Y') : now()->format('d M Y') }}</div>
                    </div>
                </div>

                <!-- Patient & Doctor Info -->
                <div class="grid grid-cols-2 gap-8 mb-12">
                    <div>
                        <h3 class="text-[10px] font-bold text-dental-blue-600 uppercase tracking-widest mb-2 border-b border-gray-100 pb-1">Patient Information</h3>
                        <p class="text-lg font-bold">{{ $prescription->patient->name ?? 'Unknown Patient' }}</p>
                        <p class="text-sm text-gray-500">Gender: {{ ucfirst($prescription->patient->gender ?? 'N/A') }}</p>
                        <p class="text-sm text-gray-500">Age: {{ $prescription->patient->date_of_birth ? $prescription->patient->date_of_birth->age : 'N/A' }} years</p>
                    </div>
                    <div>
                        <h3 class="text-[10px] font-bold text-dental-blue-600 uppercase tracking-widest mb-2 border-b border-gray-100 pb-1">Prescribing Doctor</h3>
                        <p class="text-lg font-bold">Dr. {{ $prescription->doctor->user->name ?? 'Medical Officer' }}</p>
                        <p class="text-sm text-gray-500">{{ $prescription->doctor->specialization ?? 'General Dentist' }}</p>
                        <p class="text-sm text-gray-500">License: {{ $prescription->doctor->license_number ?? 'N/A' }}</p>
                    </div>
                </div>

                <!-- Prescription Symbol -->
                <div class="mb-4">
                    <span class="text-5xl font-serif font-black italic text-gray-200">℞</span>
                </div>

                <!-- Medications -->
                <div class="mb-12 min-h-[300px]">
                    <div class="prose prose-sm max-w-none text-gray-800 leading-relaxed font-serif text-lg">
                        {!! nl2br(e($prescription->medicines)) !!}
                    </div>
                </div>

                <!-- Notes -->
                @if($prescription->notes)
                <div class="mb-12 p-4 bg-gray-50 border-l-4 border-gray-200 italic">
                    <h4 class="text-xs font-bold text-gray-500 mb-2 not-italic">Additional Instructions:</h4>
                    <p class="text-sm text-gray-600 leading-relaxed">{{ $prescription->notes }}</p>
                </div>
                @endif

                <!-- Footer / Signature -->
                <div class="flex justify-between items-end mt-20">
                    <div class="text-[10px] text-gray-300 uppercase tracking-tighter">
                        * Electronic prescription verified by system
                    </div>
                    <div class="text-center w-48">
                        <div class="h-20 w-full flex items-center justify-center italic text-gray-100 mb-2 border-b border-gray-200">
                             <!-- Placeholder for signature or stamp -->
                             <span class="text-xs transform -rotate-12 outline-1">Clinic Stamp Here</span>
                        </div>
                        <p class="text-xs font-bold">Dr. {{ $prescription->doctor->user->name ?? 'Medical Officer' }}</p>
                        <p class="text-[10px] text-gray-500">Authorized Signature</p>
                    </div>
                </div>

                <!-- Design Element -->
                <div class="absolute -bottom-10 -right-10 h-40 w-40 bg-dental-blue-50 text-dental-blue-100 flex items-center justify-center rounded-full opacity-20 transform rotate-12">
                    <i class="fas fa-tooth text-9xl"></i>
                </div>
            </div>
        </div>
    </div>

    <style>
        @media print {
            .no-print {
                display: none !important;
            }
            body {
                background-color: white !important;
                padding: 0 !important;
            }
            nav, aside, footer {
                display: none !important;
            }
            .py-12 {
                padding: 0 !important;
            }
            .max-w-3xl {
                max-width: 100% !important;
                width: 100% !important;
            }
            #prescription-paper {
                box-shadow: none !important;
                border: 1px solid #eee !important;
            }
        }
    </style>
</x-app-layout>
