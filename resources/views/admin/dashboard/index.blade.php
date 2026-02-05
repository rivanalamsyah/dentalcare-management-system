<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Dashboard Overview</h1>
                <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Welcome back, {{ Auth::user()->name }}! Here's what's happening today.</p>
            </div>
            <!-- <div class="flex items-center gap-4">
                <div class="relative">
                    <span class="text-xs px-3 py-1.5 rounded-full bg-green-100 dark:bg-green-900/30 text-green-800 dark:text-green-300 font-medium">
                        <i class="fas fa-circle text-xs mr-1 animate-pulse"></i>
                        System Active
                    </span>
                </div>
            </div> -->
        </div>
    </x-slot>

    <!-- Stats Grid -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <x-stat-card 
            title="Total Patients" 
            value="{{ number_format($totalPatients) }}" 
            change="{{ $patientChange >= 0 ? '+' : '' }}{{ $patientChange }}%" 
            desc="vs last month"
            icon="fas fa-users" 
            color="blue" 
        />
        <x-stat-card 
            title="Today's Appointments" 
            value="{{ number_format($todaysAppointments) }}" 
            change="{{ $appointmentChange >= 0 ? '+' : '' }}{{ $appointmentChange }}%" 
            desc="vs last week"
            icon="fas fa-calendar-check" 
            color="green" 
        />
        <x-stat-card 
            title="Monthly Revenue" 
            value="Rp {{ number_format($currentMonthRevenue, 0, ',', '.') }}" 
            change="{{ $revenueChange >= 0 ? '+' : '' }}{{ $revenueChange }}%" 
            desc="vs last month"
            icon="fas fa-dollar-sign" 
            color="purple" 
        />
        <x-stat-card 
            title="Pending Bills" 
            value="{{ number_format($pendingBills) }}" 
            change="{{ $pendingChange >= 0 ? '+' : '' }}{{ $pendingChange }}%" 
            desc="vs last month"
            icon="fas fa-file-invoice-dollar" 
            color="orange" 
        />
    </div>

    <!-- Main Content Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        
        <!-- Left Column: Recent Appointments & Analytics -->
        <div class="lg:col-span-2 space-y-8">
            <!-- Recent Appointments -->
            <div class="bg-white dark:bg-gray-800 rounded-2xl border border-gray-100 dark:border-gray-700 shadow-sm overflow-hidden transition-all duration-300 hover:shadow-lg">
                <div class="p-6 border-b border-gray-100 dark:border-gray-700 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                    <div>
                        <h3 class="text-lg font-bold text-gray-900 dark:text-white">Today's Appointments</h3>
                        <p class="text-sm text-gray-500 dark:text-gray-400">Upcoming consultations and check-ins</p>
                    </div>
                    <div class="flex items-center gap-4">
                        <a href="{{ route('admin.appointments.create') }}" 
                           class="inline-flex items-center gap-2 px-4 py-2 bg-dental-blue-600 hover:bg-dental-blue-700 text-white rounded-lg text-sm font-medium transition-colors">
                            <i class="fas fa-plus"></i>
                            New Appointment
                        </a>
                        <a href="{{ route('admin.appointments.index') }}" 
                           class="text-dental-blue-600 dark:text-white hover:text-dental-blue-200 text-sm font-medium">
                            View All
                        </a>
                    </div>
                </div>
                
                @if($recentAppointments->count() > 0)
                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left">
                        <thead class="bg-gray-50 dark:bg-gray-700/50 text-gray-500 dark:text-gray-400 uppercase text-xs">
                            <tr>
                                <th class="px-6 py-4 font-semibold">Patient</th>
                                <th class="px-6 py-4 font-semibold">Doctor</th>
                                <th class="px-6 py-4 font-semibold">Time</th>
                                <th class="px-6 py-4 font-semibold">Status</th>
                                <th class="px-6 py-4 font-semibold text-right">Action</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 dark:divide-gray-700">
                            @foreach($recentAppointments as $appointment)
                            <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/30 transition-colors">
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-3">
                                        <div class="h-8 w-8 rounded-full bg-gradient-to-br from-blue-100 to-blue-200 dark:from-blue-900/30 dark:to-blue-800/30 flex items-center justify-center text-blue-600 dark:text-blue-300 font-bold text-xs">
                                            {{ substr($appointment->patient->name, 0, 2) }}
                                        </div>
                                        <div>
                                            <p class="font-medium text-gray-900 dark:text-white">{{ $appointment->patient->name }}</p>
                                            <p class="text-xs text-gray-500">#{{ $appointment->patient->id }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-2">
                                        <div class="h-6 w-6 rounded-full bg-gray-100 dark:bg-gray-700 flex items-center justify-center">
                                            <i class="fas fa-user-md text-xs text-gray-500"></i>
                                        </div>
                                        <span class="text-gray-600 dark:text-gray-300">{{ $appointment->doctor->user->name ?? 'N/A' }}</span>
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="flex flex-col">
                                        <span class="font-medium text-gray-900 dark:text-white">
                                            {{ \Carbon\Carbon::parse($appointment->scheduled_at)->format('h:i A') }}
                                        </span>
                                        <span class="text-xs text-gray-500">
                                            {{ \Carbon\Carbon::parse($appointment->scheduled_at)->format('M d, Y') }}
                                        </span>
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    @php
                                        $statusColors = [
                                            'confirmed' => 'bg-green-100 text-green-800 dark:bg-green-900/30 dark:text-green-300',
                                            'pending' => 'bg-yellow-100 text-yellow-800 dark:bg-yellow-900/30 dark:text-yellow-300',
                                            'cancelled' => 'bg-red-100 text-red-800 dark:bg-red-900/30 dark:text-red-300',
                                            'completed' => 'bg-blue-100 text-blue-800 dark:bg-blue-900/30 dark:text-blue-300'
                                        ];
                                    @endphp
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium {{ $statusColors[$appointment->status] ?? 'bg-gray-100 text-gray-800' }}">
                                        {{ ucfirst($appointment->status) }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <div class="flex justify-end gap-2">
                                        <a href="{{ route('admin.appointments.edit', $appointment) }}" 
                                           class="p-2 text-gray-400 hover:text-dental-blue-600 dark:hover:text-dental-blue-400 transition-colors rounded-lg hover:bg-gray-100 dark:hover:bg-gray-700"
                                           title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <a href="{{ route('admin.appointments.show', $appointment) }}" 
                                           class="p-2 text-gray-400 hover:text-green-600 dark:hover:text-green-400 transition-colors rounded-lg hover:bg-gray-100 dark:hover:bg-gray-700"
                                           title="View">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @else
                <div class="p-8 text-center">
                    <div class="inline-flex h-16 w-16 items-center justify-center rounded-full bg-gray-100 dark:bg-gray-700 mb-4">
                        <i class="fas fa-calendar-times text-2xl text-gray-400"></i>
                    </div>
                    <h4 class="text-lg font-semibold text-gray-900 dark:text-white mb-2">No appointments today</h4>
                    <p class="text-gray-500 dark:text-gray-400 mb-4">You don't have any appointments scheduled for today.</p>
                    <a href="{{ route('admin.appointments.create') }}" 
                       class="inline-flex items-center gap-2 px-4 py-2 bg-dental-blue-600 hover:bg-dental-blue-700 text-white rounded-lg text-sm font-medium transition-colors">
                        <i class="fas fa-plus"></i>
                        Schedule an Appointment
                    </a>
                </div>
                @endif
            </div>

            <!-- Weekly Revenue Chart -->
            <div class="bg-white dark:bg-gray-800 rounded-2xl border border-gray-100 dark:border-gray-700 shadow-sm p-6 transition-all duration-300 hover:shadow-lg relative overflow-hidden group/chart">
                <!-- Background Decoration -->
                <div class="absolute top-0 right-0 -mr-16 -mt-16 w-64 h-64 rounded-full bg-dental-blue-50 dark:bg-dental-blue-900/10 blur-3xl opacity-60 pointer-events-none transition-opacity duration-500 group-hover/chart:opacity-80"></div>

                <div class="flex flex-col sm:flex-row sm:items-center justify-between mb-8 gap-4 relative z-10">
                    <div>
                        <h3 class="text-lg font-bold text-gray-900 dark:text-white">Weekly Revenue Trend</h3>
                        <p class="text-sm text-gray-500 dark:text-gray-400">Revenue stats for the current week</p>
                    </div>
                </div>
                
                <div class="h-72 relative z-10 select-none">
                    <!-- Grid Lines -->
                    <div class="absolute inset-x-0 inset-y-0 flex flex-col justify-between pointer-events-none pb-6 pl-2 pr-2">
                        <div class="border-t border-dashed border-gray-200 dark:border-gray-700 w-full h-0"></div>
                        <div class="border-t border-dashed border-gray-200 dark:border-gray-700 w-full h-0"></div>
                        <div class="border-t border-dashed border-gray-200 dark:border-gray-700 w-full h-0"></div>
                        <div class="border-t border-dashed border-gray-200 dark:border-gray-700 w-full h-0"></div>
                        <div class="border-t border-gray-200 dark:border-gray-700 w-full h-0"></div>
                    </div>

                    <!-- Bars Container -->
                    <div class="h-full flex items-end justify-between gap-3 sm:gap-4 px-2 pb-6">
                        @foreach($weeklyRevenue as $dayData)
                        <div class="relative w-full h-full flex flex-col justify-end group cursor-pointer">
                            <!-- Tooltip -->
                            <div class="absolute bottom-full left-1/2 -translate-x-1/2 mb-2 opacity-0 group-hover:opacity-100 transition-all duration-200 transform translate-y-2 group-hover:translate-y-0 z-20 pointer-events-none whitespace-nowrap">
                                <div class="bg-gray-900 dark:bg-gray-700 text-white text-xs font-bold py-1.5 px-3 rounded-lg shadow-xl relative">
                                    Rp {{ number_format($dayData['revenue'], 0, ',', '.') }}
                                    <div class="absolute top-full left-1/2 -translate-x-1/2 -mt-1 border-4 border-transparent border-t-gray-900 dark:border-t-gray-700"></div>
                                </div>
                            </div>
                            
                            <!-- Bar Background -->
                            <div class="relative w-full bg-gray-100 dark:bg-gray-700/30 rounded-t-xl overflow-hidden" style="height: 100%;">
                                <!-- Active Bar -->
                                <div class="absolute bottom-0 inset-x-0 rounded-t-xl bg-gradient-to-t from-dental-blue-600 to-dental-blue-400 dark:from-dental-blue-600 dark:to-dental-blue-500 shadow-[0_0_15px_rgba(59,130,246,0.4)] transition-all duration-700 ease-in-out group-hover:brightness-110"
                                     style="height: {{ $dayData['height'] }}%">
                                </div>
                            </div>
                            
                            <!-- Day Label -->
                            <div class="text-center mt-3 text-xs font-semibold text-gray-500 dark:text-gray-400 group-hover:text-dental-blue-600 dark:group-hover:text-dental-blue-400 transition-colors">
                                {{ $dayData['day'] }}
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        <!-- Right Column: Quick Actions & Active Doctors -->
        <div class="space-y-8">
            <!-- Quick Actions -->
            <div class="bg-gradient-to-br from-dental-blue-600 via-dental-blue-500 to-teal-500 rounded-2xl p-6 text-white shadow-lg shadow-dental-blue-500/20 hover:shadow-xl hover:shadow-dental-blue-500/30 transition-shadow duration-300">
                <div class="flex items-center justify-between mb-6">
                    <h3 class="text-lg font-bold">Quick Actions</h3>
                    <i class="fas fa-bolt text-xl opacity-80"></i>
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <a href="{{ route('admin.appointments.create') }}" 
                       class="bg-white/10 hover:bg-white/20 backdrop-blur-sm p-4 rounded-xl text-left transition-all duration-300 hover:scale-[1.02] group border border-white/10">
                        <div class="h-10 w-10 rounded-lg bg-white/20 flex items-center justify-center mb-3 group-hover:bg-white/30 transition-colors">
                            <i class="fas fa-plus-circle text-xl"></i>
                        </div>
                        <p class="text-sm font-medium">New Appointment</p>
                        <p class="text-xs opacity-70 mt-1">Schedule consultation</p>
                    </a>
                    
                    <a href="{{ route('admin.patients.create') }}" 
                       class="bg-white/10 hover:bg-white/20 backdrop-blur-sm p-4 rounded-xl text-left transition-all duration-300 hover:scale-[1.02] group border border-white/10">
                        <div class="h-10 w-10 rounded-lg bg-white/20 flex items-center justify-center mb-3 group-hover:bg-white/30 transition-colors">
                            <i class="fas fa-user-plus text-xl"></i>
                        </div>
                        <p class="text-sm font-medium">Add Patient</p>
                        <p class="text-xs opacity-70 mt-1">Register new patient</p>
                    </a>
                    
                    <a href="{{ route('admin.invoices.create') }}" 
                       class="bg-white/10 hover:bg-white/20 backdrop-blur-sm p-4 rounded-xl text-left transition-all duration-300 hover:scale-[1.02] group border border-white/10">
                        <div class="h-10 w-10 rounded-lg bg-white/20 flex items-center justify-center mb-3 group-hover:bg-white/30 transition-colors">
                            <i class="fas fa-file-invoice text-xl"></i>
                        </div>
                        <p class="text-sm font-medium">Create Invoice</p>
                        <p class="text-xs opacity-70 mt-1">Generate bill</p>
                    </a>
                    
                    <a href="{{ route('admin.prescriptions.create') }}" 
                       class="bg-white/10 hover:bg-white/20 backdrop-blur-sm p-4 rounded-xl text-left transition-all duration-300 hover:scale-[1.02] group border border-white/10">
                        <div class="h-10 w-10 rounded-lg bg-white/20 flex items-center justify-center mb-3 group-hover:bg-white/30 transition-colors">
                            <i class="fas fa-prescription text-xl"></i>
                        </div>
                        <p class="text-sm font-medium">Write Prescription</p>
                        <p class="text-xs opacity-70 mt-1">Prescribe medication</p>
                    </a>
                </div>
            </div>

            <!-- Active Doctors -->
            <div class="bg-white dark:bg-gray-800 rounded-2xl border border-gray-100 dark:border-gray-700 shadow-sm p-6 transition-all duration-300 hover:shadow-lg">
                <div class="flex items-center justify-between mb-6">
                    <div>
                        <h3 class="text-lg font-bold text-gray-900 dark:text-white">Active Doctors</h3>
                        <p class="text-sm text-gray-500 dark:text-gray-400">Currently available</p>
                    </div>
                    <span class="text-xs px-3 py-1 rounded-full bg-green-100 dark:bg-green-900/30 text-green-800 dark:text-green-300 font-medium">
                        {{ $activeDoctors->count() }} Active
                    </span>
                </div>
                
                <div class="space-y-4">
                    @foreach($activeDoctors as $doctor)
                    <div class="flex items-center gap-4 p-3 rounded-xl hover:bg-gray-50 dark:hover:bg-gray-700/30 transition-colors">
                        <div class="relative">
                            <div class="h-12 w-12 rounded-full bg-gradient-to-br from-blue-100 to-blue-200 dark:from-blue-900/30 dark:to-blue-800/30 flex items-center justify-center">
                                <span class="text-blue-600 dark:text-blue-300 font-bold text-sm">
                                    {{ substr($doctor->name, 0, 2) }}
                                </span>
                            </div>
                            <span class="absolute bottom-0 right-0 h-3 w-3 rounded-full bg-green-500 border-2 border-white dark:border-gray-800"></span>
                        </div>
                        <div class="flex-1 min-w-0">
                            <h4 class="text-sm font-semibold text-gray-900 dark:text-white truncate">{{ $doctor->name }}</h4>
                            <div class="flex items-center gap-2 mt-1">
                                <span class="text-xs text-gray-500">{{ $doctor->doctor->specialization ?? 'General Dentist' }}</span>
                                <span class="text-xs px-2 py-0.5 bg-blue-100 dark:bg-blue-900/30 text-blue-800 dark:text-blue-300 rounded-full">
                                    {{ $doctor->doctor->available_slots ?? '5' }} slots
                                </span>
                            </div>
                        </div>
                        <div class="flex gap-2">
                            <a href="tel:{{ $doctor->phone ?? '' }}" 
                               class="h-8 w-8 rounded-full bg-gray-100 dark:bg-gray-700 flex items-center justify-center text-gray-500 dark:text-gray-400 hover:text-dental-blue-600 dark:hover:text-dental-blue-400 transition-colors"
                               title="Call">
                                <i class="fas fa-phone-alt text-xs"></i>
                            </a>
                            <a href="{{ route('admin.doctors.show', $doctor) }}" 
                               class="h-8 w-8 rounded-full bg-gray-100 dark:bg-gray-700 flex items-center justify-center text-gray-500 dark:text-gray-400 hover:text-green-600 dark:hover:text-green-400 transition-colors"
                               title="View Profile">
                                <i class="fas fa-eye text-xs"></i>
                            </a>
                        </div>
                    </div>
                    @endforeach
                    
                    @if($activeDoctors->isEmpty())
                    <div class="text-center py-8">
                        <div class="inline-flex h-12 w-12 items-center justify-center rounded-full bg-gray-100 dark:bg-gray-700 mb-3">
                            <i class="fas fa-user-md text-gray-400"></i>
                        </div>
                        <p class="text-gray-500 dark:text-gray-400 text-sm">No active doctors at the moment</p>
                    </div>
                    @endif
                </div>
                
                <a href="{{ route('admin.doctors.index') }}" 
                   class="w-full mt-6 py-2.5 text-sm text-white dark:text-dental-blue-400 font-medium hover:bg-dental-blue-50 dark:hover:bg-dental-blue-900/20 rounded-xl transition-colors flex items-center justify-center gap-2">
                    View All Doctors
                    <i class="fas fa-arrow-right text-xs"></i>
                </a>
            </div>

            <!-- System Status -->
            <div class="bg-white dark:bg-gray-800 rounded-2xl border border-gray-100 dark:border-gray-700 shadow-sm p-6">
                <h3 class="text-lg font-bold text-gray-900 dark:text-white mb-4">System Status</h3>
                <div class="space-y-3">
                    <div class="flex items-center justify-between">
                        <span class="text-sm text-gray-600 dark:text-gray-300">Server Uptime</span>
                        <span class="text-sm font-medium text-green-600 dark:text-green-400">99.9%</span>
                    </div>
                    <div class="w-full bg-gray-200 dark:bg-gray-700 rounded-full h-2">
                        <div class="bg-green-500 h-2 rounded-full" style="width: 99.9%"></div>
                    </div>
                    
                    <div class="flex items-center justify-between mt-4">
                        <span class="text-sm text-gray-600 dark:text-gray-300">Storage Usage</span>
                        <span class="text-sm font-medium text-blue-600 dark:text-blue-400">65%</span>
                    </div>
                    <div class="w-full bg-gray-200 dark:bg-gray-700 rounded-full h-2">
                        <div class="bg-blue-500 h-2 rounded-full" style="width: 65%"></div>
                    </div>
                    
                    <div class="flex items-center justify-between mt-4">
                        <span class="text-sm text-gray-600 dark:text-gray-300">Active Users</span>
                        <span class="text-sm font-medium text-purple-600 dark:text-purple-400">{{ $activeDoctors->count() + 1 }}</span>
                    </div>
                    <div class="w-full bg-gray-200 dark:bg-gray-700 rounded-full h-2">
                        <div class="bg-purple-500 h-2 rounded-full" 
                             style="width: {{ min(100, (($activeDoctors->count() + 1) / 20) * 100) }}%"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @push('styles')
    <style>
        /* Smooth animations */
        .stat-card:hover {
            transform: translateY(-2px);
        }
        
        /* Chart hover effects */
        .chart-bar:hover {
            transform: scaleY(1.1);
        }
        
        /* Responsive improvements */
        @media (max-width: 640px) {
            .stats-grid {
                grid-template-columns: 1fr;
            }
            
            .chart-container {
                height: 200px;
            }
        }
    </style>
    @endpush

    @push('scripts')
    <script>
        // Add some interactivity
        document.addEventListener('DOMContentLoaded', function() {
            // Animate numbers in stat cards
            const statValues = document.querySelectorAll('.stat-value');
            statValues.forEach(value => {
                const originalValue = value.textContent;
                value.textContent = '0';
                
                const animateValue = (start, end, duration) => {
                    let startTimestamp = null;
                    const step = (timestamp) => {
                        if (!startTimestamp) startTimestamp = timestamp;
                        const progress = Math.min((timestamp - startTimestamp) / duration, 1);
                        value.textContent = Math.floor(progress * (end - start) + start).toLocaleString();
                        if (progress < 1) {
                            window.requestAnimationFrame(step);
                        }
                    };
                    window.requestAnimationFrame(step);
                };
                
                // Extract numeric value
                const numValue = parseInt(originalValue.replace(/[^0-9]/g, ''));
                if (!isNaN(numValue)) {
                    setTimeout(() => {
                        animateValue(0, numValue, 1000);
                    }, 300);
                }
            });
        });
    </script>
    @endpush
</x-app-layout>