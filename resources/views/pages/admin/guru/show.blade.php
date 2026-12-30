<x-layout.app title="Detail Guru - Admin Panel">

    <div class="bg-slate-50 min-h-screen py-8">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            <div class="flex items-center gap-2 text-xs text-slate-500">
                <a href="{{ route('dashboard') }}" class="hover:text-blue-600">Dashboard</a>
                <span>/</span>
                <a href="{{ route('admin.guru.index') }}" class="hover:text-blue-600">Kelola Guru</a>
                <span>/</span>
                <span class="text-slate-700 font-semibold">{{ $guru->name }}</span>
            </div>

            <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-6 sm:p-8">
                <div class="flex flex-col sm:flex-row items-start sm:items-center gap-5">
                    <div class="w-16 h-16 rounded-2xl bg-gradient-to-br from-amber-400 to-orange-500 text-white flex items-center justify-center font-extrabold text-2xl flex-shrink-0">
                        {{ strtoupper(substr($guru->name, 0, 1)) }}
                    </div>
                    <div class="flex-1">
                        <h1 class="text-xl font-extrabold text-slate-900">{{ $guru->name }}</h1>
                        <p class="text-sm text-amber-700 font-semibold">{{ $guru->title }}</p>
                        <div class="flex flex-wrap gap-2 mt-2">
                            <span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-amber-100 text-amber-700">{{ $guru->specialty }}</span>
                            <span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-slate-100 text-slate-700">⭐ {{ number_format($guru->rating, 1) }} / 5.0</span>
                            <span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-blue-100 text-blue-700">{{ $guru->courses_count }} Kelas</span>
                            @if($guru->is_featured)
                                <span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-emerald-100 text-emerald-700">Featured</span>
                            @endif
                        </div>
                    </div>
                    <div class="flex gap-2">
                        <a href="{{ route('admin.guru.edit', $guru) }}" id="btn-edit-guru-detail"
                           class="px-4 py-2 rounded-xl bg-amber-500 hover:bg-amber-600 text-white font-bold text-xs shadow-sm transition">
                            Edit
                        </a>
                        <form method="POST" action="{{ route('admin.guru.destroy', $guru) }}"
                              onsubmit="return confirm('Hapus profil guru ini?')">
                            @csrf @method('DELETE')
                            <button type="submit" id="btn-hapus-guru-detail"
                                    class="px-4 py-2 rounded-xl bg-red-500 hover:bg-red-600 text-white font-bold text-xs shadow-sm transition">
                                Hapus
                            </button>
                        </form>
                    </div>
                </div>

                <div class="mt-6 grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
                    <div>
                        <p class="text-xs text-slate-400 font-semibold uppercase tracking-wider mb-1">Universitas</p>
                        <p class="font-semibold text-slate-700">{{ $guru->university }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-slate-400 font-semibold uppercase tracking-wider mb-1">Pengalaman</p>
                        <p class="font-semibold text-slate-700">{{ $guru->experience_years }} Tahun Mengajar</p>
                    </div>
                    <div class="sm:col-span-2">
                        <p class="text-xs text-slate-400 font-semibold uppercase tracking-wider mb-1">Bio</p>
                        <p class="text-slate-700 leading-relaxed">{{ $guru->bio }}</p>
                    </div>
                </div>
            </div>

            {{-- Program Kelas --}}
            <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-6 sm:p-8">
                <h2 class="text-base font-extrabold text-slate-900 mb-4">Program Kelas yang Diampu</h2>
                <div class="space-y-3">
                    @forelse ($guru->courses as $course)
                        <div class="p-4 rounded-xl bg-slate-50 border border-slate-100 flex items-center justify-between gap-4">
                            <div>
                                <span class="text-xs font-bold text-amber-600 bg-amber-50 px-2 py-0.5 rounded">{{ $course->category->name ?? 'Program' }}</span>
                                <p class="font-bold text-slate-900 mt-1 text-sm">{{ $course->title }}</p>
                                <p class="text-xs text-slate-400">{{ $course->enrollments->count() }} siswa terdaftar</p>
                            </div>
                            <a href="{{ route('admin.kelas.show', $course) }}"
                               class="px-3 py-1.5 rounded-lg bg-white border border-slate-200 text-xs font-bold text-slate-700 hover:bg-slate-50 transition">
                                Lihat Kelas
                            </a>
                        </div>
                    @empty
                        <p class="text-sm text-slate-400 py-4 text-center">Belum ada kelas yang diampu.</p>
                    @endforelse
                </div>
            </div>

        </div>
    </div>

</x-layout.app>
