@extends('school.layout.web')

@section('content')
<!-- ==================== 3D HERO SECTION ==================== -->
<section id="home" class="relative pt-12 pb-20 lg:pt-20 lg:pb-28 overflow-hidden">
    <!-- Soft Decorative Blobs -->
    <div class="absolute top-10 right-0 w-96 h-96 bg-emerald-200/40 rounded-full blur-3xl -z-10"></div>
    <div class="absolute bottom-0 left-0 w-80 h-80 bg-amber-200/30 rounded-full blur-3xl -z-10"></div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid lg:grid-cols-12 gap-12 items-center">
            <!-- Left Copy -->
            <div class="lg:col-span-6 space-y-7">
                <div class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-white border border-campus-border shadow-sm">
                    <span class="w-2.5 h-2.5 rounded-full bg-emerald-600 animate-pulse"></span>
                    <span class="text-xs font-bold tracking-wide uppercase text-forest-900">
                        Admissions Open 2026–27 • CBSE Affiliated
                    </span>
                </div>

                <h1 class="text-4xl sm:text-5xl lg:text-6xl font-extrabold text-forest-900 leading-[1.1] tracking-tight">
                    Shaping Tomorrow’s Leaders in
                    <span class="text-emerald-700 relative inline-block">
                        Jaipur
                        <svg class="absolute -bottom-2 left-0 w-full h-3 text-amber-400/80" viewBox="0 0 200 12" fill="none">
                            <path d="M2 10C50 2 150 2 198 10" stroke="currentColor" stroke-width="4" stroke-linecap="round" />
                        </svg>
                    </span>
                </h1>

                <p class="text-base sm:text-lg text-stone-600 leading-relaxed max-w-xl">
                    At <strong class="text-forest-900">Bright Future Public School</strong>, we blend strong academic foundations, modern STEM labs, and value-based education from Nursery to Class XII.
                </p>

                <div class="flex flex-wrap items-center gap-4 pt-2">
                    <a href="#admissions" class="btn-3d px-7 py-3.5 rounded-xl bg-emerald-700 hover:bg-emerald-800 text-white font-bold text-base inline-flex items-center gap-2">
                        Start Admission
                        <i data-lucide="arrow-right" class="w-5 h-5"></i>
                    </a>
                    <a href="#facilities" class="btn-3d-light px-7 py-3.5 rounded-xl bg-white border border-campus-border text-forest-900 font-bold text-base inline-flex items-center gap-2">
                        <i data-lucide="compass" class="w-5 h-5 text-emerald-700"></i>
                        Explore Campus
                    </a>
                </div>

                <!-- Quick Trust Metrics -->
                <div class="grid grid-cols-3 gap-4 pt-6 border-t border-campus-border max-w-lg">
                    <div>
                        <p class="text-2xl sm:text-3xl font-extrabold text-forest-900">2,400+</p>
                        <p class="text-xs font-semibold text-stone-500 mt-0.5">Happy Students</p>
                    </div>
                    <div>
                        <p class="text-2xl sm:text-3xl font-extrabold text-emerald-700">100%</p>
                        <p class="text-xs font-semibold text-stone-500 mt-0.5">CBSE Board Results</p>
                    </div>
                    <div>
                        <p class="text-2xl sm:text-3xl font-extrabold text-forest-900">120+</p>
                        <p class="text-xs font-semibold text-stone-500 mt-0.5">Expert Educators</p>
                    </div>
                </div>
            </div>

            <!-- Right 3D Interactive Hero Stage -->
            <div class="lg:col-span-6 perspective-1000">
                <div id="hero3dStage" class="relative preserve-3d transition-transform duration-200 ease-out">
                    <!-- Main 3D Campus Showcase Card -->
                    <div class="bg-forest-900 rounded-3xl p-6 sm:p-8 text-white shadow-[0_25px_60px_-15px_rgba(20,56,43,0.45),0_10px_0_#0D261D] border border-forest-700/60 relative overflow-hidden">
                        <!-- Subtle Grid Pattern -->
                        <div class="absolute inset-0 opacity-10" style="background-image: radial-gradient(#ffffff 1px, transparent 1px); background-size: 20px 20px;"></div>

                        <div class="relative z-10 space-y-6">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 rounded-xl bg-emerald-500/20 border border-emerald-400/30 flex items-center justify-center">
                                        <i data-lucide="school" class="w-5 h-5 text-emerald-300"></i>
                                    </div>
                                    <div>
                                        <p class="text-sm font-bold">Smart Campus Portal</p>
                                        <p class="text-xs text-emerald-200/80">Jaipur Main Campus • Sector 9</p>
                                    </div>
                                </div>
                                <span class="px-3 py-1 rounded-full bg-emerald-500/20 text-emerald-200 text-xs font-bold border border-emerald-400/30">
                                    Est. 2004
                                </span>
                            </div>

                            <!-- Campus Image / Visual Card -->
                            <div class="relative rounded-2xl overflow-hidden border border-white/15 h-56 sm:h-64 bg-forest-800">
                                <img src="https://images.unsplash.com/photo-1580582932707-520aed937b7b?auto=format&fit=crop&w=900&q=80"
                                    alt="Bright Future Public School Classroom"
                                    class="w-full h-full object-cover opacity-90">
                                <div class="absolute inset-0 bg-gradient-to-t from-forest-950/90 via-transparent to-transparent"></div>
                                <div class="absolute bottom-4 left-4 right-4 flex items-end justify-between">
                                    <div>
                                        <p class="text-xs font-semibold text-amber-300 uppercase tracking-wider">Featured Facility</p>
                                        <p class="text-lg font-bold text-white">AI & Interactive Smart Classrooms</p>
                                    </div>
                                    <span class="w-10 h-10 rounded-xl bg-white/15 backdrop-blur-md flex items-center justify-center border border-white/20">
                                        <i data-lucide="sparkles" class="w-5 h-5 text-amber-300"></i>
                                    </span>
                                </div>
                            </div>

                            <!-- Bottom Mini Stats inside 3D Card -->
                            <div class="grid grid-cols-3 gap-3">
                                <div class="bg-white/10 backdrop-blur-sm rounded-xl p-3 border border-white/10">
                                    <p class="text-xs text-emerald-200">Streams</p>
                                    <p class="text-sm font-bold mt-0.5">Sci • Com • Arts</p>
                                </div>
                                <div class="bg-white/10 backdrop-blur-sm rounded-xl p-3 border border-white/10">
                                    <p class="text-xs text-emerald-200">Campus Area</p>
                                    <p class="text-sm font-bold mt-0.5">8.5 Acres Green</p>
                                </div>
                                <div class="bg-white/10 backdrop-blur-sm rounded-xl p-3 border border-white/10">
                                    <p class="text-xs text-emerald-200">Rating</p>
                                    <p class="text-sm font-bold mt-0.5 text-amber-300">★ 4.9 / 5.0</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Floating 3D Badge 1 (Top Right) -->
                    <div class="hidden sm:flex animate-float-slow absolute -top-6 -right-5 bg-white rounded-2xl p-3.5 shadow-[0_15px_30px_rgba(20,56,43,0.18),0_4px_0_#E7E2D8] border border-campus-border items-center gap-3">
                        <div class="w-10 h-10 rounded-xl bg-amber-100 text-amber-700 flex items-center justify-center">
                            <i data-lucide="trophy" class="w-5 h-5"></i>
                        </div>
                        <div>
                            <p class="text-xs font-extrabold text-forest-900">Top Rated School</p>
                            <p class="text-[11px] font-semibold text-stone-500">Jaipur Education Award</p>
                        </div>
                    </div>

                    <!-- Floating 3D Badge 2 (Bottom Left) -->
                    <div class="hidden sm:flex animate-float-delayed absolute -bottom-6 -left-6 bg-white rounded-2xl p-3.5 shadow-[0_15px_30px_rgba(20,56,43,0.18),0_4px_0_#E7E2D8] border border-campus-border items-center gap-3">
                        <div class="w-10 h-10 rounded-xl bg-emerald-100 text-emerald-700 flex items-center justify-center">
                            <i data-lucide="bus" class="w-5 h-5"></i>
                        </div>
                        <div>
                            <p class="text-xs font-extrabold text-forest-900">GPS Safe Transport</p>
                            <p class="text-[11px] font-semibold text-stone-500">40+ Routes Across Jaipur</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ==================== CRISP 3D ELEVATION FACILITIES ==================== -->
<section id="facilities" class="py-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-2xl mx-auto mb-14">
            <span class="px-3.5 py-1 rounded-full bg-emerald-100 text-emerald-800 text-xs font-bold uppercase tracking-wider">
                Why Choose Bright Future
            </span>
            <h2 class="text-3xl sm:text-4xl font-extrabold text-forest-900 mt-3 tracking-tight">
                Modern Facilities Built for Holistic Growth
            </h2>
            <p class="text-stone-600 mt-3">
                Explore our interactive campus highlights designed to inspire curious young minds.
            </p>
        </div>

        <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-6">
            <!-- Facility 1 -->
            <div class="group bg-white rounded-2xl p-6 border border-campus-border shadow-[0_12px_28px_-12px_rgba(20,56,43,0.10),0_5px_0_#E7E2D8] transition-all duration-200 ease-out hover:-translate-y-1.5 hover:border-emerald-300 hover:shadow-[0_20px_38px_-14px_rgba(20,56,43,0.18),0_8px_0_#D8D2C5]">
                <div class="w-14 h-14 rounded-2xl bg-emerald-100 text-emerald-700 flex items-center justify-center mb-5 shadow-inner transition-transform duration-200 group-hover:-translate-y-0.5">
                    <i data-lucide="cpu" class="w-7 h-7"></i>
                </div>
                <h3 class="text-lg font-extrabold text-forest-900 mb-2">STEM &amp; Robotics Lab</h3>
                <p class="text-sm text-stone-600 leading-relaxed">
                    Hands-on coding, 3D printing, and AI robotics labs that prepare students for future tech careers.
                </p>
            </div>

            <!-- Facility 2 -->
            <div class="group bg-white rounded-2xl p-6 border border-campus-border shadow-[0_12px_28px_-12px_rgba(20,56,43,0.10),0_5px_0_#E7E2D8] transition-all duration-200 ease-out hover:-translate-y-1.5 hover:border-amber-300 hover:shadow-[0_20px_38px_-14px_rgba(20,56,43,0.18),0_8px_0_#D8D2C5]">
                <div class="w-14 h-14 rounded-2xl bg-amber-100 text-amber-700 flex items-center justify-center mb-5 shadow-inner transition-transform duration-200 group-hover:-translate-y-0.5">
                    <i data-lucide="book-open" class="w-7 h-7"></i>
                </div>
                <h3 class="text-lg font-extrabold text-forest-900 mb-2">Digital Library</h3>
                <p class="text-sm text-stone-600 leading-relaxed">
                    25,000+ physical books, e-journals, and quiet reading zones encouraging lifelong reading habits.
                </p>
            </div>

            <!-- Facility 3 -->
            <div class="group bg-white rounded-2xl p-6 border border-campus-border shadow-[0_12px_28px_-12px_rgba(20,56,43,0.10),0_5px_0_#E7E2D8] transition-all duration-200 ease-out hover:-translate-y-1.5 hover:border-teal-300 hover:shadow-[0_20px_38px_-14px_rgba(20,56,43,0.18),0_8px_0_#D8D2C5]">
                <div class="w-14 h-14 rounded-2xl bg-teal-100 text-teal-700 flex items-center justify-center mb-5 shadow-inner transition-transform duration-200 group-hover:-translate-y-0.5">
                    <i data-lucide="medal" class="w-7 h-7"></i>
                </div>
                <h3 class="text-lg font-extrabold text-forest-900 mb-2">Sports Academy</h3>
                <p class="text-sm text-stone-600 leading-relaxed">
                    Cricket pitch, basketball courts, skating rink, and certified coaches for state-level training.
                </p>
            </div>

            <!-- Facility 4 -->
            <div class="group bg-white rounded-2xl p-6 border border-campus-border shadow-[0_12px_28px_-12px_rgba(20,56,43,0.10),0_5px_0_#E7E2D8] transition-all duration-200 ease-out hover:-translate-y-1.5 hover:border-rose-300 hover:shadow-[0_20px_38px_-14px_rgba(20,56,43,0.18),0_8px_0_#D8D2C5]">
                <div class="w-14 h-14 rounded-2xl bg-rose-100 text-rose-700 flex items-center justify-center mb-5 shadow-inner transition-transform duration-200 group-hover:-translate-y-0.5">
                    <i data-lucide="shield" class="w-7 h-7"></i>
                </div>
                <h3 class="text-lg font-extrabold text-forest-900 mb-2">Safe Smart Campus</h3>
                <p class="text-sm text-stone-600 leading-relaxed">
                    24/7 CCTV coverage, RFID attendance alerts to parents, and GPS-tracked AC school buses.
                </p>
            </div>
        </div>
    </div>
</section>

<!-- ==================== 3D FLIP ACADEMIC PROGRAMS ==================== -->
<section id="academics" class="py-20 bg-white/60 border-y border-campus-border">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col md:flex-row md:items-end justify-between mb-14 gap-4">
            <div>
                <span class="px-3.5 py-1 rounded-full bg-amber-100 text-amber-800 text-xs font-bold uppercase tracking-wider">
                    CBSE Curriculum
                </span>
                <h2 class="text-3xl sm:text-4xl font-extrabold text-forest-900 mt-3 tracking-tight">
                    Academic Programs
                </h2>
            </div>
            <p class="text-stone-600 max-w-md text-sm sm:text-base">
                Hover over any program card to flip it and view subjects, timings, and key focus areas.
            </p>
        </div>

        <div class="grid md:grid-cols-3 gap-8 perspective-1000">
            <!-- Program 1: Primary -->
            <div class="flip-card h-80 cursor-pointer">
                <div class="flip-card-inner relative w-full h-full">
                    <!-- Front -->
                    <div class="flip-front absolute inset-0 bg-white rounded-3xl p-7 border border-campus-border shadow-[0_12px_30px_-10px_rgba(20,56,43,0.1),0_5px_0_#E7E2D8] flex flex-col justify-between">
                        <div>
                            <span class="inline-block px-3 py-1 rounded-lg bg-emerald-100 text-emerald-800 text-xs font-bold">
                                Nursery – Class V
                            </span>
                            <h3 class="text-2xl font-extrabold text-forest-900 mt-4">Foundational &amp; Primary Wing</h3>
                            <p class="text-sm text-stone-600 mt-3 leading-relaxed">
                                Activity-based learning focused on curiosity, phonics, numeracy, art, and joyful classroom discovery.
                            </p>
                        </div>
                        <div class="flex items-center justify-between pt-4 border-t border-campus-border text-xs font-bold text-emerald-700">
                            <span>Hover to view details</span>
                            <i data-lucide="rotate-cw" class="w-4 h-4"></i>
                        </div>
                    </div>
                    <!-- Back -->
                    <div class="flip-back absolute inset-0 bg-forest-900 text-white rounded-3xl p-7 shadow-[0_15px_35px_-10px_rgba(20,56,43,0.4),0_5px_0_#0D261D] flex flex-col justify-between">
                        <div>
                            <p class="text-xs font-bold uppercase tracking-wider text-amber-300">Primary Highlights</p>
                            <h4 class="text-xl font-extrabold mt-1">Key Focus Areas</h4>
                            <ul class="mt-4 space-y-2.5 text-sm text-emerald-100">
                                <li class="flex items-center gap-2"><i data-lucide="check-circle-2" class="w-4 h-4 text-emerald-400"></i> English, Hindi &amp; Mental Maths</li>
                                <li class="flex items-center gap-2"><i data-lucide="check-circle-2" class="w-4 h-4 text-emerald-400"></i> Storytelling, Music &amp; Art Studio</li>
                                <li class="flex items-center gap-2"><i data-lucide="check-circle-2" class="w-4 h-4 text-emerald-400"></i> 1:18 Teacher-Student Ratio</li>
                                <li class="flex items-center gap-2"><i data-lucide="check-circle-2" class="w-4 h-4 text-emerald-400"></i> No Heavy Bag Policy</li>
                            </ul>
                        </div>
                        <a href="#admissions" class="w-full text-center py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-500 font-bold text-sm transition-colors">
                            Enquire for Primary
                        </a>
                    </div>
                </div>
            </div>

            <!-- Program 2: Middle -->
            <div class="flip-card h-80 cursor-pointer">
                <div class="flip-card-inner relative w-full h-full">
                    <!-- Front -->
                    <div class="flip-front absolute inset-0 bg-white rounded-3xl p-7 border border-campus-border shadow-[0_12px_30px_-10px_rgba(20,56,43,0.1),0_5px_0_#E7E2D8] flex flex-col justify-between">
                        <div>
                            <span class="inline-block px-3 py-1 rounded-lg bg-amber-100 text-amber-800 text-xs font-bold">
                                Class VI – Class VIII
                            </span>
                            <h3 class="text-2xl font-extrabold text-forest-900 mt-4">Middle School Wing</h3>
                            <p class="text-sm text-stone-600 mt-3 leading-relaxed">
                                Building analytical thinking, practical science experiments, coding fundamentals, and public speaking.
                            </p>
                        </div>
                        <div class="flex items-center justify-between pt-4 border-t border-campus-border text-xs font-bold text-emerald-700">
                            <span>Hover to view details</span>
                            <i data-lucide="rotate-cw" class="w-4 h-4"></i>
                        </div>
                    </div>
                    <!-- Back -->
                    <div class="flip-back absolute inset-0 bg-forest-900 text-white rounded-3xl p-7 shadow-[0_15px_35px_-10px_rgba(20,56,43,0.4),0_5px_0_#0D261D] flex flex-col justify-between">
                        <div>
                            <p class="text-xs font-bold uppercase tracking-wider text-amber-300">Middle School Highlights</p>
                            <h4 class="text-xl font-extrabold mt-1">Key Focus Areas</h4>
                            <ul class="mt-4 space-y-2.5 text-sm text-emerald-100">
                                <li class="flex items-center gap-2"><i data-lucide="check-circle-2" class="w-4 h-4 text-emerald-400"></i> Science, Maths &amp; Social Studies</li>
                                <li class="flex items-center gap-2"><i data-lucide="check-circle-2" class="w-4 h-4 text-emerald-400"></i> Python &amp; Robotics Foundation</li>
                                <li class="flex items-center gap-2"><i data-lucide="check-circle-2" class="w-4 h-4 text-emerald-400"></i> Olympiad &amp; NTSE Prep Clubs</li>
                                <li class="flex items-center gap-2"><i data-lucide="check-circle-2" class="w-4 h-4 text-emerald-400"></i> Debate, Drama &amp; Sports Houses</li>
                            </ul>
                        </div>
                        <a href="#admissions" class="w-full text-center py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-500 font-bold text-sm transition-colors">
                            Enquire for Middle School
                        </a>
                    </div>
                </div>
            </div>

            <!-- Program 3: Senior Secondary -->
            <div class="flip-card h-80 cursor-pointer">
                <div class="flip-card-inner relative w-full h-full">
                    <!-- Front -->
                    <div class="flip-front absolute inset-0 bg-white rounded-3xl p-7 border border-campus-border shadow-[0_12px_30px_-10px_rgba(20,56,43,0.1),0_5px_0_#E7E2D8] flex flex-col justify-between">
                        <div>
                            <span class="inline-block px-3 py-1 rounded-lg bg-forest-900 text-emerald-300 text-xs font-bold">
                                Class IX – Class XII
                            </span>
                            <h3 class="text-2xl font-extrabold text-forest-900 mt-4">Senior Secondary Wing</h3>
                            <p class="text-sm text-stone-600 mt-3 leading-relaxed">
                                Career-focused streams in Science, Commerce &amp; Humanities with dedicated board &amp; competitive exam mentoring.
                            </p>
                        </div>
                        <div class="flex items-center justify-between pt-4 border-t border-campus-border text-xs font-bold text-emerald-700">
                            <span>Hover to view details</span>
                            <i data-lucide="rotate-cw" class="w-4 h-4"></i>
                        </div>
                    </div>
                    <!-- Back -->
                    <div class="flip-back absolute inset-0 bg-forest-900 text-white rounded-3xl p-7 shadow-[0_15px_35px_-10px_rgba(20,56,43,0.4),0_5px_0_#0D261D] flex flex-col justify-between">
                        <div>
                            <p class="text-xs font-bold uppercase tracking-wider text-amber-300">Senior Wing Highlights</p>
                            <h4 class="text-xl font-extrabold mt-1">Streams Offered</h4>
                            <ul class="mt-4 space-y-2.5 text-sm text-emerald-100">
                                <li class="flex items-center gap-2"><i data-lucide="check-circle-2" class="w-4 h-4 text-emerald-400"></i> Science (PCM / PCB + CS)</li>
                                <li class="flex items-center gap-2"><i data-lucide="check-circle-2" class="w-4 h-4 text-emerald-400"></i> Commerce (Accounts, Eco, BST)</li>
                                <li class="flex items-center gap-2"><i data-lucide="check-circle-2" class="w-4 h-4 text-emerald-400"></i> Humanities &amp; Career Counseling</li>
                                <li class="flex items-center gap-2"><i data-lucide="check-circle-2" class="w-4 h-4 text-emerald-400"></i> JEE / NEET / CUET Support</li>
                            </ul>
                        </div>
                        <a href="#admissions" class="w-full text-center py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-500 font-bold text-sm transition-colors">
                            Enquire for Senior Wing
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ==================== CAMPUS LIFE & NOTICE BOARD ==================== -->
<section id="campus" class="py-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="bg-forest-900 rounded-3xl p-8 sm:p-12 text-white shadow-[0_20px_50px_-15px_rgba(20,56,43,0.45),0_8px_0_#0D261D] border border-forest-700/50">
            <div class="grid lg:grid-cols-12 gap-10 items-center">
                <div class="lg:col-span-7 space-y-6">
                    <span class="inline-block px-3.5 py-1 rounded-full bg-emerald-500/20 text-emerald-200 text-xs font-bold uppercase tracking-wider border border-emerald-400/20">
                        Vibrant Campus Life
                    </span>
                    <h2 class="text-3xl sm:text-4xl font-extrabold leading-tight">
                        Beyond Textbooks: Culture, Sports &amp; Innovation
                    </h2>
                    <p class="text-emerald-100/85 leading-relaxed">
                        From Jaipur’s inter-school science exhibitions to annual cultural fests and morning yoga assemblies, every student finds a stage to shine.
                    </p>
                    <div class="grid sm:grid-cols-3 gap-4 pt-2">
                        <div class="bg-white/10 rounded-2xl p-4 border border-white/10">
                            <p class="text-2xl font-extrabold text-amber-300">18+</p>
                            <p class="text-xs text-emerald-100 mt-1">Student Clubs &amp; Societies</p>
                        </div>
                        <div class="bg-white/10 rounded-2xl p-4 border border-white/10">
                            <p class="text-2xl font-extrabold text-emerald-300">35+</p>
                            <p class="text-xs text-emerald-100 mt-1">State Sports Trophies</p>
                        </div>
                        <div class="bg-white/10 rounded-2xl p-4 border border-white/10">
                            <p class="text-2xl font-extrabold text-white">100%</p>
                            <p class="text-xs text-emerald-100 mt-1">Smart Board Classrooms</p>
                        </div>
                    </div>
                </div>

                <!-- Live Notice Board Card -->
                <div class="lg:col-span-5 bg-campus-bg text-stone-900 rounded-2xl p-6 shadow-xl border border-campus-border">
                    <div class="flex items-center justify-between pb-4 border-b border-campus-border">
                        <h3 class="font-extrabold text-forest-900 flex items-center gap-2">
                            <i data-lucide="bell-ring" class="w-5 h-5 text-emerald-700"></i>
                            Latest Announcements
                        </h3>
                        <span class="text-xs font-bold text-emerald-700 bg-emerald-100 px-2.5 py-1 rounded-full">Live</span>
                    </div>
                    <div class="divide-y divide-campus-border mt-2">
                        <div class="py-3.5">
                            <span class="text-[11px] font-bold text-amber-700 uppercase">Dec 05, 2026</span>
                            <p class="text-sm font-bold text-forest-900 mt-0.5">Admission Forms Open for Session 2026–27</p>
                            <p class="text-xs text-stone-600 mt-0.5">Registration open for Nursery to Class IX &amp; XI.</p>
                        </div>
                        <div class="py-3.5">
                            <span class="text-[11px] font-bold text-emerald-700 uppercase">Dec 14, 2026</span>
                            <p class="text-sm font-bold text-forest-900 mt-0.5">Annual Science &amp; Robotics Expo</p>
                            <p class="text-xs text-stone-600 mt-0.5">Parents are invited to visit the main auditorium from 10 AM.</p>
                        </div>
                        <div class="pt-3.5">
                            <span class="text-[11px] font-bold text-stone-500 uppercase">Dec 22, 2026</span>
                            <p class="text-sm font-bold text-forest-900 mt-0.5">Winter Sports Meet &amp; Parent-Teacher Meet</p>
                            <p class="text-xs text-stone-600 mt-0.5">Schedule available on the campus notice board.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ==================== ADMISSION INQUIRY SECTION ==================== -->
<section id="admissions" class="py-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid lg:grid-cols-12 gap-10 items-start">
            <!-- Left Contact Info -->
            <div class="lg:col-span-5 space-y-6">
                <span class="px-3.5 py-1 rounded-full bg-emerald-100 text-emerald-800 text-xs font-bold uppercase tracking-wider">
                    Admissions Desk
                </span>
                <h2 class="text-3xl sm:text-4xl font-extrabold text-forest-900 tracking-tight">
                    Book a Campus Tour or Apply Today
                </h2>
                <p class="text-stone-600 leading-relaxed">
                    Have questions about fee structure, transport routes, or admission criteria? Fill out the form and our Jaipur admissions counselor will reach out within 24 hours.
                </p>

                <div class="space-y-4 pt-2">
                    <div class="flex items-start gap-4 bg-white p-4 rounded-2xl border border-campus-border shadow-sm">
                        <div class="w-10 h-10 rounded-xl bg-emerald-100 text-emerald-700 flex items-center justify-center shrink-0">
                            <i data-lucide="map-pin" class="w-5 h-5"></i>
                        </div>
                        <div>
                            <p class="text-sm font-extrabold text-forest-900">Campus Address</p>
                            <p class="text-xs text-stone-600 mt-0.5">Plot 42, Sector 9, Mansarovar, Jaipur, Rajasthan – 302020</p>
                        </div>
                    </div>

                    <div class="flex items-start gap-4 bg-white p-4 rounded-2xl border border-campus-border shadow-sm">
                        <div class="w-10 h-10 rounded-xl bg-amber-100 text-amber-700 flex items-center justify-center shrink-0">
                            <i data-lucide="phone-call" class="w-5 h-5"></i>
                        </div>
                        <div>
                            <p class="text-sm font-extrabold text-forest-900">Admission Helpline</p>
                            <p class="text-xs text-stone-600 mt-0.5">+91 9795899299 • Mon–Sat (8:00 AM – 3:00 PM)</p>
                        </div>
                    </div>

                    <div class="flex items-start gap-4 bg-white p-4 rounded-2xl border border-campus-border shadow-sm">
                        <div class="w-10 h-10 rounded-xl bg-emerald-100 text-emerald-700 flex items-center justify-center shrink-0">
                            <i data-lucide="mail" class="w-5 h-5"></i>
                        </div>
                        <div>
                            <p class="text-sm font-extrabold text-forest-900">Official Email</p>
                            <p class="text-xs text-stone-600 mt-0.5">admissions@brightfuturejaipur.edu.in</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right 3D Form Card -->
            <div class="lg:col-span-7 bg-white rounded-3xl p-7 sm:p-9 border border-campus-border shadow-[0_18px_40px_-15px_rgba(20,56,43,0.12),0_6px_0_#E7E2D8]">
                <h3 class="text-xl font-extrabold text-forest-900 mb-6">Admission Enquiry Form</h3>

                <form id="admissionForm" class="space-y-5">
                    <div class="grid sm:grid-cols-2 gap-5">
                        <div>
                            <label class="block text-xs font-bold text-stone-700 uppercase tracking-wide mb-1.5">Student Name</label>
                            <input type="text" name="name" required placeholder="e.g. Aarav Sharma"
                                class="w-full px-4 py-3 rounded-xl bg-campus-bg/60 border border-campus-border text-sm font-medium focus:outline-none focus:ring-2 focus:ring-emerald-600 focus:bg-white transition">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-stone-700 uppercase tracking-wide mb-1.5">Parent / Guardian Name</label>
                            <input type="text" name="parent_name" required placeholder="e.g. Rajesh Sharma"
                                class="w-full px-4 py-3 rounded-xl bg-campus-bg/60 border border-campus-border text-sm font-medium focus:outline-none focus:ring-2 focus:ring-emerald-600 focus:bg-white transition">
                        </div>
                    </div>

                    <div class="grid sm:grid-cols-2 gap-5">
                        <div>
                            <label class="block text-xs font-bold text-stone-700 uppercase tracking-wide mb-1.5">Phone Number</label>
                            <input type="tel" name="phone" required placeholder="+91 98XXX XXXXX"
                                class="w-full px-4 py-3 rounded-xl bg-campus-bg/60 border border-campus-border text-sm font-medium focus:outline-none focus:ring-2 focus:ring-emerald-600 focus:bg-white transition">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-stone-700 uppercase tracking-wide mb-1.5">Applying For Class</label>
                            <select name="class" required class="w-full px-4 py-3 rounded-xl bg-campus-bg/60 border border-campus-border text-sm font-medium focus:outline-none focus:ring-2 focus:ring-emerald-600 focus:bg-white transition">
                                <option value="">Select Class</option>
                                <option>Nursery / KG</option>
                                <option>Class I – V (Primary)</option>
                                <option>Class VI – VIII (Middle)</option>
                                <option>Class IX – X (Secondary)</option>
                                <option>Class XI (Science / Commerce / Arts)</option>
                            </select>
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-stone-700 uppercase tracking-wide mb-1.5">Message (Optional)</label>
                        <textarea rows="3" name="message" placeholder="Any questions about transport, scholarship, or campus visit?"
                            class="w-full px-4 py-3 rounded-xl bg-campus-bg/60 border border-campus-border text-sm font-medium focus:outline-none focus:ring-2 focus:ring-emerald-600 focus:bg-white transition"></textarea>
                    </div>

                    <button type="submit" class="btn-3d w-full py-3.5 rounded-xl bg-emerald-700 hover:bg-emerald-800 text-white font-bold text-base flex items-center justify-center gap-2 cursor-pointer">
                        <i data-lucide="send" class="w-4 h-4"></i>
                        Submit Admission Enquiry
                    </button>

                    <!-- Success Toast -->
                    <div id="formSuccess" class="hidden p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm font-semibold flex items-center gap-2.5">
                        <i data-lucide="check-circle" class="w-5 h-5 text-emerald-600 shrink-0"></i>
                        Thank you! Your enquiry has been received. Our Jaipur admissions team will call you shortly.
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>
@endsection