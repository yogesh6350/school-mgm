@extends('school.admin.layout.layout')

@section('content')

<!-- ==================== PAGE HEADER ==================== -->
<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
    <div>
        <h1 class="text-2xl sm:text-3xl font-extrabold text-forest-900 tracking-tight">
            Sliders Management
        </h1>
        <p class="text-sm text-stone-500 mt-1">
            Manage homepage hero banners, headlines, and promotional slides for Bright Future Public School
        </p>
    </div>

    <div class="flex items-center gap-3 self-start sm:self-auto">
        <a href="{{ route('sliders.create') }}" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-emerald-700 hover:bg-emerald-800 text-white text-sm font-bold transition-colors shadow-sm">
            <i data-lucide="image-plus" class="w-4 h-4"></i>
            Add New Slider
        </a>
    </div>
</div>

<!-- ==================== FILTER & SEARCH BAR ==================== -->
<div class="bg-white rounded-2xl p-4 sm:p-5 border border-campus-border shadow-sm">
    <div class="grid sm:grid-cols-2 lg:grid-cols-12 gap-3.5 items-center">
        <!-- Search Input -->
        <div class="lg:col-span-7 relative">
            <i data-lucide="search" class="w-4 h-4 text-stone-400 absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none"></i>
            <input type="text" placeholder="Search by slider title or subtitle..."
                class="w-full pl-10 pr-4 py-2.5 rounded-xl bg-campus-bg/70 border border-campus-border text-sm font-medium text-stone-800 placeholder:text-stone-400 focus:outline-none focus:ring-2 focus:ring-emerald-600 focus:bg-white transition">
        </div>

        <!-- Status Filter -->
        <div class="lg:col-span-3">
            <select class="w-full px-3.5 py-2.5 rounded-xl bg-campus-bg/70 border border-campus-border text-sm font-medium text-stone-700 focus:outline-none focus:ring-2 focus:ring-emerald-600 focus:bg-white transition">
                <option value="">All Status</option>
                <option value="1">Active</option>
                <option value="0">Inactive</option>
            </select>
        </div>

        <!-- Filter Button -->
        <div class="lg:col-span-2">
            <button type="button" class="w-full py-2.5 px-4 rounded-xl bg-forest-900 hover:bg-forest-800 text-white text-sm font-bold transition-colors flex items-center justify-center gap-2">
                <i data-lucide="sliders-horizontal" class="w-4 h-4"></i>
                Filter
            </button>
        </div>
    </div>
</div>

<!-- ==================== SLIDERS TABLE ==================== -->
<div class="bg-white rounded-2xl border border-campus-border shadow-sm overflow-hidden">
    <div class="px-5 py-4 border-b border-campus-border flex items-center justify-between">
        <p class="text-sm font-bold text-forest-900">
            All Sliders <span class="text-stone-400 font-medium ml-1">({{ $sliders->count() }})</span>
        </p>
        <span class="text-xs font-semibold text-stone-500">Showing {{ $sliders->count() }} records</span>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-campus-bg/70 text-[11px] font-bold uppercase tracking-wider text-stone-500 border-b border-campus-border">
                    <th class="py-3.5 px-4">ID</th>
                    <th class="py-3.5 px-5">Slide Title &amp; Subtitle</th>
                    <th class="py-3.5 px-4">CTA Button</th>
                    <th class="py-3.5 px-4">Order</th>
                    <th class="py-3.5 px-4">Banner Image</th>
                    <th class="py-3.5 px-4">Status</th>
                    <th class="py-3.5 px-5 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-campus-border text-sm">

                @php $i = 1 @endphp

                @foreach($sliders as $slider)

                <tr class="hover:bg-campus-bg/40 transition-colors">
                    <td class="py-3.5 px-4">
                        <span class="font-semibold text-stone-800">{{ $i++ }}</span>
                    </td>
                    <td class="py-3.5 px-5">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-xl bg-emerald-100 text-emerald-800 flex items-center justify-center shrink-0">
                                <i data-lucide="gallery-horizontal-end" class="w-5 h-5"></i>
                            </div>
                            <div>
                                <p class="font-bold text-forest-900">{{ $slider->title }}</p>
                                <p class="text-xs text-stone-500">{{ $slider->subtitle ?? 'No subtitle' }}</p>
                            </div>
                        </div>
                    </td>
                    <td class="py-3.5 px-4">
                        @if($slider->button_text)
                            <p class="font-semibold text-stone-800">{{ $slider->button_text }}</p>
                            <p class="text-xs font-mono text-stone-400 truncate max-w-[160px]">{{ $slider->button_link }}</p>
                        @else
                            <span class="text-xs font-medium text-stone-400">None</span>
                        @endif
                    </td>
                    <td class="py-3.5 px-4 font-bold text-stone-700">{{ $slider->sort_order }}</td>
                    <td class="py-3.5 px-4">
                        @if($slider->image)
                            <img src="{{ asset('storage/' . $slider->image) }}" alt="{{ $slider->title }}"
                                class="w-20 h-11 object-cover rounded-lg border border-campus-border">
                        @else
                            <span class="text-xs font-medium text-stone-400">Not available</span>
                        @endif
                    </td>
                    <td class="py-3.5 px-4">
                        @if($slider->status == 1)
                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-bold bg-emerald-100 text-emerald-800">
                                Active
                            </span>
                        @else
                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-bold bg-rose-100 text-rose-700">
                                Inactive
                            </span>
                        @endif
                    </td>
                    <td class="py-3.5 px-5">
                        <div class="flex items-center justify-end gap-2">
                            <a href="#" title="View Slider" class="p-2 rounded-lg bg-campus-bg hover:bg-emerald-100 text-stone-600 hover:text-emerald-800 transition-colors">
                                <i data-lucide="eye" class="w-4 h-4"></i>
                            </a>
                            <a href="{{ route('sliders.edit', $slider->id) }}" title="Edit" class="p-2 rounded-lg bg-campus-bg hover:bg-amber-100 text-stone-600 hover:text-amber-800 transition-colors">
                                <i data-lucide="pencil" class="w-4 h-4"></i>
                            </a>
                            <form action="{{ route('sliders.destroy', $slider->id) }}" method="post">
                                @csrf
                                @method('DELETE')
                                <button type="submit" title="Delete" onclick="return confirm('Are You Sure?')" class="p-2 rounded-lg bg-campus-bg hover:bg-rose-100 text-stone-600 hover:text-rose-700 transition-colors">
                                    <i data-lucide="trash-2" class="w-4 h-4"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>

                @endforeach

            </tbody>
        </table>
    </div>

    <!-- Pagination Footer -->
    <div class="px-5 py-4 border-t border-campus-border flex flex-col sm:flex-row items-center justify-between gap-3">
        <p class="text-xs font-semibold text-stone-500">Page 1 of 3</p>
        <div class="flex items-center gap-1.5">
            <button type="button" class="px-3 py-1.5 rounded-lg bg-campus-bg border border-campus-border text-xs font-bold text-stone-500 hover:bg-stone-200 transition-colors">
                Previous
            </button>
            <button type="button" class="px-3 py-1.5 rounded-lg bg-emerald-700 text-white text-xs font-bold">
                1
            </button>
            <button type="button" class="px-3 py-1.5 rounded-lg bg-white border border-campus-border text-xs font-bold text-stone-700 hover:bg-campus-bg transition-colors">
                2
            </button>
            <button type="button" class="px-3 py-1.5 rounded-lg bg-white border border-campus-border text-xs font-bold text-stone-700 hover:bg-campus-bg transition-colors">
                3
            </button>
            <button type="button" class="px-3 py-1.5 rounded-lg bg-campus-bg border border-campus-border text-xs font-bold text-forest-900 hover:bg-stone-200 transition-colors">
                Next
            </button>
        </div>
    </div>
</div>

@endsection