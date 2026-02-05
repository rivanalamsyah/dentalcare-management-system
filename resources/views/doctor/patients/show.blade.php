<x-app-layout>
    <div class="border-b border-gray-200 dark:border-gray-700 pb-6 mb-6">
        <div class="flex items-center gap-4">
            <div class="h-16 w-16 rounded-full bg-gradient-to-br from-dental-blue-100 to-teal-100 dark:from-dental-blue-900/30 dark:to-teal-900/30 flex items-center justify-center text-dental-blue-600 dark:text-dental-blue-400 text-2xl font-bold">
                {{ substr($patient->name, 0, 1) }}
            </div>
            <div>
                <h1 class="text-2xl font-bold text-gray-900 dark:text-white">{{ $patient->name }}</h1>
                <p class="text-sm text-gray-500 dark:text-gray-400">ID: #{{ str_pad($patient->id, 5, '0', STR_PAD_LEFT) }} • <span class="text-green-600 dark:text-green-400">Active Patient</span></p>
            </div>
            <div class="ml-auto flex gap-2">
                <a href="{{ route('doctor.patients.edit', $patient) }}" class="px-4 py-2 border border-gray-200 dark:border-gray-600 rounded-xl hover:bg-gray-50 dark:hover:bg-gray-700 text-sm font-medium transition cursor-pointer">Edit Profile</a>
                <a href="{{ route('doctor.patients.medical-records.create', $patient) }}" class="px-4 py-2 bg-dental-blue-600 text-white rounded-xl hover:bg-dental-blue-700 text-sm font-medium transition shadow-md shadow-dental-blue-500/20">Add Record</a>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Sidebar Info -->
        <div class="space-y-6">
            <div class="bg-white dark:bg-gray-800 p-6 rounded-2xl border border-gray-100 dark:border-gray-700 shadow-sm">
                <h3 class="font-bold text-gray-900 dark:text-white mb-4">Contact Info</h3>
                <ul class="space-y-4 text-sm">
                    <li class="flex items-start gap-3">
                        <i class="fas fa-phone mt-1 text-gray-400"></i>
                        <span class="text-gray-600 dark:text-gray-300">{{ $patient->phone }}</span>
                    </li>
                    <li class="flex items-start gap-3">
                        <i class="fas fa-envelope mt-1 text-gray-400"></i>
                        <span class="text-gray-600 dark:text-gray-300">{{ $patient->email }}</span>
                    </li>
                    <li class="flex items-start gap-3">
                        <i class="fas fa-map-marker-alt mt-1 text-gray-400"></i>
                        <div class="text-gray-600 dark:text-gray-300">
                            {{ $patient->address ?? 'No address provided' }}
                        </div>
                    </li>
                </ul>
            </div>

            <div class="bg-white dark:bg-gray-800 p-6 rounded-2xl border border-gray-100 dark:border-gray-700 shadow-sm">
                <h3 class="font-bold text-gray-900 dark:text-white mb-4">Medical Alerts</h3>
                <div class="flex flex-wrap gap-2">
                    @if($patient->allergies)
                        @foreach(explode(',', $patient->allergies) as $allergy)
                            <span class="px-3 py-1 bg-red-100 text-red-700 dark:bg-red-900/30 dark:text-red-300 rounded-full text-xs font-semibold">{{ trim($allergy) }}</span>
                        @endforeach
                    @else
                        <span class="text-sm text-gray-500">No allergies reported</span>
                    @endif
                </div>
            </div>
        </div>

        <!-- Main Tabs -->
        <div class="lg:col-span-2">
            <div class="mb-6 border-b border-gray-200 dark:border-gray-700">
                <nav class="-mb-px flex space-x-8">
                    <a href="#" class="border-dental-blue-500 text-dental-blue-600 dark:text-dental-blue-400 whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm">
                        Medical Records
                    </a>
                    <a href="#" class="border-transparent text-gray-500 dark:text-gray-400 hover:text-gray-700 hover:border-gray-300 whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm">
                        Appointments
                    </a>
                    <a href="#" class="border-transparent text-gray-500 dark:text-gray-400 hover:text-gray-700 hover:border-gray-300 whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm">
                        Treatment Plans
                    </a>
                    <a href="#" class="border-transparent text-gray-500 dark:text-gray-400 hover:text-gray-700 hover:border-gray-300 whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm">
                        Billing
                    </a>
                </nav>
            </div>

            <!-- Content Area (Medical Records) -->
            <div class="space-y-6 mb-12">
                <h3 class="text-lg font-bold text-gray-900 dark:text-white flex items-center gap-2">
                    <i class="fas fa-file-medical text-dental-blue-500"></i> Medical History
                </h3>
                @forelse($patient->medicalRecords as $record)
                <div class="bg-white dark:bg-gray-800 p-6 rounded-2xl border border-gray-100 dark:border-gray-700 shadow-sm relative">
                    <div class="absolute left-6 top-0 bottom-0 w-0.5 bg-gray-100 dark:bg-gray-700"></div>
                    <div class="relative pl-8">
                        <div class="absolute left-[-5px] top-1 h-3 w-3 rounded-full bg-dental-blue-500 ring-4 ring-white dark:ring-gray-800"></div>
                        <div class="flex justify-between items-start mb-2">
                            <h4 class="font-bold text-gray-900 dark:text-white">{{ $record->diagnosis }}</h4>
                            <span class="text-xs text-gray-500">{{ $record->visit_date->format('M d, Y') }}</span>
                        </div>
                        <p class="text-sm text-gray-600 dark:text-gray-400 mb-2">
                            <strong>Treatment:</strong> {{ $record->treatment_plan }}
                        </p>
                        <p class="text-sm text-gray-600 dark:text-gray-400 mb-4">
                            {{ $record->notes }}
                        </p>
                        <div class="flex justify-between items-center mt-4">
                            <div class="flex gap-2 text-xs">
                                <span class="inline-flex items-center px-2 py-1 rounded bg-gray-100 dark:bg-gray-700 font-medium text-gray-600 dark:text-gray-300">
                                    <i class="fas fa-user-md mr-1"></i> Dr. {{ $record->doctor->user->name ?? 'Unknown' }}
                                </span>
                            </div>
                            <div class="flex gap-2">
                                <a href="{{ route('doctor.patients.medical-records.edit', [$patient, $record]) }}" class="text-gray-400 hover:text-amber-500 transition-colors" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('doctor.patients.medical-records.destroy', [$patient, $record]) }}" method="POST" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-gray-400 hover:text-red-500 transition-colors" onclick="return confirm('Delete this record?')">
                                        <i class="fas fa-trash-alt"></i>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
                @empty
                    <div class="p-8 text-center text-gray-500 bg-gray-50 dark:bg-gray-700/30 rounded-2xl">
                        No medical records found for this patient.
                    </div>
                @endforelse
            </div>

            <!-- Content Area (Appointments) -->
            <div class="space-y-6">
                 <h3 class="text-lg font-bold text-gray-900 dark:text-white flex items-center gap-2">
                    <i class="fas fa-calendar-check text-green-500"></i> Appointments
                </h3>
                <div class="bg-white dark:bg-gray-800 rounded-2xl border border-gray-100 dark:border-gray-700 shadow-sm overflow-hidden">
                    <table class="w-full text-left text-sm">
                        <thead class="bg-gray-50 dark:bg-gray-700/50 text-gray-400 uppercase text-xs font-bold">
                            <tr>
                                <th class="px-6 py-4">Date</th>
                                <th class="px-6 py-4">Service</th>
                                <th class="px-6 py-4">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 dark:divide-gray-700">
                            @forelse($patient->appointments as $app)
                            <tr>
                                <td class="px-6 py-4 text-gray-900 dark:text-white font-medium">{{ $app->scheduled_at->format('M d, Y H:i') }}</td>
                                <td class="px-6 py-4 text-gray-600 dark:text-gray-400">{{ $app->service->name ?? 'N/A' }}</td>
                                <td class="px-6 py-4">
                                    <span class="px-2 py-0.5 rounded-full text-xs font-semibold 
                                        {{ $app->status === 'confirmed' ? 'bg-green-100 text-green-700' : 'bg-yellow-100 text-yellow-700' }}">
                                        {{ ucfirst($app->status) }}
                                    </span>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="3" class="px-6 py-8 text-center text-gray-500 italic">No appointments history.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
