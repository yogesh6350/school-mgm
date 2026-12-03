@extends('school.admin.layout.layout')

@section('content')
<!-- Page Heading -->
<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
    <div>
        <h1 class="text-2xl sm:text-3xl font-extrabold text-forest-900 tracking-tight">
            Dashboard Overview
        </h1>
        <p class="text-sm text-stone-500 mt-1">
            Bright Future Public School, Jaipur • Academic Session 2026–27
        </p>
    </div>
    <div class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-white border border-campus-border text-xs font-bold text-stone-600 self-start sm:self-auto">
        <i data-lucide="calendar" class="w-4 h-4 text-emerald-700"></i>
        Sunday, 29 Nov 2026
    </div>
</div>

<!-- ==================== 4 STAT CARDS ==================== -->
<div class="grid sm:grid-cols-2 xl:grid-cols-4 gap-5">
    <!-- Card 1 -->
    <div class="bg-white rounded-2xl p-5 border border-campus-border shadow-sm hover:shadow-md transition-shadow">
        <div class="flex items-center justify-between">
            <span class="text-xs font-bold uppercase tracking-wider text-stone-500">Total Students</span>
            <div class="w-10 h-10 rounded-xl bg-emerald-100 text-emerald-700 flex items-center justify-center">
                <i data-lucide="users" class="w-5 h-5"></i>
            </div>
        </div>
        <p class="text-3xl font-extrabold text-forest-900 mt-3">{{ \App\Models\Student::count() }}</p>
        <div class="flex items-center gap-1.5 mt-2 text-xs font-semibold text-emerald-700">
            <i data-lucide="trending-up" class="w-3.5 h-3.5"></i>
            <span>+{{\App\Models\Student::where('created_at', '>=', now()->subDays(30))->latest()->count()}} this month</span>
        </div>
    </div>

    <!-- Card 2 -->
    <div class="bg-white rounded-2xl p-5 border border-campus-border shadow-sm hover:shadow-md transition-shadow">
        <div class="flex items-center justify-between">
            <span class="text-xs font-bold uppercase tracking-wider text-stone-500">Faculty & Staff</span>
            <div class="w-10 h-10 rounded-xl bg-amber-100 text-amber-700 flex items-center justify-center">
                <i data-lucide="user-check" class="w-5 h-5"></i>
            </div>
        </div>
        <p class="text-3xl font-extrabold text-forest-900 mt-3">{{ \App\Models\Teacher::count() }}</p>
        <div class="flex items-center gap-1.5 mt-2 text-xs font-semibold text-stone-500">
            <span>{{\App\Models\Teacher::where('status', 1)->count()}} Present • {{\App\Models\Teacher::where('status', 2)->count()}} On Leave</span>
        </div>
    </div>

    <!-- Card 3 -->
    <div class="bg-white rounded-2xl p-5 border border-campus-border shadow-sm hover:shadow-md transition-shadow">
        <div class="flex items-center justify-between">
            <span class="text-xs font-bold uppercase tracking-wider text-stone-500">Today's Attendance</span>
            <div class="w-10 h-10 rounded-xl bg-teal-100 text-teal-700 flex items-center justify-center">
                <i data-lucide="calendar-check" class="w-5 h-5"></i>
            </div>
        </div>
        <p class="text-3xl font-extrabold text-forest-900 mt-3">94.2%</p>
        <div class="flex items-center gap-1.5 mt-2 text-xs font-semibold text-emerald-700">
            <span>2,278 Present • 140 Absent</span>
        </div>
    </div>

    <!-- Card 4 -->
    <div class="bg-white rounded-2xl p-5 border border-campus-border shadow-sm hover:shadow-md transition-shadow">
        <div class="flex items-center justify-between">
            <span class="text-xs font-bold uppercase tracking-wider text-stone-500">Fee Collected (Nov)</span>
            <div class="w-10 h-10 rounded-xl bg-emerald-100 text-emerald-700 flex items-center justify-center">
                <i data-lucide="indian-rupee" class="w-5 h-5"></i>
            </div>
        </div>
        <p class="text-3xl font-extrabold text-forest-900 mt-3">₹18.4L</p>
        <div class="flex items-center gap-1.5 mt-2 text-xs font-semibold text-amber-700">
            <span>86% Collected • ₹2.9L Pending</span>
        </div>
    </div>
</div>

<!-- ==================== MAIN CONTENT GRID ==================== -->
<div class="grid lg:grid-cols-12 gap-6">

    <!-- Left Column (8 cols) -->
    <div class="lg:col-span-8 space-y-6">

        <!-- Recent Admissions Table -->
        <div class="bg-white rounded-2xl border border-campus-border shadow-sm overflow-hidden">
            <div class="p-5 sm:p-6 border-b border-campus-border flex items-center justify-between">
                <div>
                    <h2 class="text-lg font-extrabold text-forest-900">Recent Admission Enquiries</h2>
                    <p class="text-xs text-stone-500 mt-0.5">Latest applications submitted from the public website</p>
                </div>
                <a href="{{ route('students.index') }}" class="text-xs font-bold text-emerald-700 hover:text-emerald-800 hover:underline">
                    View All →
                </a>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-campus-bg/70 text-[11px] font-bold uppercase tracking-wider text-stone-500 border-b border-campus-border">
                            <th class="py-3.5 px-5">Student</th>
                            <th class="py-3.5 px-4">Class</th>
                            <th class="py-3.5 px-4">Parent Contact</th>
                            <th class="py-3.5 px-4">Date</th>
                            <th class="py-3.5 px-5 text-right">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-campus-border text-sm">
                        <tr class="hover:bg-campus-bg/40 transition-colors">
                            <td class="py-3.5 px-5">
                                <p class="font-bold text-forest-900">Aarav Sharma</p>
                                <p class="text-xs text-stone-500">Father: Rajesh Sharma</p>
                            </td>
                            <td class="py-3.5 px-4 font-semibold text-stone-700">Class VI</td>
                            <td class="py-3.5 px-4 text-stone-600">+91 98290 45120</td>
                            <td class="py-3.5 px-4 text-xs text-stone-500">29 Nov 2026</td>
                            <td class="py-3.5 px-5 text-right">
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-bold bg-emerald-100 text-emerald-800">
                                    Approved
                                </span>
                            </td>
                        </tr>
                        <tr class="hover:bg-campus-bg/40 transition-colors">
                            <td class="py-3.5 px-5">
                                <p class="font-bold text-forest-900">Ananya Rathore</p>
                                <p class="text-xs text-stone-500">Father: Vikram Rathore</p>
                            </td>
                            <td class="py-3.5 px-4 font-semibold text-stone-700">Class XI (Sci)</td>
                            <td class="py-3.5 px-4 text-stone-600">+91 94140 88219</td>
                            <td class="py-3.5 px-4 text-xs text-stone-500">28 Nov 2026</td>
                            <td class="py-3.5 px-5 text-right">
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-bold bg-amber-100 text-amber-800">
                                    Pending
                                </span>
                            </td>
                        </tr>
                        <tr class="hover:bg-campus-bg/40 transition-colors">
                            <td class="py-3.5 px-5">
                                <p class="font-bold text-forest-900">Kabir Choudhary</p>
                                <p class="text-xs text-stone-500">Father: Mahendra Choudhary</p>
                            </td>
                            <td class="py-3.5 px-4 font-semibold text-stone-700">Nursery</td>
                            <td class="py-3.5 px-4 text-stone-600">+91 97821 33490</td>
                            <td class="py-3.5 px-4 text-xs text-stone-500">27 Nov 2026</td>
                            <td class="py-3.5 px-5 text-right">
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-bold bg-emerald-100 text-emerald-800">
                                    Approved
                                </span>
                            </td>
                        </tr>
                        <tr class="hover:bg-campus-bg/40 transition-colors">
                            <td class="py-3.5 px-5">
                                <p class="font-bold text-forest-900">Diya Agarwal</p>
                                <p class="text-xs text-stone-500">Father: Sanjay Agarwal</p>
                            </td>
                            <td class="py-3.5 px-4 font-semibold text-stone-700">Class IX</td>
                            <td class="py-3.5 px-4 text-stone-600">+91 99280 71204</td>
                            <td class="py-3.5 px-4 text-xs text-stone-500">26 Nov 2026</td>
                            <td class="py-3.5 px-5 text-right">
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-bold bg-rose-100 text-rose-700">
                                    Docs Due
                                </span>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Wing-wise Attendance Summary -->
        <div class="bg-white rounded-2xl p-6 border border-campus-border shadow-sm">
            <div class="flex items-center justify-between mb-5">
                <div>
                    <h2 class="text-lg font-extrabold text-forest-900">Wing-wise Attendance Today</h2>
                    <p class="text-xs text-stone-500 mt-0.5">Live attendance percentage across school wings</p>
                </div>
                <a href="#" class="text-xs font-bold text-emerald-700 hover:underline">Full Report</a>
            </div>

            <div class="space-y-4">
                <div>
                    <div class="flex justify-between text-xs font-bold mb-1.5">
                        <span class="text-stone-700">Primary Wing (Nursery – V)</span>
                        <span class="text-emerald-700">96%</span>
                    </div>
                    <div class="w-full h-2.5 bg-campus-bg rounded-full overflow-hidden">
                        <div class="h-full bg-emerald-600 rounded-full" style="width: 96%"></div>
                    </div>
                </div>
                <div>
                    <div class="flex justify-between text-xs font-bold mb-1.5">
                        <span class="text-stone-700">Middle Wing (VI – VIII)</span>
                        <span class="text-emerald-700">94%</span>
                    </div>
                    <div class="w-full h-2.5 bg-campus-bg rounded-full overflow-hidden">
                        <div class="h-full bg-emerald-600 rounded-full" style="width: 94%"></div>
                    </div>
                </div>
                <div>
                    <div class="flex justify-between text-xs font-bold mb-1.5">
                        <span class="text-stone-700">Secondary Wing (IX – X)</span>
                        <span class="text-amber-700">91%</span>
                    </div>
                    <div class="w-full h-2.5 bg-campus-bg rounded-full overflow-hidden">
                        <div class="h-full bg-amber-500 rounded-full" style="width: 91%"></div>
                    </div>
                </div>
                <div>
                    <div class="flex justify-between text-xs font-bold mb-1.5">
                        <span class="text-stone-700">Senior Secondary (XI – XII)</span>
                        <span class="text-emerald-700">95%</span>
                    </div>
                    <div class="w-full h-2.5 bg-campus-bg rounded-full overflow-hidden">
                        <div class="h-full bg-emerald-600 rounded-full" style="width: 95%"></div>
                    </div>
                </div>
            </div>
        </div>

    </div>

    <!-- Right Column (4 cols) -->
    <div class="lg:col-span-4 space-y-6">

        <!-- Quick Actions -->
        <div class="bg-white rounded-2xl p-6 border border-campus-border shadow-sm">
            <h2 class="text-lg font-extrabold text-forest-900 mb-4">Quick Actions</h2>

            <div class="space-y-3">
                <!-- Manage Students -->
                <a href="{{ route('students.index') }}"
                    class="group flex items-center justify-between p-3.5 rounded-xl bg-campus-bg border border-campus-border text-forest-900 font-bold text-sm hover:bg-emerald-700 hover:border-emerald-700 hover:text-white hover:shadow-md hover:-translate-y-0.5 transition-all duration-300 ease-in-out">
                    <span class="flex items-center gap-3">
                        <i data-lucide="graduation-cap" class="w-4 h-4 text-emerald-700 group-hover:text-white transition-colors duration-300"></i>
                        Manage Students
                    </span>
                    <i data-lucide="chevron-right" class="w-4 h-4 text-stone-400 group-hover:text-white group-hover:translate-x-1 transition-all duration-300"></i>
                </a>

                <!-- Manage Teachers -->
                <a href="{{ route('teachers.index') }}"
                    class="group flex items-center justify-between p-3.5 rounded-xl bg-campus-bg border border-campus-border text-forest-900 font-bold text-sm hover:bg-emerald-700 hover:border-emerald-700 hover:text-white hover:shadow-md hover:-translate-y-0.5 transition-all duration-300 ease-in-out">
                    <span class="flex items-center gap-3">
                        <i data-lucide="users" class="w-4 h-4 text-emerald-700 group-hover:text-white transition-colors duration-300"></i>
                        Manage Teachers
                    </span>
                    <i data-lucide="chevron-right" class="w-4 h-4 text-stone-400 group-hover:text-white group-hover:translate-x-1 transition-all duration-300"></i>
                </a>

                <!-- Manage Pages -->
                <a href="{{ route('pages.index') }}"
                    class="group flex items-center justify-between p-3.5 rounded-xl bg-campus-bg border border-campus-border text-forest-900 font-bold text-sm hover:bg-emerald-700 hover:border-emerald-700 hover:text-white hover:shadow-md hover:-translate-y-0.5 transition-all duration-300 ease-in-out">
                    <span class="flex items-center gap-3">
                        <i data-lucide="file-text" class="w-4 h-4 text-emerald-700 group-hover:text-white transition-colors duration-300"></i>
                        Manage Pages
                    </span>
                    <i data-lucide="chevron-right" class="w-4 h-4 text-stone-400 group-hover:text-white group-hover:translate-x-1 transition-all duration-300"></i>
                </a>

                <!-- Manage Sliders -->
                <a href="{{ route('sliders.index') }}"
                    class="group flex items-center justify-between p-3.5 rounded-xl bg-campus-bg border border-campus-border text-forest-900 font-bold text-sm hover:bg-emerald-700 hover:border-emerald-700 hover:text-white hover:shadow-md hover:-translate-y-0.5 transition-all duration-300 ease-in-out">
                    <span class="flex items-center gap-3">
                        <i data-lucide="gallery-horizontal-end" class="w-4 h-4 text-emerald-700 group-hover:text-white transition-colors duration-300"></i>
                        Manage Sliders
                    </span>
                    <i data-lucide="chevron-right" class="w-4 h-4 text-stone-400 group-hover:text-white group-hover:translate-x-1 transition-all duration-300"></i>
                </a>
            </div>
        </div>

        <!-- Upcoming Campus Events -->
        <div class="bg-white rounded-2xl p-6 border border-campus-border shadow-sm">
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-lg font-extrabold text-forest-900">Upcoming Events</h2>
                <a href="blocks.html" class="text-xs font-bold text-emerald-700 hover:underline">Manage</a>
            </div>
            <div class="space-y-4">
                <div class="flex items-start gap-3.5">
                    <div class="w-11 h-11 rounded-xl bg-emerald-100 text-emerald-800 flex flex-col items-center justify-center shrink-0">
                        <span class="text-[10px] font-bold uppercase leading-none">Dec</span>
                        <span class="text-sm font-extrabold leading-tight">05</span>
                    </div>
                    <div>
                        <p class="text-sm font-bold text-forest-900">Admissions Open 2026–27</p>
                        <p class="text-xs text-stone-500 mt-0.5">Main Office • 9:00 AM onwards</p>
                    </div>
                </div>
                <div class="flex items-start gap-3.5">
                    <div class="w-11 h-11 rounded-xl bg-amber-100 text-amber-800 flex flex-col items-center justify-center shrink-0">
                        <span class="text-[10px] font-bold uppercase leading-none">Dec</span>
                        <span class="text-sm font-extrabold leading-tight">14</span>
                    </div>
                    <div>
                        <p class="text-sm font-bold text-forest-900">Science & Robotics Expo</p>
                        <p class="text-xs text-stone-500 mt-0.5">School Auditorium • 10:00 AM</p>
                    </div>
                </div>
                <div class="flex items-start gap-3.5">
                    <div class="w-11 h-11 rounded-xl bg-stone-100 text-stone-700 flex flex-col items-center justify-center shrink-0">
                        <span class="text-[10px] font-bold uppercase leading-none">Dec</span>
                        <span class="text-sm font-extrabold leading-tight">22</span>
                    </div>
                    <div>
                        <p class="text-sm font-bold text-forest-900">Winter Sports & PTM</p>
                        <p class="text-xs text-stone-500 mt-0.5">Main Ground • 8:30 AM</p>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>
@endsection