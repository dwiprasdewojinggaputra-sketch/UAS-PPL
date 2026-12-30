<x-layout.app title="Tambah Program Kelas - Admin Panel">

    <div class="bg-slate-50 min-h-screen py-8">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">

            <div class="flex items-center gap-2 text-xs text-slate-500 mb-4">
                <a href="{{ route('dashboard') }}" class="hover:text-blue-600">Dashboard</a>
                <span>/</span>
                <a href="{{ route('admin.kelas.index') }}" class="hover:text-blue-600">Kelola Kelas</a>
                <span>/</span>
                <span class="text-slate-700 font-semibold">Tambah Baru</span>
            </div>

            <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-6 sm:p-8">
                <div class="mb-6">
                    <h1 class="text-xl font-extrabold text-slate-900">Tambah Program Kelas Baru</h1>
                    <p class="text-sm text-slate-500 mt-1">Isi detail program kelas yang akan ditampilkan ke siswa</p>
                </div>

                <x-alert />

                <form method="POST" action="{{ route('admin.kelas.store') }}" class="space-y-5">
                    @csrf

                    {{-- Judul --}}
                    <div>
                        <label for="title" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                            Judul Program Kelas <span class="text-red-500">*</span>
                        </label>
                        <input type="text" id="title" name="title" value="{{ old('title') }}" required
                               placeholder="Contoh: Intensif UTBK Matematika & Fisika - Kelas A"
                               class="w-full px-4 py-3 rounded-xl bg-slate-50 border @error('title') border-red-400 @else border-slate-200 @enderror focus:bg-white focus:border-purple-500 focus:ring-4 focus:ring-purple-100 text-sm transition">
                        @error('title') <p class="text-xs text-red-600 font-semibold mt-1">{{ $message }}</p> @enderror
                    </div>

                    {{-- Kategori & Tutor --}}
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="category_id" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                                Kategori <span class="text-red-500">*</span>
                            </label>
                            <select id="category_id" name="category_id" required
                                    class="w-full px-4 py-3 rounded-xl bg-slate-50 border @error('category_id') border-red-400 @else border-slate-200 @enderror focus:bg-white focus:border-purple-500 focus:ring-4 focus:ring-purple-100 text-sm transition">
                                <option value="">-- Pilih Kategori --</option>
                                @foreach ($categories as $cat)
                                    <option value="{{ $cat->id }}" {{ old('category_id') == $cat->id ? 'selected' : '' }}>
                                        {{ $cat->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('category_id') <p class="text-xs text-red-600 font-semibold mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label for="teacher_id" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                                Guru / Tutor <span class="text-red-500">*</span>
                            </label>
                            <select id="teacher_id" name="teacher_id" required
                                    class="w-full px-4 py-3 rounded-xl bg-slate-50 border @error('teacher_id') border-red-400 @else border-slate-200 @enderror focus:bg-white focus:border-purple-500 focus:ring-4 focus:ring-purple-100 text-sm transition">
                                <option value="">-- Pilih Tutor --</option>
                                @foreach ($teachers as $teacher)
                                    <option value="{{ $teacher->id }}" {{ old('teacher_id') == $teacher->id ? 'selected' : '' }}>
                                        {{ $teacher->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('teacher_id') <p class="text-xs text-red-600 font-semibold mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label for="level" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                                Jenjang <span class="text-red-500">*</span>
                            </label>
                            <select id="level" name="level" required
                                    class="w-full px-4 py-3 rounded-xl bg-slate-50 border @error('level') border-red-400 @else border-slate-200 @enderror focus:bg-white focus:border-purple-500 focus:ring-4 focus:ring-purple-100 text-sm transition">
                                <option value="">-- Pilih Jenjang --</option>
                                @foreach (['SD', 'SMP', 'SMA', 'UTBK/SNBT', 'Kedinasan', 'Umum'] as $lvl)
                                    <option value="{{ $lvl }}" {{ old('level') === $lvl ? 'selected' : '' }}>{{ $lvl }}</option>
                                @endforeach
                            </select>
                            @error('level') <p class="text-xs text-red-600 font-semibold mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label for="duration" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                                Durasi <span class="text-red-500">*</span>
                            </label>
                            <input type="text" id="duration" name="duration" value="{{ old('duration', '3 Bulan') }}" required
                                   placeholder="3 Bulan (24 Sesi)"
                                   class="w-full px-4 py-3 rounded-xl bg-slate-50 border border-slate-200 focus:bg-white focus:border-purple-500 focus:ring-4 focus:ring-purple-100 text-sm transition">
                        </div>

                        <div>
                            <label for="total_sessions" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                                Total Sesi <span class="text-red-500">*</span>
                            </label>
                            <input type="number" id="total_sessions" name="total_sessions" value="{{ old('total_sessions', 24) }}" required min="1"
                                   class="w-full px-4 py-3 rounded-xl bg-slate-50 border border-slate-200 focus:bg-white focus:border-purple-500 focus:ring-4 focus:ring-purple-100 text-sm transition">
                        </div>

                        <div>
                            <label for="price" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                                Harga (Rp) <span class="text-red-500">*</span>
                            </label>
                            <input type="number" id="price" name="price" value="{{ old('price', 0) }}" required min="0"
                                   placeholder="0 untuk Gratis"
                                   class="w-full px-4 py-3 rounded-xl bg-slate-50 border @error('price') border-red-400 @else border-slate-200 @enderror focus:bg-white focus:border-purple-500 focus:ring-4 focus:ring-purple-100 text-sm transition">
                            @error('price') <p class="text-xs text-red-600 font-semibold mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label for="discount_price" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                                Harga Diskon (Rp)
                            </label>
                            <input type="number" id="discount_price" name="discount_price" value="{{ old('discount_price') }}" min="0"
                                   placeholder="Kosongkan jika tidak ada"
                                   class="w-full px-4 py-3 rounded-xl bg-slate-50 border border-slate-200 focus:bg-white focus:border-purple-500 focus:ring-4 focus:ring-purple-100 text-sm transition">
                        </div>
                    </div>

                    {{-- Deskripsi Singkat --}}
                    <div>
                        <label for="short_description" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                            Deskripsi Singkat <span class="text-red-500">*</span>
                        </label>
                        <input type="text" id="short_description" name="short_description" value="{{ old('short_description') }}" required
                               placeholder="Ringkasan 1-2 kalimat tentang program ini"
                               class="w-full px-4 py-3 rounded-xl bg-slate-50 border @error('short_description') border-red-400 @else border-slate-200 @enderror focus:bg-white focus:border-purple-500 focus:ring-4 focus:ring-purple-100 text-sm transition">
                        @error('short_description') <p class="text-xs text-red-600 font-semibold mt-1">{{ $message }}</p> @enderror
                    </div>

                    {{-- Deskripsi Panjang --}}
                    <div>
                        <label for="description" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                            Deskripsi Lengkap <span class="text-red-500">*</span>
                        </label>
                        <textarea id="description" name="description" rows="5" required
                                  placeholder="Jelaskan secara lengkap isi program, manfaat, dan keunggulannya..."
                                  class="w-full px-4 py-3 rounded-xl bg-slate-50 border @error('description') border-red-400 @else border-slate-200 @enderror focus:bg-white focus:border-purple-500 focus:ring-4 focus:ring-purple-100 text-sm transition resize-y">{{ old('description') }}</textarea>
                        @error('description') <p class="text-xs text-red-600 font-semibold mt-1">{{ $message }}</p> @enderror
                    </div>

                    {{-- Toggle Status --}}
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div class="flex items-center gap-3 p-4 rounded-xl bg-slate-50 border border-slate-200">
                            <input type="hidden" name="is_published" value="0">
                            <input type="checkbox" id="is_published" name="is_published" value="1"
                                   {{ old('is_published', true) ? 'checked' : '' }}
                                   class="w-4 h-4 rounded text-purple-600 border-slate-300 focus:ring-purple-400">
                            <label for="is_published" class="text-sm font-semibold text-slate-700 cursor-pointer">
                                <span class="text-purple-600">Publikasikan</span> ke katalog
                            </label>
                        </div>
                        <div class="flex items-center gap-3 p-4 rounded-xl bg-slate-50 border border-slate-200">
                            <input type="hidden" name="is_popular" value="0">
                            <input type="checkbox" id="is_popular" name="is_popular" value="1"
                                   {{ old('is_popular') ? 'checked' : '' }}
                                   class="w-4 h-4 rounded text-amber-500 border-slate-300 focus:ring-amber-400">
                            <label for="is_popular" class="text-sm font-semibold text-slate-700 cursor-pointer">
                                Tandai sebagai <span class="text-amber-600">Program Populer</span>
                            </label>
                        </div>
                    </div>

                    {{-- Buttons --}}
                    <div class="flex gap-3 pt-2">
                        <button type="submit" id="btn-simpan-kelas"
                                class="flex-1 py-3 rounded-xl bg-purple-600 hover:bg-purple-700 text-white font-bold text-sm shadow-md shadow-purple-500/25 transition active:scale-95">
                            Simpan Program Kelas
                        </button>
                        <a href="{{ route('admin.kelas.index') }}"
                           class="px-5 py-3 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-sm transition">
                            Batal
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>

</x-layout.app>
