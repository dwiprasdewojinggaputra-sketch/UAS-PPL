<x-layout.app title="Kursus Pemrograman & IT Skills Terdepan" description="Dilesin Academy - Platform kursus coding, bootcamp web development, software engineering, dan database dengan mentor praktisi industri dan project-based learning.">

    <!-- 1. HERO SECTION -->
    <section class="relative overflow-hidden bg-gradient-to-b from-slate-900 via-slate-900 to-slate-950 pt-16 pb-24 lg:pt-24 lg:pb-36 text-white border-b border-slate-800">
        <!-- Tech Decorative Ambient Glows -->
        <div class="absolute top-0 right-1/4 -mt-20 w-[500px] h-[500px] bg-blue-600/15 rounded-full blur-[120px] pointer-events-none"></div>
        <div class="absolute bottom-10 left-10 w-96 h-96 bg-orange-500/10 rounded-full blur-[100px] pointer-events-none"></div>
        <div class="absolute inset-0 bg-[radial-gradient(#334155_1px,transparent_1px)] [background-size:24px_24px] opacity-20 pointer-events-none"></div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-8 items-center">
                <!-- Hero Left: Text & CTAs (7 cols) -->
                <div class="lg:col-span-7 space-y-7 text-center lg:text-left">
                    <!-- Trust Badge -->
                    <div class="inline-flex items-center gap-2.5 px-4 py-2 rounded-full bg-slate-800/80 border border-slate-700/80 text-orange-400 text-xs sm:text-sm font-bold shadow-lg shadow-black/20 backdrop-blur-md">
                        <span class="w-2.5 h-2.5 rounded-full bg-emerald-400 animate-pulse"></span>
                        <span>#1 Platform Kursus Coding & IT Skills Terdepan</span>
                    </div>

                    <!-- Main Headline -->
                    <h1 class="text-4xl sm:text-5xl lg:text-6xl font-extrabold text-white tracking-tight leading-[1.12]">
                        Kuasai Skill <span class="bg-gradient-to-r from-orange-400 via-amber-300 to-blue-400 bg-clip-text text-transparent">Coding & Teknologi</span> Masa Depan Bersama Kami
                    </h1>

                    <!-- Description -->
                    <p class="text-base sm:text-lg text-slate-300 max-w-2xl mx-auto lg:mx-0 leading-relaxed font-normal">
                        Belajar pemrograman dari dasar hingga siap kerja dengan kurikulum berbasis proyek nyata (<span class="text-white font-semibold italic">project-based learning</span>). Dibimbing langsung oleh <span class="font-bold text-white">Software Engineer & Praktisi Industri</span> melalui sesi Live Coding interaktif dan code review 1-on-1.
                    </p>

                    <!-- CTA Buttons -->
                    <div class="flex flex-col sm:flex-row items-center justify-center lg:justify-start gap-4 pt-2">
                        <a href="{{ route('courses.index') }}" 
                           class="w-full sm:w-auto inline-flex items-center justify-center gap-2.5 px-8 py-4 rounded-2xl text-base font-bold text-white bg-gradient-to-r from-orange-500 via-orange-600 to-amber-500 hover:from-orange-600 hover:to-amber-600 shadow-xl shadow-orange-500/25 hover:shadow-2xl hover:shadow-orange-500/35 active:scale-95 transition-all duration-200">
                            <span>Jelajahi Program Kelas</span>
                            <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                        </a>
                        <a href="{{ route('register') }}" 
                           class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-8 py-4 rounded-2xl text-base font-bold text-slate-200 bg-slate-800/90 hover:bg-slate-700/90 border border-slate-700 shadow-lg active:scale-95 transition-all duration-200 backdrop-blur-md">
                            <svg class="w-5 h-5 text-orange-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4"/></svg>
                            <span>Mulai Belajar Sekarang</span>
                        </a>
                    </div>

                    <!-- Tech Stack Chips & Social Proof -->
                    <div class="pt-3 flex flex-wrap items-center justify-center lg:justify-start gap-3 text-xs text-slate-400">
                        <div class="flex -space-x-2 overflow-hidden">
                            <img class="inline-block h-8 w-8 rounded-full ring-2 ring-slate-800 object-cover" src="https://images.unsplash.com/photo-1534528741775-53994a69daeb?auto=format&fit=crop&w=100&q=80" alt="Avatar">
                            <img class="inline-block h-8 w-8 rounded-full ring-2 ring-slate-800 object-cover" src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?auto=format&fit=crop&w=100&q=80" alt="Avatar">
                            <img class="inline-block h-8 w-8 rounded-full ring-2 ring-slate-800 object-cover" src="https://images.unsplash.com/photo-1517841905240-472988babdf9?auto=format&fit=crop&w=100&q=80" alt="Avatar">
                            <div class="h-8 w-8 rounded-full ring-2 ring-slate-800 bg-orange-600 text-white font-bold flex items-center justify-center text-[10px]">
                                15k+
                            </div>
                        </div>
                        <span class="font-medium text-slate-300"><strong class="text-white font-bold">15.000+ Siswa & Developer</strong> telah belajar bersama kami</span>
                    </div>
                </div>

                <!-- Hero Right: Visual & Statistics Card (5 cols) -->
                <div class="lg:col-span-5 relative">
                    <div class="relative mx-auto max-w-md lg:max-w-none">
                        <!-- Card Main -->
                        <div class="relative rounded-3xl overflow-hidden bg-slate-800/90 shadow-2xl border border-slate-700/80 p-2 sm:p-3 backdrop-blur-xl">
                            <div class="aspect-[4/3] rounded-2xl overflow-hidden bg-slate-950 relative group">
                                <img src="https://images.unsplash.com/photo-1517694712202-14dd9538aa97?auto=format&fit=crop&w=800&q=80" 
                                     alt="Suasana Belajar Coding & Pemrograman di Dilesin Academy" 
                                     class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700">
                                <div class="absolute inset-0 bg-gradient-to-t from-slate-950 via-slate-950/40 to-transparent"></div>
                                
                                <!-- Floating Code Badge on Image -->
                                <div class="absolute top-3 right-3 px-3 py-1 rounded-full text-[11px] font-bold bg-slate-900/90 border border-slate-700/80 text-emerald-400 flex items-center gap-1.5 backdrop-blur-md">
                                    <span class="w-2 h-2 rounded-full bg-emerald-400 animate-ping"></span>
                                    <span>Live Batch 2026</span>
                                </div>

                                <div class="absolute bottom-4 left-4 right-4 text-white">
                                    <div class="flex items-center gap-2 mb-1">
                                        <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-orange-500 text-white uppercase tracking-wider">Project-Based</span>
                                        <span class="text-xs text-slate-300">Live Coding & Code Review</span>
                                    </div>
                                    <h3 class="text-base font-extrabold text-white">Bootcamp Full-Stack Web & Software Engineering</h3>
                                </div>
                            </div>

                            <!-- Bottom Mini Features -->
                            <div class="p-4 grid grid-cols-2 gap-3 text-left">
                                <div class="p-3.5 rounded-2xl bg-slate-900/90 border border-slate-700/70">
                                    <p class="text-[11px] font-bold uppercase tracking-wider text-orange-400">Kepuasan Siswa</p>
                                    <p class="text-2xl font-extrabold text-white">98.8%</p>
                                    <p class="text-[11px] text-slate-400">Rating alumni program intensif</p>
                                </div>
                                <div class="p-3.5 rounded-2xl bg-slate-900/90 border border-slate-700/70">
                                    <p class="text-[11px] font-bold uppercase tracking-wider text-blue-400">Tech Mentors</p>
                                    <p class="text-2xl font-extrabold text-white">50+</p>
                                    <p class="text-[11px] text-slate-400">Senior Engineer dari Top Tech</p>
                                </div>
                            </div>
                        </div>

                        <!-- Floating Micro Badge -->
                        <div class="hidden sm:flex absolute -bottom-6 -left-6 bg-slate-800/95 rounded-2xl p-4 shadow-2xl border border-slate-700 items-center gap-3 backdrop-blur-xl animate-bounce-slow">
                            <div class="w-12 h-12 rounded-xl bg-orange-500/20 text-orange-400 flex items-center justify-center shrink-0 border border-orange-500/30">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4"/></svg>
                            </div>
                            <div>
                                <p class="text-xs font-bold text-white">Portofolio Siap Kerja</p>
                                <p class="text-[11px] text-slate-400">Proyek nyata siap upload ke GitHub</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 2. KATEGORI KURSUS SECTION -->
    <section class="py-16 bg-white border-b border-slate-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-2xl mx-auto mb-12">
                <span class="text-xs font-extrabold uppercase tracking-widest text-orange-600 bg-orange-50 px-3.5 py-1 rounded-full border border-orange-200">
                    Jalur Pembelajaran
                </span>
                <h2 class="text-3xl font-extrabold text-slate-900 tracking-tight mt-3">
                    Pilih Jalur Spesialisasi Teknologi Sesuai Minatmu
                </h2>
                <p class="text-sm text-slate-500 mt-2">
                    Kami menyediakan kelas pemrograman terstruktur, mulai dari webinar komunitas gratis hingga bootcamp intensif siap kerja.
                </p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach ($categories as $cat)
                    <a href="{{ route('courses.index', ['selectedCategory' => $cat->id]) }}" 
                       class="group p-6 rounded-3xl bg-slate-50 hover:bg-white border border-slate-200/80 hover:border-orange-300 hover:shadow-xl transition-all duration-300 flex flex-col justify-between hover:-translate-y-1">
                        <div>
                            <div class="w-12 h-12 rounded-2xl bg-gradient-to-tr from-slate-900 to-slate-800 text-white flex items-center justify-center mb-5 group-hover:scale-110 group-hover:from-orange-500 group-hover:to-amber-500 transition-all duration-300 shadow-md">
                                @if ($cat->slug === 'development')
                                    <svg class="w-6 h-6 text-orange-300 group-hover:text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4"/></svg>
                                @elseif ($cat->slug === 'programming')
                                    <svg class="w-6 h-6 text-orange-300 group-hover:text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 3v2m6-2v2M9 19v2m6-2v2M5 9H3m2 6H3m18-6h-2m2 6h-2M7 19h10a2 2 0 002-2V7a2 2 0 00-2-2H7a2 2 0 00-2 2v10a2 2 0 002 2zM9 9h6v6H9V9z"/></svg>
                                @elseif ($cat->slug === 'network-security')
                                    <svg class="w-6 h-6 text-orange-300 group-hover:text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 7v10c0 2.21 3.582 4 8 4s8-1.79 8-4V7M4 7c0 2.21 3.582 4 8 4s8-1.79 8-4M4 7c0-2.21 3.582-4 8-4s8 1.79 8 4m0 5c0 2.21-3.582 4-8 4s-8-1.79-8-4"/></svg>
                                @else
                                    <svg class="w-6 h-6 text-orange-300 group-hover:text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                @endif
                            </div>
                            <h3 class="text-lg font-extrabold text-slate-900 group-hover:text-orange-600 transition mb-2">
                                {{ $cat->name }}
                            </h3>
                            <p class="text-xs sm:text-sm text-slate-500 leading-relaxed mb-4">
                                {{ $cat->description }}
                            </p>
                        </div>
                        <div class="pt-3 border-t border-slate-200/60 flex items-center justify-between text-xs font-bold text-orange-600">
                            <span>{{ $cat->courses_count }} Program Tersedia</span>
                            <span class="inline-flex items-center gap-1 group-hover:translate-x-1 transition-transform">
                                <span>Lihat Kelas</span>
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"/></svg>
                            </span>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    <!-- 3. KELAS POPULER SECTION -->
    <section class="py-20 bg-slate-50/70">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col md:flex-row md:items-end justify-between mb-12 gap-4">
                <div>
                    <span class="text-xs font-extrabold uppercase tracking-widest text-orange-700 bg-orange-100 px-3.5 py-1 rounded-full border border-orange-200">
                        Katalog Kursus
                    </span>
                    <h2 class="text-3xl font-extrabold text-slate-900 tracking-tight mt-3">
                        Program Kursus & Bootcamp Pilihan
                    </h2>
                    <p class="text-sm text-slate-500 mt-2">
                        Pilihan kelas coding paling diminati untuk meningkatkan keahlian teknikal dan daya saing profesional.
                    </p>
                </div>
                <a href="{{ route('courses.index') }}" 
                   class="inline-flex items-center gap-2 font-bold text-sm text-orange-600 hover:text-orange-700 transition">
                    <span>Lihat Semua Program Kelas</span>
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                </a>
            </div>

            <!-- Course Grid Component -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @foreach ($popularCourses as $course)
                    <x-course-card :course="$course" />
                @endforeach
            </div>
        </div>
    </section>

    <!-- 4. KEUNGGULAN PLATFORM SECTION -->
    <section class="py-20 bg-white border-y border-slate-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-2xl mx-auto mb-16">
                <span class="text-xs font-extrabold uppercase tracking-widest text-orange-600 bg-orange-50 px-3.5 py-1 rounded-full border border-orange-200">
                    Kenapa Memilih Kami
                </span>
                <h2 class="text-3xl sm:text-4xl font-extrabold text-slate-900 tracking-tight mt-3">
                    Keunggulan Belajar Coding di Dilesin Academy
                </h2>
                <p class="text-sm text-slate-500 mt-2">
                    Kami mendesain ekosistem belajar yang berfokus pada kemampuan problem-solving, arsitektur kode bersih, dan kesiapan industri riil.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <!-- Advantage 1 -->
                <div class="p-8 rounded-3xl bg-slate-50 hover:bg-white border border-slate-100 hover:border-orange-200 hover:shadow-xl transition-all duration-300">
                    <div class="w-14 h-14 rounded-2xl bg-gradient-to-tr from-orange-500 to-amber-500 text-white flex items-center justify-center mb-6 shadow-md shadow-orange-500/20">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4"/></svg>
                    </div>
                    <h3 class="text-lg font-extrabold text-slate-900 mb-2">Project-Based Learning</h3>
                    <p class="text-sm text-slate-500 leading-relaxed">
                        Bukan sekadar hafalan sintaks teoritis. Setiap siswa dilatih membangun aplikasi utuh yang siap dijadikan portofolio nyata untuk melamar pekerjaan atau proyek freelance.
                    </p>
                </div>

                <!-- Advantage 2 -->
                <div class="p-8 rounded-3xl bg-slate-50 hover:bg-white border border-slate-100 hover:border-orange-200 hover:shadow-xl transition-all duration-300">
                    <div class="w-14 h-14 rounded-2xl bg-gradient-to-tr from-slate-900 to-slate-800 text-white flex items-center justify-center mb-6 shadow-md shadow-slate-900/20">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                    </div>
                    <h3 class="text-lg font-extrabold text-slate-900 mb-2">Praktisi & Software Engineer</h3>
                    <p class="text-sm text-slate-500 leading-relaxed">
                        Dibimbing langsung oleh praktisi aktif yang berpengalaman menangani sistem skala produksi enterprise, arsitektur REST API, dan database performa tinggi.
                    </p>
                </div>

                <!-- Advantage 3 -->
                <div class="p-8 rounded-3xl bg-slate-50 hover:bg-white border border-slate-100 hover:border-orange-200 hover:shadow-xl transition-all duration-300">
                    <div class="w-14 h-14 rounded-2xl bg-gradient-to-tr from-blue-600 to-indigo-600 text-white flex items-center justify-center mb-6 shadow-md shadow-blue-500/20">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                    </div>
                    <h3 class="text-lg font-extrabold text-slate-900 mb-2">1-on-1 Code Review</h3>
                    <p class="text-sm text-slate-500 leading-relaxed">
                        Setiap baris kode tugas dan proyek Anda akan ditinjau secara teliti untuk memastikan penerapan prinsip Clean Code, keamanan sistem, dan optimasi performa.
                    </p>
                </div>

                <!-- Advantage 4 -->
                <div class="p-8 rounded-3xl bg-slate-50 hover:bg-white border border-slate-100 hover:border-orange-200 hover:shadow-xl transition-all duration-300">
                    <div class="w-14 h-14 rounded-2xl bg-gradient-to-tr from-emerald-600 to-teal-600 text-white flex items-center justify-center mb-6 shadow-md shadow-emerald-500/20">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"/></svg>
                    </div>
                    <h3 class="text-lg font-extrabold text-slate-900 mb-2">Akses Rekaman Selamanya</h3>
                    <p class="text-sm text-slate-500 leading-relaxed">
                        Jika berhalangan hadir saat sesi Live interaktif, Anda dapat mengulang seluruh rekaman kelas Full HD, modul PDF, dan repository GitHub kapan saja tanpa batas waktu.
                    </p>
                </div>

                <!-- Advantage 5 -->
                <div class="p-8 rounded-3xl bg-slate-50 hover:bg-white border border-slate-100 hover:border-orange-200 hover:shadow-xl transition-all duration-300">
                    <div class="w-14 h-14 rounded-2xl bg-gradient-to-tr from-purple-600 to-indigo-600 text-white flex items-center justify-center mb-6 shadow-md shadow-purple-500/20">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/></svg>
                    </div>
                    <h3 class="text-lg font-extrabold text-slate-900 mb-2">Komunitas Developer 24/7</h3>
                    <p class="text-sm text-slate-500 leading-relaxed">
                        Tergabung dalam forum diskusi dan grup Discord/Telegram eksklusif. Bebas bertanya saat mengalami error atau bug coding dan diskusikan solusi bersama mentor.
                    </p>
                </div>

                <!-- Advantage 6 -->
                <div class="p-8 rounded-3xl bg-slate-50 hover:bg-white border border-slate-100 hover:border-orange-200 hover:shadow-xl transition-all duration-300">
                    <div class="w-14 h-14 rounded-2xl bg-gradient-to-tr from-cyan-600 to-blue-600 text-white flex items-center justify-center mb-6 shadow-md shadow-cyan-500/20">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                    </div>
                    <h3 class="text-lg font-extrabold text-slate-900 mb-2">Kesiapan Karier & Portofolio</h3>
                    <p class="text-sm text-slate-500 leading-relaxed">
                        Kami membimbing Anda menyusun CV teknikal standar internasional, menata portofolio GitHub yang rapi, serta persiapan menghadapi coding interview industri.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- 5. PROFIL PENGAJAR (TECH MENTORS) -->
    <section class="py-20 bg-slate-50/70">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col md:flex-row md:items-end justify-between mb-12 gap-4">
                <div>
                    <span class="text-xs font-extrabold uppercase tracking-widest text-orange-600 bg-orange-50 px-3.5 py-1 rounded-full border border-orange-200">
                        Tech Mentors
                    </span>
                    <h2 class="text-3xl font-extrabold text-slate-900 tracking-tight mt-3">
                        Belajar Langsung dari Software Engineer Berpengalaman
                    </h2>
                    <p class="text-sm text-slate-500 mt-2">
                        Mentor praktisi yang ahli di bidang rekayasa perangkat lunak dan berdedikasi membimbing langkah belajarmu dari nol.
                    </p>
                </div>
                <a href="{{ route('about') }}" 
                   class="inline-flex items-center gap-2 font-bold text-sm text-orange-600 hover:text-orange-700 transition">
                    <span>Lihat Seluruh Tim Pengajar</span>
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                </a>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-5 gap-6">
                @foreach ($teachers as $teacher)
                    <x-teacher-card :teacher="$teacher" />
                @endforeach
            </div>
        </div>
    </section>

    <!-- 6. TESTIMONI SISWA (SUCCESS STORIES) -->
    <section class="py-20 bg-white border-t border-slate-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-2xl mx-auto mb-16">
                <span class="text-xs font-extrabold uppercase tracking-widest text-orange-700 bg-orange-100 px-3.5 py-1 rounded-full border border-orange-200">
                    Kisah Sukses Alumni
                </span>
                <h2 class="text-3xl sm:text-4xl font-extrabold text-slate-900 tracking-tight mt-3">
                    Cerita Alumni yang Telah Membuktikan
                </h2>
                <p class="text-sm text-slate-500 mt-2">
                    Simak pengalaman mereka yang berhasil menguasai skill coding, membangun portofolio impian, dan berkarier di dunia teknologi.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach ($testimonials as $tst)
                    <div class="p-6 rounded-3xl bg-slate-50 border border-slate-100 flex flex-col justify-between hover:shadow-lg transition hover:-translate-y-1">
                        <div>
                            <!-- Star Rating -->
                            <div class="flex items-center gap-1 text-amber-400 mb-4">
                                @for ($i = 0; $i < $tst->rating; $i++)
                                    <svg class="w-4 h-4 fill-amber-400" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                                @endfor
                            </div>
                            <!-- Quote -->
                            <p class="text-xs sm:text-sm text-slate-600 italic leading-relaxed mb-6">
                                "{{ $tst->quote }}"
                            </p>
                        </div>

                        <!-- Student Profile -->
                        <div class="pt-4 border-t border-slate-200/60 flex items-center gap-3">
                            <img src="{{ $tst->photo }}" alt="{{ $tst->name }}" class="w-10 h-10 rounded-full object-cover shrink-0 border border-slate-200">
                            <div class="min-w-0">
                                <h4 class="text-xs font-extrabold text-slate-900 truncate">{{ $tst->name }}</h4>
                                <p class="text-[11px] font-bold text-orange-600 truncate">{{ $tst->achievement }}</p>
                                <p class="text-[10px] text-slate-400 truncate">{{ $tst->school_origin }}</p>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- 7. FAQ ACCORDION SECTION -->
    <section class="py-20 bg-slate-50/70 border-t border-slate-100" x-data="{ activeFaq: 1 }">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12">
                <span class="text-xs font-extrabold uppercase tracking-widest text-orange-600 bg-orange-50 px-3.5 py-1 rounded-full border border-orange-200">
                    Pusat Informasi
                </span>
                <h2 class="text-3xl font-extrabold text-slate-900 tracking-tight mt-3">
                    Pertanyaan yang Sering Diajukan (FAQ)
                </h2>
                <p class="text-sm text-slate-500 mt-2">
                    Masih punya pertanyaan seputar alur pembelajaran dan pendaftaran kursus? Temukan jawabannya di sini.
                </p>
            </div>

            <div class="space-y-4">
                @foreach ($faqs as $index => $faq)
                    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs overflow-hidden transition">
                        <button type="button" 
                                @click="activeFaq = (activeFaq === {{ $index + 1 }} ? null : {{ $index + 1 }})"
                                class="w-full px-6 py-5 text-left flex items-center justify-between gap-4 font-extrabold text-slate-900 hover:text-orange-600 transition text-sm sm:text-base">
                            <span>{{ $faq->question }}</span>
                            <div class="w-8 h-8 rounded-full bg-slate-50 text-slate-400 flex items-center justify-center shrink-0 transition-transform duration-200"
                                 :class="{ 'rotate-180 bg-orange-50 text-orange-600': activeFaq === {{ $index + 1 }} }">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7"/></svg>
                            </div>
                        </button>
                        <div x-show="activeFaq === {{ $index + 1 }}" 
                             x-collapse 
                             x-cloak
                             class="px-6 pb-6 pt-1 text-slate-600 text-xs sm:text-sm leading-relaxed border-t border-slate-50">
                            {{ $faq->answer }}
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- 8. BERITA / ARTIKEL TERBARU -->
    <section class="py-20 bg-white border-t border-slate-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col md:flex-row md:items-end justify-between mb-12 gap-4">
                <div>
                    <span class="text-xs font-extrabold uppercase tracking-widest text-orange-600 bg-orange-50 px-3.5 py-1 rounded-full border border-orange-200">
                        Tech Insights
                    </span>
                    <h2 class="text-3xl font-extrabold text-slate-900 tracking-tight mt-3">
                        Artikel & Panduan Teknologi Terbaru
                    </h2>
                    <p class="text-sm text-slate-500 mt-2">
                        Wawasan praktis seputar perkembangan rekayasa perangkat lunak, tutorial coding, dan tips karier tech.
                    </p>
                </div>
                <a href="{{ route('articles.index') }}" 
                   class="inline-flex items-center gap-2 font-bold text-sm text-orange-600 hover:text-orange-700 transition">
                    <span>Lihat Semua Artikel</span>
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                </a>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                @foreach ($recentArticles as $article)
                    <x-article-card :article="$article" />
                @endforeach
            </div>
        </div>
    </section>

    <!-- 9. CTA BANNER (READY TO ENROLL) -->
    <section class="py-16 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="relative rounded-3xl overflow-hidden bg-gradient-to-r from-slate-950 via-slate-900 to-slate-900 px-8 py-16 sm:px-16 text-center text-white shadow-2xl border border-slate-800">
                <!-- Background ambient glows -->
                <div class="absolute -right-16 -top-16 w-80 h-80 rounded-full bg-orange-500/20 blur-3xl pointer-events-none"></div>
                <div class="absolute -left-16 -bottom-16 w-80 h-80 rounded-full bg-blue-500/15 blur-3xl pointer-events-none"></div>

                <div class="relative z-10 max-w-2xl mx-auto space-y-6">
                    <span class="inline-block px-4 py-1.5 rounded-full bg-orange-500 text-white text-xs font-extrabold uppercase tracking-widest shadow-md">
                        Pendaftaran Batch Baru Dibuka
                    </span>
                    <h2 class="text-3xl sm:text-4xl font-extrabold tracking-tight text-white leading-tight">
                        Siap Memulai Perjalanan Menjadi Software Engineer Profesional?
                    </h2>
                    <p class="text-sm sm:text-base text-slate-300 leading-relaxed font-normal">
                        Daftarkan diri Anda hari ini. Dapatkan akses ke materi webinar gratis, komunitas developer eksklusif, serta bimbingan langsung dari mentor berpengalaman.
                    </p>
                    <div class="flex flex-col sm:flex-row items-center justify-center gap-4 pt-2">
                        <a href="{{ route('register') }}" 
                           class="w-full sm:w-auto px-8 py-4 rounded-2xl bg-gradient-to-r from-orange-500 to-amber-500 hover:from-orange-600 hover:to-amber-600 text-white font-extrabold text-sm shadow-xl shadow-orange-500/25 transition-all active:scale-95">
                            Daftar Akun Gratis Sekarang
                        </a>
                        <a href="{{ route('contact.index') }}" 
                           class="w-full sm:w-auto px-8 py-4 rounded-2xl bg-slate-800/80 hover:bg-slate-700/80 text-white font-bold text-sm backdrop-blur-md border border-slate-700 transition-all active:scale-95">
                            Konsultasi Program via WhatsApp
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

</x-layout.app>
