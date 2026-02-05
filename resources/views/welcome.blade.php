<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>DentalCare - Premium Dental Clinic Management System</title>
        <meta name="description" content="DentalCare is a state-of-the-art dental clinic management system providing premium oral healthcare, easy appointment booking, and digital medical records.">
        <meta name="keywords" content="dental clinic, dentist, oral health, teeth whitening, dental implants, clinic management software">
        <meta name="author" content="DentalCare Clinic">
        <meta name="robots" content="index, follow">

        <!-- Open Graph / Facebook -->
        <meta property="og:type" content="website">
        <meta property="og:url" content="{{ url('/') }}">
        <meta property="og:title" content="DentalCare - Premium Dental Clinic Management System">
        <meta property="og:description" content="Experience world-class dental care with our state-of-the-art clinic management system. Book your visit online today.">
        <meta property="og:image" content="{{ asset('images/hero1.jpg') }}">

        <!-- Twitter -->
        <meta property="twitter:card" content="summary_large_image">
        <meta property="twitter:url" content="{{ url('/') }}">
        <meta property="twitter:title" content="DentalCare - Premium Dental Clinic Management System">
        <meta property="twitter:description" content="Experience world-class dental care with our state-of-the-state management system.">
        <meta property="twitter:image" content="{{ asset('images/hero1.jpg') }}">

        <link rel="icon" type="image/png" href="{{ asset('images/logo.png') }}">

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
        
        <!-- Font Awesome -->
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

        <link rel="canonical" href="{{ url('/') }}">
        
        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])

        <!-- AOS (Animate On Scroll) -->
        <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
        
        <!-- NProgress -->
        <link href="https://unpkg.com/nprogress@0.2.0/nprogress.css" rel="stylesheet">
        <script src="https://unpkg.com/nprogress@0.2.0/nprogress.js"></script>

        <style>
            #nprogress .bar {
                background: #3b82f6 !important;
                height: 3px !important;
            }
            #nprogress .spinner-icon {
                border-top-color: #3b82f6 !important;
                border-left-color: #3b82f6 !important;
            }
            
            /* Page Fade In */
            body {
                opacity: 0;
                transition: opacity 0.5s ease-in-out;
            }
            body.loaded {
                opacity: 1;
            }

            /* Custom Scrollbar */
            ::-webkit-scrollbar {
                width: 10px;
            }
            ::-webkit-scrollbar-track {
                background: #111827;
            }
            ::-webkit-scrollbar-thumb {
                background: #1f2937;
                border-radius: 5px;
            }
            ::-webkit-scrollbar-thumb:hover {
                background: #3b82f6;
            }
        </style>

        <!-- JSON-LD Structured Data -->

        <script type="application/ld+json">
        {
          "@@context": "https://schema.org",
          "@@type": "Dentist",
          "name": "DentalCare Clinic",
          "image": "{{ asset('images/logo.png') }}",
          "@@id": "{{ url('/') }}",
          "url": "{{ url('/') }}",
          "telephone": "+6285591142923",
          "email": "alamsyahrivan14@@gmail.com",
          "address": {
            "@@type": "PostalAddress",
            "streetAddress": "Jl. Kaliurang km 14",
            "addressLocality": "Sleman",
            "addressRegion": "DIY",
            "postalCode": "55584",
            "addressCountry": "ID"
          },
          "geo": {
            "@@type": "GeoCoordinates",
            "latitude": -7.6878,
            "longitude": 110.4146
          },
          "openingHoursSpecification": {
            "@@type": "OpeningHoursSpecification",
            "dayOfWeek": [
              "Monday",
              "Tuesday",
              "Wednesday",
              "Thursday",
              "Friday",
              "Saturday"
            ],
            "opens": "08:00",
            "closes": "20:00"
          },
          "sameAs": [
            "https://www.facebook.com/dentalcare",
            "https://twitter.com/dentalcare",
            "https://www.instagram.com/dentalcare"
          ],
          "priceRange": "$$"
        }
        </script>
    </head>
    <body class="font-sans antialiased bg-gray-900 text-white selection:bg-dental-blue-500 selection:text-white">
        
        <!-- Navigation -->
        <nav class="fixed w-full z-50 bg-gray-900/80 backdrop-blur-md border-b border-gray-800">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between items-center h-20">
                    <div class="flex items-center gap-3">
                        <img src="{{ asset('images/logo.png') }}" alt="DentalCare Clinic Logo" class="h-10 w-auto">
                        <span class="text-xl font-bold tracking-tight">Dental<span class="text-dental-blue-400">Care</span></span>
                    </div>
                    <div class="hidden md:flex items-center space-x-8">
                        <a href="#home" class="text-sm font-medium text-gray-300 hover:text-white transition-colors">Home</a>
                        <a href="#services" class="text-sm font-medium text-gray-300 hover:text-white transition-colors">Services</a>
                        <a href="#doctors" class="text-sm font-medium text-gray-300 hover:text-white transition-colors">Doctors</a>
                        <a href="#testimonials" class="text-sm font-medium text-gray-300 hover:text-white transition-colors">Testimonials</a>
                        <a href="#gallery" class="text-sm font-medium text-gray-300 hover:text-white transition-colors">Gallery</a>
                        <a href="#contact" class="text-sm font-medium text-gray-300 hover:text-white transition-colors">Contact</a>
                    </div>
                    <div class="flex items-center gap-4">
                        @if (Route::has('login'))
                            @auth
                                <a href="{{ url('/dashboard') }}" class="px-5 py-2.5 text-sm font-semibold text-white bg-dental-blue-600 hover:bg-dental-blue-500 rounded-xl transition-all shadow-lg shadow-dental-blue-900/20">Dashboard</a>
                            @endauth
                            @guest
                                <a href="{{ route('login') }}" class="text-sm font-medium text-gray-300 hover:text-white transition-colors">Log in</a>
                                @if (Route::has('register'))
                                    <a href="{{ route('register') }}" class="px-5 py-2.5 text-sm font-semibold text-white bg-white/10 hover:bg-white/20 border border-white/10 rounded-xl transition-all backdrop-blur-sm">Register</a>
                                @endif
                            @endguest
                        @endif
                    </div>
                </div>
            </div>
        </nav>

        <!-- Hero Section -->
        <section id="home" class="relative pt-32 pb-20 lg:pt-48 lg:pb-32 overflow-hidden">
            <div class="absolute inset-0 bg-[radial-gradient(ellipse_at_top_right,_var(--tw-gradient-stops))] from-dental-blue-900/40 via-gray-900 to-gray-900 z-0"></div>
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 text-center">
                <span data-aos="fade-down" class="inline-block py-1 px-3 rounded-full bg-dental-blue-900/30 border border-dental-blue-800 text-dental-blue-300 text-xs font-semibold tracking-wide uppercase mb-6">
                    Professional Dental Care
                </span>
                <h1 data-aos="fade-up" data-aos-delay="100" class="text-5xl md:text-7xl font-extrabold tracking-tight mb-8 bg-clip-text text-transparent bg-gradient-to-r from-white via-gray-200 to-gray-400">
                    Your Smile,<br>Our Passion.
                </h1>
                <p data-aos="fade-up" data-aos-delay="200" class="mt-4 text-xl text-gray-400 max-w-2xl mx-auto mb-10">
                    Experience the future of dental healthcare with our advanced management system. 
                    Book appointments, track history, and manage your oral health effortlessly.
                </p>
                <div data-aos="zoom-in" data-aos-delay="300" class="flex flex-col sm:flex-row justify-center gap-4">
                    <a href="{{ route('register') }}" class="px-8 py-4 text-base font-bold text-white bg-gradient-to-r from-dental-blue-600 to-dental-teal-500 hover:from-dental-blue-500 hover:to-dental-teal-400 rounded-2xl transition-all shadow-xl shadow-dental-blue-900/20 transform hover:-translate-y-1">
                        Book Appointment
                    </a>
                    <a href="#services" class="px-8 py-4 text-base font-bold text-gray-300 bg-gray-800 hover:bg-gray-700 border border-gray-700 rounded-2xl transition-all hover:border-gray-600">
                        Explore Services
                    </a>
                </div>

                <!-- Floating Cards Decoration -->
                <div data-aos="fade-up" data-aos-delay="400" class="mt-20 relative max-w-5xl mx-auto">
                    <div class="absolute -inset-1 bg-gradient-to-r from-dental-blue-600 to-teal-600 rounded-2xl blur opacity-20"></div>
                    <div class="relative bg-gray-800 border border-gray-700 rounded-2xl p-4 md:p-8 shadow-2xl">
                         <div class="grid grid-cols-1 md:grid-cols-3 gap-8 text-left">
                            <div class="flex gap-4">
                                <div class="h-12 w-12 rounded-lg bg-blue-500/10 flex items-center justify-center text-blue-400 text-2xl">
                                    <i class="fas fa-user-md"></i>
                                </div>
                                <div>
                                    <h3 class="font-bold text-lg">Expert Doctors</h3>
                                    <p class="text-sm text-gray-400">Qualified professionals ready to help you.</p>
                                </div>
                            </div>
                            <div class="flex gap-4">
                                <div class="h-12 w-12 rounded-lg bg-teal-500/10 flex items-center justify-center text-teal-400 text-2xl">
                                    <i class="fas fa-clock"></i>
                                </div>
                                <div>
                                    <h3 class="font-bold text-lg">24/7 Support</h3>
                                    <p class="text-sm text-gray-400">Emergency care whenever you need it.</p>
                                </div>
                            </div>
                            <div class="flex gap-4">
                                <div class="h-12 w-12 rounded-lg bg-purple-500/10 flex items-center justify-center text-purple-400 text-2xl">
                                    <i class="fas fa-shield-alt"></i>
                                </div>
                                <div>
                                    <h3 class="font-bold text-lg">Modern Tech</h3>
                                    <p class="text-sm text-gray-400">Latest equipment for painless treatment.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Services Section -->
        <section id="services" class="py-24 bg-gray-900 relative">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center mb-16" data-aos="fade-up">
                    <h2 class="text-3xl md:text-4xl font-bold mb-4">Our Premium Services</h2>
                    <p class="text-gray-400 max-w-2xl mx-auto">From routine checkups to complex surgeries, we provide comprehensive dental care tailored to your needs.</p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                    @forelse($services as $index => $service)
                    <div data-aos="fade-up" data-aos-delay="{{ 100 * ($index % 3) }}" class="group bg-gray-800 rounded-3xl p-8 border border-gray-700 hover:border-dental-blue-500/50 transition-all hover:shadow-2xl hover:shadow-dental-blue-900/10 text-left">
                        <div class="h-14 w-14 rounded-2xl bg-gray-700 group-hover:bg-dental-blue-600 transition-colors flex items-center justify-center text-2xl mb-6">
                            <i class="fas fa-tooth"></i> 
                        </div>
                        <h3 class="text-xl font-bold mb-3">{{ $service->name }}</h3>
                        <p class="text-gray-400 text-sm leading-relaxed mb-6">
                            {{ $service->description ?? 'Premium dental service provided by our expert medical staff using state-of-the-art technology.' }}
                        </p>
                        <div class="flex items-center justify-between">
                            <span class="text-dental-blue-400 font-bold">Rp {{ number_format($service->price, 0, ',', '.') }}</span>
                            <a href="{{ route('appointment.create') }}" class="inline-flex items-center text-white/60 hover:text-white font-medium text-sm">
                                Book Now <i class="fas fa-arrow-right ml-2 text-xs"></i>
                            </a>
                        </div>
                    </div>
                    @empty
                        <p class="text-center col-span-3 text-gray-500">Our services are currently being updated.</p>
                    @endforelse
                </div>
            </div>
        </section>

        <!-- Doctors Section -->
        <section id="doctors" class="py-24 bg-gray-950 relative overflow-hidden">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
                <div class="text-center mb-16" data-aos="fade-up">
                    <h2 class="text-3xl md:text-4xl font-bold mb-4">Meet Our Experts</h2>
                    <p class="text-gray-400 max-w-2xl mx-auto">Our team of highly qualified specialists is dedicated to providing you with the best dental care experience.</p>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
                    @forelse($doctors as $index => $doctor)
                    <div data-aos="zoom-in" data-aos-delay="{{ 50 * $index }}" class="group relative bg-gray-900 border border-gray-800 rounded-3xl overflow-hidden hover:border-dental-blue-500/30 transition-all">
                        <div class="aspect-square relative overflow-hidden bg-gray-800">
                            @php
                                $assetPath = 'images/dokter' . (($index % 4) + 1) . '.jpg';
                            @endphp
                            <img src="{{ asset($assetPath) }}" alt="{{ $doctor->user->name }}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                            <div class="absolute inset-0 bg-gradient-to-t from-gray-900 via-transparent to-transparent opacity-60"></div>
                        </div>
                        <div class="p-6">
                            <h3 class="font-bold text-lg mb-1">{{ $doctor->user->name }}</h3>
                            <p class="text-dental-blue-400 text-sm font-medium mb-4">{{ $doctor->specialization }}</p>
                            <div class="flex gap-3">
                                <a href="#" class="h-8 w-8 rounded-full bg-gray-800 flex items-center justify-center text-gray-400 hover:text-white hover:bg-dental-blue-600 transition-all">
                                    <i class="fab fa-linkedin-in text-xs"></i>
                                </a>
                                <a href="#" class="h-8 w-8 rounded-full bg-gray-800 flex items-center justify-center text-gray-400 hover:text-white hover:bg-dental-blue-600 transition-all">
                                    <i class="fab fa-twitter text-xs"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                    @empty
                        <p class="text-center col-span-4 text-gray-500">Our expert team is being updated.</p>
                    @endforelse
                </div>
            </div>
        </section>

        <!-- Testimonials Section -->
        <section id="testimonials" class="py-24 bg-gray-900/50 relative">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center mb-16" data-aos="fade-up">
                    <span class="text-dental-blue-500 font-bold tracking-widest uppercase text-xs">Testimonials</span>
                    <h2 class="text-3xl md:text-5xl font-bold mt-2">What Our Patients Say</h2>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                    @php
                        $testimonials = [
                            ['name' => 'Sarah Johnson', 'role' => 'Business Owner', 'text' => 'The best dental experience I have ever had. The system is so easy to use and the doctors are extremely professional.'],
                            ['name' => 'Michael Chen', 'role' => 'Software Engineer', 'text' => 'I love how I can track my medical history and view my invoices online. DentalCare has truly modernized dental care.'],
                            ['name' => 'Emily Davis', 'role' => 'Teacher', 'text' => 'Very friendly environment and the results are amazing. My smile has never looked better. Highly recommended!']
                        ];
                    @endphp

                    @foreach($testimonials as $index => $testi)
                    <div data-aos="fade-up" data-aos-delay="{{ 150 * $index }}" class="bg-gray-800/50 border border-gray-700 p-8 rounded-3xl backdrop-blur-sm hover:translate-y-[-5px] transition-all">
                        <div class="flex items-center gap-4 mb-6">
                            <img src="{{ asset('images/testimoni' . ($index + 1) . '.jpg') }}" alt="{{ $testi['name'] }}" class="h-14 w-14 rounded-full object-cover border-2 border-dental-blue-500/30">
                            <div>
                                <h4 class="font-bold text-white">{{ $testi['name'] }}</h4>
                                <p class="text-xs text-gray-500">{{ $testi['role'] }}</p>
                            </div>
                        </div>
                        <div class="flex text-yellow-500 mb-4 text-xs">
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                        </div>
                        <p class="text-gray-400 text-sm italic leading-relaxed">
                            "{{ $testi['text'] }}"
                        </p>
                    </div>
                    @endforeach
                </div>
            </div>
        </section>

        <!-- Gallery Section -->
        <section id="gallery" class="py-24 bg-gray-950 relative overflow-hidden">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex flex-col md:flex-row justify-between items-end mb-16 gap-6" data-aos="fade-right">
                    <div class="text-left">
                        <span class="text-dental-blue-500 font-bold tracking-widest uppercase text-xs">Our Clinic</span>
                        <h2 class="text-3xl md:text-5xl font-bold mt-2">Life at DentalCare</h2>
                    </div>
                    <p class="text-gray-400 max-w-md text-sm leading-relaxed">
                        Take a look at our state-of-the-art facilities and the friendly environment we've created for our patients.
                    </p>
                </div>

                <div class="grid grid-cols-2 md:grid-cols-4 gap-4 md:gap-6">
                    <!-- Large Frame -->
                    <div data-aos="zoom-in" class="col-span-2 row-span-2 group relative rounded-3xl overflow-hidden border-4 border-gray-800 shadow-2xl transform hover:scale-[1.02] transition-all duration-500">
                        <img src="{{ asset('images/about1.jpg') }}" alt="Clinic Interior" class="w-full h-full object-cover">
                        <div class="absolute inset-0 bg-dental-blue-900/20 group-hover:bg-transparent transition-colors"></div>
                    </div>
                    
                    <!-- Medium Frame -->
                    <div class="group relative rounded-2xl overflow-hidden border-2 border-gray-800 shadow-xl transform hover:-rotate-2 hover:scale-105 transition-all">
                        <img src="{{ asset('images/about2.jpg') }}" alt="Treatment Room" class="w-full h-full object-cover aspect-square">
                    </div>

                    <!-- Small Frame -->
                    <div class="group relative rounded-2xl overflow-hidden border-2 border-gray-800 shadow-xl transform hover:rotate-2 hover:scale-105 transition-all">
                        <img src="{{ asset('images/about3.jpg') }}" alt="Equipment" class="w-full h-full object-cover aspect-square">
                    </div>

                    <!-- Vertical Frame -->
                    <div class="row-span-2 group relative rounded-3xl overflow-hidden border-4 border-gray-800 shadow-xl transform hover:translate-y-[-10px] transition-all duration-500">
                        <img src="{{ asset('images/about4.jpg') }}" alt="Consultation" class="w-full h-full object-cover">
                    </div>

                    <div class="group relative rounded-2xl overflow-hidden border-2 border-gray-800 shadow-xl transform hover:scale-110 transition-all">
                        <img src="{{ asset('images/about5.jpg') }}" alt="Dental Lab" class="w-full h-full object-cover aspect-square">
                    </div>

                    <div class="col-span-2 group relative rounded-2xl overflow-hidden border-4 border-gray-800 shadow-xl transform hover:scale-[1.01] transition-all">
                        <img src="{{ asset('images/about6.jpg') }}" alt="Patient Care" class="w-full h-64 object-cover">
                    </div>

                    <div class="group relative rounded-2xl overflow-hidden border-2 border-gray-800 shadow-xl transform hover:-translate-y-2 transition-all">
                        <img src="{{ asset('images/about7.jpg') }}" alt="Reception" class="w-full h-full object-cover aspect-square">
                    </div>
                </div>
            </div>
        </section>

        <!-- CTA Section -->
        <section id="contact" class="py-24 relative overflow-hidden">
            <div class="absolute inset-0 bg-dental-blue-900/20"></div>
            <div class="max-w-4xl mx-auto px-4 relative z-10 text-center">
                <h2 class="text-3xl md:text-5xl font-bold mb-6">Ready to transform your smile?</h2>
                <p class="text-gray-300 mb-8 text-lg">Join thousands of happy patients who trust DentalCare for their oral health. Register today and get your first consultation free.</p>
                <a href="{{ route('register') }}" class="inline-block px-8 py-4 bg-white text-gray-900 font-bold rounded-2xl hover:bg-gray-100 transition-colors shadow-lg">
                    Create Free Account
                </a>
            </div>
        </section>

        <!-- Footer -->
        <footer class="bg-gray-950 border-t border-gray-800 pt-16 pb-8">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="grid grid-cols-1 md:grid-cols-4 gap-12 mb-12">
                    <div class="col-span-1 md:col-span-2">
                         <div class="flex items-center gap-3 mb-6">
                            <img src="{{ asset('images/logo.png') }}" alt="Logo" class="h-8 w-auto">
                            <span class="text-xl font-bold tracking-tight">Dental<span class="text-dental-blue-400">Care</span></span>
                        </div>
                        <p class="text-gray-400 text-sm leading-relaxed max-w-sm">
                            Providing top-tier dental services with precision and care. 
                            Our mission is to make quality dental healthcare accessible to everyone through technology and expertise.
                        </p>
                    </div>
                    <div>
                        <h4 class="font-bold text-white mb-6">Quick Links</h4>
                        <ul class="space-y-4 text-sm text-gray-400">
                            <li><a href="#" class="hover:text-dental-blue-400 transition-colors">About Us</a></li>
                            <li><a href="#" class="hover:text-dental-blue-400 transition-colors">Services</a></li>
                            <li><a href="#" class="hover:text-dental-blue-400 transition-colors">Doctors</a></li>
                            <li><a href="#" class="hover:text-dental-blue-400 transition-colors">Book Appointment</a></li>
                        </ul>
                    </div>
                    <div>
                        <h4 class="font-bold text-white mb-6">Contact</h4>
                        <ul class="space-y-4 text-sm text-gray-400">
                            <li class="flex items-center gap-3"><i class="fas fa-map-marker-alt text-gray-600"></i> Spesial Region of Yogyakarta</li>
                            <li class="flex items-center gap-3"><i class="fas fa-phone text-gray-600"></i> +62 855-9114-2923</li>
                            <li class="flex items-center gap-3"><i class="fas fa-envelope text-gray-600"></i> alamsyahrivan14@@gmail.com</li>
                        </ul>
                    </div>
                </div>
                <div class="border-t border-gray-800 pt-8 flex flex-col md:flex-row justify-between items-center gap-4">
                    <p class="text-sm text-gray-500">&copy; {{ date('Y') }} DentalCare Clinic by Rivan Alamsyah. All rights reserved.</p>
                    <div class="flex gap-6">
                        <a href="#" class="text-gray-500 hover:text-white transition-colors"><i class="fab fa-facebook-f"></i></a>
                        <a href="#" class="text-gray-500 hover:text-white transition-colors"><i class="fab fa-twitter"></i></a>
                        <a href="#" class="text-gray-500 hover:text-white transition-colors"><i class="fab fa-instagram"></i></a>
                    </div>
                </div>
            </div>
        </footer>
        <!-- Scripts -->
        <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
        <script>
            // Initialize AOS
            AOS.init({
                duration: 800,
                once: true,
                offset: 100,
                easing: 'ease-in-out'
            });

            // Initialize NProgress
            NProgress.configure({ showSpinner: true, trickleSpeed: 200 });
            
            // Show progress bar on page load
            window.addEventListener('load', function() {
                NProgress.done();
                document.body.classList.add('loaded');
            });

            // Show progress bar on link clicks
            document.querySelectorAll('a').forEach(link => {
                link.addEventListener('click', function(e) {
                    const href = this.getAttribute('href');
                    if (href && !href.startsWith('#') && !href.startsWith('javascript:') && this.target !== '_blank') {
                        NProgress.start();
                    }
                });
            });

            // Start progress bar on beforeunload
            window.addEventListener('beforeunload', function() {
                NProgress.start();
            });
        </script>
    </body>
</html>
