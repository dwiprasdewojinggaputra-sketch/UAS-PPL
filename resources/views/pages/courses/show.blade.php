<x-layout.app :title="$course->title" :description="$course->short_description">

    <!-- Breadcrumb & Top Bar -->
    <div class="bg-slate-900 text-slate-300 py-3.5 border-b border-slate-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <nav class="flex items-center gap-2 text-xs">
                <a href="{{ route('home') }}" class="hover:text-amber-400 transition">Beranda</a>
                <span>/</span>
                <a href="{{ route('courses.index') }}" class="hover:text-amber-400 transition">Program Kelas</a>
                <span>/</span>
                <span class="text-white font-semibold truncate">{{ $course->title }}</span>
            </nav>
        </div>
    </div>

    <!-- Course Header Banner -->
    <section class="bg-gradient-to-b from-slate-900 to-blue-950 text-white pt-10 pb-16 lg:pb-24 relative overflow-hidden">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
                <!-- Left 8 cols: Title, Badges, Short Desc, Tutor -->
                <div class="lg:col-span-8 space-y-4">
                    <div class="flex flex-wrap items-center gap-2.5">
                        <span class="px-3 py-1 rounded-lg text-xs font-bold bg-blue-600 text-white">
                            {{ $course->category->name }}
                        </span>
                        <span class="px-3 py-1 rounded-lg text-xs font-bold bg-amber-400 text-slate-950">
                            Jenjang {{ $course->level }}
                        </span>
                        @if ($course->is_popular)
                            <span class="px-3 py-1 rounded-lg text-xs font-bold bg-emerald-500 text-white">
                                Program Terlaris
                            </span>
                        @endif
                    </div>

                    <h1 class="text-2xl sm:text-4xl lg:text-5xl font-extrabold tracking-tight leading-tight">
                        {{ $course->title }}
                    </h1>

                    <p class="text-sm sm:text-base text-slate-300 leading-relaxed font-normal">
                        {{ $course->short_description }}
                    </p>

                    <!-- Rating and Stats row -->
                    <div class="flex flex-wrap items-center gap-6 pt-2 text-xs sm:text-sm text-slate-300">
                        <div class="flex items-center gap-1.5 text-amber-400 font-bold">
                            <svg class="w-4 h-4 fill-amber-400" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                            <span>4.95 Rating</span>
                            <span class="text-slate-400 font-normal">(1.240+ Siswa Terdaftar)</span>
                        </div>
                        <div class="flex items-center gap-1.5">
                            <svg class="w-4 h-4 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            <span>{{ $course->duration }}</span>
                        </div>
                        <div class="flex items-center gap-1.5">
                            <svg class="w-4 h-4 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            <span>Sertifikat Resmi</span>
                        </div>
                    </div>

                    <!-- Tutor profile snippet in banner -->
                    @if ($course->teacher)
                        <div class="pt-4 flex items-center gap-3.5">
                            <div class="w-12 h-12 rounded-full overflow-hidden bg-slate-800 ring-2 ring-blue-500/50 shrink-0">
                                @if ($course->teacher->photo)
                                    <img src="{{ $course->teacher->photo }}" alt="{{ $course->teacher->name }}" class="w-full h-full object-cover">
                                @else
                                    <div class="w-full h-full bg-blue-600 flex items-center justify-center font-bold text-sm">
                                        {{ strtoupper(substr($course->teacher->name, 0, 1)) }}
                                    </div>
                                @endif
                            </div>
                            <div>
                                <p class="text-xs text-slate-400">Tutor Pengampu Program</p>
                                <p class="text-sm font-bold text-white">{{ $course->teacher->name }}</p>
                                <p class="text-xs text-blue-300">{{ $course->teacher->title }} • {{ $course->teacher->university }}</p>
                            </div>
                        </div>
                    @endif
                </div>

                <!-- Right 4 cols: Reserved space for floating card on desktop -->
                <div class="hidden lg:block lg:col-span-4">
                    <!-- Spacing holder -->
                </div>
            </div>
        </div>
    </section>

    <!-- Main Course Body & Sticky Sidebar Grid -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 -mt-8 sm:-mt-12 lg:-mt-20 pb-20 relative z-20">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
            <!-- Left Column: Detailed Tabs/Sections (8 cols) -->
            <div class="lg:col-span-8 space-y-8">
                <!-- Cover Image Preview Card -->
                <div class="bg-white rounded-3xl overflow-hidden shadow-lg border border-slate-100">
                    <div class="aspect-[16/9] w-full bg-slate-900 overflow-hidden relative">
                        @if ($course->thumbnail)
                            <img src="{{ $course->thumbnail }}" 
                                 alt="{{ $course->title }}" 
                                 class="w-full h-full object-cover">
                        @else
                            <div class="w-full h-full bg-gradient-to-tr from-blue-700 to-indigo-900 flex items-center justify-center p-8 text-center text-white">
                                <h3 class="text-xl font-bold">{{ $course->title }}</h3>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Deskripsi Lengkap -->
                <div class="bg-white rounded-3xl p-6 sm:p-8 shadow-sm border border-slate-100 space-y-4">
                    <h2 class="text-xl font-extrabold text-slate-900 flex items-center gap-2">
                        <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        <span>Tentang Program Bimbingan Ini</span>
                    </h2>
                    <p class="text-sm sm:text-base text-slate-600 leading-relaxed whitespace-pre-line font-normal">
                        {{ $course->description }}
                    </p>
                </div>

                <!-- Tujuan Pembelajaran (Objectives) -->
                @if (!empty($course->objectives) && count($course->objectives) > 0)
                    <div class="bg-white rounded-3xl p-6 sm:p-8 shadow-sm border border-slate-100">
                        <h2 class="text-xl font-extrabold text-slate-900 mb-6 flex items-center gap-2">
                            <svg class="w-5 h-5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            <span>Target & Tujuan Pembelajaran</span>
                        </h2>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            @foreach ($course->objectives as $obj)
                                <div class="flex items-start gap-3 p-4 rounded-2xl bg-slate-50 border border-slate-100">
                                    <div class="w-5 h-5 rounded-full bg-emerald-100 text-emerald-600 flex items-center justify-center shrink-0 mt-0.5">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/></svg>
                                    </div>
                                    <span class="text-xs sm:text-sm font-medium text-slate-700 leading-snug">{{ $obj }}</span>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif

                <!-- Silabus Materi (Curriculum) -->
                <div class="bg-white rounded-3xl p-6 sm:p-8 shadow-sm border border-slate-100" x-data="{ openAll: true }">
                    <div class="flex items-center justify-between mb-6">
                        <div>
                            <h2 class="text-xl font-extrabold text-slate-900 flex items-center gap-2">
                                <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                                <span>Silabus & Modul Pembelajaran</span>
                            </h2>
                            <p class="text-xs text-slate-500 mt-1">Total {{ $course->lessons->count() }} sesi materi berbobot</p>
                        </div>
                    </div>

                    <div class="space-y-3">
                        @forelse ($course->lessons as $lesson)
                            <div class="p-4 rounded-2xl bg-slate-50 hover:bg-blue-50/50 border border-slate-100 flex items-center justify-between gap-4 transition">
                                <div class="flex items-center gap-3">
                                    <div class="w-8 h-8 rounded-xl bg-blue-100 text-blue-700 font-extrabold text-xs flex items-center justify-center shrink-0">
                                        {{ $lesson->order_index }}
                                    </div>
                                    <div>
                                        <p class="text-xs font-semibold text-blue-600">{{ $lesson->section_name }}</p>
                                        <h4 class="text-sm font-bold text-slate-900">{{ $lesson->title }}</h4>
                                    </div>
                                </div>
                                <div class="flex items-center gap-2 shrink-0">
                                    @if ($lesson->is_preview)
                                        <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-emerald-100 text-emerald-700">Preview Bebas</span>
                                    @endif
                                    <span class="text-xs font-medium text-slate-500 bg-white px-2.5 py-1 rounded-lg border border-slate-200">
                                        {{ $lesson->duration }}
                                    </span>
                                </div>
                            </div>
                        @empty
                            <div class="text-center py-6 text-slate-400 text-sm">
                                Silabus materi sedang diperbarui oleh tim akademik.
                            </div>
                        @endforelse
                    </div>
                </div>

                <!-- Tutor Profile Card -->
                @if ($course->teacher)
                    <div class="bg-white rounded-3xl p-6 sm:p-8 shadow-sm border border-slate-100">
                        <h2 class="text-xl font-extrabold text-slate-900 mb-6 flex items-center gap-2">
                            <svg class="w-5 h-5 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                            <span>Instruktur Pengampu</span>
                        </h2>
                        <div class="flex flex-col sm:flex-row items-center sm:items-start gap-6">
                            <img src="{{ $course->teacher->photo }}" alt="{{ $course->teacher->name }}" class="w-24 h-24 rounded-2xl object-cover shrink-0 ring-4 ring-blue-50 shadow-md">
                            <div class="space-y-2 text-center sm:text-left">
                                <h3 class="text-lg font-extrabold text-slate-900">{{ $course->teacher->name }}</h3>
                                <p class="text-xs font-bold text-blue-600">{{ $course->teacher->title }} • {{ $course->teacher->specialty }}</p>
                                <p class="text-xs text-slate-500">{{ $course->teacher->university }} ({{ $course->teacher->experience_years }}+ Tahun Pengalaman)</p>
                                <p class="text-xs sm:text-sm text-slate-600 leading-relaxed pt-2">{{ $course->teacher->bio }}</p>
                            </div>
                        </div>
                    </div>
                @endif
            </div>

            <!-- Right Column: Sticky Registration / Purchase Card (4 cols) -->
            <div class="lg:col-span-4 sticky top-28 space-y-6">
                <div class="bg-white rounded-3xl p-6 sm:p-8 shadow-xl border border-slate-200/80">
                    <!-- Price block -->
                    <div class="mb-6 pb-6 border-b border-slate-100">
                        <span class="text-xs font-semibold text-slate-500 uppercase tracking-wider block mb-1">Biaya Investasi Program</span>
                        @if ($course->price <= 0)
                            <div class="flex items-baseline gap-2">
                                <span class="text-3xl font-extrabold text-emerald-600">Gratis</span>
                                <span class="text-xs text-slate-400">100% Akses Terbuka</span>
                            </div>
                        @else
                            <div class="flex items-baseline gap-2">
                                <span class="text-3xl font-extrabold text-blue-700">
                                    {{ $course->formatted_discount_price ?? $course->formatted_price }}
                                </span>
                                @if ($course->discount_price && $course->discount_price < $course->price)
                                    <span class="text-sm line-through text-slate-400 font-medium">
                                        {{ $course->formatted_price }}
                                    </span>
                                @endif
                            </div>
                            <p class="text-xs text-emerald-600 font-semibold mt-1">Hemat Rp {{ number_format($course->price - ($course->discount_price ?? $course->price), 0, ',', '.') }} untuk periode ini!</p>
                        @endif
                    </div>

                    <!-- Enrollment Action Button -->
                    @if ($isEnrolled)
                        <div class="mb-4 p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-center">
                            <span class="text-xs font-bold text-emerald-800 block mb-2">Anda Sudah Terdaftar di Program Ini</span>
                            <a href="{{ route('dashboard') }}" class="block w-full py-3 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs shadow-md transition">
                                Buka Ruang Belajar di Dashboard
                            </a>
                        </div>
                    @else
                        <form action="{{ route('courses.enroll', $course->slug) }}" method="POST" class="mb-4">
                            @csrf
                            <button type="submit" 
                                    class="w-full py-4 rounded-2xl text-center font-extrabold text-sm text-slate-900 bg-amber-400 hover:bg-amber-500 shadow-lg shadow-amber-400/25 active:scale-98 transition flex items-center justify-center gap-2">
                                <span>Daftar Kelas Sekarang</span>
                                <svg class="w-4 h-4 text-slate-900" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                            </button>
                        </form>
                    @endif

                    <!-- WhatsApp Consultation -->
                    <a href="https://wa.me/6282220749747?text=Halo%20Admin%20Dilesin%20Academy,%20saya%20ingin%20tanya%20detail%20kelas%20{{ urlencode($course->title) }}" 
                       target="_blank" 
                       rel="noopener"
                       class="w-full py-3 rounded-2xl text-center font-bold text-xs text-slate-700 bg-slate-50 hover:bg-slate-100 border border-slate-200 transition flex items-center justify-center gap-2 mb-6">
                        <svg class="w-4 h-4 text-emerald-600 fill-emerald-600" viewBox="0 0 24 24"><path d="M12.031 6.172c-3.181 0-5.767 2.586-5.768 5.766-.001 1.298.38 2.27 1.019 3.287l-.711 2.598 2.664-.698c.97.531 1.769.82 2.796.821 3.18 0 5.767-2.587 5.767-5.766.001-3.182-2.585-5.768-5.767-5.768zm0 10.421c-.887 0-1.636-.25-2.342-.668l-.168-.099-1.741.457.464-1.697-.109-.174c-.456-.724-.698-1.503-.697-2.472.001-2.569 2.09-4.658 4.66-4.658 2.568 0 4.657 2.089 4.658 4.659-.001 2.57-2.09 4.659-4.661 4.659zm9.969-4.658c0 5.514-4.486 10-10 10-1.758 0-3.411-.456-4.856-1.254l-5.144 1.348 1.373-5.018c-.876-1.488-1.373-3.228-1.373-5.076 0-5.514 4.486-10 10-10s10 4.486 10 10z"/></svg>
                        <span>Konsultasi dengan Konselor Akademik</span>
                    </a>

                    <!-- Perks Included List -->
                    <div class="space-y-3 pt-6 border-t border-slate-100">
                        <p class="text-xs font-bold uppercase tracking-wider text-slate-900">Fasilitas yang Anda Dapatkan:</p>
                        @if (!empty($course->features) && count($course->features) > 0)
                            @foreach ($course->features as $feature)
                                <div class="flex items-start gap-2.5 text-xs text-slate-600">
                                    <svg class="w-4 h-4 text-emerald-500 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                                    <span>{{ $feature }}</span>
                                </div>
                            @endforeach
                        @else
                            <div class="flex items-center gap-2 text-xs text-slate-600">
                                <svg class="w-4 h-4 text-emerald-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                                <span>Akses Live Class interaktif & rekaman selamanya</span>
                            </div>
                            <div class="flex items-center gap-2 text-xs text-slate-600">
                                <svg class="w-4 h-4 text-emerald-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                                <span>Modul ringkas PDF & latihan bank soal</span>
                            </div>
                            <div class="flex items-center gap-2 text-xs text-slate-600">
                                <svg class="w-4 h-4 text-emerald-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                                <span>Tryout berbasis IRT dengan analisis detail</span>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- Related Courses -->
        @if ($relatedCourses->count() > 0)
            <div class="mt-20 pt-16 border-t border-slate-200">
                <div class="flex items-center justify-between mb-8">
                    <div>
                        <h3 class="text-2xl font-extrabold text-slate-900">Program Terkait Lainnya</h3>
                        <p class="text-xs text-slate-500 mt-1">Jelajahi kelas dengan materi dan jenjang serupa</p>
                    </div>
                    <a href="{{ route('courses.index') }}" class="text-xs font-bold text-blue-600 hover:text-blue-800">
                        Lihat Semua →
                    </a>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    @foreach ($relatedCourses as $relCourse)
                        <x-course-card :course="$relCourse" />
                    @endforeach
                </div>
            </div>
        @endif
    </div>

</x-layout.app>
