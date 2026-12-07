<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel | Bright Future Public School, Jaipur</title>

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
        body {
            background-color: #F4F1EA;
            color: #1C1917;
        }

        /* Hide scrollbar for Chrome, Safari and Opera */
        .no-scrollbar::-webkit-scrollbar {
            display: none;
        }

        /* Hide scrollbar for IE, Edge and Firefox */
        .no-scrollbar {
            -ms-overflow-style: none;
            scrollbar-width: none;
        }

        span.error {
            color: red;
            font-size: 10px;
        }
        img.pages-image {
            height: 40px;
            width: 43px;
        }
    </style>
</head>

<body class="h-screen overflow-hidden antialiased selection:bg-emerald-200 selection:text-forest-950">

    <div class="h-screen flex overflow-hidden">

        <!-- ==================== MOBILE SIDEBAR OVERLAY ==================== -->
        <div id="sidebarOverlay" class="fixed inset-0 bg-forest-950/50 backdrop-blur-sm z-40 hidden lg:hidden"></div>

        <!-- ==================== FIXED SIDEBAR ==================== -->
        <aside id="sidebar" class="fixed lg:static inset-y-0 left-0 z-50 w-64 h-screen bg-forest-900 text-emerald-100 flex flex-col transform -translate-x-full lg:translate-x-0 transition-transform duration-200 ease-in-out shrink-0">
            <!-- Brand Header -->
            <div class="h-20 px-6 flex items-center justify-between border-b border-forest-800 shrink-0">
                <a href="{{ route('dashboard') }}" class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-emerald-700/80 border border-emerald-400/30 flex items-center justify-center">
                        <i data-lucide="graduation-cap" class="w-6 h-6 text-emerald-200"></i>
                    </div>
                    <div>
                        <span class="block text-base font-extrabold text-white leading-none">Bright Future</span>
                        <span class="block text-[11px] font-medium text-emerald-300 mt-1">Admin Panel • Jaipur</span>
                    </div>
                </a>
                <button id="closeSidebarBtn" class="lg:hidden text-emerald-200 hover:text-white">
                    <i data-lucide="x" class="w-5 h-5"></i>
                </button>
            </div>

            <!-- Navigation Links -->
            <nav class="flex-1 px-4 py-6 space-y-6 overflow-y-auto no-scrollbar">
                <!-- Main Menu -->
                <div>
                    <p class="px-3 text-[11px] font-bold uppercase tracking-wider text-emerald-300/60 mb-2">Overview</p>
                    <ul class="space-y-1">
                        <li>
                            <a href="{{ route('dashboard') }}"
                                class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm transition-colors {{ request()->routeIs('dashboard') ? 'bg-emerald-700/90 text-white font-semibold shadow-sm' : 'text-emerald-100/80 hover:bg-forest-800 hover:text-white font-medium' }}">
                                <i data-lucide="layout-dashboard" class="w-4 h-4"></i>
                                Dashboard
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('students.index') }}"
                                class="flex items-center justify-between px-3.5 py-2.5 rounded-xl text-sm transition-colors {{ request()->routeIs('students.*') ? 'bg-emerald-700/90 text-white font-semibold shadow-sm' : 'text-emerald-100/80 hover:bg-forest-800 hover:text-white font-medium' }}">
                                <span class="flex items-center gap-3">
                                    <i data-lucide="users" class="w-4 h-4"></i>
                                    Student
                                </span>
                                <span class="text-[11px] font-bold px-2 py-0.5 rounded-full bg-forest-800 text-emerald-300">
                                    {{ \App\Models\Student::count() }}
                                </span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('teachers.index') }}"
                                class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm transition-colors {{ request()->routeIs('teachers.*') ? 'bg-emerald-700/90 text-white font-semibold shadow-sm' : 'text-emerald-100/80 hover:bg-forest-800 hover:text-white font-medium' }}">
                                <i data-lucide="user-check" class="w-4 h-4"></i>
                                Teacher
                            </a>
                        </li>
                    </ul>
                </div>

                <!-- Management -->
                <div>
                    <p class="px-3 text-[11px] font-bold uppercase tracking-wider text-emerald-300/60 mb-2">Management</p>
                    <ul class="space-y-1">
                        <li>
                            <a href="{{ route('pages.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-emerald-100/80 hover:bg-forest-800 hover:text-white font-medium text-sm transition-colors {{ request()->routeIs('pages.*') ? 'bg-emerald-700/90 text-white font-semibold shadow-sm' : 'text-emerald-100/80 hover:bg-forest-800 hover:text-white font-medium' }}">
                                <i data-lucide="file-text" class="w-4 h-4"></i>
                                Page
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('blocks.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-emerald-100/80 hover:bg-forest-800 hover:text-white font-medium text-sm transition-colors {{ request()->routeIs('blocks.*') ? 'bg-emerald-700/90 text-white font-semibold shadow-sm' : 'text-emerald-100/80 hover:bg-forest-800 hover:text-white font-medium' }}">
                                <i data-lucide="layout-grid" class="w-4 h-4"></i>
                                Block
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('sliders.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-emerald-100/80 hover:bg-forest-800 hover:text-white font-medium text-sm transition-colors {{ request()->routeIs('sliders.*') ? 'bg-emerald-700/90 text-white font-semibold shadow-sm' : 'text-emerald-100/80 hover:bg-forest-800 hover:text-white font-medium' }}">
                                <i data-lucide="images" class="w-4 h-4"></i>
                                Slider
                            </a>
                        </li>
                    </ul>
                </div>

                <!-- Section Label (Optional) -->
                <p class="px-3.5 pt-4 pb-1 text-[11px] font-bold uppercase tracking-wider text-emerald-300/60">
                    Administration
                </p>

                <!-- Users Link (Inactive State) -->
                <a href="{{route('users.index')}}"
                    class="flex items-center justify-between px-3.5 py-2.5 rounded-xl text-sm text-emerald-100/80 hover:bg-forest-800 hover:text-white font-medium transition-colors {{ request()->routeIs('users.*') ? 'bg-emerald-700/90 text-white font-semibold shadow-sm' : 'text-emerald-100/80 hover:bg-forest-800 hover:text-white font-medium' }}">
                    <span class="flex items-center gap-3">
                        <i data-lucide="user-cog" class="w-4 h-4"></i>
                        Users
                    </span>
                    <span class="text-[11px] font-bold px-2 py-0.5 rounded-full bg-forest-800 text-emerald-300">
                        {{ \App\Models\User::count() }}
                    </span>
                </a>

                <!-- System -->
                <div>
                    <p class="px-3 text-[11px] font-bold uppercase tracking-wider text-emerald-300/60 mb-2">System</p>
                    <ul class="space-y-1">
                        <li>
                            <a href="{{ route('admin.settings') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-emerald-100/80 hover:bg-forest-800 hover:text-white font-medium text-sm transition-colors">
                                <i data-lucide="settings" class="w-4 h-4"></i>
                                Settings
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('school') }}" target="_blank" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-emerald-100/80 hover:bg-forest-800 hover:text-white font-medium text-sm transition-colors">
                                <i data-lucide="globe" class="w-4 h-4"></i>
                                View Public Site
                            </a>
                        </li>
                    </ul>
                </div>
            </nav>

            <!-- Bottom Admin Profile -->
            <div class="p-4 border-t border-forest-800 shrink-0">
                <div class="flex items-center justify-between gap-2 bg-forest-950/60 p-3 rounded-xl border border-forest-800">
                    <div class="flex items-center gap-2.5 min-w-0">
                        <div class="w-9 h-9 rounded-lg bg-emerald-700 text-white font-bold text-xs flex items-center justify-center shrink-0">
                            AD
                        </div>
                        <div class="truncate">
                            <p class="text-xs font-bold text-white truncate">Admin Office</p>
                            <p class="text-[11px] text-emerald-300/80 truncate">Principal Desk</p>
                        </div>
                    </div>

                    <a href="{{ route('admin.logout') }}" onclick="return confirm('Are You Sure?')" title="Logout" class="p-2 rounded-lg text-emerald-200 hover:bg-rose-500/20 hover:text-rose-300 transition-colors">
                        <i data-lucide="log-out" class="w-4 h-4"></i>
                    </a>
                </div>
            </div>
        </aside>

        <!-- ==================== MAIN WORKSPACE ==================== -->
        <div class="flex-1 flex flex-col min-w-0 h-screen overflow-hidden">

            <!-- Fixed Topbar -->
            <header class="h-20 bg-white/90 backdrop-blur-md border-b border-campus-border px-4 sm:px-8 flex items-center justify-between shrink-0 z-30">
                <div class="flex items-center gap-4">
                    <button id="openSidebarBtn" class="lg:hidden p-2 rounded-xl bg-campus-bg border border-campus-border text-forest-900">
                        <i data-lucide="menu" class="w-5 h-5"></i>
                    </button>

                    <!-- Global Search -->
                    <div class="hidden sm:flex items-center relative w-72 md:w-96">
                        <i data-lucide="search" class="w-4 h-4 text-stone-400 absolute left-3.5 pointer-events-none"></i>
                        <input type="text" placeholder="Search student, roll no, teacher..."
                            class="w-full pl-10 pr-4 py-2.5 rounded-xl bg-campus-bg/70 border border-campus-border text-sm font-medium text-stone-800 placeholder:text-stone-400 focus:outline-none focus:ring-2 focus:ring-emerald-600 focus:bg-white transition">
                    </div>
                </div>

                <!-- Right Actions -->
                <div class="flex items-center gap-3">
                    <a href="{{ route('students.index') }}" class="hidden sm:inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-emerald-700 hover:bg-emerald-800 text-white text-xs font-bold transition-colors shadow-sm">
                        <i data-lucide="plus" class="w-4 h-4"></i>
                        New Admission
                    </a>

                    <button class="relative p-2.5 rounded-xl bg-campus-bg border border-campus-border text-stone-600 hover:text-forest-900 transition-colors">
                        <i data-lucide="bell" class="w-5 h-5"></i>
                        <span class="absolute top-2 right-2 w-2 h-2 rounded-full bg-rose-500"></span>
                    </button>
                </div>
            </header>

            <!-- ==================== SCROLLABLE PAGE CONTENT AREA (NO SCROLLBAR) ==================== -->
            <main class="flex-1 overflow-y-auto no-scrollbar p-4 sm:p-8 space-y-8">
                @yield('content')
            </main>

        </div>
    </div>

    <script>
        lucide.createIcons();

        // Mobile Sidebar Toggle
        const sidebar = document.getElementById('sidebar');
        const overlay = document.getElementById('sidebarOverlay');
        const openBtn = document.getElementById('openSidebarBtn');
        const closeBtn = document.getElementById('closeSidebarBtn');

        function openSidebar() {
            sidebar.classList.remove('-translate-x-full');
            overlay.classList.remove('hidden');
        }

        function closeSidebar() {
            sidebar.classList.add('-translate-x-full');
            overlay.classList.add('hidden');
        }

        openBtn.addEventListener('click', openSidebar);
        closeBtn.addEventListener('click', closeSidebar);
        overlay.addEventListener('click', closeSidebar);
    </script>

    @if(session('success'))
    <div id="toastMessage"
        class="fixed bottom-5 right-5 z-50 flex items-center gap-3 px-4 py-3.5 rounded-2xl bg-forest-900 text-white border border-forest-700 shadow-xl transition-all duration-300 ease-out">
        <div class="w-8 h-8 rounded-xl bg-emerald-500/20 text-emerald-300 flex items-center justify-center shrink-0">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
        </div>
        <p class="text-sm font-bold pr-2">{{ session('success') }}</p>
        <button type="button" onclick="closeToast()" class="p-1 rounded-lg text-emerald-200 hover:bg-forest-800 hover:text-white transition-colors">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
            </svg>
        </button>
    </div>

    <script>
        function closeToast() {
            const toast = document.getElementById('toastMessage');
            if (!toast) return;
            toast.classList.add('opacity-0', 'translate-y-3');
            setTimeout(() => toast.remove(), 300);
        }

        // Auto-hide after 3 seconds
        setTimeout(closeToast, 3000);
    </script>
    @endif

    <!-- CKEditor 5 Classic CDN -->
    <script src="https://cdn.ckeditor.com/ckeditor5/41.4.2/classic/ckeditor.js"></script>

    <style>
        /* Editor ki height aur Fresh Campus theme look */
        .ck-editor__editable_inline {
            min-height: 250px;
            border-bottom-left-radius: 0.75rem !important;
            border-bottom-right-radius: 0.75rem !important;
        }

        .ck-toolbar {
            border-top-left-radius: 0.75rem !important;
            border-top-right-radius: 0.75rem !important;
            background-color: #f8faf9 !important;
        }

        /* Tailwind CSS reset fix (taaki bullets, numbers aur headings sahi dikhein) */
        .ck-content ul {
            list-style-type: disc;
            padding-left: 1.5rem;
        }

        .ck-content ol {
            list-style-type: decimal;
            padding-left: 1.5rem;
        }

        .ck-content h2 {
            font-size: 1.5rem;
            font-weight: 700;
            margin: 0.75rem 0;
        }

        .ck-content h3 {
            font-size: 1.25rem;
            font-weight: 600;
            margin: 0.5rem 0;
        }
    </style>

    <script>
        document.querySelectorAll('#editor').forEach((el) => {
            ClassicEditor
                .create(el, {
                    toolbar: [
                        'heading', '|',
                        'bold', 'italic', 'link', '|',
                        'bulletedList', 'numberedList', 'blockQuote', '|',
                        'undo', 'redo'
                    ]
                })
                .catch(error => console.error(error));
        });
    </script>
</body>

</html>