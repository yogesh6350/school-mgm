@extends('school.admin.layout.layout')

@section('content')

<!-- ==================== PAGE HEADER ==================== -->
<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
    <div>
        <a href="{{ route('users.index') }}" class="inline-flex items-center gap-1.5 text-xs font-bold text-emerald-700 hover:text-emerald-800 mb-2">
            <i data-lucide="arrow-left" class="w-4 h-4"></i>
            Back to Users List
        </a>
        <h1 class="text-2xl sm:text-3xl font-extrabold text-forest-900 tracking-tight">
            Edit User
        </h1>
        <p class="text-sm text-stone-500 mt-1">
            Edit admin panel account and assign a role for Bright Future Public School
        </p>
    </div>
</div>

<!-- ==================== ADD USER FORM CARD ==================== -->
<div class="bg-white rounded-2xl border border-campus-border shadow-sm overflow-hidden max-w-4xl">
    <div class="px-6 py-4 border-b border-campus-border bg-campus-bg/40 flex items-center gap-2.5">
        <div class="w-8 h-8 rounded-lg bg-emerald-100 text-emerald-700 flex items-center justify-center">
            <i data-lucide="user-cog" class="w-4 h-4"></i>
        </div>
        <h2 class="text-base font-extrabold text-forest-900">User Account Information</h2>
    </div>

    <form action="{{ route('users.update', $user->id) }}" method="POST" class="p-6 sm:p-8 space-y-6" novalidate>
        @csrf
        @method('PUT')
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

            <!-- Full Name -->
            <div>
                <label for="name" class="block text-xs font-bold text-stone-700 uppercase tracking-wide mb-1.5">
                    Full Name <span class="text-rose-500">*</span>
                </label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-stone-400 pointer-events-none">
                        <i data-lucide="user" class="w-4 h-4"></i>
                    </span>
                    <input type="text" id="name" name="name" required placeholder="e.g. Devendra Shekhawat"
                      value="{{ old('name', $user->name) }}" class="w-full pl-10 pr-4 py-2.5 rounded-xl bg-campus-bg/60 border border-campus-border text-sm font-medium text-stone-900 placeholder:text-stone-400 focus:outline-none focus:ring-2 focus:ring-emerald-600 focus:bg-white transition">
                </div>
                @error('name')
                    <span class="error">{{$message}}</span>
                @enderror
            </div>

            <!-- Email Address -->
            <div>
                <label for="email" class="block text-xs font-bold text-stone-700 uppercase tracking-wide mb-1.5">
                    Email Address <span class="text-rose-500">*</span>
                </label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-stone-400 pointer-events-none">
                        <i data-lucide="mail" class="w-4 h-4"></i>
                    </span>
                    <input type="email" id="email" name="email" required placeholder="e.g. admin@brightfuture.edu.in"
                      value="{{ old('email', $user->email) }}"  class="w-full pl-10 pr-4 py-2.5 rounded-xl bg-campus-bg/60 border border-campus-border text-sm font-medium text-stone-900 placeholder:text-stone-400 focus:outline-none focus:ring-2 focus:ring-emerald-600 focus:bg-white transition">
                </div>
                @error('email')
                    <span class="error">{{$message}}</span>
                @enderror
            </div>

            <!-- Phone Number -->
            <div>
                <label for="phone" class="block text-xs font-bold text-stone-700 uppercase tracking-wide mb-1.5">
                    Phone Number <span class="text-stone-400 font-normal normal-case">(Optional)</span>
                </label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-stone-400 pointer-events-none">
                        <i data-lucide="phone" class="w-4 h-4"></i>
                    </span>
                    <input type="tel" id="phone" name="phone" placeholder="e.g. +91 98290 10001"
                      value="{{ old('phone', $user->phone) }}"  class="w-full pl-10 pr-4 py-2.5 rounded-xl bg-campus-bg/60 border border-campus-border text-sm font-medium text-stone-900 placeholder:text-stone-400 focus:outline-none focus:ring-2 focus:ring-emerald-600 focus:bg-white transition">
                </div>
                @error('phone')
                    <span class="error">{{$message}}</span>
                @enderror
            </div>

            <!-- Role -->
            <div>
                <label for="role" class="block text-xs font-bold text-stone-700 uppercase tracking-wide mb-1.5">
                    User Role <span class="text-rose-500">*</span>
                </label>
                <select id="role" name="role" required
                    class="w-full px-4 py-2.5 rounded-xl bg-campus-bg/60 border border-campus-border text-sm font-medium text-stone-900 focus:outline-none focus:ring-2 focus:ring-emerald-600 focus:bg-white transition">
                    <option value="">Select Role</option>
                    <option value="staff" {{ old('role', $user->role) == 'staff' ? 'selected' : '' }}>Staff</option>
                    <option value="principal" {{ old('role', $user->role) == 'principal' ? 'selected' : '' }}>Principal</option>
                    <option value="accountant" {{ old('role', $user->role) == 'accountant' ? 'selected' : '' }}>Accountant</option>
                    <option value="admin" {{ old('role', $user->role) == 'admin' ? 'selected' : '' }}>Admin</option>
                </select>
                @error('role')
                    <span class="error">{{$message}}</span>
                @enderror
            </div>

            <!-- Password -->
            <div>
                <label for="password" class="block text-xs font-bold text-stone-700 uppercase tracking-wide mb-1.5">
                    Password
                </label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-stone-400 pointer-events-none">
                        <i data-lucide="lock" class="w-4 h-4"></i>
                    </span>
                    <input type="password" id="password" name="password" required minlength="8" placeholder="Leave blank to keep current password"
                       value="{{ old('password') }}" class="w-full pl-10 pr-11 py-2.5 rounded-xl bg-campus-bg/60 border border-campus-border text-sm font-medium text-stone-900 placeholder:text-stone-400 focus:outline-none focus:ring-2 focus:ring-emerald-600 focus:bg-white transition">
                    <button type="button" onclick="togglePassword('password', this)" title="Show / Hide Password"
                        class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-stone-400 hover:text-emerald-700 transition-colors">
                        <i data-lucide="eye" class="w-4 h-4"></i>
                    </button>
                </div>
                @error('password')
                    <span class="error">{{$message}}</span>
                @enderror
            </div>

            <!-- Confirm Password -->
            <div>
                <label for="password_confirmation" class="block text-xs font-bold text-stone-700 uppercase tracking-wide mb-1.5">
                    Confirm Password
                </label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-stone-400 pointer-events-none">
                        <i data-lucide="lock" class="w-4 h-4"></i>
                    </span>
                    <input type="password" id="password_confirmation" name="password_confirmation" required minlength="8" placeholder="Leave blank to keep current password"
                       value="{{ old('password_confirmation') }}" class="w-full pl-10 pr-11 py-2.5 rounded-xl bg-campus-bg/60 border border-campus-border text-sm font-medium text-stone-900 placeholder:text-stone-400 focus:outline-none focus:ring-2 focus:ring-emerald-600 focus:bg-white transition">
                    <button type="button" onclick="togglePassword('password_confirmation', this)" title="Show / Hide Password"
                        class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-stone-400 hover:text-emerald-700 transition-colors">
                        <i data-lucide="eye" class="w-4 h-4"></i>
                    </button>
                </div>
                @error('password')
                    <span class="error">{{$message}}</span>
                @enderror
            </div>

            <!-- Status -->
            <div class="md:col-span-2">
                <label for="status" class="block text-xs font-bold text-stone-700 uppercase tracking-wide mb-1.5">
                    Account Status <span class="text-rose-500">*</span>
                </label>
                <select id="status" name="status" required
                    class="w-full md:w-1/2 px-4 py-2.5 rounded-xl bg-campus-bg/60 border border-campus-border text-sm font-medium text-stone-900 focus:outline-none focus:ring-2 focus:ring-emerald-600 focus:bg-white transition">
                    <option value="1" {{ old('status', $user->status) == 1 ? 'selected' : '' }}>Active</option>
                    <option value="0" {{ old('status', $user->status) == 0 ? 'selected' : '' }}>Inactive</option>
                </select>
                <p class="text-[11px] text-stone-400 mt-1.5">Inactive users will not be able to log in to the admin panel.</p>
            </div>
            @error('status')
                <span class="error">{{$message}}</span>
            @enderror

        </div>

        <!-- Form Actions -->
        <div class="pt-5 border-t border-campus-border flex items-center justify-end gap-3">
            <a href="{{ route('users.index') }}" class="px-5 py-2.5 rounded-xl bg-campus-bg hover:bg-stone-200 border border-campus-border text-sm font-bold text-stone-700 transition-colors">
                Cancel
            </a>
            <button type="submit" class="inline-flex items-center gap-2 px-6 py-2.5 rounded-xl bg-emerald-700 hover:bg-emerald-800 text-white text-sm font-bold transition-colors shadow-sm">
                <i data-lucide="save" class="w-4 h-4"></i>
                Save User
            </button>
        </div>
    </form>
</div>

<script>
    function togglePassword(inputId, btn) {
        const input = document.getElementById(inputId);
        const isPassword = input.type === 'password';
        input.type = isPassword ? 'text' : 'password';
        btn.innerHTML = isPassword ?
            '<i data-lucide="eye-off" class="w-4 h-4"></i>' :
            '<i data-lucide="eye" class="w-4 h-4"></i>';
        if (window.lucide) {
            lucide.createIcons();
        }
    }
</script>

@endsection