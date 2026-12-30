<x-layout.app title="Tambah Siswa Baru - Admin Panel">

    <div class="bg-slate-50 min-h-screen py-8">
        <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8">

            {{-- Breadcrumb --}}
            <div class="flex items-center gap-2 text-xs text-slate-500 mb-4">
                <a href="{{ route('dashboard') }}" class="hover:text-blue-600">Dashboard</a>
                <span>/</span>
                <a href="{{ route('admin.siswa.index') }}" class="hover:text-blue-600">Kelola Siswa</a>
                <span>/</span>
                <span class="text-slate-700 font-semibold">Tambah Baru</span>
            </div>

            <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-6 sm:p-8">
                <div class="mb-6">
                    <h1 class="text-xl font-extrabold text-slate-900">Tambah Siswa Baru</h1>
                    <p class="text-sm text-slate-500 mt-1">Isi formulir berikut untuk mendaftarkan akun siswa baru</p>
                </div>

                <x-alert />

                <form method="POST" action="{{ route('admin.siswa.store') }}" class="space-y-5">
                    @csrf

                    {{-- Nama --}}
                    <div>
                        <label for="name" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                            Nama Lengkap <span class="text-red-500">*</span>
                        </label>
                        <input type="text" id="name" name="name" value="{{ old('name') }}" required
                               placeholder="Contoh: Ahmad Fauzi Rahman"
                               class="w-full px-4 py-3 rounded-xl bg-slate-50 border @error('name') border-red-400 @else border-slate-200 @enderror focus:bg-white focus:border-blue-500 focus:ring-4 focus:ring-blue-100 text-sm transition">
                        @error('name')
                            <p class="text-xs text-red-600 font-semibold mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Email --}}
                    <div>
                        <label for="email" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                            Alamat Email <span class="text-red-500">*</span>
                        </label>
                        <input type="email" id="email" name="email" value="{{ old('email') }}" required
                               placeholder="nama@email.com"
                               class="w-full px-4 py-3 rounded-xl bg-slate-50 border @error('email') border-red-400 @else border-slate-200 @enderror focus:bg-white focus:border-blue-500 focus:ring-4 focus:ring-blue-100 text-sm transition">
                        @error('email')
                            <p class="text-xs text-red-600 font-semibold mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Telepon --}}
                    <div>
                        <label for="phone" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                            Nomor Telepon
                        </label>
                        <input type="text" id="phone" name="phone" value="{{ old('phone') }}"
                               placeholder="08xxxxxxxxxx"
                               class="w-full px-4 py-3 rounded-xl bg-slate-50 border @error('phone') border-red-400 @else border-slate-200 @enderror focus:bg-white focus:border-blue-500 focus:ring-4 focus:ring-blue-100 text-sm transition">
                        @error('phone')
                            <p class="text-xs text-red-600 font-semibold mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Bio --}}
                    <div>
                        <label for="bio" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                            Bio / Keterangan
                        </label>
                        <textarea id="bio" name="bio" rows="3"
                                  placeholder="Informasi tambahan tentang siswa ini..."
                                  class="w-full px-4 py-3 rounded-xl bg-slate-50 border @error('bio') border-red-400 @else border-slate-200 @enderror focus:bg-white focus:border-blue-500 focus:ring-4 focus:ring-blue-100 text-sm transition resize-none">{{ old('bio') }}</textarea>
                        @error('bio')
                            <p class="text-xs text-red-600 font-semibold mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Password --}}
                    <div>
                        <label for="password" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                            Kata Sandi <span class="text-red-500">*</span>
                        </label>
                        <input type="password" id="password" name="password" required
                               placeholder="Minimal 6 karakter"
                               class="w-full px-4 py-3 rounded-xl bg-slate-50 border @error('password') border-red-400 @else border-slate-200 @enderror focus:bg-white focus:border-blue-500 focus:ring-4 focus:ring-blue-100 text-sm transition">
                        @error('password')
                            <p class="text-xs text-red-600 font-semibold mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Konfirmasi Password --}}
                    <div>
                        <label for="password_confirmation" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                            Konfirmasi Kata Sandi <span class="text-red-500">*</span>
                        </label>
                        <input type="password" id="password_confirmation" name="password_confirmation" required
                               placeholder="Ulangi kata sandi"
                               class="w-full px-4 py-3 rounded-xl bg-slate-50 border border-slate-200 focus:bg-white focus:border-blue-500 focus:ring-4 focus:ring-blue-100 text-sm transition">
                    </div>

                    {{-- Buttons --}}
                    <div class="flex gap-3 pt-2">
                        <button type="submit" id="btn-simpan-siswa"
                                class="flex-1 py-3 rounded-xl bg-blue-600 hover:bg-blue-700 text-white font-bold text-sm shadow-md shadow-blue-500/25 transition active:scale-95">
                            Simpan Siswa
                        </button>
                        <a href="{{ route('admin.siswa.index') }}"
                           class="px-5 py-3 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-sm transition">
                            Batal
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>

</x-layout.app>
