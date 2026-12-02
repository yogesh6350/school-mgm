@extends('school.admin.layout.layout')

@section('content')
<!-- ==================== PAGE HEADER ==================== -->
<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
    <div>
        <a href="{{ route('pages.index') }}" class="inline-flex items-center gap-1.5 text-xs font-bold text-emerald-700 hover:text-emerald-800 mb-2">
            <i data-lucide="arrow-left" class="w-4 h-4"></i>
            Back to Pages List
        </a>
        <h1 class="text-2xl sm:text-3xl font-extrabold text-forest-900 tracking-tight">
            Edit Page
        </h1>
        <p class="text-sm text-stone-500 mt-1">
            Edit website page with content, navigation placement, and SEO metadata
        </p>
    </div>
</div>

<!-- ==================== ADD PAGE FORM ==================== -->
<form action="{{ route('pages.update', $page->id) }}" method="POST" enctype="multipart/form-data" class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start" novalidate>

    @csrf
    @method('PUT')
    <!-- ==================== LEFT COLUMN (8 COLS): CONTENT & SEO ==================== -->
    <div class="lg:col-span-8 space-y-6">

        <!-- Main Content Card -->
        <div class="bg-white rounded-2xl border border-campus-border shadow-sm overflow-hidden">
            <div class="px-6 py-4 border-b border-campus-border bg-campus-bg/40 flex items-center gap-2.5">
                <div class="w-8 h-8 rounded-lg bg-emerald-100 text-emerald-700 flex items-center justify-center">
                    <i data-lucide="file-text" class="w-4 h-4"></i>
                </div>
                <h2 class="text-base font-extrabold text-forest-900">Page Details &amp; Content</h2>
            </div>

            <div class="p-6 space-y-5">
                <!-- Title -->
                <div>
                    <label for="title" class="block text-xs font-bold text-stone-700 uppercase tracking-wide mb-1.5">
                        Page Title <span class="text-rose-500">*</span>
                    </label>
                    <input type="text" id="title" name="title" required placeholder="e.g. About Bright Future Public School"
                       value="{{ old('title', $page->title) }}" class="w-full px-4 py-2.5 rounded-xl bg-campus-bg/60 border border-campus-border text-sm font-medium text-stone-900 placeholder:text-stone-400 focus:outline-none focus:ring-2 focus:ring-emerald-600 focus:bg-white transition">

                    @error('title')
                    <span class="error">{{$message}}</span>
                    @enderror
                </div>



                <!-- Slug -->
                <div>
                    <label for="slug" class="block text-xs font-bold text-stone-700 uppercase tracking-wide mb-1.5">
                        URL Slug <span class="text-rose-500">*</span>
                    </label>
                    <div class="flex rounded-xl overflow-hidden border border-campus-border focus-within:ring-2 focus-within:ring-emerald-600 bg-campus-bg/60 focus-within:bg-white transition">
                        <span class="px-3.5 py-2.5 bg-campus-bg border-r border-campus-border text-xs font-mono font-bold text-stone-500 flex items-center">
                            /
                        </span>
                        <input type="text" id="slug" name="slug" required placeholder="about-bright-future"
                          value="{{ old('slug', $page->slug) }}"  class="w-full px-3.5 py-2.5 bg-transparent text-sm font-mono font-medium text-stone-800 placeholder:text-stone-400 focus:outline-none">

                    </div>
                    @error('slug')
                    <span class="error">{{$message}}</span>
                    @enderror
                    <p class="text-[11px] text-stone-400 mt-1.5">Auto-generated from title. You can customize it manually.</p>
                </div>

                <!-- Content -->
                <div>
                    <label for="content" class="block text-xs font-bold text-stone-700 uppercase tracking-wide mb-1.5">
                        Page Content <span class="text-rose-500">*</span>
                    </label>
                    <textarea id="content" name="content" rows="10" required placeholder="Write the full page content here..."
                        class="w-full px-4 py-3 rounded-xl bg-campus-bg/60 border border-campus-border text-sm font-medium text-stone-900 placeholder:text-stone-400 focus:outline-none focus:ring-2 focus:ring-emerald-600 focus:bg-white transition leading-relaxed">{{old('content', $page->content)}}</textarea>
                    @error('content')
                    <span class="error">{{$message}}</span>
                    @enderror
                </div>
            </div>
        </div>

        <!-- SEO Metadata Card -->
        <div class="bg-white rounded-2xl border border-campus-border shadow-sm overflow-hidden">
            <div class="px-6 py-4 border-b border-campus-border bg-campus-bg/40 flex items-center justify-between">
                <div class="flex items-center gap-2.5">
                    <div class="w-8 h-8 rounded-lg bg-amber-100 text-amber-700 flex items-center justify-center">
                        <i data-lucide="globe" class="w-4 h-4"></i>
                    </div>
                    <h2 class="text-base font-extrabold text-forest-900">SEO Settings</h2>
                </div>
                <span class="text-[11px] font-bold uppercase tracking-wider text-stone-400">Optional</span>
            </div>

            <div class="p-6 space-y-5">
                <!-- Meta Title -->
                <div>
                    <label for="meta_title" class="block text-xs font-bold text-stone-700 uppercase tracking-wide mb-1.5">
                        Meta Title
                    </label>
                    <input type="text" id="meta_title" name="meta_title" placeholder="e.g. About Us | Bright Future Public School, Jaipur"
                       value="{{ old('meta_title', $page->meta_title) }}" class="w-full px-4 py-2.5 rounded-xl bg-campus-bg/60 border border-campus-border text-sm font-medium text-stone-900 placeholder:text-stone-400 focus:outline-none focus:ring-2 focus:ring-emerald-600 focus:bg-white transition">
                    @error('meta_title')
                    <span class="error">{{$message}}</span>
                    @enderror
                </div>

                <!-- Meta Description -->
                <div>
                    <label for="meta_description" class="block text-xs font-bold text-stone-700 uppercase tracking-wide mb-1.5">
                        Meta Description
                    </label>
                    <textarea id="meta_description" name="meta_description" rows="3" placeholder="Short summary for Google search results (150–160 characters)..."
                        class="w-full px-4 py-2.5 rounded-xl bg-campus-bg/60 border border-campus-border text-sm font-medium text-stone-900 placeholder:text-stone-400 focus:outline-none focus:ring-2 focus:ring-emerald-600 focus:bg-white transition">{{old('meta_description', $page->meta_description)}}</textarea>
                    @error('meta_description')
                    <span class="error">{{$message}}</span>
                    @enderror
                </div>
            </div>
        </div>

    </div>

    <!-- ==================== RIGHT COLUMN (4 COLS): SETTINGS & IMAGE ==================== -->
    <div class="lg:col-span-4 space-y-6">

        <!-- Publish & Placement Card -->
        <div class="bg-white rounded-2xl border border-campus-border shadow-sm overflow-hidden">
            <div class="px-6 py-4 border-b border-campus-border bg-campus-bg/40 flex items-center gap-2.5">
                <div class="w-8 h-8 rounded-lg bg-teal-100 text-teal-700 flex items-center justify-center">
                    <i data-lucide="settings-2" class="w-4 h-4"></i>
                </div>
                <h2 class="text-base font-extrabold text-forest-900">Publish Settings</h2>
            </div>

            <div class="p-6 space-y-5">
                <!-- Status (tinyInteger: 1 = Published, 2 = Draft, 0 = Inactive) -->
                <div>
                    <label for="status" class="block text-xs font-bold text-stone-700 uppercase tracking-wide mb-1.5">
                        Status <span class="text-rose-500">*</span>
                    </label>
                    <select id="status" name="status" required
                        class="w-full px-4 py-2.5 rounded-xl bg-campus-bg/60 border border-campus-border text-sm font-medium text-stone-900 focus:outline-none focus:ring-2 focus:ring-emerald-600 focus:bg-white transition">
                        <option value="1" {{(old('status', $page->status) == 1) ? 'selected' : ''}}>Published</option>
                        <option value="2" {{(old('status', $page->status) == 2) ? 'selected' : ''}}>Draft</option>
                        <option value="0" {{(old('status', $page->status) == 0) ? 'selected' : ''}}>Inactive</option>
                    </select>
                    @error('status')
                    <span class="error">{{$message}}</span>
                    @enderror
                </div>

                <!-- Placement -->
                <div>
                    <label for="placement" class="block text-xs font-bold text-stone-700 uppercase tracking-wide mb-1.5">
                        Menu Placement <span class="text-rose-500">*</span>
                    </label>
                    <select id="placement" name="placement" required
                        class="w-full px-4 py-2.5 rounded-xl bg-campus-bg/60 border border-campus-border text-sm font-medium text-stone-900 focus:outline-none focus:ring-2 focus:ring-emerald-600 focus:bg-white transition">
                        <option value="standalone" {{(old('placement', $page->placement) == 'standalone') ? 'selected' : ''}}>Standalone Page</option>
                        <option value="header" {{(old('placement', $page->placement) == 'header') ? 'selected' : ''}}>Header Navigation</option>
                        <option value="footer"{{(old('placement', $page->placement) == 'footer') ? 'selected' : ''}}>Footer Links</option>
                        <option value="both" {{(old('placement', $page->placement) == 'both') ? 'selected' : ''}}>Header &amp; Footer</option>
                    </select>
                    @error('placement')
                    <span class="error">{{$message}}</span>
                    @enderror
                </div>

                <!-- Sort Order -->
                <div>
                    <label for="sort_order" class="block text-xs font-bold text-stone-700 uppercase tracking-wide mb-1.5">
                        Sort Order
                    </label>
                    <input type="number" id="sort_order" name="sort_order" min="0"
                      value="{{ old('sort_order', $page->sort_order) }}"  class="w-full px-4 py-2.5 rounded-xl bg-campus-bg/60 border border-campus-border text-sm font-medium text-stone-900 focus:outline-none focus:ring-2 focus:ring-emerald-600 focus:bg-white transition">
                    @error('sort_order')
                    <span class="error">{{$message}}</span>
                    @enderror
                    <p class="text-[11px] text-stone-400 mt-1.5">Lower numbers appear first in menus.</p>
                </div>

                <!-- Submit Actions -->
                <div class="pt-4 border-t border-campus-border flex flex-col gap-2.5">
                    <button type="submit" class="w-full inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-xl bg-emerald-700 hover:bg-emerald-800 text-white text-sm font-bold transition-colors shadow-sm">
                        <i data-lucide="save" class="w-4 h-4"></i>
                        Save Page
                    </button>
                    <a href="{{route('pages.index')}}" class="w-full text-center px-5 py-2.5 rounded-xl bg-campus-bg hover:bg-stone-200 border border-campus-border text-sm font-bold text-stone-700 transition-colors">
                        Cancel
                    </a>
                </div>
            </div>
        </div>

        <!-- Featured / Banner Image Card -->
        <div class="bg-white rounded-2xl border border-campus-border shadow-sm overflow-hidden">
            <div class="px-6 py-4 border-b border-campus-border bg-campus-bg/40 flex items-center justify-between">
                <div class="flex items-center gap-2.5">
                    <div class="w-8 h-8 rounded-lg bg-emerald-100 text-emerald-700 flex items-center justify-center">
                        <i data-lucide="image" class="w-4 h-4"></i>
                    </div>
                    <h2 class="text-base font-extrabold text-forest-900">Banner Image</h2>
                </div>
                <span class="text-[11px] font-bold uppercase tracking-wider text-stone-400">Optional</span>
            </div>

            <div class="p-6 space-y-4">
                <!-- Image Preview Box -->
                <div id="imagePreviewWrapper" class="hidden relative rounded-xl overflow-hidden border border-campus-border bg-campus-bg">
                    <img id="imagePreview" src="" alt="Banner Preview" class="w-full h-40 object-cover">
                    <button type="button" id="removeImageBtn" title="Remove Image"
                        class="absolute top-2 right-2 p-1.5 rounded-lg bg-forest-950/70 hover:bg-rose-600 text-white transition-colors">
                        <i data-lucide="x" class="w-4 h-4"></i>
                    </button>
                    @error('image')
                    <span class="error">{{$message}}</span>
                    @enderror
                </div>

                <!-- File Upload Dropzone -->
                <label for="image" id="imageDropzone"
                    class="flex flex-col items-center justify-center gap-2 p-6 rounded-xl border-2 border-dashed border-campus-border hover:border-emerald-600 bg-campus-bg/40 hover:bg-emerald-50/40 cursor-pointer transition-colors text-center">
                    <div class="w-10 h-10 rounded-xl bg-white border border-campus-border text-emerald-700 flex items-center justify-center shadow-sm">
                        <i data-lucide="upload-cloud" class="w-5 h-5"></i>
                    </div>
                    <div>
                        <p class="text-xs font-bold text-forest-900">Click to upload banner</p>
                        <p class="text-[11px] text-stone-400 mt-0.5">PNG, JPG, or WEBP (Max 2MB)</p>
                    </div>
                    <input type="file" id="image" name="image" accept="image/*" class="hidden">
                </label>
            </div>
        </div>

    </div>
</form>

<script>
    // Auto-generate URL slug from Page Title
    const titleInput = document.getElementById('title');
    const slugInput = document.getElementById('slug');
    let slugEditedManually = false;

    slugInput.addEventListener('input', () => {
        slugEditedManually = slugInput.value.trim().length > 0;
    });

    titleInput.addEventListener('input', () => {
        if (slugEditedManually) return;
        slugInput.value = titleInput.value
            .toLowerCase()
            .trim()
            .replace(/[^a-z0-9\s-]/g, '')
            .replace(/\s+/g, '-')
            .replace(/-+/g, '-');
    });

    // Live Image Preview
    const imageInput = document.getElementById('image');
    const previewWrapper = document.getElementById('imagePreviewWrapper');
    const previewImg = document.getElementById('imagePreview');
    const removeBtn = document.getElementById('removeImageBtn');

    imageInput.addEventListener('change', (e) => {
        const file = e.target.files[0];
        if (!file) return;
        const reader = new FileReader();
        reader.onload = (event) => {
            previewImg.src = event.target.result;
            previewWrapper.classList.remove('hidden');
        };
        reader.readAsDataURL(file);
    });

    removeBtn.addEventListener('click', () => {
        imageInput.value = '';
        previewImg.src = '';
        previewWrapper.classList.add('hidden');
    });
</script>
@endsection