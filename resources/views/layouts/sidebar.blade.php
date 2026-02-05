<div class="h-full flex flex-col">
    <!-- Navigation Menu -->
    <div class="flex-1 overflow-y-auto px-3">
        <!-- Admin Menu -->
        @if(auth()->user()->role === 'admin')
            <!-- Administration Section -->
            <div class="mb-6">
                <div class="px-3 mb-2">
                    <span class="text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider">Administration</span>
                </div>
                
                <div class="space-y-1">
                    <a href="{{ route('admin.dashboard') }}" 
                       class="group flex items-center px-3 py-2 rounded-xl transition-all duration-200 {{ request()->routeIs('admin.dashboard') ? 'bg-primary-50 dark:bg-primary-900/20 border-l-4 border-primary-500' : 'hover:bg-gray-50 dark:hover:bg-gray-800' }}">
                        <div class="relative">
                            <i class="fas fa-th-large w-5 h-5 mr-3 {{ request()->routeIs('admin.dashboard') ? 'text-primary-600 dark:text-primary-400' : 'text-gray-400 group-hover:text-primary-500' }}"></i>
                            @if(request()->routeIs('admin.dashboard'))
                                <div class="absolute -right-1 -top-1 w-2 h-2 bg-primary-500 rounded-full"></div>
                            @endif
                        </div>
                        <span class="font-medium {{ request()->routeIs('admin.dashboard') ? 'text-primary-700 dark:text-primary-300' : 'text-gray-700 dark:text-gray-300 group-hover:text-gray-900 dark:group-hover:text-white' }}">
                            Dashboard
                        </span>
                    </a>

                    <a href="{{ route('admin.users.index') }}" 
                       class="group flex items-center px-3 py-2 rounded-xl transition-all duration-200 {{ request()->routeIs('admin.users.*') ? 'bg-primary-50 dark:bg-primary-900/20 border-l-4 border-primary-500' : 'hover:bg-gray-50 dark:hover:bg-gray-800' }}">
                        <div class="relative">
                            <i class="fas fa-users-cog w-5 h-5 mr-3 {{ request()->routeIs('admin.users.*') ? 'text-primary-600 dark:text-primary-400' : 'text-gray-400 group-hover:text-primary-500' }}"></i>
                            @if(request()->routeIs('admin.users.*'))
                                <div class="absolute -right-1 -top-1 w-2 h-2 bg-primary-500 rounded-full"></div>
                            @endif
                        </div>
                        <span class="font-medium {{ request()->routeIs('admin.users.*') ? 'text-primary-700 dark:text-primary-300' : 'text-gray-700 dark:text-gray-300 group-hover:text-gray-900 dark:group-hover:text-white' }}">
                            User Management
                        </span>
                    </a>

                    <a href="{{ route('admin.inventory.index') }}" 
                       class="group flex items-center px-3 py-2 rounded-xl transition-all duration-200 {{ request()->routeIs('admin.inventory.*') ? 'bg-primary-50 dark:bg-primary-900/20 border-l-4 border-primary-500' : 'hover:bg-gray-50 dark:hover:bg-gray-800' }}">
                        <div class="relative">
                            <i class="fas fa-box-open w-5 h-5 mr-3 {{ request()->routeIs('admin.inventory.*') ? 'text-primary-600 dark:text-primary-400' : 'text-gray-400 group-hover:text-primary-500' }}"></i>
                            @if(request()->routeIs('admin.inventory.*'))
                                <div class="absolute -right-1 -top-1 w-2 h-2 bg-primary-500 rounded-full"></div>
                            @endif
                        </div>
                        <span class="font-medium {{ request()->routeIs('admin.inventory.*') ? 'text-primary-700 dark:text-primary-300' : 'text-gray-700 dark:text-gray-300 group-hover:text-gray-900 dark:group-hover:text-white' }}">
                            Inventory
                        </span>
                    </a>
                </div>
            </div>

            <!-- Clinic Operations -->
            <div class="mb-6">
                <div class="px-3 mb-2">
                    <span class="text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider">Clinic Operations</span>
                </div>
                
                <div class="space-y-1">
                    <a href="{{ route('admin.appointments.index') }}" 
                       class="group flex items-center px-3 py-2 rounded-xl transition-all duration-200 {{ request()->routeIs('admin.appointments.*') ? 'bg-primary-50 dark:bg-primary-900/20 border-l-4 border-primary-500' : 'hover:bg-gray-50 dark:hover:bg-gray-800' }}">
                        <div class="relative">
                            <i class="fas fa-calendar-check w-5 h-5 mr-3 {{ request()->routeIs('admin.appointments.*') ? 'text-primary-600 dark:text-primary-400' : 'text-gray-400 group-hover:text-primary-500' }}"></i>
                            @if(request()->routeIs('admin.appointments.*'))
                                <div class="absolute -right-1 -top-1 w-2 h-2 bg-primary-500 rounded-full"></div>
                            @endif
                        </div>
                        <span class="font-medium {{ request()->routeIs('admin.appointments.*') ? 'text-primary-700 dark:text-primary-300' : 'text-gray-700 dark:text-gray-300 group-hover:text-gray-900 dark:group-hover:text-white' }}">
                            Appointments
                        </span>
                    </a>

                    <a href="{{ route('admin.invoices.index') }}" 
                       class="group flex items-center px-3 py-2 rounded-xl transition-all duration-200 {{ request()->routeIs('admin.invoices.*') ? 'bg-primary-50 dark:bg-primary-900/20 border-l-4 border-primary-500' : 'hover:bg-gray-50 dark:hover:bg-gray-800' }}">
                        <div class="relative">
                            <i class="fas fa-file-invoice w-5 h-5 mr-3 {{ request()->routeIs('admin.invoices.*') ? 'text-primary-600 dark:text-primary-400' : 'text-gray-400 group-hover:text-primary-500' }}"></i>
                            @if(request()->routeIs('admin.invoices.*'))
                                <div class="absolute -right-1 -top-1 w-2 h-2 bg-primary-500 rounded-full"></div>
                            @endif
                        </div>
                        <span class="font-medium {{ request()->routeIs('admin.invoices.*') ? 'text-primary-700 dark:text-primary-300' : 'text-gray-700 dark:text-gray-300 group-hover:text-gray-900 dark:group-hover:text-white' }}">
                            Billing & Invoices
                        </span>
                    </a>
                </div>
            </div>

            <!-- Analytics Section -->
            <div class="mb-6">
                <div class="px-3 mb-2">
                    <span class="text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider">Analytics</span>
                </div>
                
                <div class="space-y-1">
                    <a href="{{ route('admin.reports.financial') }}" 
                       class="group flex items-center px-3 py-2 rounded-xl transition-all duration-200 {{ request()->routeIs('admin.reports.financial') ? 'bg-primary-50 dark:bg-primary-900/20 border-l-4 border-primary-500' : 'hover:bg-gray-50 dark:hover:bg-gray-800' }}">
                        <div class="relative">
                            <i class="fas fa-chart-line w-5 h-5 mr-3 {{ request()->routeIs('admin.reports.financial') ? 'text-primary-600 dark:text-primary-400' : 'text-gray-400 group-hover:text-primary-500' }}"></i>
                            @if(request()->routeIs('admin.reports.financial'))
                                <div class="absolute -right-1 -top-1 w-2 h-2 bg-primary-500 rounded-full"></div>
                            @endif
                        </div>
                        <span class="font-medium {{ request()->routeIs('admin.reports.financial') ? 'text-primary-700 dark:text-primary-300' : 'text-gray-700 dark:text-gray-300 group-hover:text-gray-900 dark:group-hover:text-white' }}">
                            Financial Reports
                        </span>
                    </a>

                    <a href="{{ route('admin.reports.appointments') }}" 
                       class="group flex items-center px-3 py-2 rounded-xl transition-all duration-200 {{ request()->routeIs('admin.reports.appointments') ? 'bg-primary-50 dark:bg-primary-900/20 border-l-4 border-primary-500' : 'hover:bg-gray-50 dark:hover:bg-gray-800' }}">
                        <div class="relative">
                            <i class="fas fa-chart-bar w-5 h-5 mr-3 {{ request()->routeIs('admin.reports.appointments') ? 'text-primary-600 dark:text-primary-400' : 'text-gray-400 group-hover:text-primary-500' }}"></i>
                            @if(request()->routeIs('admin.reports.appointments'))
                                <div class="absolute -right-1 -top-1 w-2 h-2 bg-primary-500 rounded-full"></div>
                            @endif
                        </div>
                        <span class="font-medium {{ request()->routeIs('admin.reports.appointments') ? 'text-primary-700 dark:text-primary-300' : 'text-gray-700 dark:text-gray-300 group-hover:text-gray-900 dark:group-hover:text-white' }}">
                            Appointment Analytics
                        </span>
                    </a>

                    <a href="{{ route('admin.reports.inventory') }}" 
                       class="group flex items-center px-3 py-2 rounded-xl transition-all duration-200 {{ request()->routeIs('admin.reports.inventory') ? 'bg-primary-50 dark:bg-primary-900/20 border-l-4 border-primary-500' : 'hover:bg-gray-50 dark:hover:bg-gray-800' }}">
                        <div class="relative">
                            <i class="fas fa-dolly-flatbed w-5 h-5 mr-3 {{ request()->routeIs('admin.reports.inventory') ? 'text-primary-600 dark:text-primary-400' : 'text-gray-400 group-hover:text-primary-500' }}"></i>
                            @if(request()->routeIs('admin.reports.inventory'))
                                <div class="absolute -right-1 -top-1 w-2 h-2 bg-primary-500 rounded-full"></div>
                            @endif
                        </div>
                        <span class="font-medium {{ request()->routeIs('admin.reports.inventory') ? 'text-primary-700 dark:text-primary-300' : 'text-gray-700 dark:text-gray-300 group-hover:text-gray-900 dark:group-hover:text-white' }}">
                            Inventory Insights
                        </span>
                    </a>
                </div>
            </div>

        <!-- Doctor Menu -->
        @elseif(auth()->user()->role === 'doctor')
            <div class="mb-6">
                <div class="px-3 mb-2">
                    <span class="text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider">Medical Practice</span>
                </div>
                
                <div class="space-y-1">
                    <a href="{{ route('doctor.dashboard') }}" 
                       class="group flex items-center px-3 py-2 rounded-xl transition-all duration-200 {{ request()->routeIs('doctor.dashboard') ? 'bg-primary-50 dark:bg-primary-900/20 border-l-4 border-primary-500' : 'hover:bg-gray-50 dark:hover:bg-gray-800' }}">
                        <i class="fas fa-stethoscope w-5 h-5 mr-3 {{ request()->routeIs('doctor.dashboard') ? 'text-primary-600 dark:text-primary-400' : 'text-gray-400 group-hover:text-primary-500' }}"></i>
                        <span class="font-medium {{ request()->routeIs('doctor.dashboard') ? 'text-primary-700 dark:text-primary-300' : 'text-gray-700 dark:text-gray-300 group-hover:text-gray-900 dark:group-hover:text-white' }}">
                            Today's Overview
                        </span>
                    </a>

                    <a href="{{ route('doctor.schedule') }}" 
                       class="group flex items-center px-3 py-2 rounded-xl transition-all duration-200 {{ request()->routeIs('doctor.schedule') ? 'bg-primary-50 dark:bg-primary-900/20 border-l-4 border-primary-500' : 'hover:bg-gray-50 dark:hover:bg-gray-800' }}">
                        <i class="fas fa-calendar-alt w-5 h-5 mr-3 {{ request()->routeIs('doctor.schedule') ? 'text-primary-600 dark:text-primary-400' : 'text-gray-400 group-hover:text-primary-500' }}"></i>
                        <span class="font-medium {{ request()->routeIs('doctor.schedule') ? 'text-primary-700 dark:text-primary-300' : 'text-gray-700 dark:text-gray-300 group-hover:text-gray-900 dark:group-hover:text-white' }}">
                            My Schedule
                        </span>
                    </a>

                    <a href="{{ route('doctor.patients.index') }}" 
                       class="group flex items-center px-3 py-2 rounded-xl transition-all duration-200 {{ request()->routeIs('doctor.patients.*') ? 'bg-primary-50 dark:bg-primary-900/20 border-l-4 border-primary-500' : 'hover:bg-gray-50 dark:hover:bg-gray-800' }}">
                        <i class="fas fa-user-injured w-5 h-5 mr-3 {{ request()->routeIs('doctor.patients.*') ? 'text-primary-600 dark:text-primary-400' : 'text-gray-400 group-hover:text-primary-500' }}"></i>
                        <span class="font-medium {{ request()->routeIs('doctor.patients.*') ? 'text-primary-700 dark:text-primary-300' : 'text-gray-700 dark:text-gray-300 group-hover:text-gray-900 dark:group-hover:text-white' }}">
                            Patient Records
                        </span>
                    </a>

                    <a href="{{ route('doctor.prescriptions.index') }}" 
                       class="group flex items-center px-3 py-2 rounded-xl transition-all duration-200 {{ request()->routeIs('doctor.prescriptions.*') ? 'bg-primary-50 dark:bg-primary-900/20 border-l-4 border-primary-500' : 'hover:bg-gray-50 dark:hover:bg-gray-800' }}">
                        <i class="fas fa-prescription-bottle-alt w-5 h-5 mr-3 {{ request()->routeIs('doctor.prescriptions.*') ? 'text-primary-600 dark:text-primary-400' : 'text-gray-400 group-hover:text-primary-500' }}"></i>
                        <span class="font-medium {{ request()->routeIs('doctor.prescriptions.*') ? 'text-primary-700 dark:text-primary-300' : 'text-gray-700 dark:text-gray-300 group-hover:text-gray-900 dark:group-hover:text-white' }}">
                            Prescriptions
                        </span>
                    </a>
                </div>
            </div>

        <!-- Patient Menu -->
        @elseif(auth()->user()->role === 'patient')
            <div class="mb-6">
                <div class="px-3 mb-2">
                    <span class="text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider">My Health</span>
                </div>
                
                <div class="space-y-1">
                    <a href="{{ route('patient.dashboard') }}" 
                       class="group flex items-center px-3 py-2 rounded-xl transition-all duration-200 {{ request()->routeIs('patient.dashboard') ? 'bg-primary-50 dark:bg-primary-900/20 border-l-4 border-primary-500' : 'hover:bg-gray-50 dark:hover:bg-gray-800' }}">
                        <i class="fas fa-home w-5 h-5 mr-3 {{ request()->routeIs('patient.dashboard') ? 'text-primary-600 dark:text-primary-400' : 'text-gray-400 group-hover:text-primary-500' }}"></i>
                        <span class="font-medium {{ request()->routeIs('patient.dashboard') ? 'text-primary-700 dark:text-primary-300' : 'text-gray-700 dark:text-gray-300 group-hover:text-gray-900 dark:group-hover:text-white' }}">
                            Health Overview
                        </span>
                    </a>

                    <a href="{{ route('patient.appointments.index') }}" 
                       class="group flex items-center px-3 py-2 rounded-xl transition-all duration-200 {{ request()->routeIs('patient.appointments.*') ? 'bg-primary-50 dark:bg-primary-900/20 border-l-4 border-primary-500' : 'hover:bg-gray-50 dark:hover:bg-gray-800' }}">
                        <i class="fas fa-calendar-alt w-5 h-5 mr-3 {{ request()->routeIs('patient.appointments.*') ? 'text-primary-600 dark:text-primary-400' : 'text-gray-400 group-hover:text-primary-500' }}"></i>
                        <span class="font-medium {{ request()->routeIs('patient.appointments.*') ? 'text-primary-700 dark:text-primary-300' : 'text-gray-700 dark:text-gray-300 group-hover:text-gray-900 dark:group-hover:text-white' }}">
                            Appointments
                        </span>
                    </a>

                    <a href="{{ route('patient.medical-records.index') }}" 
                       class="group flex items-center px-3 py-2 rounded-xl transition-all duration-200 {{ request()->routeIs('patient.medical-records.*') ? 'bg-primary-50 dark:bg-primary-900/20 border-l-4 border-primary-500' : 'hover:bg-gray-50 dark:hover:bg-gray-800' }}">
                        <i class="fas fa-notes-medical w-5 h-5 mr-3 {{ request()->routeIs('patient.medical-records.*') ? 'text-primary-600 dark:text-primary-400' : 'text-gray-400 group-hover:text-primary-500' }}"></i>
                        <span class="font-medium {{ request()->routeIs('patient.medical-records.*') ? 'text-primary-700 dark:text-primary-300' : 'text-gray-700 dark:text-gray-300 group-hover:text-gray-900 dark:group-hover:text-white' }}">
                            Medical Records
                        </span>
                    </a>

                    <a href="{{ route('patient.billing.index') }}" 
                       class="group flex items-center px-3 py-2 rounded-xl transition-all duration-200 {{ request()->routeIs('patient.billing.*') ? 'bg-primary-50 dark:bg-primary-900/20 border-l-4 border-primary-500' : 'hover:bg-gray-50 dark:hover:bg-gray-800' }}">
                        <i class="fas fa-credit-card w-5 h-5 mr-3 {{ request()->routeIs('patient.billing.*') ? 'text-primary-600 dark:text-primary-400' : 'text-gray-400 group-hover:text-primary-500' }}"></i>
                        <span class="font-medium {{ request()->routeIs('patient.billing.*') ? 'text-primary-700 dark:text-primary-300' : 'text-gray-700 dark:text-gray-300 group-hover:text-gray-900 dark:group-hover:text-white' }}">
                            Billing & Payments
                        </span>
                    </a>

                    <a href="{{ route('patient.prescriptions.index') }}" 
                       class="group flex items-center px-3 py-2 rounded-xl transition-all duration-200 {{ request()->routeIs('patient.prescriptions.*') ? 'bg-primary-50 dark:bg-primary-900/20 border-l-4 border-primary-500' : 'hover:bg-gray-50 dark:hover:bg-gray-800' }}">
                        <i class="fas fa-prescription w-5 h-5 mr-3 {{ request()->routeIs('patient.prescriptions.*') ? 'text-primary-600 dark:text-primary-400' : 'text-gray-400 group-hover:text-primary-500' }}"></i>
                        <span class="font-medium {{ request()->routeIs('patient.prescriptions.*') ? 'text-primary-700 dark:text-primary-300' : 'text-gray-700 dark:text-gray-300 group-hover:text-gray-900 dark:group-hover:text-white' }}">
                            Prescriptions
                        </span>
                    </a>
                </div>
            </div>
        @endif

        <!-- Account Settings -->
        <div class="mt-auto pt-6 border-t border-gray-200 dark:border-gray-800 px-3">
            <div class="px-3 mb-2">
                <span class="text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider">Account</span>
            </div>
            
            <div class="space-y-[3px]">
                <a href="{{ route('profile.edit') }}" 
                   class="group flex items-center px-3 py-2 rounded-xl transition-all duration-200 {{ request()->routeIs('profile.edit') ? 'bg-primary-50 dark:bg-primary-900/20 border-l-4 border-primary-500' : 'hover:bg-gray-50 dark:hover:bg-gray-800' }}">
                    <i class="fas fa-user-cog w-5 h-5 mr-3 {{ request()->routeIs('profile.edit') ? 'text-primary-600 dark:text-primary-400' : 'text-gray-400 group-hover:text-primary-500' }}"></i>
                    <span class="font-medium {{ request()->routeIs('profile.edit') ? 'text-primary-700 dark:text-primary-300' : 'text-gray-700 dark:text-gray-300 group-hover:text-gray-900 dark:group-hover:text-white' }}">
                        Profile Settings
                    </span>
                </a>
            </div>
        </div>
    </div>
</div>