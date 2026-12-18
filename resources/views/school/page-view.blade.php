@extends('school.layout.web')

@section('content')

<!-- ==================== 1. COMPACT PAGE HERO ==================== -->
<section class="bg-forest-900 text-white border-b border-forest-800">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 sm:py-16">
        <nav class="flex items-center gap-2 text-xs font-semibold text-emerald-200/80 mb-4" aria-label="Breadcrumb">
            <a href="/" class="hover:text-white transition">Home</a>
            <i data-lucide="chevron-right" class="w-3.5 h-3.5 text-emerald-400/70"></i>
            <span class="text-white">{{$page->title}}</span>
        </nav>

        <div class="max-w-2xl space-y-3">
            <h1 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold tracking-tight leading-tight">
                {{$page->title}}
            </h1>
            <p>{!! html_entity_decode($page->meta_description) !!}</p>
        </div>
    </div>
</section>

<!-- ==================== 3. CONTACT FORM + OFFICE HOURS ==================== -->
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 sm:py-14">
    <div class="grid lg:grid-cols-12 gap-8 lg:gap-10 items-start">

        <!-- Left: Contact Form -->
        <div class="lg:col-span-12 bg-white rounded-3xl p-7 sm:p-12 border border-campus-border shadow-[0_18px_40px_-15px_rgba(20,56,43,0.12),0_6px_0_#E7E2D8]">
            <div class="mb-6">
                {!! html_entity_decode($page->content) !!}
            </div>

        </div>

    </div>
</section>

@endsection