<x-layout.app title="Kelola Program Kelas - Admin Panel">

    <div class="bg-slate-50 min-h-screen py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            {{-- Header --}}
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div>
                    <div class="flex items-center gap-2 text-xs text-slate-500 mb-1">
                        <a href="{{ route('dashboard') }}" class="hover:text-blue-600">Dashboard</a>
                        <span>/</span>
                        <span class="text-slate-700 font-semibold">Kelola Program Kelas</span>
                    </div>
                    <h1 class="text-2xl font-extrabold text-slate-900">Manajemen Program & Kelas</h1>
                    <p class="text-sm text-slate-500 mt-0.5">Total <span class="font-bold text-purple-600">{{ $totalCourses }}</span> program kelas</p>
                </div>
                <a href="{{ route('admin.kelas.create') }}"
                   id="btn-tambah-kelas"
                   class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-purple-600 hover:bg-purple-700 text-white font-bold text-sm shadow-md shadow-purple-500/25 transition active:scale-95">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                    Tambah Program Kelas
                </a>
            </div>

            {{-- Filter --}}
            <div class="bg-white rounded-2xl p-4 border border-slate-100 shadow-sm">
                <form method="GET" action="{{ route('admin.kelas.index') }}" class="flex flex-col sm:flex-row gap-3">
                    <div class="flex-1 relative">
                        <svg class="absolute left-3.5 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                        <input type="text" name="search" value="{{ $search }}"
                               placeholder="Cari judul program kelas..."
                               class="w-full pl-10 pr-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 focus:bg-white focus:border-purple-400 focus:ring-2 focus:ring-purple-100 text-sm transition">
                    </div>
                    <select name="category" class="px-3 py-2.5 rounded-xl bg-slate-50 border border-slate-200 focus:border-purple-400 text-sm text-slate-700 min-w-[180px]">
                        <option value="">Semua Kategori</option>
                        @foreach ($categories as $cat)
                            <option value="{{ $cat->id }}" {{ $category == $cat->id ? 'selected' : '' }}>
                                {{ $cat->name }}
                            </option>
                        @endforeach
                    </select>
                    <button type="submit" id="btn-filter-kelas"
                            class="px-5 py-2.5 rounded-xl bg-purple-600 hover:bg-purple-700 text-white font-bold text-sm shadow-sm transition">
                        Filter
                    </button>
                    @if($search || $category)
                        <a href="{{ route('admin.kelas.index') }}"
                           class="px-4 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold text-sm transition">
                            Reset
                        </a>
                    @endif
                </form>
            </div>

            <x-alert />

            {{-- Data Table --}}
            <div class="bg-white rounded-2xl border border-slate-100 shadow-sm overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead>
                            <tr class="bg-slate-50 border-b border-slate-100">
                                <th class="text-left px-5 py-3.5 text-xs font-bold text-slate-500 uppercase tracking-wider w-8">#</th>
                                <th class="text-left px-5 py-3.5 text-xs font-bold text-slate-500 uppercase tracking-wider">Program Kelas</th>
                                <th class="text-left px-5 py-3.5 text-xs font-bold text-slate-500 uppercase tracking-wider hidden md:table-cell">Kategori / Tutor</th>
                                <th class="text-left px-5 py-3.5 text-xs font-bold text-slate-500 uppercase tracking-wider hidden lg:table-cell">Harga</th>
                                <th class="text-left px-5 py-3.5 text-xs font-bold text-slate-500 uppercase tracking-wider hidden sm:table-cell">Pendaftar</th>
                                <th class="text-left px-5 py-3.5 text-xs font-bold text-slate-500 uppercase tracking-wider hidden lg:table-cell">Status</th>
                                <th class="text-right px-5 py-3.5 text-xs font-bold text-slate-500 uppercase tracking-wider">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse ($courses as $course)
                                <tr class="hover:bg-slate-50/60 transition">
                                    <td class="px-5 py-4 text-slate-400 text-xs">{{ $courses->firstItem() + $loop->index }}</td>
                                    <td class="px-5 py-4">
                                        <p class="font-bold text-slate-900 max-w-xs truncate">{{ $course->title }}</p>
                                        <p class="text-xs text-slate-400">{{ $course->level }} • {{ $course->duration }}</p>
                                    </td>
                                    <td class="px-5 py-4 hidden md:table-cell">
                                        <p class="text-xs font-bold text-purple-700">{{ $course->category->name ?? '–' }}</p>
                                        <p class="text-xs text-slate-500">{{ $course->teacher->name ?? '–' }}</p>
                                    </td>
                                    <td class="px-5 py-4 hidden lg:table-cell">
                                        <span class="font-bold text-slate-800">
                                            {{ $course->price <= 0 ? 'Gratis' : 'Rp ' . number_format($course->price, 0, ',', '.') }}
                                        </span>
                                    </td>
                                    <td class="px-5 py-4 hidden sm:table-cell">
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold bg-purple-50 text-purple-700">
                                            {{ $course->enrollments_count }} Siswa
                                        </span>
                                    </td>
                                    <td class="px-5 py-4 hidden lg:table-cell">
                                        @if($course->is_published)
                                            <span class="px-2 py-0.5 rounded-full text-xs font-bold bg-emerald-100 text-emerald-700">Aktif</span>
                                        @else
                                            <span class="px-2 py-0.5 rounded-full text-xs font-bold bg-slate-100 text-slate-500">Draft</span>
                                        @endif
                                    </td>
                                    <td class="px-5 py-4">
                                        <div class="flex items-center justify-end gap-2">
                                            <a href="{{ route('admin.kelas.show', $course) }}"
                                               id="btn-lihat-kelas-{{ $course->id }}"
                                               class="p-2 rounded-lg bg-slate-100 hover:bg-purple-100 text-slate-600 hover:text-purple-700 transition" title="Detail">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                            </a>
                                            <a href="{{ route('admin.kelas.edit', $course) }}"
                                               id="btn-edit-kelas-{{ $course->id }}"
                                               class="p-2 rounded-lg bg-amber-50 hover:bg-amber-100 text-amber-600 hover:text-amber-700 transition" title="Edit">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                            </a>
                                            <form method="POST" action="{{ route('admin.kelas.destroy', $course) }}"
                                                  onsubmit="return confirm('Hapus program kelas {{ addslashes($course->title) }}? Semua data pendaftaran juga akan terhapus.')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" id="btn-hapus-kelas-{{ $course->id }}"
                                                        class="p-2 rounded-lg bg-red-50 hover:bg-red-100 text-red-600 hover:text-red-700 transition" title="Hapus">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="px-5 py-16 text-center text-slate-400">
                                        <svg class="w-12 h-12 mx-auto mb-3 text-slate-200" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                                        <p class="font-semibold text-sm">Belum ada program kelas</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                @if ($courses->hasPages())
                    <div class="px-5 py-4 border-t border-slate-100">{{ $courses->links() }}</div>
                @endif
            </div>

        </div>
    </div>

</x-layout.app>
