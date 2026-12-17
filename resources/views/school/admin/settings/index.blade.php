@extends('school.admin.layout.layout')

@section('content')

<!-- ==================== SETTINGS PAGE LAYOUT (CLEAN & LIGHTWEIGHT) ==================== -->
<div class="space-y-6">

    <!-- Page Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-extrabold text-forest-900">Settings</h1>
            <p class="text-sm text-stone-500 mt-1">Manage core school details, contact info, admission controls, and upcoming events.</p>
        </div>
        <button type="submit" form="settingsForm"
                class="inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-xl bg-emerald-700 hover:bg-emerald-800 text-white text-sm font-bold shadow-sm transition cursor-pointer">
            <i data-lucide="save" class="w-4 h-4"></i>
            Save Changes
        </button>
    </div>

    <!-- Main Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">

        <!-- Left Tab Navigation (4 Essential Tabs) -->
        <div class="lg:col-span-3 bg-white rounded-2xl p-3 border border-campus-border shadow-sm space-y-1.5">
            <button type="button" data-tab="identity"
                    class="tab-btn w-full flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-bold transition bg-emerald-700 text-white shadow-sm cursor-pointer">
                <i data-lucide="school" class="w-4 h-4"></i>
                <span>School Identity</span>
            </button>

            <button type="button" data-tab="contact"
                    class="tab-btn w-full flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-bold transition text-forest-900 hover:bg-emerald-50 hover:text-emerald-700 cursor-pointer">
                <i data-lucide="phone" class="w-4 h-4"></i>
                <span>Contact &amp; Social</span>
            </button>

            <button type="button" data-tab="admissions"
                    class="tab-btn w-full flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-bold transition text-forest-900 hover:bg-emerald-50 hover:text-emerald-700 cursor-pointer">
                <i data-lucide="calendar-check" class="w-4 h-4"></i>
                <span>Session &amp; Notices</span>
            </button>

            <button type="button" data-tab="events"
                    class="tab-btn w-full flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-bold transition text-forest-900 hover:bg-emerald-50 hover:text-emerald-700 cursor-pointer" id="upcoming_eve">
                <i data-lucide="calendar-days" class="w-4 h-4"></i>
                <span>Upcoming Events</span>
            </button>
        </div>

        <!-- Right Form Card -->
        <form id="settingsForm" method="POST" enctype="multipart/form-data"
              class="lg:col-span-9 bg-white rounded-2xl border border-campus-border shadow-sm overflow-hidden">
            @csrf

            <!-- 1. SCHOOL IDENTITY -->
            <div id="tab-identity" class="tab-panel p-6 space-y-5">
                <div class="border-b border-campus-border pb-4">
                    <h2 class="text-lg font-extrabold text-forest-900">School Identity</h2>
                    <p class="text-xs text-stone-500 mt-0.5">Shown in the website navbar, footer, and login page.</p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <div>
                        <label for="school_name" class="block text-sm font-bold text-forest-900 mb-2">School Name</label>
                        <input type="text" id="school_name" name="school_name" value="Bright Future Public School"
                               class="w-full rounded-xl bg-campus-bg/50 border border-campus-border px-4 py-2.5 text-sm text-forest-900 focus:outline-none focus:border-emerald-600 focus:bg-white transition">
                    </div>

                    <div>
                        <label for="affiliation_code" class="block text-sm font-bold text-forest-900 mb-2">Affiliation / School Code</label>
                        <input type="text" id="affiliation_code" name="affiliation_code" placeholder="e.g. CBSE-1730452"
                               class="w-full rounded-xl bg-campus-bg/50 border border-campus-border px-4 py-2.5 text-sm text-forest-900 focus:outline-none focus:border-emerald-600 focus:bg-white transition">
                    </div>
                </div>

                <div>
                    <label for="school_tagline" class="block text-sm font-bold text-forest-900 mb-2">Tagline / Motto</label>
                    <input type="text" id="school_tagline" name="school_tagline" placeholder="Shaping Brighter Minds for Tomorrow"
                           class="w-full rounded-xl bg-campus-bg/50 border border-campus-border px-4 py-2.5 text-sm text-forest-900 focus:outline-none focus:border-emerald-600 focus:bg-white transition">
                </div>

                <!-- School Logo Upload (Simple Preview) -->
                <div class="p-4 rounded-xl bg-campus-bg/60 border border-campus-border flex flex-col sm:flex-row sm:items-center gap-4">
                    <div class="w-20 h-20 rounded-xl bg-white border border-campus-border flex items-center justify-center overflow-hidden shrink-0 p-2">
                        <i id="logoPlaceholder" data-lucide="image" class="w-6 h-6 text-stone-400"></i>
                        <img id="logoPreview" src="" alt="School Logo" class="hidden w-full h-full object-contain">
                    </div>
                    <div class="min-w-0 flex-1 space-y-1.5">
                        <label for="logoInput" class="block text-sm font-bold text-forest-900">School Logo</label>
                        <p class="text-xs text-stone-500">PNG or SVG recommended (max 2MB)</p>
                        <input type="file" id="logoInput" name="school_logo" accept="image/*"
                               class="block w-full text-xs text-stone-600 file:mr-3 file:py-2 file:px-3.5 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-emerald-100 file:text-emerald-800 hover:file:bg-emerald-200 cursor-pointer">
                    </div>
                </div>
            </div>

            <!-- 2. CONTACT & SOCIAL -->
            <div id="tab-contact" class="tab-panel hidden p-6 space-y-5">
                <div class="border-b border-campus-border pb-4">
                    <h2 class="text-lg font-extrabold text-forest-900">Contact &amp; Social Links</h2>
                    <p class="text-xs text-stone-500 mt-0.5">Used in the header, footer, and contact section.</p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <div>
                        <label for="office_phone" class="block text-sm font-bold text-forest-900 mb-2">Office Phone</label>
                        <input type="text" id="office_phone" name="office_phone" placeholder="+91 98290 XXXXX"
                               class="w-full rounded-xl bg-campus-bg/50 border border-campus-border px-4 py-2.5 text-sm text-forest-900 focus:outline-none focus:border-emerald-600 focus:bg-white transition">
                    </div>

                    <div>
                        <label for="admission_phone" class="block text-sm font-bold text-forest-900 mb-2">Admission Helpline / WhatsApp</label>
                        <input type="text" id="admission_phone" name="admission_phone" placeholder="+91 98290 XXXXX"
                               class="w-full rounded-xl bg-campus-bg/50 border border-campus-border px-4 py-2.5 text-sm text-forest-900 focus:outline-none focus:border-emerald-600 focus:bg-white transition">
                    </div>

                    <div>
                        <label for="official_email" class="block text-sm font-bold text-forest-900 mb-2">Official Email</label>
                        <input type="email" id="official_email" name="official_email" placeholder="info@brightfutureschool.in"
                               class="w-full rounded-xl bg-campus-bg/50 border border-campus-border px-4 py-2.5 text-sm text-forest-900 focus:outline-none focus:border-emerald-600 focus:bg-white transition">
                    </div>

                    <div>
                        <label for="school_timings" class="block text-sm font-bold text-forest-900 mb-2">School Timings</label>
                        <input type="text" id="school_timings" name="school_timings" placeholder="Mon – Sat, 8:00 AM – 2:00 PM"
                               class="w-full rounded-xl bg-campus-bg/50 border border-campus-border px-4 py-2.5 text-sm text-forest-900 focus:outline-none focus:border-emerald-600 focus:bg-white transition">
                    </div>
                </div>

                <div>
                    <label for="campus_address" class="block text-sm font-bold text-forest-900 mb-2">Campus Address</label>
                    <textarea id="campus_address" name="campus_address" rows="2" placeholder="Full campus address, Jaipur, Rajasthan"
                              class="w-full rounded-xl bg-campus-bg/50 border border-campus-border px-4 py-2.5 text-sm text-forest-900 focus:outline-none focus:border-emerald-600 focus:bg-white transition"></textarea>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-5 pt-2 border-t border-campus-border">
                    <div>
                        <label for="facebook_url" class="block text-sm font-bold text-forest-900 mb-2">Facebook URL</label>
                        <input type="url" id="facebook_url" name="facebook_url" placeholder="https://facebook.com/..."
                               class="w-full rounded-xl bg-campus-bg/50 border border-campus-border px-4 py-2.5 text-sm text-forest-900 focus:outline-none focus:border-emerald-600 focus:bg-white transition">
                    </div>

                    <div>
                        <label for="instagram_url" class="block text-sm font-bold text-forest-900 mb-2">Instagram URL</label>
                        <input type="url" id="instagram_url" name="instagram_url" placeholder="https://instagram.com/..."
                               class="w-full rounded-xl bg-campus-bg/50 border border-campus-border px-4 py-2.5 text-sm text-forest-900 focus:outline-none focus:border-emerald-600 focus:bg-white transition">
                    </div>

                    <div>
                        <label for="youtube_url" class="block text-sm font-bold text-forest-900 mb-2">YouTube URL</label>
                        <input type="url" id="youtube_url" name="youtube_url" placeholder="https://youtube.com/..."
                               class="w-full rounded-xl bg-campus-bg/50 border border-campus-border px-4 py-2.5 text-sm text-forest-900 focus:outline-none focus:border-emerald-600 focus:bg-white transition">
                    </div>

                    <div>
                        <label for="copyright_text" class="block text-sm font-bold text-forest-900 mb-2">Footer Copyright</label>
                        <input type="text" id="copyright_text" name="copyright_text" value="© 2026 Bright Future Public School. All rights reserved."
                               class="w-full rounded-xl bg-campus-bg/50 border border-campus-border px-4 py-2.5 text-sm text-forest-900 focus:outline-none focus:border-emerald-600 focus:bg-white transition">
                    </div>
                </div>
            </div>

            <!-- 3. SESSION & NOTICES -->
            <div id="tab-admissions" class="tab-panel hidden p-6 space-y-5">
                <div class="border-b border-campus-border pb-4">
                    <h2 class="text-lg font-extrabold text-forest-900">Academic Session &amp; Notices</h2>
                    <p class="text-xs text-stone-500 mt-0.5">Control current session, admissions status, and homepage notice bar.</p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <div>
                        <label for="academic_session" class="block text-sm font-bold text-forest-900 mb-2">Current Academic Session</label>
                        <input type="text" id="academic_session" name="academic_session" value="2026-27"
                               class="w-full rounded-xl bg-campus-bg/50 border border-campus-border px-4 py-2.5 text-sm text-forest-900 focus:outline-none focus:border-emerald-600 focus:bg-white transition">
                    </div>

                    <div class="flex items-center justify-between p-4 rounded-xl bg-campus-bg/60 border border-campus-border">
                        <div>
                            <p class="text-sm font-bold text-forest-900">Admissions Open</p>
                            <p class="text-xs text-stone-500">Show admission badge on site</p>
                        </div>
                        <label class="relative inline-flex items-center cursor-pointer">
                            <input type="checkbox" name="admissions_open" value="1" checked class="sr-only peer">
                            <div class="w-11 h-6 bg-stone-300 rounded-full peer peer-checked:bg-emerald-700 after:content-[''] after:absolute after:top-0.5 after:left-[2px] after:bg-white after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:after:translate-x-5"></div>
                        </label>
                    </div>
                </div>

                <!-- Top Announcement Bar -->
                <div class="p-4 rounded-xl bg-campus-bg/60 border border-campus-border space-y-3">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-bold text-forest-900">Top Announcement Bar</p>
                            <p class="text-xs text-stone-500">Display urgent notices or admission updates at the top of the homepage</p>
                        </div>
                        <label class="relative inline-flex items-center cursor-pointer">
                            <input type="checkbox" name="announcement_enabled" value="1" class="sr-only peer">
                            <div class="w-11 h-6 bg-stone-300 rounded-full peer peer-checked:bg-emerald-700 after:content-[''] after:absolute after:top-0.5 after:left-[2px] after:bg-white after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:after:translate-x-5"></div>
                        </label>
                    </div>
                    <input type="text" name="announcement_text" placeholder="e.g. Admissions Open for Session 2026-27 — Limited Seats Available!"
                           class="w-full rounded-xl bg-white border border-campus-border px-4 py-2.5 text-sm text-forest-900 focus:outline-none focus:border-emerald-600 transition">
                </div>
            </div>

            <!-- 4. UPCOMING EVENTS -->
            <div id="tab-events" class="tab-panel hidden p-6 space-y-5">
                <div class="border-b border-campus-border pb-4 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                    <div>
                        <h2 class="text-lg font-extrabold text-forest-900">Upcoming Events</h2>
                        <p class="text-xs text-stone-500 mt-0.5">Manage upcoming school events, PTMs, sports days, and holidays shown on the website.</p>
                    </div>

                    <div class="flex items-center gap-3 px-3.5 py-2 rounded-xl bg-campus-bg/60 border border-campus-border w-fit">
                        <span class="text-xs font-bold text-forest-900">Show on Site</span>
                        <label class="relative inline-flex items-center cursor-pointer">
                            <input type="checkbox" name="events_enabled" value="1" checked class="sr-only peer">
                            <div class="w-11 h-6 bg-stone-300 rounded-full peer peer-checked:bg-emerald-700 after:content-[''] after:absolute after:top-0.5 after:left-[2px] after:bg-white after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:after:translate-x-5"></div>
                        </label>
                    </div>
                </div>

                <!-- Section Header Settings -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <div>
                        <label for="events_heading" class="block text-sm font-bold text-forest-900 mb-2">Section Heading</label>
                        <input type="text" id="events_heading" name="events_heading" value="Upcoming School Events"
                               class="w-full rounded-xl bg-campus-bg/50 border border-campus-border px-4 py-2.5 text-sm text-forest-900 focus:outline-none focus:border-emerald-600 focus:bg-white transition">
                    </div>

                    <div>
                        <label for="events_subtitle" class="block text-sm font-bold text-forest-900 mb-2">Short Subtitle</label>
                        <input type="text" id="events_subtitle" name="events_subtitle" value="Mark your calendar for key academic, cultural &amp; sports dates."
                               class="w-full rounded-xl bg-campus-bg/50 border border-campus-border px-4 py-2.5 text-sm text-forest-900 focus:outline-none focus:border-emerald-600 focus:bg-white transition">
                    </div>
                </div>

                <!-- Event Items List Header -->
                <div class="flex items-center justify-between pt-2 border-t border-campus-border">
                    <div>
                        <h3 class="text-sm font-extrabold text-forest-900">Event List</h3>
                        <p class="text-xs text-stone-500">Add, edit, or remove upcoming events displayed to parents and students.</p>
                    </div>
                    <button type="button" id="addEventBtn"
                            class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-emerald-50 hover:bg-emerald-100 border border-emerald-200 text-emerald-800 text-xs font-bold transition cursor-pointer">
                        <i data-lucide="plus" class="w-4 h-4"></i>
                        Add Event
                    </button>
                </div>

                <!-- Dynamic Events Container -->
                <div id="eventsList" class="space-y-4">
                    <!-- Sample Event Row 1 -->
                    <div class="event-row p-4 rounded-xl bg-campus-bg/60 border border-campus-border space-y-3">
                        <div class="flex items-center justify-between">
                            <span class="event-label text-xs font-extrabold uppercase tracking-wider text-emerald-800">Event #1</span>
                            <button type="button"
                                    class="remove-event-btn inline-flex items-center gap-1 text-xs font-bold text-red-600 hover:text-red-700 cursor-pointer">
                                <i data-lucide="trash-2" class="w-3.5 h-3.5"></i>
                                Remove
                            </button>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-12 gap-3">
                            <div class="md:col-span-5">
                                <label class="block text-xs font-bold text-forest-900 mb-1">Event Title</label>
                                <input type="text" name="upcoming_events[0][title]" placeholder="e.g. Annual Sports Meet 2026"
                                       class="w-full rounded-xl bg-white border border-campus-border px-3.5 py-2 text-sm text-forest-900 focus:outline-none focus:border-emerald-600 transition">
                            </div>

                            <div class="md:col-span-3">
                                <label class="block text-xs font-bold text-forest-900 mb-1">Event Date</label>
                                <input type="date" name="upcoming_events[0][date]"
                                       class="w-full rounded-xl bg-white border border-campus-border px-3.5 py-2 text-sm text-forest-900 focus:outline-none focus:border-emerald-600 transition">
                            </div>

                            <div class="md:col-span-4">
                                <label class="block text-xs font-bold text-forest-900 mb-1">Category</label>
                                <select name="upcoming_events[0][category]"
                                        class="w-full rounded-xl bg-white border border-campus-border px-3.5 py-2 text-sm text-forest-900 focus:outline-none focus:border-emerald-600 transition">
                                    <option value="Academic">Academic</option>
                                    <option value="Sports">Sports</option>
                                    <option value="Cultural">Cultural</option>
                                    <option value="PTM">PTM / Meeting</option>
                                    <option value="Holiday">Holiday</option>
                                </select>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-12 gap-3">
                            <div class="md:col-span-4">
                                <label class="block text-xs font-bold text-forest-900 mb-1">Time / Venue</label>
                                <input type="text" name="upcoming_events[0][venue]" placeholder="e.g. 9:00 AM • School Ground"
                                       class="w-full rounded-xl bg-white border border-campus-border px-3.5 py-2 text-sm text-forest-900 focus:outline-none focus:border-emerald-600 transition">
                            </div>

                            <div class="md:col-span-8">
                                <label class="block text-xs font-bold text-forest-900 mb-1">Short Note (Optional)</label>
                                <input type="text" name="upcoming_events[0][description]" placeholder="Brief details for parents &amp; students..."
                                       class="w-full rounded-xl bg-white border border-campus-border px-3.5 py-2 text-sm text-forest-900 focus:outline-none focus:border-emerald-600 transition">
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Footer Bar -->
            <div class="px-6 py-4 bg-campus-bg/40 border-t border-campus-border flex items-center justify-end">
                <button type="submit"
                        class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-emerald-700 hover:bg-emerald-800 text-white text-sm font-bold shadow-sm transition cursor-pointer">
                    <i data-lucide="check" class="w-4 h-4"></i>
                    Save Settings
                </button>
            </div>

        </form>
    </div>
</div>

<!-- Minimal JS: Tabs + Logo Preview + Upcoming Events Repeater -->
<script>
    document.addEventListener('DOMContentLoaded', () => {
        // Tab switching
        document.querySelectorAll('.tab-btn').forEach(btn => {
            btn.addEventListener('click', () => {
                document.querySelectorAll('.tab-btn').forEach(b => {
                    b.classList.remove('bg-emerald-700', 'text-white', 'shadow-sm');
                    b.classList.add('text-forest-900', 'hover:bg-emerald-50', 'hover:text-emerald-700');
                });

                btn.classList.add('bg-emerald-700', 'text-white', 'shadow-sm');
                btn.classList.remove('text-forest-900', 'hover:bg-emerald-50', 'hover:text-emerald-700');

                document.querySelectorAll('.tab-panel').forEach(p => p.classList.add('hidden'));
                document.getElementById('tab-' + btn.dataset.tab)?.classList.remove('hidden');
            });
        });

        // Simple logo preview
        const logoInput = document.getElementById('logoInput');
        const logoPreview = document.getElementById('logoPreview');
        const logoPlaceholder = document.getElementById('logoPlaceholder');
        let objectUrl = null;

        logoInput?.addEventListener('change', () => {
            const file = logoInput.files[0];
            if (!file || !file.type.startsWith('image/')) return;
            if (objectUrl) URL.revokeObjectURL(objectUrl);
            objectUrl = URL.createObjectURL(file);
            logoPreview.src = objectUrl;
            logoPreview.classList.remove('hidden');
            logoPlaceholder.classList.add('hidden');
        });

        // Upcoming Events Repeater
        const eventsList = document.getElementById('eventsList');
        const addEventBtn = document.getElementById('addEventBtn');

        const reindexEvents = () => {
            eventsList.querySelectorAll('.event-row').forEach((row, index) => {
                const label = row.querySelector('.event-label');
                if (label) label.textContent = `Event #${index + 1}`;

                row.querySelectorAll('input, select').forEach(field => {
                    field.name = field.name.replace(/upcoming_events\[\d+\]/, `upcoming_events[${index}]`);
                });
            });
        };

        addEventBtn?.addEventListener('click', () => {
            const index = eventsList.querySelectorAll('.event-row').length;
            const row = document.createElement('div');
            row.className = 'event-row p-4 rounded-xl bg-campus-bg/60 border border-campus-border space-y-3';
            row.innerHTML = `
                <div class="flex items-center justify-between">
                    <span class="event-label text-xs font-extrabold uppercase tracking-wider text-emerald-800">Event #${index + 1}</span>
                    <button type="button"
                            class="remove-event-btn inline-flex items-center gap-1 text-xs font-bold text-red-600 hover:text-red-700 cursor-pointer">
                        <i data-lucide="trash-2" class="w-3.5 h-3.5"></i>
                        Remove
                    </button>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-12 gap-3">
                    <div class="md:col-span-5">
                        <label class="block text-xs font-bold text-forest-900 mb-1">Event Title</label>
                        <input type="text" name="upcoming_events[${index}][title]" placeholder="e.g. Parent-Teacher Meeting"
                               class="w-full rounded-xl bg-white border border-campus-border px-3.5 py-2 text-sm text-forest-900 focus:outline-none focus:border-emerald-600 transition">
                    </div>
                    <div class="md:col-span-3">
                        <label class="block text-xs font-bold text-forest-900 mb-1">Event Date</label>
                        <input type="date" name="upcoming_events[${index}][date]"
                               class="w-full rounded-xl bg-white border border-campus-border px-3.5 py-2 text-sm text-forest-900 focus:outline-none focus:border-emerald-600 transition">
                    </div>
                    <div class="md:col-span-4">
                        <label class="block text-xs font-bold text-forest-900 mb-1">Category</label>
                        <select name="upcoming_events[${index}][category]"
                                class="w-full rounded-xl bg-white border border-campus-border px-3.5 py-2 text-sm text-forest-900 focus:outline-none focus:border-emerald-600 transition">
                            <option value="Academic">Academic</option>
                            <option value="Sports">Sports</option>
                            <option value="Cultural">Cultural</option>
                            <option value="PTM">PTM / Meeting</option>
                            <option value="Holiday">Holiday</option>
                        </select>
                    </div>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-12 gap-3">
                    <div class="md:col-span-4">
                        <label class="block text-xs font-bold text-forest-900 mb-1">Time / Venue</label>
                        <input type="text" name="upcoming_events[${index}][venue]" placeholder="e.g. 9:00 AM • Auditorium"
                               class="w-full rounded-xl bg-white border border-campus-border px-3.5 py-2 text-sm text-forest-900 focus:outline-none focus:border-emerald-600 transition">
                    </div>
                    <div class="md:col-span-8">
                        <label class="block text-xs font-bold text-forest-900 mb-1">Short Note (Optional)</label>
                        <input type="text" name="upcoming_events[${index}][description]" placeholder="Brief details for parents &amp; students..."
                               class="w-full rounded-xl bg-white border border-campus-border px-3.5 py-2 text-sm text-forest-900 focus:outline-none focus:border-emerald-600 transition">
                    </div>
                </div>
            `;
            eventsList.appendChild(row);
            if (window.lucide) lucide.createIcons();
        });

        eventsList?.addEventListener('click', (e) => {
            const removeBtn = e.target.closest('.remove-event-btn');
            if (!removeBtn) return;
            removeBtn.closest('.event-row')?.remove();
            reindexEvents();
        });

        if (window.lucide) lucide.createIcons();
    });
</script>

@endsection