<x-layout.app title="Kelola Guru & Tutor - Admin Panel">

    <div class="bg-slate-50 min-h-screen py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            {{-- Header --}}
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div>
                    <div class="flex items-center gap-2 text-xs text-slate-500 mb-1">
                        <a href="{{ route('dashboard') }}" class="hover:text-blue-600">Dashboard</a>
                        <span>/</span>
                        <span class="text-slate-700 font-semibold">Kelola Guru & Tutor</span>
                    </div>
                    <h1 class="text-2xl font-extrabold text-slate-900">Manajemen Guru & Tutor</h1>
                    <p class="text-sm text-slate-500 mt-0.5">Total <span class="font-bold text-amber-600">{{ $totalGuru }}</span> tutor terdaftar</p>
                </div>
                <a href="{{ route('admin.guru.create') }}"
                   id="btn-tambah-guru"
                   class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-amber-500 hover:bg-amber-600 text-white font-bold text-sm shadow-md shadow-amber-500/25 transition active:scale-95">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                    Tambah Guru / Tutor
                </a>
            </div>

            {{-- Search --}}
            <div class="bg-white rounded-2xl p-4 border border-slate-100 shadow-sm">
                <form method="GET" action="{{ route('admin.guru.index') }}" class="flex gap-3">
                    <div class="flex-1 relative">
                        <svg class="absolute left-3.5 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                        <input type="text" name="search" value="{{ $search }}"
                               placeholder="Cari nama, spesialisasi, atau universitas..."
                               class="w-full pl-10 pr-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 focus:bg-white focus:border-amber-400 focus:ring-2 focus:ring-amber-100 text-sm transition">
                    </div>
                    <button type="submit" id="btn-cari-guru"
                            class="px-5 py-2.5 rounded-xl bg-amber-500 hover:bg-amber-600 text-white font-bold text-sm shadow-sm transition">
                        Cari
                    </button>
                    @if($search)
                        <a href="{{ route('admin.guru.index') }}"
                           class="px-4 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold text-sm transition">
                            Reset
                        </a>
                    @endif
                </form>
            </div>

            <x-alert />

            {{-- Guru Grid --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
                @forelse ($guru as $g)
                    <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-5 flex flex-col justify-between hover:shadow-md transition">
                        <div class="flex items-start gap-4">
                            <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-amber-400 to-orange-500 text-white flex items-center justify-center font-extrabold text-xl flex-shrink-0">
                                {{ strtoupper(substr($g->name, 0, 1)) }}
                            </div>
                            <div class="flex-1 min-w-0">
                                <h3 class="font-extrabold text-slate-900 text-sm truncate">{{ $g->name }}</h3>
                                <p class="text-xs text-amber-700 font-semibold">{{ $g->title }}</p>
                                <p class="text-xs text-slate-500 mt-0.5 truncate">{{ $g->specialty }}</p>
                                <p class="text-xs text-slate-400 truncate">{{ $g->university }}</p>
                            </div>
                        </div>

                        <div class="flex items-center justify-between mt-4 pt-3 border-t border-slate-100">
                            <div class="flex items-center gap-3 text-xs text-slate-500">
                                <span class="flex items-center gap-1">
                                    <svg class="w-3.5 h-3.5 text-amber-400" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                                    {{ number_format($g->rating, 1) }}
                                </span>
                                <span>{{ $g->courses_count }} kelas</span>
                                <span>{{ $g->experience_years }} thn</span>
                            </div>
                            @if($g->is_featured)
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-amber-100 text-amber-700">Featured</span>
                            @endif
                        </div>

                        <div class="flex gap-2 mt-3">
                            <a href="{{ route('admin.guru.show', $g) }}"
                               id="btn-lihat-guru-{{ $g->id }}"
                               class="flex-1 py-2 rounded-xl text-center text-xs font-bold bg-slate-100 hover:bg-slate-200 text-slate-700 transition">
                                Detail
                            </a>
                            <a href="{{ route('admin.guru.edit', $g) }}"
                               id="btn-edit-guru-{{ $g->id }}"
                               class="flex-1 py-2 rounded-xl text-center text-xs font-bold bg-amber-50 hover:bg-amber-100 text-amber-700 transition">
                                Edit
                            </a>
                            <form method="POST" action="{{ route('admin.guru.destroy', $g) }}"
                                  onsubmit="return confirm('Hapus profil guru {{ addslashes($g->name) }}?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" id="btn-hapus-guru-{{ $g->id }}"
                                        class="py-2 px-3 rounded-xl bg-red-50 hover:bg-red-100 text-red-600 transition">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                </button>
                            </form>
                        </div>
                    </div>
                @empty
                    <div class="col-span-3 py-16 text-center text-slate-400">
                        <svg class="w-12 h-12 mx-auto mb-3 text-slate-200" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                        <p class="font-semibold text-sm">Belum ada data guru / tutor</p>
                        <p class="text-xs mt-1">@if($search) Tidak ditemukan hasil untuk "{{ $search }}" @else Tambahkan tutor pertama @endif</p>
                    </div>
                @endforelse
            </div>

            {{-- Pagination --}}
            @if ($guru->hasPages())
                <div>{{ $guru->links() }}</div>
            @endif

        </div>
    </div>

</x-layout.app>
