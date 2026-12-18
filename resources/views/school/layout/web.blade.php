<!DOCTYPE html>
<html lang="en" class="scroll-smooth">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Bright Future Public School | Jaipur, Rajasthan')</title>

    <!-- Google Fonts: Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Lucide Icons -->
    <script src="https://unpkg.com/lucide@latest"></script>

    <!-- Fresh Campus Theme Configuration -->
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'sans-serif'],
                    },
                    colors: {
                        forest: {
                            950: '#0D261D',
                            900: '#14382B',
                            800: '#1B4B3A',
                            700: '#23614B',
                        },
                        campus: {
                            bg: '#F4F1EA',
                            card: '#FFFFFF',
                            border: '#E7E2D8',
                        }
                    }
                }
            }
        }
    </script>

    <style>
        html {
            scroll-padding-top: 90px;
        }

        body {
            background-color: #F4F1EA;
            color: #1C1917;
            overflow-x: clip;
        }

        /* 3D Perspective Containers */
        .perspective-1000 {
            perspective: 1000px;
        }

        .preserve-3d {
            transform-style: preserve-3d;
        }

        /* 3D Tactile Press Button */
        .btn-3d {
            transition: transform 0.15s ease, box-shadow 0.15s ease;
            box-shadow: 0 5px 0 #0D261D, 0 10px 20px -5px rgba(20, 56, 43, 0.35);
        }

        .btn-3d:hover {
            transform: translateY(-2px);
            box-shadow: 0 7px 0 #0D261D, 0 14px 24px -5px rgba(20, 56, 43, 0.4);
        }

        .btn-3d:active {
            transform: translateY(3px);
            box-shadow: 0 2px 0 #0D261D, 0 4px 10px -2px rgba(20, 56, 43, 0.3);
        }

        .btn-3d-light {
            transition: transform 0.15s ease, box-shadow 0.15s ease;
            box-shadow: 0 5px 0 #D6D0C4, 0 8px 16px -4px rgba(28, 25, 23, 0.1);
        }

        .btn-3d-light:hover {
            transform: translateY(-2px);
            box-shadow: 0 7px 0 #D6D0C4, 0 12px 20px -4px rgba(28, 25, 23, 0.15);
        }

        .btn-3d-light:active {
            transform: translateY(3px);
            box-shadow: 0 2px 0 #D6D0C4, 0 3px 8px -2px rgba(28, 25, 23, 0.1);
        }

        /* 3D Interactive Tilt Cards */
        .tilt-card {
            transition: transform 0.2s ease-out, box-shadow 0.2s ease-out;
            transform-style: preserve-3d;
            box-shadow: 0 10px 30px -10px rgba(20, 56, 43, 0.08), 0 4px 0 #E7E2D8;
        }

        .tilt-card:hover {
            box-shadow: 0 25px 45px -15px rgba(20, 56, 43, 0.18), 0 6px 0 #D6D0C4;
        }

        .tilt-inner {
            transform: translateZ(30px);
        }

        /* 3D Flip Card */
        .flip-card-inner {
            transition: transform 0.7s cubic-bezier(0.4, 0.2, 0.2, 1);
            transform-style: preserve-3d;
        }

        .flip-card:hover .flip-card-inner {
            transform: rotateY(180deg);
        }

        .flip-front,
        .flip-back {
            backface-visibility: hidden;
            -webkit-backface-visibility: hidden;
        }

        .flip-back {
            transform: rotateY(180deg);
        }

        /* Floating 3D Animations */
        @keyframes floatSlow {

            0%,
            100% {
                transform: translateY(0px) translateZ(40px);
            }

            50% {
                transform: translateY(-12px) translateZ(40px);
            }
        }

        @keyframes floatDelayed {

            0%,
            100% {
                transform: translateY(0px) translateZ(60px);
            }

            50% {
                transform: translateY(-15px) translateZ(60px);
            }
        }

        .animate-float-slow {
            animation: floatSlow 5s ease-in-out infinite;
        }

        .animate-float-delayed {
            animation: floatDelayed 6s ease-in-out 1.2s infinite;
        }
    </style>
</head>

<body class="antialiased selection:bg-emerald-200 selection:text-forest-950">

    <!-- ==================== MAIN NAVBAR (STICKY) ==================== -->
    <header class="sticky top-0 z-50 bg-campus-bg/85 backdrop-blur-md border-b border-campus-border">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-20">
                <!-- Brand Logo -->
                <a href="/" class="flex items-center gap-3 group shrink-0">
                    <div class="w-11 h-11 rounded-xl bg-forest-900 text-white flex items-center justify-center shadow-[0_4px_0_#0D261D] group-hover:-translate-y-0.5 transition-transform">
                        <i data-lucide="graduation-cap" class="w-6 h-6 text-emerald-300"></i>
                    </div>
                    <div>
                        <span class="block text-lg font-extrabold tracking-tight text-forest-900 leading-none">
                            Bright Future
                        </span>
                        <span class="block text-xs font-semibold text-stone-500 mt-0.5">
                            Public School • Jaipur
                        </span>
                    </div>
                </a>

                <!-- Desktop Main Menu -->
                <nav class="hidden lg:flex items-center gap-2.5 text-sm font-semibold" aria-label="Main Menu">
                    <a href="/"
                        class="px-4 py-2 rounded-xl border transition-all {{ request()->is('/') ? 'bg-white text-emerald-800 shadow-sm border-campus-border/80' : 'bg-white/55 text-stone-700 border-campus-border/60 hover:bg-white hover:text-emerald-800 hover:shadow-sm' }}">
                        Home
                    </a>
                    @foreach(getPage() as $page)
                        <a href="{{ route('page', $page->slug) }}"
                            class="px-4 py-2 rounded-xl border transition-all {{ request()->is('page/' . $page->slug) ? 'bg-white text-emerald-800 shadow-sm border-campus-border/80' : 'bg-white/55 text-stone-700 border-campus-border/60 hover:bg-white hover:text-emerald-800 hover:shadow-sm' }}">
                            {{$page->title}}
                        </a>
                    @endforeach
                    <a href="{{ route('contact') }}"
                        class="px-4 py-2 rounded-xl border transition-all {{ request()->is('contact') ? 'bg-white text-emerald-800 shadow-sm border-campus-border/80' : 'bg-white/55 text-stone-700 border-campus-border/60 hover:bg-white hover:text-emerald-800 hover:shadow-sm' }}">
                        Contact Us
                    </a>
                </nav>

                <!-- Desktop Action Button -->
                <div class="hidden lg:flex items-center gap-3">
                    <a href="/#admissions" class="btn-3d px-5 py-2.5 rounded-xl bg-emerald-700 hover:bg-emerald-800 text-white text-sm font-bold">
                        Apply Now
                    </a>
                </div>

                <!-- Mobile Menu Button -->
                <button type="button" id="mobileMenuBtn" aria-label="Toggle Menu"
                    class="lg:hidden p-2.5 rounded-xl bg-white border border-campus-border text-forest-900 cursor-pointer">
                    <i id="menuOpenIcon" data-lucide="menu" class="w-6 h-6"></i>
                    <i id="menuCloseIcon" data-lucide="x" class="w-6 h-6 hidden"></i>
                </button>
            </div>
        </div>

        <!-- ==================== MOBILE MENU ==================== -->
        <div id="mobileMenu" class="hidden lg:hidden bg-white border-t border-campus-border px-4 pt-3 pb-6 space-y-2 shadow-lg">
            <a href="/" class="mobile-nav-item block px-4 py-3 rounded-xl border border-campus-border bg-campus-bg/50 text-sm font-bold text-forest-900 hover:text-emerald-800 transition">
                Home
            </a>
            <a href="{{ route('contact') }}" class="mobile-nav-item block px-4 py-3 rounded-xl border border-campus-border bg-campus-bg/50 text-sm font-bold text-forest-900 hover:text-emerald-800 transition">
                Contact Us
            </a>

            <div class="pt-3 mt-1 flex flex-col gap-3 border-t border-campus-border">
                <a href="/#admissions" class="mobile-nav-item btn-3d w-full text-center py-2.5 rounded-xl bg-emerald-700 text-white text-sm font-bold">
                    Apply for Admission
                </a>
            </div>
        </div>
    </header>

    <!-- ==================== PAGE CONTENT ==================== -->
    @yield('content')

    <!-- ==================== FOOTER ==================== -->
    <footer class="bg-forest-900 text-emerald-100/80 pt-16 pb-8 border-t border-forest-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-10 pb-12 border-b border-forest-800">
                <div class="space-y-4">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-xl bg-emerald-700 text-white flex items-center justify-center">
                            <i data-lucide="graduation-cap" class="w-6 h-6 text-emerald-200"></i>
                        </div>
                        <div>
                            <span class="block text-base font-extrabold text-white leading-none">Bright Future</span>
                            <span class="block text-xs text-emerald-300 mt-0.5">Public School, Jaipur</span>
                        </div>
                    </div>
                    <p class="text-xs leading-relaxed text-emerald-100/70">
                        Empowering young minds with academic excellence, strong values, and modern skills in the heart of Jaipur, Rajasthan.
                    </p>
                </div>

                <div>
                    <h4 class="text-sm font-bold text-white mb-4">Quick Links</h4>
                    <ul class="space-y-2.5 text-xs font-medium">
                        <li><a href="/" class="hover:text-white transition">Home</a></li>
                        @foreach(getPage('footer') as $page)
                            <li><a href="" class="hover:text-white transition">{{$page->title}}</a></li>
                        @endforeach
                        <li><a href="/contact" class="hover:text-white transition">Contact Us</a></li>
                    </ul>
                </div>

                <div>
                    <h4 class="text-sm font-bold text-white mb-4">Portals</h4>
                    <ul class="space-y-2.5 text-xs font-medium">
                        <li><a href="/#campus" class="hover:text-white transition">Notice Board</a></li>
                        <li><a href="/#admissions" class="hover:text-white transition">Book Campus Visit</a></li>
                    </ul>
                </div>

                <div>
                    <h4 class="text-sm font-bold text-white mb-4">Location</h4>
                    <p class="text-xs leading-relaxed text-emerald-100/75">
                        Plot 42, Sector 9, Mansarovar<br>
                        Jaipur, Rajasthan – 302020<br>
                        CBSE Affiliation No: 1730XXX
                    </p>
                </div>
            </div>

            <div class="pt-6 flex flex-col sm:flex-row items-center justify-between gap-4 text-xs text-emerald-200/60">
                <p>© 2026 Bright Future Public School, Jaipur. All rights reserved.</p>
                <p>Designed with Fresh Campus Theme</p>
            </div>
        </div>
    </footer>

    <!-- ==================== INTERACTIVE 3D & UI SCRIPTS ==================== -->
    <script>
        lucide.createIcons();

        // 1. Active Desktop Nav Button Highlight (URL-based)
        const currentPath = window.location.pathname.replace(/\/$/, '') || '/';
        document.querySelectorAll('.main-nav-link').forEach((link) => {
            const linkPath = (link.getAttribute('href') || '').replace(/\/$/, '') || '/';
            if (linkPath === currentPath) {
                link.className = 'main-nav-link px-4 py-2 rounded-xl bg-white text-emerald-800 shadow-sm border border-campus-border/80 transition-all';
            } else {
                link.className = 'main-nav-link px-4 py-2 rounded-xl bg-white/55 text-stone-700 border border-campus-border/60 hover:bg-white hover:text-emerald-800 hover:shadow-sm transition-all';
            }
        });

        // 2. Mobile Menu Toggle
        const mobileBtn = document.getElementById('mobileMenuBtn');
        const mobileMenu = document.getElementById('mobileMenu');
        const menuOpenIcon = document.getElementById('menuOpenIcon');
        const menuCloseIcon = document.getElementById('menuCloseIcon');

        function closeMobileMenu() {
            mobileMenu.classList.add('hidden');
            menuOpenIcon.classList.remove('hidden');
            menuCloseIcon.classList.add('hidden');
        }

        mobileBtn?.addEventListener('click', () => {
            const isHidden = mobileMenu.classList.toggle('hidden');
            menuOpenIcon.classList.toggle('hidden', !isHidden);
            menuCloseIcon.classList.toggle('hidden', isHidden);
        });

        document.querySelectorAll('.mobile-nav-item').forEach((item) => {
            item.addEventListener('click', closeMobileMenu);
        });

        // 3. Subtle 3D Mouse Tilt for Hero Stage
        const heroStage = document.getElementById('hero3dStage');
        if (heroStage && window.innerWidth >= 1024) {
            heroStage.addEventListener('mousemove', (e) => {
                const rect = heroStage.getBoundingClientRect();
                const x = (e.clientX - rect.left) / rect.width - 0.5;
                const y = (e.clientY - rect.top) / rect.height - 0.5;
                heroStage.style.transform = `rotateY(${x * 10}deg) rotateX(${-y * 10}deg)`;
            });
            heroStage.addEventListener('mouseleave', () => {
                heroStage.style.transform = 'rotateY(0deg) rotateX(0deg)';
            });
        }

        // 4. Interactive 3D Hover Tilt for Facility Cards
        document.querySelectorAll('.js-tilt').forEach((card) => {
            card.addEventListener('mousemove', (e) => {
                const rect = card.getBoundingClientRect();
                const x = (e.clientX - rect.left) / rect.width - 0.5;
                const y = (e.clientY - rect.top) / rect.height - 0.5;
                card.style.transform = `perspective(800px) rotateY(${x * 16}deg) rotateX(${-y * 16}deg) translateY(-6px)`;
            });
            card.addEventListener('mouseleave', () => {
                card.style.transform = 'perspective(800px) rotateY(0deg) rotateX(0deg) translateY(0px)';
            });
        });

        // 5. Admission Form Demo Submit Handler
        const form = document.getElementById('admissionForm');
        const successMsg = document.getElementById('formSuccess');
        if (form && successMsg) {
            form.addEventListener('submit', (e) => {
                e.preventDefault();
                successMsg.classList.remove('hidden');
                form.reset();
            });
        }
    </script>
</body>

</html>