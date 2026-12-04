@extends('school.admin.layout.layout')

@section('content')

<!-- ==================== SETTINGS PAGE LAYOUT ==================== -->
<div class="space-y-6">

    <!-- Page Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-extrabold text-forest-900">Settings</h1>
            <p class="text-sm text-stone-500 mt-1">Manage school branding, contact details, admissions, and site controls.</p>
        </div>
        <button type="submit" form="settingsForm"
                class="inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-xl bg-emerald-700 hover:bg-emerald-800 text-white text-sm font-bold shadow-sm transition-all cursor-pointer">
            <i data-lucide="save" class="w-4 h-4"></i>
            Save Changes
        </button>
    </div>

    <!-- Main Grid: Left Tabs + Right Content -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">

        <!-- Left Tab Navigation -->
        <div class="lg:col-span-3 bg-white rounded-2xl p-3 border border-campus-border shadow-sm space-y-1.5">
            <button type="button" data-tab="identity"
                    class="tab-btn w-full flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-bold transition-all bg-emerald-700 text-white shadow-sm cursor-pointer">
                <i data-lucide="school" class="w-4 h-4"></i>
                <span>School Identity</span>
            </button>

            <button type="button" data-tab="contact"
                    class="tab-btn w-full flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-bold transition-all text-forest-900 hover:bg-emerald-50 hover:text-emerald-700 cursor-pointer">
                <i data-lucide="phone" class="w-4 h-4"></i>
                <span>Contact & Location</span>
            </button>

            <button type="button" data-tab="admissions"
                    class="tab-btn w-full flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-bold transition-all text-forest-900 hover:bg-emerald-50 hover:text-emerald-700 cursor-pointer">
                <i data-lucide="calendar-check" class="w-4 h-4"></i>
                <span>Session & Admissions</span>
            </button>

            <button type="button" data-tab="social"
                    class="tab-btn w-full flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-bold transition-all text-forest-900 hover:bg-emerald-50 hover:text-emerald-700 cursor-pointer">
                <i data-lucide="share-2" class="w-4 h-4"></i>
                <span>Social & Footer</span>
            </button>

            <button type="button" data-tab="seo"
                    class="tab-btn w-full flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-bold transition-all text-forest-900 hover:bg-emerald-50 hover:text-emerald-700 cursor-pointer">
                <i data-lucide="globe" class="w-4 h-4"></i>
                <span>SEO & Site Controls</span>
            </button>
        </div>

        <!-- Right Form Panels -->
        <form id="settingsForm" enctype="multipart/form-data"
              class="lg:col-span-9 bg-white rounded-2xl border border-campus-border shadow-sm overflow-hidden">

            <!-- 1. SCHOOL IDENTITY -->
            <div id="tab-identity" class="tab-panel p-6 space-y-5">
                <div class="border-b border-campus-border pb-4">
                    <h2 class="text-lg font-extrabold text-forest-900">School Identity & Branding</h2>
                    <p class="text-xs text-stone-500 mt-0.5">Basic details shown across the navbar, login screen, and browser tab.</p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <div>
                        <label class="block text-sm font-bold text-forest-900 mb-2">School Name</label>
                        <input type="text" name="school_name" value="Bright Future Public School"
                               class="w-full rounded-xl bg-campus-bg/50 border border-campus-border px-4 py-2.5 text-sm text-forest-900 focus:outline-none focus:border-emerald-600 focus:bg-white transition">
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-forest-900 mb-2">Affiliation / School Code</label>
                        <input type="text" name="affiliation_code" placeholder="e.g. CBSE-1730452"
                               class="w-full rounded-xl bg-campus-bg/50 border border-campus-border px-4 py-2.5 text-sm text-forest-900 focus:outline-none focus:border-emerald-600 focus:bg-white transition">
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-bold text-forest-900 mb-2">Tagline / Motto</label>
                    <input type="text" name="school_tagline" placeholder="Shaping Brighter Minds for Tomorrow"
                           class="w-full rounded-xl bg-campus-bg/50 border border-campus-border px-4 py-2.5 text-sm text-forest-900 focus:outline-none focus:border-emerald-600 focus:bg-white transition">
                </div>

                <!-- Logo & Favicon Drag-and-Drop Upload Boxes -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-5 pt-2">

                    <!-- School Logo Dropzone -->
                    <div id="logoDropzone"
                         class="p-4 rounded-xl bg-campus-bg/60 border-2 border-dashed border-campus-border hover:border-emerald-400 transition-colors space-y-3">
                        <div class="flex items-center justify-between">
                            <div>
                                <label for="logoInput" class="block text-sm font-bold text-forest-900">School Logo</label>
                                <p class="text-xs text-stone-500">Drag & drop or browse (PNG/SVG, max 2MB)</p>
                            </div>
                            <button type="button" id="logoRemoveBtn"
                                    class="hidden inline-flex items-center gap-1 px-2.5 py-1 rounded-lg bg-red-50 hover:bg-red-100 text-red-600 text-xs font-bold transition cursor-pointer">
                                <i data-lucide="x" class="w-3.5 h-3.5"></i>
                                Remove
                            </button>
                        </div>

                        <div class="flex items-center gap-4">
                            <div class="w-24 h-20 rounded-xl bg-white border border-campus-border flex items-center justify-center overflow-hidden shrink-0 p-2">
                                <div id="logoPlaceholder" class="flex flex-col items-center text-stone-400">
                                    <i data-lucide="upload-cloud" class="w-6 h-6"></i>
                                    <span class="text-[10px] font-semibold mt-1">Drop Logo</span>
                                </div>
                                <img id="logoPreview" src="" alt="Logo Preview" class="hidden w-full h-full object-contain">
                            </div>

                            <div class="min-w-0 flex-1 space-y-1.5">
                                <input type="file" id="logoInput" name="school_logo" accept="image/*"
                                       class="block w-full text-xs text-stone-600 file:mr-3 file:py-2 file:px-3.5 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-emerald-100 file:text-emerald-800 hover:file:bg-emerald-200 cursor-pointer">
                                <p id="logoFileName" class="text-xs text-stone-500 truncate">No logo selected</p>
                            </div>
                        </div>
                    </div>

                    <!-- Browser Favicon Dropzone -->
                    <div id="faviconDropzone"
                         class="p-4 rounded-xl bg-campus-bg/60 border-2 border-dashed border-campus-border hover:border-emerald-400 transition-colors space-y-3">
                        <div class="flex items-center justify-between">
                            <div>
                                <label for="faviconInput" class="block text-sm font-bold text-forest-900">Browser Favicon</label>
                                <p class="text-xs text-stone-500">Drag & drop or browse (32x32 / 64x64 px)</p>
                            </div>
                            <button type="button" id="faviconRemoveBtn"
                                    class="hidden inline-flex items-center gap-1 px-2.5 py-1 rounded-lg bg-red-50 hover:bg-red-100 text-red-600 text-xs font-bold transition cursor-pointer">
                                <i data-lucide="x" class="w-3.5 h-3.5"></i>
                                Remove
                            </button>
                        </div>

                        <div class="flex items-center gap-4">
                            <div class="w-16 h-16 rounded-xl bg-white border border-campus-border flex items-center justify-center overflow-hidden shrink-0 p-2">
                                <div id="faviconPlaceholder" class="flex flex-col items-center text-stone-400">
                                    <i data-lucide="upload-cloud" class="w-5 h-5"></i>
                                    <span class="text-[10px] font-semibold mt-0.5">Drop Icon</span>
                                </div>
                                <img id="faviconPreview" src="" alt="Favicon Preview" class="hidden w-full h-full object-contain">
                            </div>

                            <div class="min-w-0 flex-1 space-y-1.5">
                                <input type="file" id="faviconInput" name="school_favicon" accept="image/*"
                                       class="block w-full text-xs text-stone-600 file:mr-3 file:py-2 file:px-3.5 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-emerald-100 file:text-emerald-800 hover:file:bg-emerald-200 cursor-pointer">
                                <p id="faviconFileName" class="text-xs text-stone-500 truncate">No favicon selected</p>
                            </div>
                        </div>
                    </div>

                </div>
            </div>

            <!-- 2. CONTACT & LOCATION -->
            <div id="tab-contact" class="tab-panel hidden p-6 space-y-5">
                <div class="border-b border-campus-border pb-4">
                    <h2 class="text-lg font-extrabold text-forest-900">Contact & Campus Location</h2>
                    <p class="text-xs text-stone-500 mt-0.5">Displayed in the website header, footer, and contact page.</p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <div>
                        <label class="block text-sm font-bold text-forest-900 mb-2">Office Phone</label>
                        <input type="text" name="office_phone" placeholder="+91 98290 XXXXX"
                               class="w-full rounded-xl bg-campus-bg/50 border border-campus-border px-4 py-2.5 text-sm text-forest-900 focus:outline-none focus:border-emerald-600 focus:bg-white transition">
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-forest-900 mb-2">Admission Helpline / WhatsApp</label>
                        <input type="text" name="admission_phone" placeholder="+91 98290 XXXXX"
                               class="w-full rounded-xl bg-campus-bg/50 border border-campus-border px-4 py-2.5 text-sm text-forest-900 focus:outline-none focus:border-emerald-600 focus:bg-white transition">
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-forest-900 mb-2">Official Email</label>
                        <input type="email" name="official_email" placeholder="info@brightfutureschool.in"
                               class="w-full rounded-xl bg-campus-bg/50 border border-campus-border px-4 py-2.5 text-sm text-forest-900 focus:outline-none focus:border-emerald-600 focus:bg-white transition">
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-forest-900 mb-2">School Timings</label>
                        <input type="text" name="school_timings" placeholder="Mon – Sat, 8:00 AM – 2:00 PM"
                               class="w-full rounded-xl bg-campus-bg/50 border border-campus-border px-4 py-2.5 text-sm text-forest-900 focus:outline-none focus:border-emerald-600 focus:bg-white transition">
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-bold text-forest-900 mb-2">Campus Address</label>
                    <textarea name="campus_address" rows="3" placeholder="Full campus address, Jaipur, Rajasthan"
                              class="w-full rounded-xl bg-campus-bg/50 border border-campus-border px-4 py-2.5 text-sm text-forest-900 focus:outline-none focus:border-emerald-600 focus:bg-white transition"></textarea>
                </div>

                <div>
                    <label class="block text-sm font-bold text-forest-900 mb-2">Google Maps Embed URL</label>
                    <input type="url" name="google_maps_url" placeholder="https://www.google.com/maps/embed?..."
                           class="w-full rounded-xl bg-campus-bg/50 border border-campus-border px-4 py-2.5 text-sm text-forest-900 focus:outline-none focus:border-emerald-600 focus:bg-white transition">
                </div>
            </div>

            <!-- 3. SESSION & ADMISSIONS -->
            <div id="tab-admissions" class="tab-panel hidden p-6 space-y-5">
                <div class="border-b border-campus-border pb-4">
                    <h2 class="text-lg font-extrabold text-forest-900">Academic Session & Admissions</h2>
                    <p class="text-xs text-stone-500 mt-0.5">Quick controls for current session, admissions status, and top notice bar.</p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <div>
                        <label class="block text-sm font-bold text-forest-900 mb-2">Current Academic Session</label>
                        <input type="text" name="academic_session" value="2026-27"
                               class="w-full rounded-xl bg-campus-bg/50 border border-campus-border px-4 py-2.5 text-sm text-forest-900 focus:outline-none focus:border-emerald-600 focus:bg-white transition">
                    </div>

                    <!-- Toggle: Admissions Open -->
                    <div class="flex items-center justify-between p-4 rounded-xl bg-campus-bg/60 border border-campus-border">
                        <div>
                            <p class="text-sm font-bold text-forest-900">Admissions Open</p>
                            <p class="text-xs text-stone-500">Show admission badge on site</p>
                        </div>
                        <label class="relative inline-flex items-center cursor-pointer">
                            <input type="checkbox" name="admissions_open" checked class="sr-only peer">
                            <div class="w-11 h-6 bg-stone-300 rounded-full peer peer-checked:bg-emerald-700 after:content-[''] after:absolute after:top-0.5 after:left-[2px] after:bg-white after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:after:translate-x-5"></div>
                        </label>
                    </div>
                </div>

                <!-- Top Announcement Bar -->
                <div class="p-4 rounded-xl bg-campus-bg/60 border border-campus-border space-y-3">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-bold text-forest-900">Top Announcement Bar</p>
                            <p class="text-xs text-stone-500">Highlight urgent notices or admission dates at the top of the homepage</p>
                        </div>
                        <label class="relative inline-flex items-center cursor-pointer">
                            <input type="checkbox" name="announcement_enabled" class="sr-only peer">
                            <div class="w-11 h-6 bg-stone-300 rounded-full peer peer-checked:bg-emerald-700 after:content-[''] after:absolute after:top-0.5 after:left-[2px] after:bg-white after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:after:translate-x-5"></div>
                        </label>
                    </div>
                    <input type="text" name="announcement_text" placeholder="e.g. Admissions Open for Session 2026-27 — Limited Seats Available!"
                           class="w-full rounded-xl bg-white border border-campus-border px-4 py-2.5 text-sm text-forest-900 focus:outline-none focus:border-emerald-600 transition">
                </div>
            </div>

            <!-- 4. SOCIAL & FOOTER -->
            <div id="tab-social" class="tab-panel hidden p-6 space-y-5">
                <div class="border-b border-campus-border pb-4">
                    <h2 class="text-lg font-extrabold text-forest-900">Social Media & Footer</h2>
                    <p class="text-xs text-stone-500 mt-0.5">Leave any social link empty to hide its icon on the website.</p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <div>
                        <label class="block text-sm font-bold text-forest-900 mb-2">Facebook URL</label>
                        <input type="url" name="facebook_url" placeholder="https://facebook.com/..."
                               class="w-full rounded-xl bg-campus-bg/50 border border-campus-border px-4 py-2.5 text-sm text-forest-900 focus:outline-none focus:border-emerald-600 focus:bg-white transition">
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-forest-900 mb-2">Instagram URL</label>
                        <input type="url" name="instagram_url" placeholder="https://instagram.com/..."
                               class="w-full rounded-xl bg-campus-bg/50 border border-campus-border px-4 py-2.5 text-sm text-forest-900 focus:outline-none focus:border-emerald-600 focus:bg-white transition">
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-forest-900 mb-2">YouTube URL</label>
                        <input type="url" name="youtube_url" placeholder="https://youtube.com/..."
                               class="w-full rounded-xl bg-campus-bg/50 border border-campus-border px-4 py-2.5 text-sm text-forest-900 focus:outline-none focus:border-emerald-600 focus:bg-white transition">
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-forest-900 mb-2">Copyright Text</label>
                        <input type="text" name="copyright_text" value="© 2026 Bright Future Public School. All rights reserved."
                               class="w-full rounded-xl bg-campus-bg/50 border border-campus-border px-4 py-2.5 text-sm text-forest-900 focus:outline-none focus:border-emerald-600 focus:bg-white transition">
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-bold text-forest-900 mb-2">Footer Short About</label>
                    <textarea name="footer_about" rows="3" placeholder="Short 2-line introduction displayed in the website footer..."
                              class="w-full rounded-xl bg-campus-bg/50 border border-campus-border px-4 py-2.5 text-sm text-forest-900 focus:outline-none focus:border-emerald-600 focus:bg-white transition"></textarea>
                </div>
            </div>

            <!-- 5. SEO & SITE CONTROLS -->
            <div id="tab-seo" class="tab-panel hidden p-6 space-y-5">
                <div class="border-b border-campus-border pb-4">
                    <h2 class="text-lg font-extrabold text-forest-900">SEO & Site Controls</h2>
                    <p class="text-xs text-stone-500 mt-0.5">Search engine metadata, live Google snippet preview, and site availability controls.</p>
                </div>

                <!-- Live Google Search Snippet Preview Card -->
                <div class="p-4 rounded-xl bg-campus-bg/60 border border-campus-border space-y-3">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <span class="inline-flex items-center gap-1.5 text-xs font-bold text-forest-900">
                            <i data-lucide="search" class="w-3.5 h-3.5 text-emerald-700"></i>
                            Google Search Preview
                        </span>

                        <!-- Desktop / Mobile View Switcher -->
                        <div class="inline-flex items-center p-0.5 rounded-lg bg-white border border-campus-border">
                            <button type="button" id="seoDesktopBtn"
                                    class="inline-flex items-center gap-1 px-2.5 py-1 rounded-md text-[11px] font-bold bg-emerald-700 text-white transition cursor-pointer">
                                <i data-lucide="monitor" class="w-3 h-3"></i>
                                Desktop
                            </button>
                            <button type="button" id="seoMobileBtn"
                                    class="inline-flex items-center gap-1 px-2.5 py-1 rounded-md text-[11px] font-bold text-stone-500 hover:text-forest-900 transition cursor-pointer">
                                <i data-lucide="smartphone" class="w-3 h-3"></i>
                                Mobile
                            </button>
                        </div>
                    </div>

                    <div id="seoPreviewCard"
                         class="w-full bg-white rounded-xl border border-stone-200 p-4 shadow-xs space-y-1.5 transition-all duration-300">
                        <!-- Site Identity Row -->
                        <div class="flex items-center gap-2.5">
                            <div class="w-7 h-7 rounded-full bg-stone-100 border border-stone-200 flex items-center justify-center overflow-hidden shrink-0">
                                <i id="seoFaviconFallback" data-lucide="globe" class="w-3.5 h-3.5 text-stone-500"></i>
                                <img id="seoFaviconImg" src="" alt="Site Icon" class="hidden w-4 h-4 object-contain">
                            </div>
                            <div class="min-w-0 leading-tight">
                                <p id="seoSiteName" class="text-xs font-medium text-stone-800 truncate">Bright Future Public School</p>
                                <p class="text-[11px] text-stone-500 truncate">https://brightfutureschool.in</p>
                            </div>
                        </div>

                        <!-- Result Title -->
                        <h3 id="seoPreviewTitle"
                            class="text-lg font-medium text-[#1a0dab] hover:underline leading-snug line-clamp-1 cursor-pointer">
                            Bright Future Public School | Best School in Jaipur
                        </h3>

                        <!-- Result Description -->
                        <p id="seoPreviewDesc" class="text-xs sm:text-sm text-[#4d5156] leading-relaxed line-clamp-2">
                            Explore quality academics, experienced faculty, and holistic campus life at Bright Future Public School, Jaipur. Admissions open for the upcoming session.
                        </p>
                    </div>
                </div>

                <!-- Meta Title -->
                <div>
                    <div class="flex items-center justify-between mb-2">
                        <label for="metaTitleInput" class="block text-sm font-bold text-forest-900">Default Meta Title</label>
                        <span id="metaTitleCount" class="text-[11px] font-bold px-2 py-0.5 rounded-md bg-emerald-50 text-emerald-700">0 / 60</span>
                    </div>
                    <input type="text" id="metaTitleInput" name="meta_title"
                           placeholder="Bright Future Public School | Best School in Jaipur"
                           class="w-full rounded-xl bg-campus-bg/50 border border-campus-border px-4 py-2.5 text-sm text-forest-900 focus:outline-none focus:border-emerald-600 focus:bg-white transition">
                </div>

                <!-- Meta Description -->
                <div>
                    <div class="flex items-center justify-between mb-2">
                        <label for="metaDescInput" class="block text-sm font-bold text-forest-900">Default Meta Description</label>
                        <span id="metaDescCount" class="text-[11px] font-bold px-2 py-0.5 rounded-md bg-emerald-50 text-emerald-700">0 / 160</span>
                    </div>
                    <textarea id="metaDescInput" name="meta_description" rows="3"
                              placeholder="Brief summary for Google search results (150-160 characters)..."
                              class="w-full rounded-xl bg-campus-bg/50 border border-campus-border px-4 py-2.5 text-sm text-forest-900 focus:outline-none focus:border-emerald-600 focus:bg-white transition"></textarea>
                </div>

                <!-- Maintenance Mode Toggle -->
                <div class="flex items-center justify-between p-4 rounded-xl bg-amber-50 border border-amber-200">
                    <div class="flex items-start gap-3">
                        <i data-lucide="alert-triangle" class="w-5 h-5 text-amber-600 shrink-0 mt-0.5"></i>
                        <div>
                            <p class="text-sm font-bold text-forest-900">Maintenance Mode</p>
                            <p class="text-xs text-stone-600">Temporarily show a maintenance screen to public visitors while keeping admin access active.</p>
                        </div>
                    </div>
                    <label class="relative inline-flex items-center cursor-pointer shrink-0 ml-4">
                        <input type="checkbox" name="maintenance_mode" class="sr-only peer">
                        <div class="w-11 h-6 bg-stone-300 rounded-full peer peer-checked:bg-amber-600 after:content-[''] after:absolute after:top-0.5 after:left-[2px] after:bg-white after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:after:translate-x-5"></div>
                    </label>
                </div>
            </div>

            <!-- Card Footer Bar -->
            <div class="px-6 py-4 bg-campus-bg/40 border-t border-campus-border flex items-center justify-end gap-3">
                <button type="reset"
                        class="px-4 py-2 rounded-xl border border-campus-border bg-white hover:bg-campus-bg text-forest-900 text-sm font-bold transition cursor-pointer">
                    Reset
                </button>
                <button type="submit"
                        class="inline-flex items-center gap-2 px-5 py-2 rounded-xl bg-emerald-700 hover:bg-emerald-800 text-white text-sm font-bold shadow-sm transition cursor-pointer">
                    <i data-lucide="check" class="w-4 h-4"></i>
                    Save Settings
                </button>
            </div>

        </form>
    </div>
</div>

<!-- ==================== TOAST NOTIFICATION ==================== -->
<div id="settingsToast"
     class="fixed bottom-6 right-6 z-50 flex items-center gap-3 px-4 py-3.5 rounded-2xl bg-forest-900 text-white shadow-xl border border-emerald-700/40 transform translate-y-6 opacity-0 pointer-events-none transition-all duration-300">
    <div id="toastIconWrap" class="w-8 h-8 rounded-xl bg-emerald-600/25 text-emerald-400 flex items-center justify-center shrink-0">
        <i data-lucide="check-circle-2" class="w-5 h-5"></i>
    </div>
    <div class="pr-2">
        <p id="toastTitle" class="text-sm font-bold leading-tight">Settings Saved</p>
        <p id="toastMessage" class="text-xs text-stone-300 mt-0.5">Your school settings have been updated.</p>
    </div>
    <button type="button" id="toastCloseBtn" class="text-stone-400 hover:text-white transition cursor-pointer">
        <i data-lucide="x" class="w-4 h-4"></i>
    </button>
</div>

<!-- ==================== SCRIPTS: TABS + DRAG & DROP + SEO PREVIEW + TOAST ==================== -->
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const form = document.getElementById('settingsForm');

        // 1. Toast Notification Helper
        const toast = document.getElementById('settingsToast');
        const toastTitle = document.getElementById('toastTitle');
        const toastMessage = document.getElementById('toastMessage');
        const toastIconWrap = document.getElementById('toastIconWrap');
        const toastCloseBtn = document.getElementById('toastCloseBtn');
        let toastTimer = null;

        function hideToast() {
            toast.classList.add('translate-y-6', 'opacity-0', 'pointer-events-none');
            toast.classList.remove('translate-y-0', 'opacity-100');
        }

        function showToast(title, message, type = 'success') {
            toastTitle.textContent = title;
            toastMessage.textContent = message;

            if (type === 'error') {
                toastIconWrap.className = 'w-8 h-8 rounded-xl bg-red-500/20 text-red-400 flex items-center justify-center shrink-0';
                toastIconWrap.innerHTML = '<i data-lucide="alert-circle" class="w-5 h-5"></i>';
            } else {
                toastIconWrap.className = 'w-8 h-8 rounded-xl bg-emerald-600/25 text-emerald-400 flex items-center justify-center shrink-0';
                toastIconWrap.innerHTML = '<i data-lucide="check-circle-2" class="w-5 h-5"></i>';
            }

            if (window.lucide) lucide.createIcons();

            toast.classList.remove('translate-y-6', 'opacity-0', 'pointer-events-none');
            toast.classList.add('translate-y-0', 'opacity-100');

            clearTimeout(toastTimer);
            toastTimer = setTimeout(hideToast, 3200);
        }

        toastCloseBtn.addEventListener('click', hideToast);

        // Demo submit handler (backend connect karte waqt e.preventDefault() hata dein)
        form.addEventListener('submit', (e) => {
            e.preventDefault();
            showToast('Settings Saved', 'All changes have been saved successfully.', 'success');
        });

        form.addEventListener('reset', () => {
            showToast('Form Reset', 'All unsaved edits have been cleared.', 'success');
            setTimeout(() => {
                syncSeoPreview();
                syncSeoFavicon();
            }, 0);
        });

        // 2. Tab Switching
        document.querySelectorAll('.tab-btn').forEach(btn => {
            btn.addEventListener('click', () => {
                const target = btn.dataset.tab;

                document.querySelectorAll('.tab-btn').forEach(b => {
                    b.classList.remove('bg-emerald-700', 'text-white', 'shadow-sm');
                    b.classList.add('text-forest-900', 'hover:bg-emerald-50', 'hover:text-emerald-700');
                });

                btn.classList.add('bg-emerald-700', 'text-white', 'shadow-sm');
                btn.classList.remove('text-forest-900', 'hover:bg-emerald-50', 'hover:text-emerald-700');

                document.querySelectorAll('.tab-panel').forEach(panel => panel.classList.add('hidden'));
                document.getElementById('tab-' + target)?.classList.remove('hidden');
            });
        });

        // 3. Drag-and-Drop + Live Image Preview Helper
        function setupImageDropzone({ dropzoneId, inputId, previewId, placeholderId, removeBtnId, fileNameId, defaultText }) {
            const dropzone = document.getElementById(dropzoneId);
            const input = document.getElementById(inputId);
            const preview = document.getElementById(previewId);
            const placeholder = document.getElementById(placeholderId);
            const removeBtn = document.getElementById(removeBtnId);
            const fileName = document.getElementById(fileNameId);
            const MAX_SIZE = 2 * 1024 * 1024; // 2MB
            let currentUrl = null;

            const clearPreview = () => {
                input.value = '';
                if (currentUrl) {
                    URL.revokeObjectURL(currentUrl);
                    currentUrl = null;
                }
                preview.src = '';
                preview.classList.add('hidden');
                placeholder.classList.remove('hidden');
                removeBtn.classList.add('hidden');
                fileName.textContent = defaultText;
            };

            const handleFile = (file) => {
                if (!file) return;

                if (!file.type.startsWith('image/')) {
                    showToast('Invalid File', 'Please select or drop a valid image file (PNG, JPG, SVG).', 'error');
                    clearPreview();
                    return;
                }

                if (file.size > MAX_SIZE) {
                    showToast('File Too Large', 'Image size must be under 2MB.', 'error');
                    clearPreview();
                    return;
                }

                if (currentUrl) URL.revokeObjectURL(currentUrl);
                currentUrl = URL.createObjectURL(file);

                preview.src = currentUrl;
                preview.classList.remove('hidden');
                placeholder.classList.add('hidden');
                removeBtn.classList.remove('hidden');
                fileName.textContent = file.name;
            };

            input.addEventListener('change', () => handleFile(input.files[0]));

            ['dragenter', 'dragover'].forEach(evt => {
                dropzone.addEventListener(evt, (e) => {
                    e.preventDefault();
                    e.stopPropagation();
                    dropzone.classList.add('border-emerald-600', 'bg-emerald-50/70');
                });
            });

            ['dragleave', 'drop'].forEach(evt => {
                dropzone.addEventListener(evt, (e) => {
                    e.preventDefault();
                    e.stopPropagation();
                    dropzone.classList.remove('border-emerald-600', 'bg-emerald-50/70');
                });
            });

            dropzone.addEventListener('drop', (e) => {
                const droppedFile = e.dataTransfer?.files?.[0];
                if (!droppedFile) return;

                const dt = new DataTransfer();
                dt.items.add(droppedFile);
                input.files = dt.files;

                handleFile(droppedFile);
            });

            removeBtn.addEventListener('click', clearPreview);
            form.addEventListener('reset', clearPreview);
        }

        setupImageDropzone({
            dropzoneId: 'logoDropzone',
            inputId: 'logoInput',
            previewId: 'logoPreview',
            placeholderId: 'logoPlaceholder',
            removeBtnId: 'logoRemoveBtn',
            fileNameId: 'logoFileName',
            defaultText: 'No logo selected'
        });

        setupImageDropzone({
            dropzoneId: 'faviconDropzone',
            inputId: 'faviconInput',
            previewId: 'faviconPreview',
            placeholderId: 'faviconPlaceholder',
            removeBtnId: 'faviconRemoveBtn',
            fileNameId: 'faviconFileName',
            defaultText: 'No favicon selected'
        });

        // 4. Live Google SEO Snippet Preview + Desktop/Mobile Toggle
        const schoolNameInput = document.querySelector('input[name="school_name"]');
        const metaTitleInput = document.getElementById('metaTitleInput');
        const metaDescInput = document.getElementById('metaDescInput');
        const seoPreviewCard = document.getElementById('seoPreviewCard');
        const seoDesktopBtn = document.getElementById('seoDesktopBtn');
        const seoMobileBtn = document.getElementById('seoMobileBtn');
        const seoSiteName = document.getElementById('seoSiteName');
        const seoPreviewTitle = document.getElementById('seoPreviewTitle');
        const seoPreviewDesc = document.getElementById('seoPreviewDesc');
        const metaTitleCount = document.getElementById('metaTitleCount');
        const metaDescCount = document.getElementById('metaDescCount');
        const seoFaviconImg = document.getElementById('seoFaviconImg');
        const seoFaviconFallback = document.getElementById('seoFaviconFallback');
        const faviconPreviewEl = document.getElementById('faviconPreview');

        const DEFAULT_TITLE = 'Bright Future Public School | Best School in Jaipur';
        const DEFAULT_DESC = 'Explore quality academics, experienced faculty, and holistic campus life at Bright Future Public School, Jaipur. Admissions open for the upcoming session.';

        function updateCounter(el, len, limit) {
            el.textContent = `${len} / ${limit}`;
            el.className = len > limit
                ? 'text-[11px] font-bold px-2 py-0.5 rounded-md bg-amber-100 text-amber-700'
                : 'text-[11px] font-bold px-2 py-0.5 rounded-md bg-emerald-50 text-emerald-700';
        }

        function syncSeoPreview() {
            const titleVal = metaTitleInput.value.trim();
            const descVal = metaDescInput.value.trim();
            const schoolVal = schoolNameInput?.value.trim();

            seoSiteName.textContent = schoolVal || 'Bright Future Public School';
            seoPreviewTitle.textContent = titleVal || DEFAULT_TITLE;
            seoPreviewDesc.textContent = descVal || DEFAULT_DESC;

            updateCounter(metaTitleCount, titleVal.length, 60);
            updateCounter(metaDescCount, descVal.length, 160);
        }

        function syncSeoFavicon() {
            const hasIcon = faviconPreviewEl && !faviconPreviewEl.classList.contains('hidden') && faviconPreviewEl.src;
            if (hasIcon) {
                seoFaviconImg.src = faviconPreviewEl.src;
                seoFaviconImg.classList.remove('hidden');
                seoFaviconFallback.classList.add('hidden');
            } else {
                seoFaviconImg.src = '';
                seoFaviconImg.classList.add('hidden');
                seoFaviconFallback.classList.remove('hidden');
            }
        }

        function setSeoMode(mode) {
            const isMobile = mode === 'mobile';

            seoDesktopBtn.className = isMobile
                ? 'inline-flex items-center gap-1 px-2.5 py-1 rounded-md text-[11px] font-bold text-stone-500 hover:text-forest-900 transition cursor-pointer'
                : 'inline-flex items-center gap-1 px-2.5 py-1 rounded-md text-[11px] font-bold bg-emerald-700 text-white transition cursor-pointer';

            seoMobileBtn.className = isMobile
                ? 'inline-flex items-center gap-1 px-2.5 py-1 rounded-md text-[11px] font-bold bg-emerald-700 text-white transition cursor-pointer'
                : 'inline-flex items-center gap-1 px-2.5 py-1 rounded-md text-[11px] font-bold text-stone-500 hover:text-forest-900 transition cursor-pointer';

            seoPreviewCard.classList.toggle('max-w-[360px]', isMobile);
            seoPreviewCard.classList.toggle('mx-auto', isMobile);
            seoPreviewTitle.classList.toggle('text-base', isMobile);
            seoPreviewTitle.classList.toggle('text-lg', !isMobile);
            seoPreviewTitle.classList.toggle('line-clamp-2', isMobile);
            seoPreviewTitle.classList.toggle('line-clamp-1', !isMobile);
            seoPreviewDesc.classList.toggle('line-clamp-3', isMobile);
            seoPreviewDesc.classList.toggle('line-clamp-2', !isMobile);
        }

        seoDesktopBtn.addEventListener('click', () => setSeoMode('desktop'));
        seoMobileBtn.addEventListener('click', () => setSeoMode('mobile'));

        metaTitleInput.addEventListener('input', syncSeoPreview);
        metaDescInput.addEventListener('input', syncSeoPreview);
        schoolNameInput?.addEventListener('input', syncSeoPreview);

        if (faviconPreviewEl) {
            new MutationObserver(syncSeoFavicon).observe(faviconPreviewEl, {
                attributes: true,
                attributeFilter: ['src', 'class']
            });
        }

        syncSeoPreview();

        if (window.lucide) {
            lucide.createIcons();
        }
    });
</script>

@endsection