@extends('school.admin.layout.layout')

@section('content')
<!-- ==================== PAGE HEADER ==================== -->
<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
    <div>
        <a href="{{ route('students.index') }}" class="inline-flex items-center gap-1.5 text-xs font-bold text-emerald-700 hover:text-emerald-800 mb-2">
            <i data-lucide="arrow-left" class="w-4 h-4"></i>
            Back to Students List
        </a>
        <h1 class="text-2xl sm:text-3xl font-extrabold text-forest-900 tracking-tight">
            Edit Student
        </h1>
        <p class="text-sm text-stone-500 mt-1">
            Fill in the student details below to update record
        </p>
    </div>
</div>

<!-- ==================== ADD STUDENT FORM CARD ==================== -->
<div class="bg-white rounded-2xl border border-campus-border shadow-sm overflow-hidden max-w-4xl">
    <div class="px-6 py-4 border-b border-campus-border bg-campus-bg/40 flex items-center gap-2.5">
        <div class="w-8 h-8 rounded-lg bg-emerald-100 text-emerald-700 flex items-center justify-center">
            <i data-lucide="user-plus" class="w-4 h-4"></i>
        </div>
        <h2 class="text-base font-extrabold text-forest-900">Student Information</h2>
    </div>

    <form action="{{ route('students.update', $student->id) }}" method="POST" class="p-6 sm:p-8 space-y-6" novalidate>
        @csrf
        @method('PUT')
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

            <!-- Student Name -->
            <div>
                <label for="name" class="block text-xs font-bold text-stone-700 uppercase tracking-wide mb-1.5">
                    Student Name <span class="text-rose-500">*</span>
                </label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-stone-400 pointer-events-none">
                        <i data-lucide="user" class="w-4 h-4"></i>
                    </span>
                    <input type="text" id="name" name="name" required placeholder="e.g. Aarav Sharma"
                        class="w-full pl-10 pr-4 py-2.5 rounded-xl bg-campus-bg/60 border border-campus-border text-sm font-medium text-stone-900 placeholder:text-stone-400 focus:outline-none focus:ring-2 focus:ring-emerald-600 focus:bg-white transition" value="{{old('name', $student->name)}}">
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
                    <input type="email" id="email" name="email" required placeholder="e.g. aarav@brightfuture.edu.in"
                        class="w-full pl-10 pr-4 py-2.5 rounded-xl bg-campus-bg/60 border border-campus-border text-sm font-medium text-stone-900 placeholder:text-stone-400 focus:outline-none focus:ring-2 focus:ring-emerald-600 focus:bg-white transition" value="{{old('email', $student->email)}}">
                </div>
                @error('email')
                <span class="error">{{$message}}</span>
                @enderror
            </div>

            <!-- Parent Name -->
            <div>
                <label for="parent" class="block text-xs font-bold text-stone-700 uppercase tracking-wide mb-1.5">
                    Parent / Guardian Name <span class="text-rose-500">*</span>
                </label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-stone-400 pointer-events-none">
                        <i data-lucide="users" class="w-4 h-4"></i>
                    </span>
                    <input type="text" id="parent" name="parent" required placeholder="e.g. Rajesh Sharma"
                        class="w-full pl-10 pr-4 py-2.5 rounded-xl bg-campus-bg/60 border border-campus-border text-sm font-medium text-stone-900 placeholder:text-stone-400 focus:outline-none focus:ring-2 focus:ring-emerald-600 focus:bg-white transition" value="{{old('parent', $student->parent)}}">
                </div>
                @error('parent')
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
                    <input type="tel" id="phone" name="phone" required placeholder="e.g. +91 98290 45120"
                        class="w-full pl-10 pr-4 py-2.5 rounded-xl bg-campus-bg/60 border border-campus-border text-sm font-medium text-stone-900 placeholder:text-stone-400 focus:outline-none focus:ring-2 focus:ring-emerald-600 focus:bg-white transition" value="{{old('phone', $student->phone)}}">
                </div>
                @error('phone')
                <span class="error">{{$message}}</span>
                @enderror
            </div>

            <!-- Class (Integer 1-12) -->
            <div>
                <label for="class" class="block text-xs font-bold text-stone-700 uppercase tracking-wide mb-1.5">
                    Class <span class="text-rose-500">*</span>
                </label>
                <select id="class" name="class" required
                    class="w-full px-4 py-2.5 rounded-xl bg-campus-bg/60 border border-campus-border text-sm font-medium text-stone-900 focus:outline-none focus:ring-2 focus:ring-emerald-600 focus:bg-white transition">
                    <option value="">Select Class</option>
                    <option value="1" {{(old('class', $student->class)) == '1' ? 'selected' : ''}}>Class 1</option>
                    <option value="2" {{(old('class', $student->class)) == '2' ? 'selected' : ''}}>Class 2</option>
                    <option value="3" {{(old('class', $student->class)) == '3' ? 'selected' : ''}}>Class 3</option>
                    <option value="4" {{(old('class', $student->class)) == '4' ? 'selected' : ''}}>Class 4</option>
                    <option value="5" {{(old('class', $student->class)) == '5' ? 'selected' : ''}}>Class 5</option>
                    <option value="6" {{(old('class', $student->class)) == '6' ? 'selected' : ''}}>Class 6</option>
                    <option value="7" {{(old('class', $student->class)) == '7' ? 'selected' : ''}}>Class 7</option>
                    <option value="8" {{(old('class', $student->class)) == '8' ? 'selected' : ''}}>Class 8</option>
                    <option value="9" {{(old('class', $student->class)) == '9' ? 'selected' : ''}}>Class 9</option>
                    <option value="10" {{(old('class', $student->class)) == '10' ? 'selected' : ''}}>Class 10</option>
                    <option value="11" {{(old('class', $student->class)) == '11' ? 'selected' : ''}}>Class 11</option>
                    <option value="12" {{(old('class', $student->class)) == '12' ? 'selected' : ''}}>Class 12</option>
                </select>
                @error('class')
                <span class="error">{{$message}}</span>
                @enderror
            </div>


            <!-- Section -->
            <div>
                <label for="section" class="block text-xs font-bold text-stone-700 uppercase tracking-wide mb-1.5">
                    Section <span class="text-rose-500">*</span>
                </label>
                <select id="section" name="section" required
                    class="w-full px-4 py-2.5 rounded-xl bg-campus-bg/60 border border-campus-border text-sm font-medium text-stone-900 focus:outline-none focus:ring-2 focus:ring-emerald-600 focus:bg-white transition">
                    <option value="">Select Section</option>
                    <option value="A" {{(old('section', $student->section)) == 'A' ? 'selected' : ''}}>Section A</option>
                    <option value="B" {{(old('section', $student->section)) == 'B' ? 'selected' : ''}}>Section B</option>
                    <option value="C" {{(old('section', $student->section)) == 'C' ? 'selected' : ''}}>Section C</option>
                    <option value="D" {{(old('section', $student->section)) == 'D' ? 'selected' : ''}}>Section D</option>
                </select>
                @error('section')
                <span class="error">{{$message}}</span>
                @enderror
            </div>


            <!-- Status (Boolean: 1 = Active, 0 = Inactive) -->
            <div class="md:col-span-2">
                <label for="status" class="block text-xs font-bold text-stone-700 uppercase tracking-wide mb-1.5">
                    Status <span class="text-rose-500">*</span>
                </label>
                <select id="status" name="status" required
                    class="w-full md:w-1/2 px-4 py-2.5 rounded-xl bg-campus-bg/60 border border-campus-border text-sm font-medium text-stone-900 focus:outline-none focus:ring-2 focus:ring-emerald-600 focus:bg-white transition">
                    <option value="1" {{(old('status', $student->status)) == 1 ? 'selected' : ''}}>Active</option>
                    <option value="0" {{(old('status', $student->status)) == 0 ? 'selected' : ''}}>Inactive</option>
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
                    class="w-full px-4 py-2.5 rounded-xl bg-campus-bg/60 border border-campus-border text-sm font-medium text-stone-900 placeholder:text-stone-400 focus:outline-none focus:ring-2 focus:ring-emerald-600 focus:bg-white transition">{{old('address',$student->address)}}</textarea>
            </div>
            @error('address')
            <span class="error">{{$message}}</span>
            @enderror
        </div>

        <!-- Form Actions -->
        <div class="pt-5 border-t border-campus-border flex items-center justify-end gap-3">
            <a href="{{ route('students.index') }}" class="px-5 py-2.5 rounded-xl bg-campus-bg hover:bg-stone-200 border border-campus-border text-sm font-bold text-stone-700 transition-colors">
                Cancel
            </a>
            <button type="submit" class="inline-flex items-center gap-2 px-6 py-2.5 rounded-xl bg-emerald-700 hover:bg-emerald-800 text-white text-sm font-bold transition-colors shadow-sm">
                <i data-lucide="save" class="w-4 h-4"></i>
                Save Student
            </button>
        </div>
    </form>
</div>
@endsection