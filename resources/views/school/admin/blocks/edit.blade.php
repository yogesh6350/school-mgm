@extends('school.admin.layout.layout')

@section('content')
<!-- ==================== PAGE HEADER ==================== -->
<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
    <div>
        <a href="{{ route('blocks.index') }}" class="inline-flex items-center gap-1.5 text-xs font-bold text-emerald-700 hover:text-emerald-800 mb-2">
            <i data-lucide="arrow-left" class="w-4 h-4"></i>
            Back to Blocks List
        </a>
        <h1 class="text-2xl sm:text-3xl font-extrabold text-forest-900 tracking-tight">
            Edit Block
        </h1>
        <p class="text-sm text-stone-500 mt-1">
            Update content, display position, or image for <span class="font-semibold text-forest-900">{{ $block->title }}</span>
        </p>
    </div>
</div>

<!-- ==================== EDIT BLOCK FORM ==================== -->
<form action="{{ route('blocks.update', $block->id) }}" method="POST" enctype="multipart/form-data" class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start" novalidate>

    @csrf
    @method('PUT')

    <!-- ==================== LEFT COLUMN (8 COLS): CONTENT & CTA ==================== -->
    <div class="lg:col-span-8 space-y-6">

        <!-- Main Content Card -->
        <div class="bg-white rounded-2xl border border-campus-border shadow-sm overflow-hidden">
            <div class="px-6 py-4 border-b border-campus-border bg-campus-bg/40 flex items-center gap-2.5">
                <div class="w-8 h-8 rounded-lg bg-emerald-100 text-emerald-700 flex items-center justify-center">
                    <i data-lucide="layout-grid" class="w-4 h-4"></i>
                </div>
                <h2 class="text-base font-extrabold text-forest-900">Block Details &amp; Content</h2>
            </div>

            <div class="p-6 space-y-5">
                <!-- Title -->
                <div>
                    <label for="title" class="block text-xs font-bold text-stone-700 uppercase tracking-wide mb-1.5">
                        Block Title <span class="text-rose-500">*</span>
                    </label>
                    <input type="text" id="title" name="title" required placeholder="e.g. Principal's Message"
                        value="{{ old('title', $block->title) }}" class="w-full px-4 py-2.5 rounded-xl bg-campus-bg/60 border border-campus-border text-sm font-medium text-stone-900 placeholder:text-stone-400 focus:outline-none focus:ring-2 focus:ring-emerald-600 focus:bg-white transition">
                    @error('title')
                    <span class="error">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Identifier -->
                <div>
                    <label for="identifier" class="block text-xs font-bold text-stone-700 uppercase tracking-wide mb-1.5">
                        Unique Identifier <span class="text-rose-500">*</span>
                    </label>
                    <div class="flex rounded-xl overflow-hidden border border-campus-border focus-within:ring-2 focus-within:ring-emerald-600 bg-campus-bg/60 focus-within:bg-white transition">
                        <span class="px-3.5 py-2.5 bg-campus-bg border-r border-campus-border text-xs font-mono font-bold text-stone-500 flex items-center">
                            #
                        </span>
                        <input type="text" id="identifier" name="identifier" required placeholder="principals-message"
                            value="{{ old('identifier', $block->identifier) }}" class="w-full px-3.5 py-2.5 bg-transparent text-sm font-mono font-medium text-stone-800 placeholder:text-stone-400 focus:outline-none">
                    </div>
                    @error('identifier')
                    <span class="error">{{ $message }}</span>
                    @enderror
                    <p class="text-[11px] text-stone-400 mt-1.5">Changing this identifier may affect templates referencing it.</p>
                </div>

                <!-- Subtitle -->
                <div>
                    <label for="subtitle" class="block text-xs font-bold text-stone-700 uppercase tracking-wide mb-1.5">
                        Subtitle <span class="text-stone-400 font-normal normal-case">(Optional)</span>
                    </label>
                    <input type="text" id="subtitle" name="subtitle" placeholder="e.g. Inspiring Young Minds Since 2005"
                        value="{{ old('subtitle', $block->subtitle) }}" class="w-full px-4 py-2.5 rounded-xl bg-campus-bg/60 border border-campus-border text-sm font-medium text-stone-900 placeholder:text-stone-400 focus:outline-none focus:ring-2 focus:ring-emerald-600 focus:bg-white transition">
                    @error('subtitle')
                    <span class="error">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Content -->
                <div>
                    <label for="content" class="block text-xs font-bold text-stone-700 uppercase tracking-wide mb-1.5">
                        Block Content
                    </label>
                    <textarea id="content" name="content" rows="8" placeholder="Write the block content here..."
                        class="w-full px-4 py-3 rounded-xl bg-campus-bg/60 border border-campus-border text-sm font-medium text-stone-900 placeholder:text-stone-400 focus:outline-none focus:ring-2 focus:ring-emerald-600 focus:bg-white transition leading-relaxed">{{ old('content', $block->content) }}</textarea>
                    @error('content')
                    <span class="error">{{ $message }}</span>
                    @enderror
                </div>
            </div>
        </div>

        <!-- Call-to-Action Button Card -->
        <div class="bg-white rounded-2xl border border-campus-border shadow-sm overflow-hidden">
            <div class="px-6 py-4 border-b border-campus-border bg-campus-bg/40 flex items-center justify-between">
                <div class="flex items-center gap-2.5">
                    <div class="w-8 h-8 rounded-lg bg-amber-100 text-amber-700 flex items-center justify-center">
                        <i data-lucide="mouse-pointer-click" class="w-4 h-4"></i>
                    </div>
                    <h2 class="text-base font-extrabold text-forest-900">Action Button Settings</h2>
                </div>
                <span class="text-[11px] font-bold uppercase tracking-wider text-stone-400">Optional</span>
            </div>

            <div class="p-6 grid grid-cols-1 sm:grid-cols-2 gap-5">
                <!-- Button Text -->
                <div>
                    <label for="button_text" class="block text-xs font-bold text-stone-700 uppercase tracking-wide mb-1.5">
                        Button Text
                    </label>
                    <input type="text" id="button_text" name="button_text" placeholder="e.g. Apply Now"
                        value="{{ old('button_text', $block->button_text) }}" class="w-full px-4 py-2.5 rounded-xl bg-campus-bg/60 border border-campus-border text-sm font-medium text-stone-900 placeholder:text-stone-400 focus:outline-none focus:ring-2 focus:ring-emerald-600 focus:bg-white transition">
                    @error('button_text')
                    <span class="error">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Button Link -->
                <div>
                    <label for="button_link" class="block text-xs font-bold text-stone-700 uppercase tracking-wide mb-1.5">
                        Button Link / URL
                    </label>
                    <input type="text" id="button_link" name="button_link" placeholder="e.g. /admissions"
                        value="{{ old('button_link', $block->button_link) }}" class="w-full px-4 py-2.5 rounded-xl bg-campus-bg/60 border border-campus-border text-sm font-mono font-medium text-stone-900 placeholder:text-stone-400 focus:outline-none focus:ring-2 focus:ring-emerald-600 focus:bg-white transition">
                    @error('button_link')
                    <span class="error">{{ $message }}</span>
                    @enderror
                </div>
            </div>
        </div>

    </div>

    <!-- ==================== RIGHT COLUMN (4 COLS): SETTINGS & IMAGE ==================== -->
    <div class="lg:col-span-4 space-y-6">

        <!-- Publish & Position Card -->
        <div class="bg-white rounded-2xl border border-campus-border shadow-sm overflow-hidden">
            <div class="px-6 py-4 border-b border-campus-border bg-campus-bg/40 flex items-center gap-2.5">
                <div class="w-8 h-8 rounded-lg bg-teal-100 text-teal-700 flex items-center justify-center">
                    <i data-lucide="settings-2" class="w-4 h-4"></i>
                </div>
                <h2 class="text-base font-extrabold text-forest-900">Display Settings</h2>
            </div>

            <div class="p-6 space-y-5">
                <!-- Status (boolean: 1 = Active, 0 = Inactive) -->
                <div>
                    <label for="status" class="block text-xs font-bold text-stone-700 uppercase tracking-wide mb-1.5">
                        Status <span class="text-rose-500">*</span>
                    </label>
                    <select id="status" name="status" required
                        class="w-full px-4 py-2.5 rounded-xl bg-campus-bg/60 border border-campus-border text-sm font-medium text-stone-900 focus:outline-none focus:ring-2 focus:ring-emerald-600 focus:bg-white transition">
                        <option value="1" {{ old('status', $block->status) == 1 ? 'selected' : '' }}>Active</option>
                        <option value="0" {{ old('status', $block->status) == 0 ? 'selected' : '' }}>Inactive</option>
                    </select>
                    @error('status')
                    <span class="error">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Position -->
                <div>
                    <label for="position" class="block text-xs font-bold text-stone-700 uppercase tracking-wide mb-1.5">
                        Block Position <span class="text-rose-500">*</span>
                    </label>
                    <select id="position" name="position" required
                        class="w-full px-4 py-2.5 rounded-xl bg-campus-bg/60 border border-campus-border text-sm font-medium text-stone-900 focus:outline-none focus:ring-2 focus:ring-emerald-600 focus:bg-white transition">
                        <option value="home" {{ old('position', $block->position) == 'home' ? 'selected' : '' }}>Home Page</option>
                        <option value="about" {{ old('position', $block->position) == 'about' ? 'selected' : '' }}>About Page</option>
                        <option value="sidebar" {{ old('position', $block->position) == 'sidebar' ? 'selected' : '' }}>Sidebar</option>
                        <option value="footer" {{ old('position', $block->position) == 'footer' ? 'selected' : '' }}>Footer</option>
                    </select>
                    @error('position')
                    <span class="error">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Sort Order -->
                <div>
                    <label for="sort_order" class="block text-xs font-bold text-stone-700 uppercase tracking-wide mb-1.5">
                        Sort Order
                    </label>
                    <input type="number" id="sort_order" name="sort_order" min="0"
                        value="{{ old('sort_order', $block->sort_order) }}" class="w-full px-4 py-2.5 rounded-xl bg-campus-bg/60 border border-campus-border text-sm font-medium text-stone-900 focus:outline-none focus:ring-2 focus:ring-emerald-600 focus:bg-white transition">
                    @error('sort_order')
                    <span class="error">{{ $message }}</span>
                    @enderror
                    <p class="text-[11px] text-stone-400 mt-1.5">Lower numbers appear first in that section.</p>
                </div>

                <!-- Submit Actions -->
                <div class="pt-4 border-t border-campus-border flex flex-col gap-2.5">
                    <button type="submit" class="w-full inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-xl bg-emerald-700 hover:bg-emerald-800 text-white text-sm font-bold transition-colors shadow-sm">
                        <i data-lucide="save" class="w-4 h-4"></i>
                        Update Block
                    </button>
                    <a href="{{ route('blocks.index') }}" class="w-full text-center px-5 py-2.5 rounded-xl bg-campus-bg hover:bg-stone-200 border border-campus-border text-sm font-bold text-stone-700 transition-colors">
                        Cancel
                    </a>
                </div>
            </div>
        </div>

        <!-- Block Image Card -->
        <div class="bg-white rounded-2xl border border-campus-border shadow-sm overflow-hidden">
            <div class="px-6 py-4 border-b border-campus-border bg-campus-bg/40 flex items-center justify-between">
                <div class="flex items-center gap-2.5">
                    <div class="w-8 h-8 rounded-lg bg-emerald-100 text-emerald-700 flex items-center justify-center">
                        <i data-lucide="image" class="w-4 h-4"></i>
                    </div>
                    <h2 class="text-base font-extrabold text-forest-900">Block Image</h2>
                </div>
                <span class="text-[11px] font-bold uppercase tracking-wider text-stone-400">Optional</span>
            </div>

            <div class="p-6 space-y-4">
                <!-- Current / New Image Preview Box -->
                <div id="imagePreviewWrapper" class="{{ $block->image ? '' : 'hidden' }} relative rounded-xl overflow-hidden border border-campus-border bg-campus-bg">
                    <img id="imagePreview"
                        src="{{ $block->image ? asset('storage/' . $block->image) : '' }}"
                        data-original="{{ $block->image ? asset('storage/' . $block->image) : '' }}"
                        alt="Block Preview" class="w-full h-40 object-cover">
                    <button type="button" id="removeImageBtn" title="Clear Selected Image"
                        class="hidden absolute top-2 right-2 p-1.5 rounded-lg bg-forest-950/70 hover:bg-rose-600 text-white transition-colors">
                        <i data-lucide="x" class="w-4 h-4"></i>
                    </button>
                </div>

                <!-- File Upload Dropzone -->
                <label for="image" id="imageDropzone"
                    class="flex flex-col items-center justify-center gap-2 p-6 rounded-xl border-2 border-dashed border-campus-border hover:border-emerald-600 bg-campus-bg/40 hover:bg-emerald-50/40 cursor-pointer transition-colors text-center">
                    <div class="w-10 h-10 rounded-xl bg-white border border-campus-border text-emerald-700 flex items-center justify-center shadow-sm">
                        <i data-lucide="upload-cloud" class="w-5 h-5"></i>
                    </div>
                    <div>
                        <p class="text-xs font-bold text-forest-900">
                            {{ $block->image ? 'Click to replace image' : 'Click to upload image' }}
                        </p>
                        <p class="text-[11px] text-stone-400 mt-0.5">PNG, JPG, or WEBP (Max 2MB)</p>
                    </div>
                    <input type="file" id="image" name="image" accept="image/*" class="hidden">
                </label>

                @error('image')
                <span class="error">{{ $message }}</span>
                @enderror
            </div>
        </div>

    </div>
</form>

<script>
    // Live Image Preview with Fallback to Existing Image
    const imageInput = document.getElementById('image');
    const previewWrapper = document.getElementById('imagePreviewWrapper');
    const previewImg = document.getElementById('imagePreview');
    const removeBtn = document.getElementById('removeImageBtn');
    const originalSrc = previewImg.dataset.original;

    imageInput.addEventListener('change', (e) => {
        const file = e.target.files[0];
        if (!file) return;
        const reader = new FileReader();
        reader.onload = (event) => {
            previewImg.src = event.target.result;
            previewWrapper.classList.remove('hidden');
            removeBtn.classList.remove('hidden');
        };
        reader.readAsDataURL(file);
    });

    removeBtn.addEventListener('click', () => {
        imageInput.value = '';
        removeBtn.classList.add('hidden');
        if (originalSrc) {
            previewImg.src = originalSrc;
        } else {
            previewImg.src = '';
            previewWrapper.classList.add('hidden');
        }
    });
</script>
@endsection