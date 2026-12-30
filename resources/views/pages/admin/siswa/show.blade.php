<x-layout.app title="Detail Siswa - Admin Panel">

    <div class="bg-slate-50 min-h-screen py-8">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            {{-- Breadcrumb --}}
            <div class="flex items-center gap-2 text-xs text-slate-500">
                <a href="{{ route('dashboard') }}" class="hover:text-blue-600">Dashboard</a>
                <span>/</span>
                <a href="{{ route('admin.siswa.index') }}" class="hover:text-blue-600">Kelola Siswa</a>
                <span>/</span>
                <span class="text-slate-700 font-semibold">{{ $siswa->name }}</span>
            </div>

            {{-- Profile Card --}}
            <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-6 sm:p-8">
                <div class="flex flex-col sm:flex-row items-start sm:items-center gap-5">
                    <div class="w-16 h-16 rounded-full bg-gradient-to-br from-blue-500 to-indigo-600 text-white flex items-center justify-center font-extrabold text-2xl flex-shrink-0">
                        {{ strtoupper(substr($siswa->name, 0, 1)) }}
                    </div>
                    <div class="flex-1">
                        <h1 class="text-xl font-extrabold text-slate-900">{{ $siswa->name }}</h1>
                        <p class="text-sm text-slate-500">{{ $siswa->email }}</p>
                        <div class="flex flex-wrap gap-2 mt-2">
                            <span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-blue-100 text-blue-700">Siswa</span>
                            <span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-emerald-100 text-emerald-700">{{ $siswa->enrollments->count() }} Kelas Aktif</span>
                        </div>
                    </div>
                    <div class="flex gap-2">
                        <a href="{{ route('admin.siswa.edit', $siswa) }}"
                           id="btn-edit-siswa-detail"
                           class="px-4 py-2 rounded-xl bg-amber-500 hover:bg-amber-600 text-white font-bold text-xs shadow-sm transition">
                            Edit Data
                        </a>
                        <form method="POST" action="{{ route('admin.siswa.destroy', $siswa) }}"
                              onsubmit="return confirm('Hapus siswa ini? Tindakan tidak bisa dibatalkan.')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" id="btn-hapus-siswa-detail"
                                    class="px-4 py-2 rounded-xl bg-red-500 hover:bg-red-600 text-white font-bold text-xs shadow-sm transition">
                                Hapus
                            </button>
                        </form>
                    </div>
                </div>

                <div class="mt-6 grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
                    <div>
                        <p class="text-xs text-slate-400 font-semibold uppercase tracking-wider mb-1">Nomor Telepon</p>
                        <p class="font-semibold text-slate-700">{{ $siswa->phone ?? '–' }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-slate-400 font-semibold uppercase tracking-wider mb-1">Bergabung Sejak</p>
                        <p class="font-semibold text-slate-700">{{ $siswa->created_at->format('d F Y') }}</p>
                    </div>
                    @if($siswa->bio)
                    <div class="sm:col-span-2">
                        <p class="text-xs text-slate-400 font-semibold uppercase tracking-wider mb-1">Bio</p>
                        <p class="font-semibold text-slate-700">{{ $siswa->bio }}</p>
                    </div>
                    @endif
                </div>
            </div>

            {{-- Kelas yang Diikuti --}}
            <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-6 sm:p-8">
                <h2 class="text-base font-extrabold text-slate-900 mb-4">Program Kelas yang Diikuti</h2>
                <div class="space-y-3">
                    @forelse ($siswa->enrollments as $enrollment)
                        @if ($enrollment->course)
                            <div class="p-4 rounded-xl bg-slate-50 border border-slate-100 flex items-center justify-between gap-4">
                                <div>
                                    <span class="text-xs font-bold text-blue-600 bg-blue-50 px-2 py-0.5 rounded">{{ $enrollment->course->category->name ?? 'Program' }}</span>
                                    <p class="font-bold text-slate-900 mt-1 text-sm">{{ $enrollment->course->title }}</p>
                                    <p class="text-xs text-slate-400">Tutor: {{ $enrollment->course->teacher->name ?? 'Master Tutor' }}</p>
                                </div>
                                <span class="px-3 py-1 rounded-full text-xs font-bold
                                    {{ $enrollment->status === 'active' ? 'bg-emerald-100 text-emerald-700' : ($enrollment->status === 'completed' ? 'bg-blue-100 text-blue-700' : 'bg-amber-100 text-amber-700') }}">
                                    {{ ucfirst($enrollment->status) }}
                                </span>
                            </div>
                        @endif
                    @empty
                        <p class="text-sm text-slate-400 py-4 text-center">Belum mengikuti kelas manapun.</p>
                    @endforelse
                </div>
            </div>

        </div>
    </div>

</x-layout.app>
