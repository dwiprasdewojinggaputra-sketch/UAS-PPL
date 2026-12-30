<x-layout.app title="Dashboard Siswa - Dilesin Academy">

    <div class="bg-slate-50 min-h-screen py-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
            <!-- Welcome Banner -->
            <div class="rounded-3xl bg-gradient-to-r from-blue-700 via-blue-800 to-indigo-900 text-white p-6 sm:p-10 shadow-xl relative overflow-hidden flex flex-col md:flex-row md:items-center justify-between gap-6">
                <div class="relative z-10 space-y-2">
                    <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-blue-500/30 text-amber-300 text-xs font-bold border border-blue-400/30">
                        <span>Portal Pembelajar Aktif</span>
                    </div>
                    <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight">
                        Halo, {{ $user->name }}! 👋
                    </h1>
                    <p class="text-xs sm:text-sm text-blue-100 max-w-xl">
                        Selamat datang di ruang belajar Dilesin Academy. Lanjutkan sesi materi dan pantau progres persiapan ujianmu hari ini.
                    </p>
                </div>
                <div class="relative z-10 flex flex-wrap items-center gap-3">
                    <a href="{{ route('courses.index') }}" class="px-5 py-3 rounded-2xl bg-amber-400 hover:bg-amber-500 text-slate-950 font-bold text-xs shadow-md transition flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/></svg>
                        <span>Pilih & Tambah Kelas</span>
                    </a>
                </div>
            </div>

            <!-- Siswa Features Grid (Based on Mindmap) -->
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
                <div class="p-5 rounded-2xl bg-white border border-slate-100 shadow-xs text-center">
                    <div class="w-10 h-10 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center mx-auto mb-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                    </div>
                    <p class="text-xs text-slate-500 font-medium">Kelas Saya</p>
                    <p class="text-xl font-extrabold text-slate-900 mt-0.5">{{ $enrollments->count() }}</p>
                </div>

                <div class="p-5 rounded-2xl bg-white border border-slate-100 shadow-xs text-center">
                    <div class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center mx-auto mb-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>
                    <p class="text-xs text-slate-500 font-medium">Materi Selesai</p>
                    <p class="text-xl font-extrabold text-slate-900 mt-0.5">14 Sesi</p>
                </div>

                <div class="p-5 rounded-2xl bg-white border border-slate-100 shadow-xs text-center">
                    <div class="w-10 h-10 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center mx-auto mb-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                    </div>
                    <p class="text-xs text-slate-500 font-medium">Kuis Dikerjakan</p>
                    <p class="text-xl font-extrabold text-slate-900 mt-0.5">8 Kuis</p>
                </div>

                <div class="p-5 rounded-2xl bg-white border border-slate-100 shadow-xs text-center">
                    <div class="w-10 h-10 rounded-xl bg-purple-50 text-purple-600 flex items-center justify-center mx-auto mb-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/></svg>
                    </div>
                    <p class="text-xs text-slate-500 font-medium">Skor IRT Tryout</p>
                    <p class="text-xl font-extrabold text-slate-900 mt-0.5">712.5</p>
                </div>
            </div>

            <!-- Enrolled Courses Section -->
            <div class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-100 shadow-sm">
                <div class="flex items-center justify-between mb-6">
                    <div>
                        <h2 class="text-xl font-extrabold text-slate-900">Program & Kelas Aktif Saya</h2>
                        <p class="text-xs text-slate-500 mt-1">Daftar kelas yang Anda ikuti dan siap dipelajari</p>
                    </div>
                    <a href="{{ route('courses.index') }}" class="text-xs font-bold text-blue-600 hover:text-blue-700">
                        Jelajahi Program Lain →
                    </a>
                </div>

                @if ($enrollments->count() > 0)
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                        @foreach ($enrollments as $enrollment)
                            @if ($enrollment->course)
                                <div class="p-5 rounded-2xl border border-slate-200 bg-slate-50/50 hover:bg-white hover:border-blue-300 hover:shadow-md transition flex flex-col justify-between">
                                    <div>
                                        <div class="flex items-center justify-between text-xs mb-3">
                                            <span class="px-2.5 py-0.5 rounded-md font-bold bg-blue-100 text-blue-700 text-[11px]">
                                                {{ $enrollment->course->category->name ?? 'Program' }}
                                            </span>
                                            <span class="text-emerald-600 font-bold flex items-center gap-1">
                                                <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                                                Aktif
                                            </span>
                                        </div>
                                        <h3 class="text-base font-extrabold text-slate-900 mb-2 line-clamp-2">
                                            {{ $enrollment->course->title }}
                                        </h3>
                                        <p class="text-xs text-slate-500 mb-4 line-clamp-2">
                                            {{ $enrollment->course->short_description }}
                                        </p>
                                    </div>
                                    <div class="pt-4 border-t border-slate-200/60 flex items-center justify-between">
                                        <div class="text-[11px] text-slate-500">
                                            <span>Tutor: {{ $enrollment->course->teacher->name ?? 'Master Tutor' }}</span>
                                        </div>
                                        <a href="{{ route('courses.show', $enrollment->course->slug) }}" class="px-3 py-1.5 rounded-lg bg-blue-600 hover:bg-blue-700 text-white font-bold text-xs shadow-xs transition">
                                            Masuk Kelas
                                        </a>
                                    </div>
                                </div>
                            @endif
                        @endforeach
                    </div>
                @else
                    <div class="text-center py-12 bg-slate-50 rounded-2xl border border-dashed border-slate-200">
                        <svg class="w-12 h-12 text-slate-400 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                        <h4 class="text-base font-bold text-slate-800">Belum Ada Kelas yang Diikuti</h4>
                        <p class="text-xs text-slate-500 mt-1 mb-4">Pilih kelas bimbingan belajar favoritmu untuk mulai mengakses materi.</p>
                        <a href="{{ route('courses.index') }}" class="px-5 py-2.5 rounded-xl bg-blue-600 text-white font-bold text-xs shadow-md">
                            Pilih Kelas Sekarang
                        </a>
                    </div>
                @endif
            </div>

            <!-- Mindmap section: Kuis & Latihan Soal Simulasi -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                <!-- Kuis & Tugas Terjadwal -->
                <div class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-100 shadow-sm">
                    <h3 class="text-base font-extrabold text-slate-900 mb-4 flex items-center gap-2">
                        <svg class="w-5 h-5 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/></svg>
                        <span>Kuis & Latihan Soal Terbaru</span>
                    </h3>
                    <div class="space-y-3">
                        <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-100 flex items-center justify-between">
                            <div>
                                <h4 class="text-xs font-bold text-slate-800">Kuis Diagnostik TPS: Penalaran Kuantitatif</h4>
                                <p class="text-[11px] text-slate-400">20 Soal • Durasi 30 Menit</p>
                            </div>
                            <span class="px-3 py-1 rounded-lg bg-emerald-100 text-emerald-800 text-[11px] font-bold">
                                Nilai: 88/100
                            </span>
                        </div>
                        <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-100 flex items-center justify-between">
                            <div>
                                <h4 class="text-xs font-bold text-slate-800">Latihan Modul 2: Literasi Bahasa Indonesia</h4>
                                <p class="text-[11px] text-slate-400">15 Soal • Durasi 25 Menit</p>
                            </div>
                            <span class="px-3 py-1 rounded-lg bg-blue-100 text-blue-800 text-[11px] font-bold">
                                Nilai: 92/100
                            </span>
                        </div>
                        <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-100 flex items-center justify-between">
                            <div>
                                <h4 class="text-xs font-bold text-slate-800">Simulasi Tryout Akbar Nasional Seri 1</h4>
                                <p class="text-[11px] text-slate-400">160 Soal • Sistem IRT Resmi</p>
                            </div>
                            <span class="px-3 py-1 rounded-lg bg-amber-100 text-amber-800 text-[11px] font-bold">
                                Skor: 712.5 (Peringkat 14)
                            </span>
                        </div>
                    </div>
                </div>

                <!-- Rekomendasi Program Pengayaan -->
                <div class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-100 shadow-sm">
                    <h3 class="text-base font-extrabold text-slate-900 mb-4 flex items-center gap-2">
                        <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                        <span>Rekomendasi Kelas Pengayaan</span>
                    </h3>
                    <div class="space-y-3">
                        @foreach ($recommendedCourses as $rec)
                            <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-100 flex items-center justify-between gap-3">
                                <div class="min-w-0">
                                    <h4 class="text-xs font-bold text-slate-800 truncate">{{ $rec->title }}</h4>
                                    <p class="text-[11px] text-slate-500">{{ $rec->category->name }} • {{ $rec->formatted_discount_price ?? $rec->formatted_price }}</p>
                                </div>
                                <a href="{{ route('courses.show', $rec->slug) }}" class="px-3 py-1 rounded-lg bg-white border border-slate-200 text-blue-600 hover:bg-blue-50 text-[11px] font-bold shrink-0">
                                    Detail
                                </a>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>

</x-layout.app>
