<x-layout.app title="Detail Program Kelas - Admin Panel">

    <div class="bg-slate-50 min-h-screen py-8">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            <div class="flex items-center gap-2 text-xs text-slate-500">
                <a href="{{ route('dashboard') }}" class="hover:text-blue-600">Dashboard</a>
                <span>/</span>
                <a href="{{ route('admin.kelas.index') }}" class="hover:text-blue-600">Kelola Kelas</a>
                <span>/</span>
                <span class="text-slate-700 font-semibold">Detail</span>
            </div>

            {{-- Info Card --}}
            <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-6 sm:p-8">
                <div class="flex flex-col sm:flex-row items-start gap-5">
                    <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-purple-500 to-indigo-600 text-white flex items-center justify-center flex-shrink-0">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                    </div>
                    <div class="flex-1">
                        <div class="flex flex-wrap gap-2 mb-2">
                            <span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-purple-100 text-purple-700">{{ $kela->category->name ?? 'Umum' }}</span>
                            <span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-slate-100 text-slate-700">{{ $kela->level }}</span>
                            @if($kela->is_popular)
                                <span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-amber-100 text-amber-700">🔥 Populer</span>
                            @endif
                            @if($kela->is_published)
                                <span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-emerald-100 text-emerald-700">✓ Dipublikasikan</span>
                            @else
                                <span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-red-100 text-red-700">Draft</span>
                            @endif
                        </div>
                        <h1 class="text-xl font-extrabold text-slate-900">{{ $kela->title }}</h1>
                        <p class="text-sm text-slate-500 mt-1">{{ $kela->short_description }}</p>
                    </div>
                    <div class="flex gap-2 flex-shrink-0">
                        <a href="{{ route('admin.kelas.edit', $kela) }}" id="btn-edit-kelas-detail"
                           class="px-4 py-2 rounded-xl bg-purple-600 hover:bg-purple-700 text-white font-bold text-xs shadow-sm transition">
                            Edit
                        </a>
                        <form method="POST" action="{{ route('admin.kelas.destroy', $kela) }}"
                              onsubmit="return confirm('Hapus program kelas ini? Semua pendaftaran juga akan terhapus.')">
                            @csrf @method('DELETE')
                            <button type="submit" id="btn-hapus-kelas-detail"
                                    class="px-4 py-2 rounded-xl bg-red-500 hover:bg-red-600 text-white font-bold text-xs shadow-sm transition">
                                Hapus
                            </button>
                        </form>
                    </div>
                </div>

                <div class="mt-6 grid grid-cols-2 sm:grid-cols-4 gap-4">
                    <div class="p-4 rounded-xl bg-slate-50 text-center">
                        <p class="text-xl font-extrabold text-slate-900">{{ $kela->total_sessions }}</p>
                        <p class="text-xs text-slate-500">Sesi Materi</p>
                    </div>
                    <div class="p-4 rounded-xl bg-slate-50 text-center">
                        <p class="text-xl font-extrabold text-slate-900">{{ $kela->enrollments->count() }}</p>
                        <p class="text-xs text-slate-500">Siswa Terdaftar</p>
                    </div>
                    <div class="p-4 rounded-xl bg-slate-50 text-center">
                        <p class="text-xl font-extrabold text-slate-900">{{ $kela->duration }}</p>
                        <p class="text-xs text-slate-500">Durasi</p>
                    </div>
                    <div class="p-4 rounded-xl bg-slate-50 text-center">
                        <p class="text-xl font-extrabold text-purple-700">{{ $kela->formatted_price }}</p>
                        <p class="text-xs text-slate-500">Harga</p>
                    </div>
                </div>
            </div>

            {{-- Daftar Siswa --}}
            <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-6 sm:p-8">
                <h2 class="text-base font-extrabold text-slate-900 mb-4">Daftar Siswa yang Terdaftar ({{ $kela->enrollments->count() }})</h2>
                <div class="space-y-2">
                    @forelse ($kela->enrollments->take(15) as $enrollment)
                        <div class="p-3 rounded-xl bg-slate-50 border border-slate-100 flex items-center justify-between gap-4 text-sm">
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 rounded-full bg-blue-100 text-blue-700 flex items-center justify-center font-bold text-xs flex-shrink-0">
                                    {{ strtoupper(substr($enrollment->user->name ?? 'S', 0, 1)) }}
                                </div>
                                <div>
                                    <p class="font-bold text-slate-900 text-xs">{{ $enrollment->user->name ?? 'Siswa Tidak Ditemukan' }}</p>
                                    <p class="text-[11px] text-slate-400">{{ $enrollment->user->email ?? '' }}</p>
                                </div>
                            </div>
                            <span class="px-2 py-0.5 rounded-full text-[10px] font-bold
                                {{ $enrollment->status === 'active' ? 'bg-emerald-100 text-emerald-700' : ($enrollment->status === 'completed' ? 'bg-blue-100 text-blue-700' : 'bg-amber-100 text-amber-700') }}">
                                {{ ucfirst($enrollment->status) }}
                            </span>
                        </div>
                    @empty
                        <p class="text-sm text-slate-400 py-4 text-center">Belum ada siswa yang mendaftar.</p>
                    @endforelse
                    @if($kela->enrollments->count() > 15)
                        <p class="text-xs text-center text-slate-400 pt-2">+{{ $kela->enrollments->count() - 15 }} siswa lainnya...</p>
                    @endif
                </div>
            </div>

        </div>
    </div>

</x-layout.app>
