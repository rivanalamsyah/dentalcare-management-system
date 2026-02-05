@extends('layouts.landing')

@section('content')
    <!-- Hero Section -->
    <section class="pt-20 pb-32 overflow-hidden">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">
                <div class="relative z-10">
                    <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-blue-500/10 border border-blue-500/20 text-blue-400 text-xs font-bold uppercase tracking-widest mb-8">
                        <span class="relative flex h-2 w-2">
                            <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-blue-400 opacity-75"></span>
                            <span class="relative inline-flex rounded-full h-2 w-2 bg-blue-500"></span>
                        </span>
                        Now Accepting New Patients
                    </div>
                    
                    <h1 class="text-5xl lg:text-7xl font-black leading-tight mb-8">
                        The Next Era of <br>
                        <span class="gradient-text">Dental Excellence.</span>
                    </h1>
                    
                    <p class="text-xl text-gray-400 mb-10 leading-relaxed max-w-lg">
                        Experience world-class dental care powered by advanced management technology. Your journey to a perfect smile starts here.
                    </p>
                    
                    <div class="flex flex-col sm:flex-row gap-4">
                        <a href="{{ route('appointment.create') }}" class="cta-button px-10 py-4 rounded-2xl text-lg font-bold text-center flex items-center justify-center gap-3 shadow-2xl">
                            Book Appointment <i class="fas fa-calendar-plus"></i>
                        </a>
                        <a href="#services" class="px-10 py-4 rounded-2xl text-lg font-bold border border-white/10 bg-white/5 hover:bg-white/10 transition-all text-center">
                            Our Services
                        </a>
                    </div>

                    <div class="mt-12 flex items-center gap-8">
                        <div class="flex -space-x-4">
                            @for ($i = 1; $i <= 4; $i++)
                                <div class="w-12 h-12 rounded-full border-4 border-gray-950 bg-gray-800 flex items-center justify-center">
                                    <i class="fas fa-user text-xs text-gray-500"></i>
                                </div>
                            @endfor
                        </div>
                        <div>
                            <div class="flex items-center gap-1 text-yellow-500 mb-1">
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                            </div>
                            <p class="text-xs font-bold text-gray-400 uppercase tracking-widest">Trusted by 2,000+ Patients</p>
                        </div>
                    </div>
                </div>

                <div class="relative group">
                    <div class="absolute -inset-1 bg-gradient-to-r from-blue-600 to-cyan-500 rounded-[40px] blur-2xl opacity-20 group-hover:opacity-40 transition duration-1000"></div>
                    <div class="relative glass-card aspect-square lg:aspect-auto lg:h-[600px] overflow-hidden">
                        <div class="absolute inset-0 bg-gradient-to-br from-blue-600/20 to-cyan-500/10 flex items-center justify-center">
                            <div class="text-center">
                                <i class="fa-solid fa-tooth text-[120px] text-blue-500/20 mb-6 floating"></i>
                                <p class="text-sm font-bold tracking-widest text-blue-400/50 uppercase">Innovative Care</p>
                            </div>
                        </div>
                        
                        <!-- Floating Stats Cards -->
                        <div class="absolute top-12 left-8 glass-card p-6 border border-white/10 floating">
                            <p class="text-3xl font-black gradient-text">99.9%</p>
                            <p class="text-xs font-bold text-gray-400 uppercase tracking-wider">Satisfaction</p>
                        </div>

                        <div class="absolute bottom-12 right-8 glass-card p-6 border border-white/10 floating" style="animation-delay: -3s;">
                            <p class="text-3xl font-black text-cyan-400">15+</p>
                            <p class="text-xs font-bold text-gray-400 uppercase tracking-wider">Expert Doctors</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Services Section -->
    <section id="services" class="py-32 bg-black/30">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-20">
                <h2 class="text-sm font-black text-blue-500 uppercase tracking-[0.3em] mb-4">Precision Services</h2>
                <p class="text-4xl lg:text-5xl font-black text-white px-4">Comprehensive Care for <br class="hidden lg:block"> Every Patient.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @php
                    $services = [
                        ['icon' => 'fa-stethoscope', 'title' => 'General Checkup', 'desc' => 'Comprehensive dental examinations using high-precision digital diagnostic tools.'],
                        ['icon' => 'fa-teeth-open', 'title' => 'Teeth Whitening', 'desc' => 'Professional laser whitening system for a brighter, healthier looking smile instantly.'],
                        ['icon' => 'fa-shield-virus', 'title' => 'Oral Surgery', 'desc' => 'Minimally invasive surgical procedures handled by our team of expert oral surgeons.'],
                        ['icon' => 'fa-tooth', 'title' => 'Dental Implants', 'desc' => 'Restore your smile with permanent, natural-looking high-quality dental implants.'],
                        ['icon' => 'fa-teeth', 'title' => 'Orthodontics', 'desc' => 'Modern invisible aligner solutions and advanced traditional bracing options.'],
                        ['icon' => 'fa-id-card-alt', 'title' => 'Emergency Care', 'desc' => '24/7 priority dental emergency services for immediate pain relief and treatment.'],
                    ];
                @endphp

                @foreach ($services as $service)
                    <div class="glass-card p-10 hover:border-blue-500/30 transition-all group">
                        <div class="w-16 h-16 rounded-2xl bg-blue-500/10 flex items-center justify-center mb-8 group-hover:scale-110 transition-transform">
                            <i class="fas {{ $service['icon'] }} text-2xl text-blue-500"></i>
                        </div>
                        <h3 class="text-2xl font-bold mb-4 text-white">{{ $service['title'] }}</h3>
                        <p class="text-gray-400 leading-relaxed">{{ $service['desc'] }}</p>
                        <a href="#" class="inline-flex items-center gap-2 mt-8 text-sm font-bold text-blue-400 hover:text-blue-300">
                            Learn more <i class="fas fa-arrow-right text-xs"></i>
                        </a>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Appointment CTA -->
    <section class="py-32 relative overflow-hidden">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="glass-card p-12 lg:p-20 relative overflow-hidden text-center">
                <div class="absolute inset-0 bg-gradient-to-r from-blue-600/10 to-transparent"></div>
                <div class="relative z-10">
                    <h2 class="text-4xl lg:text-6xl font-black text-white mb-8">Ready to smile again?</h2>
                    <p class="text-xl text-gray-400 mb-12 max-w-2xl mx-auto">
                        Don't delay your oral health. Join thousands of satisfied patients and book your session with our specialists today.
                    </p>
                    <a href="{{ route('appointment.create') }}" class="cta-button inline-flex px-12 py-5 rounded-2xl text-xl font-bold items-center gap-3">
                        Book Your Visit Now <i class="fas fa-chevron-right"></i>
                    </a>
                </div>
            </div>
        </div>
    </section>
@endsection
