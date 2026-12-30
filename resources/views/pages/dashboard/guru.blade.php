<x-layout.app title="Dashboard Guru & Tutor - Dilesin Academy">

    <div class="bg-slate-50 min-h-screen py-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
            <!-- Welcome Header -->
            <div class="rounded-3xl bg-gradient-to-r from-amber-600 via-amber-700 to-amber-800 text-white p-6 sm:p-10 shadow-xl relative overflow-hidden flex flex-col md:flex-row md:items-center justify-between gap-6">
                <div class="relative z-10 space-y-2">
                    <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-black/20 text-white text-xs font-bold border border-white/20">
                        <span>Portal Pengajar & Akademik</span>
                    </div>
                    <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight">
                        Selamat Bertugas, {{ $user->name }}! 🎓
                    </h1>
                    <p class="text-xs sm:text-sm text-amber-100 max-w-xl">
                        Kelola bahan ajar, pantau keaktifan belajar siswa bimbingan, dan evaluasi hasil tugas serta kuis di sini.
                    </p>
                </div>
            </div>

            <!-- Guru Stats Grid (Mindmap) -->
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
                <div class="p-5 rounded-2xl bg-white border border-slate-100 shadow-xs text-center">
                    <div class="w-10 h-10 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center mx-auto mb-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                    </div>
                    <p class="text-xs text-slate-500 font-medium">Kelas Diampu</p>
                    <p class="text-xl font-extrabold text-slate-900 mt-0.5">{{ $courses->count() }} Kelas</p>
                </div>

                <div class="p-5 rounded-2xl bg-white border border-slate-100 shadow-xs text-center">
                    <div class="w-10 h-10 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center mx-auto mb-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                    </div>
                    <p class="text-xs text-slate-500 font-medium">Siswa Terdaftar</p>
                    <p class="text-xl font-extrabold text-slate-900 mt-0.5">{{ $totalStudents }} Siswa</p>
                </div>

                <div class="p-5 rounded-2xl bg-white border border-slate-100 shadow-xs text-center">
                    <div class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center mx-auto mb-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>
                    <p class="text-xs text-slate-500 font-medium">Tugas Dikoreksi</p>
                    <p class="text-xl font-extrabold text-slate-900 mt-0.5">38 Tugas</p>
                </div>

                <div class="p-5 rounded-2xl bg-white border border-slate-100 shadow-xs text-center">
                    <div class="w-10 h-10 rounded-xl bg-purple-50 text-purple-600 flex items-center justify-center mx-auto mb-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"/></svg>
                    </div>
                    <p class="text-xs text-slate-500 font-medium">Rating Tutor</p>
                    <p class="text-xl font-extrabold text-slate-900 mt-0.5">{{ $teacher->rating ?? '4.95' }} / 5.0</p>
                </div>
            </div>

            <!-- Program / Materi yang Diampu -->
            <div class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-100 shadow-sm">
                <div class="flex items-center justify-between mb-6">
                    <div>
                        <h2 class="text-xl font-extrabold text-slate-900">Kelola Materi & Program Kelas</h2>
                        <p class="text-xs text-slate-500 mt-1">Daftar kelas yang berada di bawah bimbingan Anda</p>
                    </div>
                </div>

                <div class="space-y-4">
                    @forelse ($courses as $c)
                        <div class="p-5 rounded-2xl bg-slate-50 border border-slate-100 flex flex-col md:flex-row md:items-center justify-between gap-4">
                            <div>
                                <span class="px-2.5 py-0.5 rounded text-[11px] font-bold bg-amber-100 text-amber-800">
                                    {{ $c->category->name }}
                                </span>
                                <h3 class="text-base font-extrabold text-slate-900 mt-1.5">{{ $c->title }}</h3>
                                <p class="text-xs text-slate-500 mt-1">Total {{ $c->lessons->count() }} sesi materi • Jenjang {{ $c->level }}</p>
                            </div>
                            <div class="flex items-center gap-3">
                                <a href="{{ route('courses.show', $c->slug) }}" class="px-4 py-2 rounded-xl bg-white border border-slate-200 text-xs font-bold text-slate-700 hover:bg-slate-100 transition">
                                    Lihat Silabus
                                </a>
                                <button type="button" class="px-4 py-2 rounded-xl bg-amber-500 hover:bg-amber-600 text-slate-950 text-xs font-bold shadow-xs transition">
                                    Kelola Materi
                                </button>
                            </div>
                        </div>
                    @empty
                        <div class="text-center py-8 text-slate-400 text-sm">
                            Belum ada program kelas yang diasosiasikan dengan akun tutor ini.
                        </div>
                    @endforelse
                </div>
            </div>

            <!-- Kelola Tugas & Nilai Siswa (Mindmap Guru) -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                <div class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-100 shadow-sm">
                    <h3 class="text-base font-extrabold text-slate-900 mb-4 flex items-center gap-2">
                        <svg class="w-5 h-5 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                        <span>Kelola Tugas & Pengumpulan Siswa</span>
                    </h3>
                    <div class="space-y-3 text-xs">
                        <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-100 flex items-center justify-between">
                            <div>
                                <p class="font-bold text-slate-800">Tugas 4: Analisis Grafik Fungsi Kuadrat</p>
                                <p class="text-slate-400 text-[11px]">28 Siswa Mengumpulkan • 4 Menunggu Review</p>
                            </div>
                            <button class="px-3 py-1 rounded-lg bg-blue-600 text-white font-bold">Koreksi</button>
                        </div>
                        <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-100 flex items-center justify-between">
                            <div>
                                <p class="font-bold text-slate-800">Kuis 2: Bedah Paragraf Ide Pokok UTBK</p>
                                <p class="text-slate-400 text-[11px]">Semua Siswa Telah Dinilai Otomatis</p>
                            </div>
                            <span class="px-2 py-1 rounded bg-emerald-100 text-emerald-800 font-bold">Selesai</span>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-100 shadow-sm">
                    <h3 class="text-base font-extrabold text-slate-900 mb-4 flex items-center gap-2">
                        <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                        <span>Lihat Nilai & Progres Siswa Bimbingan</span>
                    </h3>
                    <div class="space-y-3 text-xs">
                        <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-100 flex items-center justify-between">
                            <div>
                                <p class="font-bold text-slate-800">Ahmad Fauzi Rahman</p>
                                <p class="text-slate-400 text-[11px]">Intensive SNBT 2026 • Skor Rata-rata 88.5</p>
                            </div>
                            <span class="font-bold text-blue-600">Sangat Baik</span>
                        </div>
                        <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-100 flex items-center justify-between">
                            <div>
                                <p class="font-bold text-slate-800">Sarah Anggraini</p>
                                <p class="text-slate-400 text-[11px]">Intensive SNBT 2026 • Skor Rata-rata 91.0</p>
                            </div>
                            <span class="font-bold text-emerald-600">Unggul</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

</x-layout.app>
