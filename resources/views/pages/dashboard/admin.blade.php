<x-layout.app title="Dashboard Administrator - Dilesin Academy">

    <div class="bg-slate-50 min-h-screen py-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
            <!-- Welcome Header -->
            <div class="rounded-3xl bg-gradient-to-r from-slate-900 via-blue-950 to-blue-900 text-white p-6 sm:p-10 shadow-xl relative overflow-hidden flex flex-col md:flex-row md:items-center justify-between gap-6">
                <div class="relative z-10 space-y-2">
                    <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-amber-400 text-slate-950 text-xs font-bold shadow-xs">
                        <span>Pusat Kendali Administrator</span>
                    </div>
                    <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight">
                        Ringkasan Operasional Bimbel, {{ $user->name }}
                    </h1>
                    <p class="text-xs sm:text-sm text-slate-300 max-w-xl">
                        Pantau metrik pendaftaran siswa, kelola pengajar dan program kelas, serta tangani pesan konsultasi masuk secara terpusat.
                    </p>
                </div>
                <div class="relative z-10 flex flex-wrap items-center gap-3">
                    <a href="{{ route('courses.index') }}" class="px-5 py-3 rounded-2xl bg-blue-600 hover:bg-blue-700 text-white font-bold text-xs shadow-md transition">
                        Lihat Katalog Publik
                    </a>
                </div>
            </div>

            <!-- Admin Stats Grid (Mindmap) -->
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
                <div class="p-5 rounded-2xl bg-white border border-slate-100 shadow-xs">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-semibold text-slate-500">Total Siswa</span>
                        <span class="p-2 rounded-xl bg-blue-50 text-blue-600">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                        </span>
                    </div>
                    <p class="text-2xl font-extrabold text-slate-900 mt-2">{{ $stats['total_students'] }}</p>
                    <span class="text-[11px] text-emerald-600 font-semibold">Aktif terdaftar</span>
                </div>

                <div class="p-5 rounded-2xl bg-white border border-slate-100 shadow-xs">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-semibold text-slate-500">Total Tutor / Guru</span>
                        <span class="p-2 rounded-xl bg-amber-50 text-amber-600">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                        </span>
                    </div>
                    <p class="text-2xl font-extrabold text-slate-900 mt-2">{{ $stats['total_teachers'] }}</p>
                    <span class="text-[11px] text-blue-600 font-semibold">Tutor terverifikasi</span>
                </div>

                <div class="p-5 rounded-2xl bg-white border border-slate-100 shadow-xs">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-semibold text-slate-500">Program Kelas</span>
                        <span class="p-2 rounded-xl bg-purple-50 text-purple-600">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                        </span>
                    </div>
                    <p class="text-2xl font-extrabold text-slate-900 mt-2">{{ $stats['total_courses'] }}</p>
                    <span class="text-[11px] text-purple-600 font-semibold">Siap diakses</span>
                </div>

                <div class="p-5 rounded-2xl bg-white border border-slate-100 shadow-xs">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-semibold text-slate-500">Pesan Masuk</span>
                        <span class="p-2 rounded-xl bg-emerald-50 text-emerald-600">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/></svg>
                        </span>
                    </div>
                    <p class="text-2xl font-extrabold text-slate-900 mt-2">{{ $stats['unread_messages'] }}</p>
                    <span class="text-[11px] text-amber-600 font-semibold">Perlu direspon</span>
                </div>
            </div>

            <!-- Admin Modules Grid: Kelola Siswa, Kelola Guru, Kelola Kelas (Mindmap) -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <!-- 1. Kelola Siswa Card -->
                <div class="p-6 rounded-3xl bg-white border border-slate-100 shadow-sm flex flex-col justify-between">
                    <div>
                        <div class="w-12 h-12 rounded-2xl bg-blue-100 text-blue-700 flex items-center justify-center mb-4">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                        </div>
                        <h3 class="text-base font-extrabold text-slate-900 mb-1">Kelola Siswa</h3>
                        <p class="text-xs text-slate-500 leading-relaxed">Lihat data seluruh siswa terdaftar, aktivasi akun, dan riwayat kelas yang diambil.</p>
                    </div>
                    <div class="mt-6 pt-4 border-t border-slate-100 flex items-center gap-2">
                        <a href="{{ route('admin.siswa.index') }}" id="btn-kelola-siswa" class="flex-1 py-2 rounded-xl text-center text-xs font-bold bg-blue-600 hover:bg-blue-700 text-white shadow-sm transition active:scale-95">Kelola Siswa</a>
                        <a href="{{ route('admin.siswa.create') }}" id="btn-tambah-siswa-dashboard" class="py-2 px-3 rounded-xl text-xs font-bold bg-blue-50 hover:bg-blue-100 text-blue-700 transition">+ Tambah</a>
                    </div>
                </div>

                <!-- 2. Kelola Guru Card -->
                <div class="p-6 rounded-3xl bg-white border border-slate-100 shadow-sm flex flex-col justify-between">
                    <div>
                        <div class="w-12 h-12 rounded-2xl bg-amber-100 text-amber-800 flex items-center justify-center mb-4">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                        </div>
                        <h3 class="text-base font-extrabold text-slate-900 mb-1">Kelola Guru & Tutor</h3>
                        <p class="text-xs text-slate-500 leading-relaxed">Tambah profil pengajar, atur penugasan mata pelajaran, jadwal live class, dan evaluasi pengajaran.</p>
                    </div>
                    <div class="mt-6 pt-4 border-t border-slate-100 flex items-center gap-2">
                        <a href="{{ route('admin.guru.index') }}" id="btn-kelola-guru" class="flex-1 py-2 rounded-xl text-center text-xs font-bold bg-amber-500 hover:bg-amber-600 text-white shadow-sm transition active:scale-95">Kelola Guru</a>
                        <a href="{{ route('admin.guru.create') }}" id="btn-tambah-guru-dashboard" class="py-2 px-3 rounded-xl text-xs font-bold bg-amber-50 hover:bg-amber-100 text-amber-700 transition">+ Tambah</a>
                    </div>
                </div>

                <!-- 3. Kelola Kelas Card -->
                <div class="p-6 rounded-3xl bg-white border border-slate-100 shadow-sm flex flex-col justify-between">
                    <div>
                        <div class="w-12 h-12 rounded-2xl bg-purple-100 text-purple-700 flex items-center justify-center mb-4">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
                        </div>
                        <h3 class="text-base font-extrabold text-slate-900 mb-1">Kelola Program & Kelas</h3>
                        <p class="text-xs text-slate-500 leading-relaxed">Atur tarif kursus, publikasikan silabus baru, unggah rekaman video, dan kelola kategori.</p>
                    </div>
                    <div class="mt-6 pt-4 border-t border-slate-100 flex items-center gap-2">
                        <a href="{{ route('admin.kelas.index') }}" id="btn-kelola-kelas" class="flex-1 py-2 rounded-xl text-center text-xs font-bold bg-purple-600 hover:bg-purple-700 text-white shadow-sm transition active:scale-95">Kelola Kelas</a>
                        <a href="{{ route('admin.kelas.create') }}" id="btn-tambah-kelas-dashboard" class="py-2 px-3 rounded-xl text-xs font-bold bg-purple-50 hover:bg-purple-100 text-purple-700 transition">+ Tambah</a>
                    </div>
                </div>
            </div>

            <!-- Recent Messages & Enrollments Tables -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                <!-- Recent Contact Inquiries -->
                <div class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-100 shadow-sm">
                    <h3 class="text-base font-extrabold text-slate-900 mb-4 flex items-center gap-2">
                        <svg class="w-5 h-5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                        <span>Pesan Konsultasi Masuk Terbaru</span>
                    </h3>
                    <div class="space-y-3">
                        @forelse ($recentMessages as $msg)
                            <div class="p-3.5 rounded-2xl bg-slate-50 border border-slate-100 text-xs">
                                <div class="flex items-center justify-between mb-1">
                                    <span class="font-bold text-slate-900">{{ $msg->name }}</span>
                                    <span class="text-slate-400 text-[10px]">{{ $msg->created_at->diffForHumans() }}</span>
                                </div>
                                <p class="font-semibold text-blue-600 text-[11px] mb-1">{{ $msg->subject }}</p>
                                <p class="text-slate-600 line-clamp-2 leading-relaxed">{{ $msg->message }}</p>
                                <div class="mt-2 pt-2 border-t border-slate-200/50 flex items-center justify-between text-[11px] text-slate-500">
                                    <span>Telp: {{ $msg->phone ?? '-' }}</span>
                                    <span>Email: {{ $msg->email }}</span>
                                </div>
                            </div>
                        @empty
                            <div class="text-center py-6 text-slate-400 text-xs">Belum ada pesan kontak masuk.</div>
                        @endforelse
                    </div>
                </div>

                <!-- Recent Enrollments -->
                <div class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-100 shadow-sm">
                    <h3 class="text-base font-extrabold text-slate-900 mb-4 flex items-center gap-2">
                        <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"/></svg>
                        <span>Aktivitas Pendaftaran Siswa</span>
                    </h3>
                    <div class="space-y-3">
                        @forelse ($recentEnrollments as $enr)
                            <div class="p-3.5 rounded-2xl bg-slate-50 border border-slate-100 text-xs flex items-center justify-between">
                                <div>
                                    <p class="font-bold text-slate-900">{{ $enr->user->name ?? 'Siswa' }}</p>
                                    <p class="text-blue-600 font-semibold text-[11px]">{{ $enr->course->title ?? 'Program Kelas' }}</p>
                                    <p class="text-slate-400 text-[10px]">{{ $enr->created_at->diffForHumans() }}</p>
                                </div>
                                <span class="px-2.5 py-1 rounded-lg bg-emerald-100 text-emerald-800 font-bold text-[11px]">
                                    {{ ucfirst($enr->status) }}
                                </span>
                            </div>
                        @empty
                            <div class="text-center py-6 text-slate-400 text-xs">Belum ada aktivitas pendaftaran.</div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>

</x-layout.app>
