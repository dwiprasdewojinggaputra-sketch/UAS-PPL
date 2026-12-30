<x-layout.app title="Tambah Guru / Tutor - Admin Panel">

    <div class="bg-slate-50 min-h-screen py-8">
        <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8">

            <div class="flex items-center gap-2 text-xs text-slate-500 mb-4">
                <a href="{{ route('dashboard') }}" class="hover:text-blue-600">Dashboard</a>
                <span>/</span>
                <a href="{{ route('admin.guru.index') }}" class="hover:text-blue-600">Kelola Guru</a>
                <span>/</span>
                <span class="text-slate-700 font-semibold">Tambah Baru</span>
            </div>

            <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-6 sm:p-8">
                <div class="mb-6">
                    <h1 class="text-xl font-extrabold text-slate-900">Tambah Profil Guru / Tutor</h1>
                    <p class="text-sm text-slate-500 mt-1">Lengkapi data profil pengajar baru</p>
                </div>

                <x-alert />

                <form method="POST" action="{{ route('admin.guru.store') }}" class="space-y-5">
                    @csrf

                    {{-- Nama --}}
                    <div>
                        <label for="name" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                            Nama Lengkap <span class="text-red-500">*</span>
                        </label>
                        <input type="text" id="name" name="name" value="{{ old('name') }}" required
                               placeholder="Dr. Hendra Gunawan, M.Pd."
                               class="w-full px-4 py-3 rounded-xl bg-slate-50 border @error('name') border-red-400 @else border-slate-200 @enderror focus:bg-white focus:border-amber-400 focus:ring-4 focus:ring-amber-50 text-sm transition">
                        @error('name') <p class="text-xs text-red-600 font-semibold mt-1">{{ $message }}</p> @enderror
                    </div>

                    {{-- Gelar --}}
                    <div>
                        <label for="title" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                            Gelar / Titel <span class="text-red-500">*</span>
                        </label>
                        <input type="text" id="title" name="title" value="{{ old('title') }}" required
                               placeholder="S.Pd., M.Si."
                               class="w-full px-4 py-3 rounded-xl bg-slate-50 border @error('title') border-red-400 @else border-slate-200 @enderror focus:bg-white focus:border-amber-400 focus:ring-4 focus:ring-amber-50 text-sm transition">
                        @error('title') <p class="text-xs text-red-600 font-semibold mt-1">{{ $message }}</p> @enderror
                    </div>

                    {{-- Grid --}}
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        {{-- Spesialisasi --}}
                        <div>
                            <label for="specialty" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                                Spesialisasi <span class="text-red-500">*</span>
                            </label>
                            <input type="text" id="specialty" name="specialty" value="{{ old('specialty') }}" required
                                   placeholder="Matematika & Fisika"
                                   class="w-full px-4 py-3 rounded-xl bg-slate-50 border @error('specialty') border-red-400 @else border-slate-200 @enderror focus:bg-white focus:border-amber-400 focus:ring-4 focus:ring-amber-50 text-sm transition">
                            @error('specialty') <p class="text-xs text-red-600 font-semibold mt-1">{{ $message }}</p> @enderror
                        </div>

                        {{-- Universitas --}}
                        <div>
                            <label for="university" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                                Universitas <span class="text-red-500">*</span>
                            </label>
                            <input type="text" id="university" name="university" value="{{ old('university') }}" required
                                   placeholder="Alumni ITB & UI"
                                   class="w-full px-4 py-3 rounded-xl bg-slate-50 border @error('university') border-red-400 @else border-slate-200 @enderror focus:bg-white focus:border-amber-400 focus:ring-4 focus:ring-amber-50 text-sm transition">
                            @error('university') <p class="text-xs text-red-600 font-semibold mt-1">{{ $message }}</p> @enderror
                        </div>

                        {{-- Rating --}}
                        <div>
                            <label for="rating" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                                Rating (1-5) <span class="text-red-500">*</span>
                            </label>
                            <input type="number" id="rating" name="rating" value="{{ old('rating', '4.90') }}" required
                                   min="1" max="5" step="0.01"
                                   class="w-full px-4 py-3 rounded-xl bg-slate-50 border @error('rating') border-red-400 @else border-slate-200 @enderror focus:bg-white focus:border-amber-400 focus:ring-4 focus:ring-amber-50 text-sm transition">
                            @error('rating') <p class="text-xs text-red-600 font-semibold mt-1">{{ $message }}</p> @enderror
                        </div>

                        {{-- Pengalaman --}}
                        <div>
                            <label for="experience_years" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                                Pengalaman (Tahun) <span class="text-red-500">*</span>
                            </label>
                            <input type="number" id="experience_years" name="experience_years" value="{{ old('experience_years', 5) }}" required
                                   min="1"
                                   class="w-full px-4 py-3 rounded-xl bg-slate-50 border @error('experience_years') border-red-400 @else border-slate-200 @enderror focus:bg-white focus:border-amber-400 focus:ring-4 focus:ring-amber-50 text-sm transition">
                            @error('experience_years') <p class="text-xs text-red-600 font-semibold mt-1">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    {{-- Bio --}}
                    <div>
                        <label for="bio" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                            Bio <span class="text-red-500">*</span>
                        </label>
                        <textarea id="bio" name="bio" rows="4" required
                                  placeholder="Tuliskan latar belakang dan pengalaman mengajar..."
                                  class="w-full px-4 py-3 rounded-xl bg-slate-50 border @error('bio') border-red-400 @else border-slate-200 @enderror focus:bg-white focus:border-amber-400 focus:ring-4 focus:ring-amber-50 text-sm transition resize-none">{{ old('bio') }}</textarea>
                        @error('bio') <p class="text-xs text-red-600 font-semibold mt-1">{{ $message }}</p> @enderror
                    </div>

                    {{-- Is Featured --}}
                    <div class="flex items-center gap-3 p-4 rounded-xl bg-slate-50 border border-slate-200">
                        <input type="hidden" name="is_featured" value="0">
                        <input type="checkbox" id="is_featured" name="is_featured" value="1"
                               {{ old('is_featured', true) ? 'checked' : '' }}
                               class="w-4 h-4 rounded text-amber-500 border-slate-300 focus:ring-amber-400">
                        <label for="is_featured" class="text-sm font-semibold text-slate-700 cursor-pointer">
                            Tampilkan sebagai <span class="text-amber-600">Tutor Unggulan</span> di halaman publik
                        </label>
                    </div>

                    {{-- Opsi akun login --}}
                    <div x-data="{ createAccount: {{ old('create_account') ? 'true' : 'false' }} }" class="p-4 rounded-xl bg-blue-50 border border-blue-200 space-y-3">
                        <div class="flex items-center gap-3">
                            <input type="hidden" name="create_account" value="0">
                            <input type="checkbox" id="create_account" name="create_account" value="1"
                                   x-model="createAccount"
                                   {{ old('create_account') ? 'checked' : '' }}
                                   class="w-4 h-4 rounded text-blue-600 border-blue-300 focus:ring-blue-400">
                            <label for="create_account" class="text-sm font-bold text-blue-800 cursor-pointer">
                                Buat akun login untuk guru ini
                            </label>
                        </div>
                        <div x-show="createAccount" x-cloak class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <input type="email" name="email" value="{{ old('email') }}"
                                   placeholder="Email guru@dilesin.com"
                                   class="w-full px-3 py-2.5 rounded-xl bg-white border border-blue-200 focus:border-blue-400 text-sm">
                            <input type="password" name="password"
                                   placeholder="Kata sandi (min. 6 karakter)"
                                   class="w-full px-3 py-2.5 rounded-xl bg-white border border-blue-200 focus:border-blue-400 text-sm">
                        </div>
                    </div>

                    {{-- Buttons --}}
                    <div class="flex gap-3 pt-2">
                        <button type="submit" id="btn-simpan-guru"
                                class="flex-1 py-3 rounded-xl bg-amber-500 hover:bg-amber-600 text-white font-bold text-sm shadow-md shadow-amber-500/25 transition active:scale-95">
                            Simpan Profil Guru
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
