<x-layout.app title="Edit Guru - Admin Panel">

    <div class="bg-slate-50 min-h-screen py-8">
        <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8">

            <div class="flex items-center gap-2 text-xs text-slate-500 mb-4">
                <a href="{{ route('dashboard') }}" class="hover:text-blue-600">Dashboard</a>
                <span>/</span>
                <a href="{{ route('admin.guru.index') }}" class="hover:text-blue-600">Kelola Guru</a>
                <span>/</span>
                <span class="text-slate-700 font-semibold">Edit</span>
            </div>

            <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-6 sm:p-8">
                <div class="flex items-center gap-4 mb-6">
                    <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-amber-400 to-orange-500 text-white flex items-center justify-center font-extrabold text-lg">
                        {{ strtoupper(substr($guru->name, 0, 1)) }}
                    </div>
                    <div>
                        <h1 class="text-xl font-extrabold text-slate-900">Edit Profil Guru</h1>
                        <p class="text-sm text-slate-500">{{ $guru->specialty }}</p>
                    </div>
                </div>

                <x-alert />

                <form method="POST" action="{{ route('admin.guru.update', $guru) }}" class="space-y-5">
                    @csrf
                    @method('PUT')

                    {{-- Nama --}}
                    <div>
                        <label for="name" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                            Nama Lengkap <span class="text-red-500">*</span>
                        </label>
                        <input type="text" id="name" name="name" value="{{ old('name', $guru->name) }}" required
                               class="w-full px-4 py-3 rounded-xl bg-slate-50 border @error('name') border-red-400 @else border-slate-200 @enderror focus:bg-white focus:border-amber-400 focus:ring-4 focus:ring-amber-50 text-sm transition">
                        @error('name') <p class="text-xs text-red-600 font-semibold mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="title" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                            Gelar / Titel <span class="text-red-500">*</span>
                        </label>
                        <input type="text" id="title" name="title" value="{{ old('title', $guru->title) }}" required
                               class="w-full px-4 py-3 rounded-xl bg-slate-50 border @error('title') border-red-400 @else border-slate-200 @enderror focus:bg-white focus:border-amber-400 focus:ring-4 focus:ring-amber-50 text-sm transition">
                        @error('title') <p class="text-xs text-red-600 font-semibold mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="specialty" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                                Spesialisasi <span class="text-red-500">*</span>
                            </label>
                            <input type="text" id="specialty" name="specialty" value="{{ old('specialty', $guru->specialty) }}" required
                                   class="w-full px-4 py-3 rounded-xl bg-slate-50 border @error('specialty') border-red-400 @else border-slate-200 @enderror focus:bg-white focus:border-amber-400 focus:ring-4 focus:ring-amber-50 text-sm transition">
                            @error('specialty') <p class="text-xs text-red-600 font-semibold mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label for="university" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                                Universitas <span class="text-red-500">*</span>
                            </label>
                            <input type="text" id="university" name="university" value="{{ old('university', $guru->university) }}" required
                                   class="w-full px-4 py-3 rounded-xl bg-slate-50 border @error('university') border-red-400 @else border-slate-200 @enderror focus:bg-white focus:border-amber-400 focus:ring-4 focus:ring-amber-50 text-sm transition">
                            @error('university') <p class="text-xs text-red-600 font-semibold mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label for="rating" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                                Rating (1-5) <span class="text-red-500">*</span>
                            </label>
                            <input type="number" id="rating" name="rating" value="{{ old('rating', $guru->rating) }}" required
                                   min="1" max="5" step="0.01"
                                   class="w-full px-4 py-3 rounded-xl bg-slate-50 border @error('rating') border-red-400 @else border-slate-200 @enderror focus:bg-white focus:border-amber-400 focus:ring-4 focus:ring-amber-50 text-sm transition">
                        </div>

                        <div>
                            <label for="experience_years" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                                Pengalaman (Tahun) <span class="text-red-500">*</span>
                            </label>
                            <input type="number" id="experience_years" name="experience_years" value="{{ old('experience_years', $guru->experience_years) }}" required
                                   min="1"
                                   class="w-full px-4 py-3 rounded-xl bg-slate-50 border @error('experience_years') border-red-400 @else border-slate-200 @enderror focus:bg-white focus:border-amber-400 focus:ring-4 focus:ring-amber-50 text-sm transition">
                        </div>
                    </div>

                    <div>
                        <label for="bio" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                            Bio <span class="text-red-500">*</span>
                        </label>
                        <textarea id="bio" name="bio" rows="4" required
                                  class="w-full px-4 py-3 rounded-xl bg-slate-50 border @error('bio') border-red-400 @else border-slate-200 @enderror focus:bg-white focus:border-amber-400 focus:ring-4 focus:ring-amber-50 text-sm transition resize-none">{{ old('bio', $guru->bio) }}</textarea>
                        @error('bio') <p class="text-xs text-red-600 font-semibold mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div class="flex items-center gap-3 p-4 rounded-xl bg-slate-50 border border-slate-200">
                        <input type="hidden" name="is_featured" value="0">
                        <input type="checkbox" id="is_featured" name="is_featured" value="1"
                               {{ old('is_featured', $guru->is_featured) ? 'checked' : '' }}
                               class="w-4 h-4 rounded text-amber-500 border-slate-300 focus:ring-amber-400">
                        <label for="is_featured" class="text-sm font-semibold text-slate-700 cursor-pointer">
                            Tampilkan sebagai <span class="text-amber-600">Tutor Unggulan</span>
                        </label>
                    </div>

                    <div class="flex gap-3 pt-2">
                        <button type="submit" id="btn-update-guru"
                                class="flex-1 py-3 rounded-xl bg-amber-500 hover:bg-amber-600 text-white font-bold text-sm shadow-md shadow-amber-500/25 transition active:scale-95">
                            Perbarui Profil Guru
                        </button>
                        <a href="{{ route('admin.guru.index') }}"
                           class="px-5 py-3 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-sm transition">
                            Batal
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>

</x-layout.app>
