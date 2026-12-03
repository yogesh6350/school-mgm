<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login | Bright Future Public School, Jaipur</title>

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
        span.error{
            color: red;
            font-size: 10px;
        }
    </style>
</head>
<body class="min-h-screen flex items-center justify-center p-4 sm:p-6 antialiased selection:bg-emerald-200 selection:text-forest-950">

    <div class="w-full max-w-5xl bg-white rounded-3xl border border-campus-border shadow-[0_25px_60px_-15px_rgba(20,56,43,0.16),0_6px_0_#E7E2D8] overflow-hidden grid lg:grid-cols-12">

        <!-- ==================== LEFT BRANDING PANEL ==================== -->
        <div class="lg:col-span-5 bg-forest-900 text-white p-8 sm:p-10 flex flex-col justify-between relative overflow-hidden">
            <div class="absolute inset-0 opacity-10" style="background-image: radial-gradient(#ffffff 1px, transparent 1px); background-size: 20px 20px;"></div>

            <div class="relative z-10">
                <!-- Back to Website Link -->
                <a href="/school" class="inline-flex items-center gap-2 text-xs font-semibold text-emerald-200 hover:text-white transition-colors mb-10">
                    <i data-lucide="arrow-left" class="w-4 h-4"></i>
                    Back to School Website
                </a>

                <!-- School Logo -->
                <div class="flex items-center gap-3.5 mb-8">
                    <div class="w-12 h-12 rounded-2xl bg-emerald-700/80 border border-emerald-400/30 flex items-center justify-center shadow-inner">
                        <i data-lucide="graduation-cap" class="w-7 h-7 text-emerald-200"></i>
                    </div>
                    <div>
                        <h1 class="text-xl font-extrabold tracking-tight leading-none">Bright Future</h1>
                        <p class="text-xs font-medium text-emerald-300 mt-1">Public School • Jaipur, Rajasthan</p>
                    </div>
                </div>

                <h2 class="text-2xl sm:text-3xl font-extrabold leading-snug">
                    School Management Admin Panel
                </h2>
                <p class="text-sm text-emerald-100/80 mt-3 leading-relaxed">
                    Manage student admissions, faculty records, attendance, fee collections, and campus announcements from one secure dashboard.
                </p>
            </div>

            <!-- Bottom Status Badges -->
            <div class="relative z-10 mt-10 pt-6 border-t border-forest-800 space-y-3">
                <div class="flex items-center gap-3 text-xs text-emerald-100/90">
                    <span class="w-7 h-7 rounded-lg bg-white/10 flex items-center justify-center shrink-0">
                        <i data-lucide="shield-check" class="w-4 h-4 text-emerald-300"></i>
                    </span>
                    <span>Authorized Administrators Only</span>
                </div>
                <div class="flex items-center gap-3 text-xs text-emerald-100/90">
                    <span class="w-7 h-7 rounded-lg bg-white/10 flex items-center justify-center shrink-0">
                        <i data-lucide="map-pin" class="w-4 h-4 text-amber-300"></i>
                    </span>
                    <span>Sector 9, Mansarovar, Jaipur (CBSE Affiliated)</span>
                </div>
            </div>
        </div>

        <!-- ==================== RIGHT LOGIN FORM ==================== -->
        <div class="lg:col-span-7 p-8 sm:p-12 flex flex-col justify-center">
            <div class="max-w-md w-full mx-auto">
                <div class="mb-8">
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-emerald-100 text-emerald-800 text-xs font-bold uppercase tracking-wider">
                        <i data-lucide="lock" class="w-3.5 h-3.5"></i>
                        Admin Access
                    </span>
                    <h2 class="text-2xl sm:text-3xl font-extrabold text-forest-900 mt-3 tracking-tight">
                        Welcome Back
                    </h2>
                    <p class="text-sm text-stone-500 mt-1">
                        Sign in with your administrator credentials to continue.
                    </p>
                    <span class="error">{{ session('loginError') }}</span>
                </div>

                

                <form method="POST" action="{{ route('admin.login') }}"  class="space-y-5" novalidate>
                    @csrf
                    <!-- Email Field -->
                    <div>
                        <label for="email" class="block text-xs font-bold text-stone-700 uppercase tracking-wide mb-1.5">
                            Admin Email
                        </label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-stone-400 pointer-events-none">
                                <i data-lucide="mail" class="w-4 h-4"></i>
                            </span>
                            <input id="email" type="email" name="email" required autofocus
                               value="{{ old('email') }}" placeholder="admin@brightfuturejaipur.edu.in"
                                class="w-full pl-10 pr-4 py-3 rounded-xl bg-campus-bg/60 border border-campus-border text-sm font-medium text-stone-900 focus:outline-none focus:ring-2 focus:ring-emerald-600 focus:bg-white transition">
                        </div>
                        @error('email')
                            <span class="error">{{$message}}</span>
                        @enderror
                    </div>

                    <!-- Password Field -->
                    <div>
                        <div class="flex items-center justify-between mb-1.5">
                            <label for="password" class="block text-xs font-bold text-stone-700 uppercase tracking-wide">
                                Password
                            </label>
                            <a href="#" class="text-xs font-semibold text-emerald-700 hover:text-emerald-800 hover:underline">
                                Forgot password?
                            </a>
                        </div>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-stone-400 pointer-events-none">
                                <i data-lucide="key-round" class="w-4 h-4"></i>
                            </span>
                            <input id="password" type="password" name="password" required
                               value="{{ old('password') }}" placeholder="••••••••"
                                class="w-full pl-10 pr-11 py-3 rounded-xl bg-campus-bg/60 border border-campus-border text-sm font-medium text-stone-900 focus:outline-none focus:ring-2 focus:ring-emerald-600 focus:bg-white transition">
                            <button type="button" id="togglePassword" class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-stone-400 hover:text-forest-900 transition-colors">
                                <i data-lucide="eye" class="w-4 h-4" id="eyeIcon"></i>
                            </button>
                        </div>
                        @error('password')
                            <span class="error">{{$message}}</span>
                        @enderror
                    </div>

                    <!-- Remember Me -->
                    <div class="flex items-center justify-between pt-1">
                        <label class="inline-flex items-center gap-2.5 cursor-pointer select-none">
                            <input type="checkbox" name="remember" class="w-4 h-4 rounded border-campus-border text-emerald-700 focus:ring-emerald-600">
                            <span class="text-xs font-semibold text-stone-600">Keep me signed in</span>
                        </label>
                    </div>

                    <!-- Submit Button -->
                    <button type="submit" class="btn-3d w-full py-3.5 rounded-xl bg-emerald-700 hover:bg-emerald-800 text-white font-bold text-sm sm:text-base flex items-center justify-center gap-2 mt-2">
                        <span>Sign In to Admin Panel</span>
                        <i data-lucide="log-in" class="w-4 h-4"></i>
                    </button>
                </form>

                <p class="text-center text-xs text-stone-400 mt-8">
                    © 2026 Bright Future Public School, Jaipur
                </p>
            </div>
        </div>
    </div>

    <script>
        lucide.createIcons();

        // Password Show/Hide Toggle
        const toggleBtn = document.getElementById('togglePassword');
        const passwordInput = document.getElementById('password');
        const eyeIcon = document.getElementById('eyeIcon');

        toggleBtn.addEventListener('click', () => {
            const isPassword = passwordInput.type === 'password';
            passwordInput.type = isPassword ? 'text' : 'password';
            eyeIcon.setAttribute('data-lucide', isPassword ? 'eye-off' : 'eye');
            lucide.createIcons();
        });
    </script>
</body>
</html>