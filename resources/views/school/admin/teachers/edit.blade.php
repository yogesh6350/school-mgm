@extends('school.admin.layout.layout')

@section('content')

<!-- ==================== PAGE HEADER ==================== -->
<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
    <div>
        <a href="{{ route('teachers.index') }}" class="inline-flex items-center gap-1.5 text-xs font-bold text-emerald-700 hover:text-emerald-800 mb-2">
            <i data-lucide="arrow-left" class="w-4 h-4"></i>
            Back to Teachers List
        </a>
        <h1 class="text-2xl sm:text-3xl font-extrabold text-forest-900 tracking-tight">
            Edit Teacher
        </h1>
        <p class="text-sm text-stone-500 mt-1">
            Enter faculty details below to edit record
        </p>
    </div>
</div>

<!-- ==================== ADD TEACHER FORM CARD ==================== -->
<div class="bg-white rounded-2xl border border-campus-border shadow-sm overflow-hidden max-w-4xl">
    <div class="px-6 py-4 border-b border-campus-border bg-campus-bg/40 flex items-center gap-2.5">
        <div class="w-8 h-8 rounded-lg bg-emerald-100 text-emerald-700 flex items-center justify-center">
            <i data-lucide="user-check" class="w-4 h-4"></i>
        </div>
        <h2 class="text-base font-extrabold text-forest-900">Teacher Information</h2>
    </div>

    <form action="{{ route('teachers.update', $teacher->id) }}" method="POST" class="p-6 sm:p-8 space-y-6" novalidate>
        @csrf
        @method('PUT') 
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

            <!-- Teacher Name -->
            <div>
                <label for="name" class="block text-xs font-bold text-stone-700 uppercase tracking-wide mb-1.5">
                    Full Name <span class="text-rose-500">*</span>
                </label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-stone-400 pointer-events-none">
                        <i data-lucide="user" class="w-4 h-4"></i>
                    </span>
                    <input type="text" id="name" name="name" required placeholder="e.g. Dr. Sunita Khandelwal"
                       value="{{ old('name', $teacher->name) }}" class="w-full pl-10 pr-4 py-2.5 rounded-xl bg-campus-bg/60 border border-campus-border text-sm font-medium text-stone-900 placeholder:text-stone-400 focus:outline-none focus:ring-2 focus:ring-emerald-600 focus:bg-white transition">
                </div>
                @error('name')
                <span class="error">{{$message}}</span>
                @enderror
            </div>

            <!-- Email -->
            <div>
                <label for="email" class="block text-xs font-bold text-stone-700 uppercase tracking-wide mb-1.5">
                    Email Address <span class="text-rose-500">*</span>
                </label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-stone-400 pointer-events-none">
                        <i data-lucide="mail" class="w-4 h-4"></i>
                    </span>
                    <input type="email" id="email" name="email" required placeholder="e.g. sunita.k@brightfuture.edu.in"
                       value="{{ old('email', $teacher->email) }}" class="w-full pl-10 pr-4 py-2.5 rounded-xl bg-campus-bg/60 border border-campus-border text-sm font-medium text-stone-900 placeholder:text-stone-400 focus:outline-none focus:ring-2 focus:ring-emerald-600 focus:bg-white transition">
                </div>
                @error('email')
                <span class="error">{{$message}}</span>
                @enderror
            </div>

            <!-- Phone -->
            <div>
                <label for="phone" class="block text-xs font-bold text-stone-700 uppercase tracking-wide mb-1.5">
                    Phone Number <span class="text-rose-500">*</span>
                </label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-stone-400 pointer-events-none">
                        <i data-lucide="phone" class="w-4 h-4"></i>
                    </span>
                    <input type="tel" id="phone" name="phone" required placeholder="e.g. +91 98291 11204"
                       value="{{ old('phone', $teacher->phone) }}" class="w-full pl-10 pr-4 py-2.5 rounded-xl bg-campus-bg/60 border border-campus-border text-sm font-medium text-stone-900 placeholder:text-stone-400 focus:outline-none focus:ring-2 focus:ring-emerald-600 focus:bg-white transition">
                </div>
                @error('phone')
                <span class="error">{{$message}}</span>
                @enderror
            </div>

            <!-- Qualification -->
            <div>
                <label for="qualification" class="block text-xs font-bold text-stone-700 uppercase tracking-wide mb-1.5">
                    Qualification <span class="text-rose-500">*</span>
                </label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-stone-400 pointer-events-none">
                        <i data-lucide="graduation-cap" class="w-4 h-4"></i>
                    </span>
                    <input type="text" id="qualification" name="qualification" required placeholder="e.g. M.Sc., B.Ed."
                       value="{{ old('qualification', $teacher->qualification) }}" class="w-full pl-10 pr-4 py-2.5 rounded-xl bg-campus-bg/60 border border-campus-border text-sm font-medium text-stone-900 placeholder:text-stone-400 focus:outline-none focus:ring-2 focus:ring-emerald-600 focus:bg-white transition">
                </div>
                @error('qualification')
                <span class="error">{{$message}}</span>
                @enderror
            </div>

            <!-- Subject / Department -->
            <div>
                <label for="subject" class="block text-xs font-bold text-stone-700 uppercase tracking-wide mb-1.5">
                    Subject / Department <span class="text-rose-500">*</span>
                </label>
                <select id="subject" name="subject" required
                    class="w-full px-4 py-2.5 rounded-xl bg-campus-bg/60 border border-campus-border text-sm font-medium text-stone-900 focus:outline-none focus:ring-2 focus:ring-emerald-600 focus:bg-white transition">
                    <option value="">Select Subject</option>
                    <option value="Mathematics" {{ (old('subject', $teacher->subject) == 'Mathematics') ? 'selected' : '' }}>Mathematics</option>
                    <option value="Physics" {{ (old('subject', $teacher->subject) == 'Physics') ? 'selected' : '' }}>Physics</option>
                    <option value="Chemistry" {{ (old('subject', $teacher->subject) == 'Chemistry') ? 'selected' : '' }}>Chemistry</option>
                    <option value="Biology" {{ (old('subject', $teacher->subject) == 'Biology') ? 'selected' : '' }}>Biology</option>
                    <option value="English" {{ (old('subject', $teacher->subject) == 'English') ? 'selected' : '' }}>English</option>
                    <option value="Hindi" {{ (old('subject', $teacher->subject) == 'Hindi') ? 'selected' : '' }}>Hindi</option>
                    <option value="Computer Science" {{ (old('subject', $teacher->subject) == 'Computer Science') ? 'selected' : '' }}>Computer Science</option>
                    <option value="Commerce" {{ (old('subject', $teacher->subject) == 'Commerce') ? 'selected' : '' }}>Commerce</option>
                    <option value="Social Studies" {{ (old('subject', $teacher->subject) == 'Social Studies') ? 'selected' : '' }}>Social Studies</option>
                </select>

                @error('subject')
                <span class="error">{{$message}}</span>
                @enderror
            </div>

            <!-- Assigned Wing -->
            <div>
                <label for="wing" class="block text-xs font-bold text-stone-700 uppercase tracking-wide mb-1.5">
                    Assigned Wing <span class="text-rose-500">*</span>
                </label>
                <select id="wing" name="wing" required
                    class="w-full px-4 py-2.5 rounded-xl bg-campus-bg/60 border border-campus-border text-sm font-medium text-stone-900 focus:outline-none focus:ring-2 focus:ring-emerald-600 focus:bg-white transition">
                    <option value="">Select Wing</option>
                    <option value="Primary Wing" {{ (old('wing', $teacher->wing) == 'Primary Wing') ? 'selected' : '' }}>Primary Wing (Nursery – V)</option>
                    <option value="Middle Wing" {{ (old('wing', $teacher->wing) == 'Middle Wing') ? 'selected' : '' }}>Middle Wing (VI – VIII)</option>
                    <option value="Secondary Wing" {{ (old('wing', $teacher->wing) == 'Secondary Wing') ? 'selected' : '' }}>Secondary Wing (IX – X)</option>
                    <option value="Senior Secondary" {{ (old('wing', $teacher->wing) == 'Senior Secondary') ? 'selected' : '' }}>Senior Secondary (XI – XII)</option>
                </select>

                @error('wing')
                <span class="error">{{$message}}</span>
                @enderror
            </div>

            <!-- Status -->
            <div class="md:col-span-2">
                <label for="status" class="block text-xs font-bold text-stone-700 uppercase tracking-wide mb-1.5">
                    Status <span class="text-rose-500">*</span>
                </label>
                <select id="status" name="status" required
                    class="w-full md:w-1/2 px-4 py-2.5 rounded-xl bg-campus-bg/60 border border-campus-border text-sm font-medium text-stone-900 focus:outline-none focus:ring-2 focus:ring-emerald-600 focus:bg-white transition">
                    <option value="1" {{ (old('status', $teacher->status) == 1) ? 'selected' : '' }}>Active</option>
                    <option value="2" {{ (old('status', $teacher->status) == 2) ? 'selected' : '' }}>On Leave</option>
                    <option value="0" {{ (old('status', $teacher->status) == 0) ? 'selected' : '' }}>Inactive</option>
                </select>

                @error('status')
                <span class="error">{{$message}}</span>
                @enderror
            </div>

            <!-- Address -->
            <div class="md:col-span-2">
                <label for="address" class="block text-xs font-bold text-stone-700 uppercase tracking-wide mb-1.5">
                    Residential Address <span class="text-rose-500">*</span>
                </label>
                <textarea id="address" name="address" rows="3" required placeholder="House No, Street, Area, Jaipur, Rajasthan..."
                    class="w-full px-4 py-2.5 rounded-xl bg-campus-bg/60 border border-campus-border text-sm font-medium text-stone-900 placeholder:text-stone-400 focus:outline-none focus:ring-2 focus:ring-emerald-600 focus:bg-white transition">{{ old('address', $teacher->address) }}</textarea>
                @error('address')
                <span class="error">{{$message}}</span>
                @enderror
            </div>

        </div>

        <!-- Form Actions -->
        <div class="pt-5 border-t border-campus-border flex items-center justify-end gap-3">
            <a href="{{ route('teachers.index') }}" class="px-5 py-2.5 rounded-xl bg-campus-bg hover:bg-stone-200 border border-campus-border text-sm font-bold text-stone-700 transition-colors">
                Cancel
            </a>
            <button type="submit" class="inline-flex items-center gap-2 px-6 py-2.5 rounded-xl bg-emerald-700 hover:bg-emerald-800 text-white text-sm font-bold transition-colors shadow-sm">
                <i data-lucide="save" class="w-4 h-4"></i>
                Save Teacher
            </button>
        </div>
    </form>
</div>

@endsection