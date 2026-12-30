<x-layout.app title="Daftar Akun Baru" description="Pendaftaran akun kursus dan bimbingan belajar Dilesin Academy untuk Siswa, Guru, dan Administrator.">

    <section class="py-12 sm:py-20 bg-gradient-to-b from-blue-50/70 via-slate-50 to-white min-h-[calc(100vh-160px)]">
        <div class="max-w-2xl w-full mx-auto px-4">
            <!-- Brand Badge -->
            <div class="text-center mb-8">
                <a href="{{ route('home') }}" class="inline-flex items-center gap-2.5 mb-3 group">
                    <div class="w-12 h-12 rounded-2xl bg-gradient-to-tr from-blue-700 via-blue-600 to-amber-400 p-0.5 shadow-md group-hover:scale-105 transition-transform">
                        <div class="w-full h-full bg-blue-700 rounded-[14px] flex items-center justify-center text-white">
                            <svg class="w-6 h-6 text-amber-300" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M12 3L1 9l11 6 9-4.91V17h2V9L12 3z"/>
                                <path d="M3.47 12.59L12 17.25l8.53-4.66v2.96L12 20.21l-8.53-4.66v-2.96z"/>
                            </svg>
                        </div>
                    </div>
                    <span class="text-2xl font-extrabold tracking-tight text-slate-900">Dilesin<span class="text-blue-600">Academy</span></span>
                </a>
                <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">Daftar Akun Baru</h1>
                <p class="text-xs sm:text-sm text-slate-500 mt-1">Pilih peran akun Anda dan bergabung dalam komunitas pembelajar kami</p>
            </div>

            <!-- Registration Card -->
            <div class="bg-white rounded-3xl p-6 sm:p-10 shadow-xl border border-slate-100" x-data="{ role: '{{ old('role', 'siswa') }}' }">
                <form action="{{ route('register') }}" method="POST" class="space-y-6">
                    @csrf

                    <!-- 1. Role Selection according to Diagram -->
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-3">
                            Pilih Peran Akun Anda <span class="text-red-500">*</span>
                        </label>
                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                            <!-- Siswa Option -->
                            <label @click="role = 'siswa'" 
                                   :class="{ 'border-blue-600 ring-2 ring-blue-100 bg-blue-50/50': role === 'siswa', 'border-slate-200 bg-slate-50/50 hover:bg-slate-100': role !== 'siswa' }"
                                   class="relative p-4 rounded-2xl border cursor-pointer transition text-left flex flex-col justify-between">
                                <input type="radio" name="role" value="siswa" class="sr-only" x-model="role">
                                <div>
                                    <div class="w-9 h-9 rounded-xl bg-blue-600 text-white flex items-center justify-center mb-2 shadow-xs">
                                        <svg class="w-5 h-5 text-amber-300" fill="currentColor" viewBox="0 0 24 24"><path d="M12 3L1 9l11 6 9-4.91V17h2V9L12 3z"/></svg>
                                    </div>
                                    <h4 class="text-sm font-extrabold text-slate-900">Siswa</h4>
                                    <p class="text-[11px] text-slate-500 mt-1 leading-snug">Pilih kelas, belajar materi & kerjakan kuis</p>
                                </div>
                            </label>

                            <!-- Guru Option -->
                            <label @click="role = 'guru'" 
                                   :class="{ 'border-blue-600 ring-2 ring-blue-100 bg-blue-50/50': role === 'guru', 'border-slate-200 bg-slate-50/50 hover:bg-slate-100': role !== 'guru' }"
                                   class="relative p-4 rounded-2xl border cursor-pointer transition text-left flex flex-col justify-between">
                                <input type="radio" name="role" value="guru" class="sr-only" x-model="role">
                                <div>
                                    <div class="w-9 h-9 rounded-xl bg-amber-500 text-slate-950 flex items-center justify-center mb-2 shadow-xs font-extrabold">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                                    </div>
                                    <h4 class="text-sm font-extrabold text-slate-900">Guru / Tutor</h4>
                                    <p class="text-[11px] text-slate-500 mt-1 leading-snug">Kelola materi, tugas & pantau nilai siswa</p>
                                </div>
                            </label>

                            <!-- Admin Option -->
                            <label @click="role = 'admin'" 
                                   :class="{ 'border-blue-600 ring-2 ring-blue-100 bg-blue-50/50': role === 'admin', 'border-slate-200 bg-slate-50/50 hover:bg-slate-100': role !== 'admin' }"
                                   class="relative p-4 rounded-2xl border cursor-pointer transition text-left flex flex-col justify-between">
                                <input type="radio" name="role" value="admin" class="sr-only" x-model="role">
                                <div>
                                    <div class="w-9 h-9 rounded-xl bg-slate-900 text-white flex items-center justify-center mb-2 shadow-xs">
                                        <svg class="w-5 h-5 text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                    </div>
                                    <h4 class="text-sm font-extrabold text-slate-900">Admin</h4>
                                    <p class="text-[11px] text-slate-500 mt-1 leading-snug">Kelola siswa, guru, kelas & manajemen bimbel</p>
                                </div>
                            </label>
                        </div>
                        @error('role')
                            <span class="text-xs text-red-600 font-semibold mt-1 block">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- Name Field -->
                    <div>
                        <label for="name" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                            Nama Lengkap <span class="text-red-500">*</span>
                        </label>
                        <input type="text" 
                               id="name" 
                               name="name" 
                               value="{{ old('name') }}" 
                               required 
                               placeholder="Contoh: Muhammad Farhan Pratama"
                               class="w-full px-4 py-3 rounded-2xl bg-slate-50 border @error('name') border-red-400 bg-red-50/20 @else border-slate-200 @enderror focus:bg-white focus:border-blue-500 focus:ring-4 focus:ring-blue-100 text-sm font-medium transition">
                        @error('name')
                            <span class="text-xs text-red-600 font-semibold mt-1 block">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- Email and Phone Row -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="email" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                                Alamat Email <span class="text-red-500">*</span>
                            </label>
                            <input type="email" 
                                   id="email" 
                                   name="email" 
                                   value="{{ old('email') }}" 
                                   required 
                                   placeholder="nama@email.com"
                                   class="w-full px-4 py-3 rounded-2xl bg-slate-50 border @error('email') border-red-400 bg-red-50/20 @else border-slate-200 @enderror focus:bg-white focus:border-blue-500 focus:ring-4 focus:ring-blue-100 text-sm font-medium transition">
                            @error('email')
                                <span class="text-xs text-red-600 font-semibold mt-1 block">{{ $message }}</span>
                            @enderror
                        </div>

                        <div>
                            <label for="phone" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                                Nomor WhatsApp / HP
                            </label>
                            <input type="tel" 
                                   id="phone" 
                                   name="phone" 
                                   value="{{ old('phone') }}" 
                                   placeholder="081234567890"
                                   class="w-full px-4 py-3 rounded-2xl bg-slate-50 border @error('phone') border-red-400 bg-red-50/20 @else border-slate-200 @enderror focus:bg-white focus:border-blue-500 focus:ring-4 focus:ring-blue-100 text-sm font-medium transition">
                            @error('phone')
                                <span class="text-xs text-red-600 font-semibold mt-1 block">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    <!-- Password and Confirmation Row -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="password" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                                Kata Sandi <span class="text-red-500">*</span>
                            </label>
                            <input type="password" 
                                   id="password" 
                                   name="password" 
                                   required 
                                   placeholder="Minimal 6 karakter"
                                   class="w-full px-4 py-3 rounded-2xl bg-slate-50 border @error('password') border-red-400 bg-red-50/20 @else border-slate-200 @enderror focus:bg-white focus:border-blue-500 focus:ring-4 focus:ring-blue-100 text-sm font-medium transition">
                            @error('password')
                                <span class="text-xs text-red-600 font-semibold mt-1 block">{{ $message }}</span>
                            @enderror
                        </div>

                        <div>
                            <label for="password_confirmation" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                                Ulangi Kata Sandi <span class="text-red-500">*</span>
                            </label>
                            <input type="password" 
                                   id="password_confirmation" 
                                   name="password_confirmation" 
                                   required 
                                   placeholder="Ulangi kata sandi"
                                   class="w-full px-4 py-3 rounded-2xl bg-slate-50 border border-slate-200 focus:bg-white focus:border-blue-500 focus:ring-4 focus:ring-blue-100 text-sm font-medium transition">
                        </div>
                    </div>

                    <!-- Submit Button -->
                    <button type="submit" 
                            class="w-full py-4 rounded-2xl text-center font-bold text-sm text-white bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-700 hover:to-blue-800 shadow-xl shadow-blue-500/25 active:scale-98 transition flex items-center justify-center gap-2 mt-4">
                        <span>Buat Akun Sekarang</span>
                        <svg class="w-4 h-4 text-amber-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                    </button>
                </form>
            </div>

            <!-- Switch to Login -->
            <p class="text-center text-xs text-slate-500 mt-6">
                Sudah memiliki akun terdaftar?
                <a href="{{ route('login') }}" class="font-bold text-blue-600 hover:text-blue-700">
                    Masuk ke Akun Anda
                </a>
            </p>
        </div>
    </section>

</x-layout.app>
