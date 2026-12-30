<x-layout.app title="Masuk Akun" description="Masuk ke portal kursus dan bimbingan belajar Dilesin Academy untuk mengakses kelas, materi, dan jadwal belajar Anda.">

    <section class="py-16 sm:py-24 bg-gradient-to-b from-blue-50/70 via-slate-50 to-white flex items-center justify-center min-h-[calc(100vh-160px)]">
        <div class="max-w-md w-full mx-auto px-4">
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
                <h1 class="text-2xl font-extrabold text-slate-900 tracking-tight">Selamat Datang Kembali</h1>
                <p class="text-xs sm:text-sm text-slate-500 mt-1">Masuk untuk mengakses materi belajar dan progres kelas Anda</p>
            </div>

            <!-- Login Card -->
            <div class="bg-white rounded-3xl p-6 sm:p-8 shadow-xl border border-slate-100">
                <form action="{{ route('login') }}" method="POST" class="space-y-4">
                    @csrf

                    <!-- Email Field -->
                    <div>
                        <label for="email" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                            Alamat Email
                        </label>
                        <input type="email" 
                               id="email" 
                               name="email" 
                               value="{{ old('email') }}" 
                               required 
                               autofocus
                               placeholder="nama@email.com"
                               class="w-full px-4 py-3 rounded-2xl bg-slate-50 border @error('email') border-red-400 bg-red-50/20 @else border-slate-200 @enderror focus:bg-white focus:border-blue-500 focus:ring-4 focus:ring-blue-100 text-sm font-medium transition">
                        @error('email')
                            <span class="text-xs text-red-600 font-semibold mt-1 block">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- Password Field -->
                    <div>
                        <div class="flex items-center justify-between mb-1.5">
                            <label for="password" class="block text-xs font-bold uppercase tracking-wider text-slate-700">
                                Kata Sandi
                            </label>
                            <a href="#" class="text-xs font-semibold text-blue-600 hover:text-blue-700">Lupa sandi?</a>
                        </div>
                        <input type="password" 
                               id="password" 
                               name="password" 
                               required 
                               placeholder="••••••••"
                               class="w-full px-4 py-3 rounded-2xl bg-slate-50 border @error('password') border-red-400 bg-red-50/20 @else border-slate-200 @enderror focus:bg-white focus:border-blue-500 focus:ring-4 focus:ring-blue-100 text-sm font-medium transition">
                        @error('password')
                            <span class="text-xs text-red-600 font-semibold mt-1 block">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- Remember Me -->
                    <div class="flex items-center justify-between pt-1">
                        <label class="flex items-center gap-2 cursor-pointer text-xs font-semibold text-slate-600">
                            <input type="checkbox" name="remember" class="w-4 h-4 rounded text-blue-600 focus:ring-blue-500 border-slate-300">
                            <span>Ingat saya di perangkat ini</span>
                        </label>
                    </div>

                    <!-- Submit Button -->
                    <button type="submit" 
                            class="w-full py-3.5 rounded-2xl text-center font-bold text-sm text-white bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-700 hover:to-blue-800 shadow-lg shadow-blue-500/25 active:scale-98 transition flex items-center justify-center gap-2 mt-2">
                        <span>Masuk ke Akun</span>
                        <svg class="w-4 h-4 text-amber-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                    </button>
                </form>

                <!-- Quick Test Credentials Box -->
                <div class="mt-6 pt-5 border-t border-slate-100" x-data="{ openDemo: false }">
                    <button type="button" @click="openDemo = !openDemo" class="w-full flex items-center justify-between text-xs font-bold text-slate-500 hover:text-blue-600 transition">
                        <span>Akun Uji Coba Cepat (Demo Role)</span>
                        <svg class="w-4 h-4 transition-transform" :class="{ 'rotate-180': openDemo }" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                    </button>
                    <div x-show="openDemo" x-cloak class="mt-3 p-3 rounded-2xl bg-slate-50 text-[11px] space-y-2 text-slate-600 border border-slate-200">
                        <div class="flex items-center justify-between">
                            <span><strong>Siswa:</strong> siswa@dilesin.com</span>
                            <span class="font-mono text-slate-400">password</span>
                        </div>
                        <div class="flex items-center justify-between">
                            <span><strong>Guru:</strong> guru@dilesin.com</span>
                            <span class="font-mono text-slate-400">password</span>
                        </div>
                        <div class="flex items-center justify-between">
                            <span><strong>Admin:</strong> admin@dilesin.com</span>
                            <span class="font-mono text-slate-400">password</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Switch to Register -->
            <p class="text-center text-xs text-slate-500 mt-6">
                Belum memiliki akun bimbingan belajar?
                <a href="{{ route('register') }}" class="font-bold text-blue-600 hover:text-blue-700">
                    Daftar Akun Baru Sekarang
                </a>
            </p>
        </div>
    </section>

</x-layout.app>
