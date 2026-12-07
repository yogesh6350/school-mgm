@extends('school.layout.web')

@section('title', 'Contact Us | Bright Future Public School, Jaipur')

@section('content')

    <!-- ==================== 1. COMPACT PAGE HERO ==================== -->
    <section class="bg-forest-900 text-white border-b border-forest-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 sm:py-16">
            <nav class="flex items-center gap-2 text-xs font-semibold text-emerald-200/80 mb-4" aria-label="Breadcrumb">
                <a href="/" class="hover:text-white transition">Home</a>
                <i data-lucide="chevron-right" class="w-3.5 h-3.5 text-emerald-400/70"></i>
                <span class="text-white">Contact Us</span>
            </nav>

            <div class="max-w-2xl space-y-3">
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-forest-800 border border-emerald-500/30 text-xs font-bold text-emerald-200">
                    <i data-lucide="message-square" class="w-3.5 h-3.5"></i>
                    Mansarovar Campus • Jaipur
                </span>
                <h1 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold tracking-tight leading-tight">
                    Get in Touch With Us
                </h1>
                <p class="text-sm sm:text-base text-emerald-100/80 leading-relaxed">
                    Have questions about admissions, school timings, fee structure, or transport routes? Reach out directly or visit our campus office.
                </p>
            </div>
        </div>
    </section>

    <!-- ==================== 2. QUICK CONTACT CARDS ==================== -->
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 -mt-6 relative z-10">
        <div class="grid md:grid-cols-3 gap-5">
            <!-- Address Card -->
            <div class="bg-white rounded-2xl p-6 border border-campus-border shadow-[0_12px_30px_-10px_rgba(20,56,43,0.1),0_4px_0_#E7E2D8] flex items-start gap-4">
                <div class="w-11 h-11 rounded-xl bg-emerald-100 text-emerald-700 flex items-center justify-center shrink-0">
                    <i data-lucide="map-pin" class="w-5 h-5"></i>
                </div>
                <div>
                    <h2 class="text-sm font-extrabold text-forest-900">Campus Address</h2>
                    <p class="text-xs sm:text-sm text-stone-600 mt-1 leading-relaxed">
                        Plot 42, Sector 9, Mansarovar,<br>
                        Jaipur, Rajasthan – 302020
                    </p>
                </div>
            </div>

            <!-- Phone Card -->
            <div class="bg-white rounded-2xl p-6 border border-campus-border shadow-[0_12px_30px_-10px_rgba(20,56,43,0.1),0_4px_0_#E7E2D8] flex items-start gap-4">
                <div class="w-11 h-11 rounded-xl bg-amber-100 text-amber-700 flex items-center justify-center shrink-0">
                    <i data-lucide="phone-call" class="w-5 h-5"></i>
                </div>
                <div>
                    <h2 class="text-sm font-extrabold text-forest-900">Phone &amp; Helpline</h2>
                    <p class="text-xs sm:text-sm text-stone-600 mt-1 leading-relaxed">
                        <a href="tel:+916350118138" class="font-semibold text-forest-900 hover:text-emerald-700 transition">+91 63501 18138</a><br>
                        <span class="text-xs text-stone-500">Mon–Sat: 8:00 AM – 3:00 PM</span>
                    </p>
                </div>
            </div>

            <!-- Email Card -->
            <div class="bg-white rounded-2xl p-6 border border-campus-border shadow-[0_12px_30px_-10px_rgba(20,56,43,0.1),0_4px_0_#E7E2D8] flex items-start gap-4">
                <div class="w-11 h-11 rounded-xl bg-emerald-100 text-emerald-700 flex items-center justify-center shrink-0">
                    <i data-lucide="mail" class="w-5 h-5"></i>
                </div>
                <div>
                    <h2 class="text-sm font-extrabold text-forest-900">Email Desk</h2>
                    <p class="text-xs sm:text-sm text-stone-600 mt-1 leading-relaxed break-all">
                        <a href="mailto:schoolmails@gmail.com" class="hover:text-emerald-700 transition">schoolmails@gmail.com</a><br>
                        <a href="mailto:schoolmails2@gmail.com" class="hover:text-emerald-700 transition">schoolmails2@gmail.com</a>
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- ==================== 3. CONTACT FORM + OFFICE HOURS ==================== -->
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14 sm:py-16">
        <div class="grid lg:grid-cols-12 gap-8 lg:gap-10 items-start">

            <!-- Left: Contact Form -->
            <div class="lg:col-span-7 bg-white rounded-3xl p-7 sm:p-9 border border-campus-border shadow-[0_18px_40px_-15px_rgba(20,56,43,0.12),0_6px_0_#E7E2D8]">
                <div class="mb-6">
                    <p class="text-xs font-extrabold uppercase tracking-wider text-emerald-800">Write To Us</p>
                    <h2 class="text-2xl font-extrabold text-forest-900 mt-1">Send a Message</h2>
                    <p class="text-xs sm:text-sm text-stone-500 mt-1">
                        Fill out the form below and our school office will respond within one working day.
                    </p>
                </div>

                <form method="POST" action="#" id="contactForm" class="space-y-5">

                    @csrf

                    <div class="grid sm:grid-cols-2 gap-5">
                        <div>
                            <label class="block text-xs font-bold text-stone-700 uppercase tracking-wide mb-1.5">Your Name</label>
                            <input type="text" name="name" required placeholder="e.g. Rajesh Sharma"
                                   class="w-full px-4 py-3 rounded-xl bg-campus-bg/60 border border-campus-border text-sm font-medium focus:outline-none focus:ring-2 focus:ring-emerald-600 focus:bg-white transition">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-stone-700 uppercase tracking-wide mb-1.5">Phone Number</label>
                            <input type="tel" name="phone" required placeholder="+91 98XXX XXXXX"
                                   class="w-full px-4 py-3 rounded-xl bg-campus-bg/60 border border-campus-border text-sm font-medium focus:outline-none focus:ring-2 focus:ring-emerald-600 focus:bg-white transition">
                        </div>
                    </div>

                    <div class="grid sm:grid-cols-2 gap-5">
                        <div>
                            <label class="block text-xs font-bold text-stone-700 uppercase tracking-wide mb-1.5">Email Address</label>
                            <input type="email" name="email" required placeholder="you@example.com"
                                   class="w-full px-4 py-3 rounded-xl bg-campus-bg/60 border border-campus-border text-sm font-medium focus:outline-none focus:ring-2 focus:ring-emerald-600 focus:bg-white transition">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-stone-700 uppercase tracking-wide mb-1.5">Department / Topic</label>
                            <select name="subject" required
                                    class="w-full px-4 py-3 rounded-xl bg-campus-bg/60 border border-campus-border text-sm font-medium focus:outline-none focus:ring-2 focus:ring-emerald-600 focus:bg-white transition">
                                <option value="">Select Topic</option>
                                <option>Admissions 2026–27</option>
                                <option>Fee Structure &amp; Accounts</option>
                                <option>School Bus / Transport</option>
                                <option>Academics &amp; Transfer Certificate</option>
                                <option>General Enquiry</option>
                            </select>
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-stone-700 uppercase tracking-wide mb-1.5">Message</label>
                        <textarea name="message" rows="4" required placeholder="How can we help you?"
                                  class="w-full px-4 py-3 rounded-xl bg-campus-bg/60 border border-campus-border text-sm font-medium focus:outline-none focus:ring-2 focus:ring-emerald-600 focus:bg-white transition"></textarea>
                    </div>

                    <button type="submit" class="btn-3d w-full py-3.5 rounded-xl bg-emerald-700 hover:bg-emerald-800 text-white font-bold text-base flex items-center justify-center gap-2 cursor-pointer">
                        <i data-lucide="send" class="w-4 h-4"></i>
                        Send Message
                    </button>

                    <!-- Demo Success Message -->
                    <div id="contactSuccess" class="hidden p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm font-semibold flex items-center gap-2.5">
                        <i data-lucide="check-circle" class="w-5 h-5 text-emerald-600 shrink-0"></i>
                        Thank you! Your message has been sent. Our office team will contact you shortly.
                    </div>
                </form>
            </div>

            <!-- Right: Visiting Hours & Department Desks -->
            <div class="lg:col-span-5 space-y-6">
                <!-- Visiting Hours Card -->
                <div class="bg-white rounded-3xl p-6 sm:p-7 border border-campus-border shadow-sm space-y-4">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-800 flex items-center justify-center">
                            <i data-lucide="clock" class="w-5 h-5"></i>
                        </div>
                        <div>
                            <h3 class="text-base font-extrabold text-forest-900">School &amp; Office Hours</h3>
                            <p class="text-xs text-stone-500">Walk-in campus visits welcome</p>
                        </div>
                    </div>

                    <div class="divide-y divide-campus-border text-sm">
                        <div class="py-2.5 flex items-center justify-between">
                            <span class="font-semibold text-stone-600">Monday – Friday</span>
                            <span class="font-bold text-forest-900">8:00 AM – 3:00 PM</span>
                        </div>
                        <div class="py-2.5 flex items-center justify-between">
                            <span class="font-semibold text-stone-600">Saturday (Office)</span>
                            <span class="font-bold text-forest-900">8:30 AM – 1:30 PM</span>
                        </div>
                        <div class="pt-2.5 flex items-center justify-between">
                            <span class="font-semibold text-stone-600">Sunday &amp; Holidays</span>
                            <span class="font-bold text-rose-600">Closed</span>
                        </div>
                    </div>
                </div>

                <!-- Direct Department Desks -->
                <div class="bg-forest-900 text-white rounded-3xl p-6 sm:p-7 shadow-sm space-y-4">
                    <h3 class="text-base font-extrabold">Direct Campus Desks</h3>
                    <div class="space-y-3 text-xs sm:text-sm">
                        <div class="flex items-start gap-3 p-3.5 rounded-2xl bg-forest-800/80 border border-forest-700">
                            <i data-lucide="building-2" class="w-4 h-4 text-emerald-300 shrink-0 mt-0.5"></i>
                            <div>
                                <p class="font-bold text-white">Admission Office</p>
                                <p class="text-emerald-100/75 mt-0.5">+91 9311508138 • Gate No. 1, Admin Block</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-3 p-3.5 rounded-2xl bg-forest-800/80 border border-forest-700">
                            <i data-lucide="bus" class="w-4 h-4 text-emerald-300 shrink-0 mt-0.5"></i>
                            <div>
                                <p class="font-bold text-white">Transport Coordinator</p>
                                <p class="text-emerald-100/75 mt-0.5">+91 9078132299 • Route &amp; Bus Pass Help</p>
                            </div>
                        </div>
                    </div>
                    <a href="/#admissions" class="btn-3d-light w-full mt-2 py-2.5 rounded-xl bg-white text-forest-900 text-sm font-bold inline-flex items-center justify-center gap-2">
                        Go to Admission Enquiry
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- ==================== 4. CAMPUS LOCATION MAP ==================== -->
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-16">
        <div class="bg-white rounded-3xl p-3 sm:p-4 border border-campus-border shadow-sm">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 px-2 sm:px-3 pt-1 pb-3">
                <div>
                    <h2 class="text-lg font-extrabold text-forest-900">Find Us on the Map</h2>
                    <p class="text-xs text-stone-500">Plot 42, Sector 9, Mansarovar, Jaipur, Rajasthan – 302020</p>
                </div>
                <a href="https://maps.google.com/?q=Mansarovar,Jaipur,Rajasthan" target="_blank" rel="noopener"
                   class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-campus-bg border border-campus-border text-xs font-bold text-forest-900 hover:bg-emerald-50 hover:text-emerald-800 transition self-start sm:self-auto">
                    <i data-lucide="navigation" class="w-3.5 h-3.5 text-emerald-700"></i>
                    Open in Google Maps
                </a>
            </div>

            <div class="w-full h-72 sm:h-80 rounded-2xl overflow-hidden border border-campus-border bg-campus-bg">
                <iframe
                    title="Bright Future Public School Location Map"
                    src="https://www.google.com/maps?q=Mansarovar,Jaipur,Rajasthan&output=embed"
                    class="w-full h-full border-0"
                    loading="lazy"
                    referrerpolicy="no-referrer-when-downgrade">
                </iframe>
            </div>
        </div>
    </section>

    <script>
        const contactForm = document.getElementById('contactForm');
        const contactSuccess = document.getElementById('contactSuccess');
        if (contactForm && contactSuccess) {
            contactForm.addEventListener('submit', (e) => {
                e.preventDefault();
                contactSuccess.classList.remove('hidden');
                contactForm.reset();
            });
        }
    </script>

@endsection