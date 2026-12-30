<x-layout.app title="Edit Siswa - Admin Panel">

    <div class="bg-slate-50 min-h-screen py-8">
        <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8">

            {{-- Breadcrumb --}}
            <div class="flex items-center gap-2 text-xs text-slate-500 mb-4">
                <a href="{{ route('dashboard') }}" class="hover:text-blue-600">Dashboard</a>
                <span>/</span>
                <a href="{{ route('admin.siswa.index') }}" class="hover:text-blue-600">Kelola Siswa</a>
                <span>/</span>
                <span class="text-slate-700 font-semibold">Edit</span>
            </div>

            <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-6 sm:p-8">
                <div class="flex items-center gap-4 mb-6">
                    <div class="w-12 h-12 rounded-full bg-gradient-to-br from-blue-500 to-indigo-600 text-white flex items-center justify-center font-extrabold text-lg">
                        {{ strtoupper(substr($siswa->name, 0, 1)) }}
                    </div>
                    <div>
                        <h1 class="text-xl font-extrabold text-slate-900">Edit Data Siswa</h1>
                        <p class="text-sm text-slate-500">{{ $siswa->email }}</p>
                    </div>
                </div>

                <x-alert />

                <form method="POST" action="{{ route('admin.siswa.update', $siswa) }}" class="space-y-5">
                    @csrf
                    @method('PUT')

                    {{-- Nama --}}
                    <div>
                        <label for="name" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                            Nama Lengkap <span class="text-red-500">*</span>
                        </label>
                        <input type="text" id="name" name="name" value="{{ old('name', $siswa->name) }}" required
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
                        <input type="email" id="email" name="email" value="{{ old('email', $siswa->email) }}" required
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
                        <input type="text" id="phone" name="phone" value="{{ old('phone', $siswa->phone) }}"
                               placeholder="08xxxxxxxxxx"
                               class="w-full px-4 py-3 rounded-xl bg-slate-50 border @error('phone') border-red-400 @else border-slate-200 @enderror focus:bg-white focus:border-blue-500 focus:ring-4 focus:ring-blue-100 text-sm transition">
                    </div>

                    {{-- Bio --}}
                    <div>
                        <label for="bio" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                            Bio / Keterangan
                        </label>
                        <textarea id="bio" name="bio" rows="3"
                                  class="w-full px-4 py-3 rounded-xl bg-slate-50 border @error('bio') border-red-400 @else border-slate-200 @enderror focus:bg-white focus:border-blue-500 focus:ring-4 focus:ring-blue-100 text-sm transition resize-none">{{ old('bio', $siswa->bio) }}</textarea>
                    </div>

                    {{-- Password baru (opsional) --}}
                    <div class="p-4 rounded-xl bg-amber-50 border border-amber-200">
                        <p class="text-xs font-bold text-amber-800 mb-3">Ganti Kata Sandi (kosongkan jika tidak diubah)</p>
                        <div class="space-y-3">
                            <input type="password" id="password" name="password"
                                   placeholder="Kata sandi baru (opsional)"
                                   class="w-full px-4 py-2.5 rounded-xl bg-white border @error('password') border-red-400 @else border-amber-200 @enderror focus:border-amber-500 focus:ring-2 focus:ring-amber-100 text-sm transition">
                            @error('password')
                                <p class="text-xs text-red-600 font-semibold">{{ $message }}</p>
                            @enderror
                            <input type="password" name="password_confirmation"
                                   placeholder="Konfirmasi kata sandi baru"
                                   class="w-full px-4 py-2.5 rounded-xl bg-white border border-amber-200 focus:border-amber-500 focus:ring-2 focus:ring-amber-100 text-sm transition">
                        </div>
                    </div>

                    {{-- Buttons --}}
                    <div class="flex gap-3 pt-2">
                        <button type="submit" id="btn-update-siswa"
                                class="flex-1 py-3 rounded-xl bg-blue-600 hover:bg-blue-700 text-white font-bold text-sm shadow-md shadow-blue-500/25 transition active:scale-95">
                            Perbarui Data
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
