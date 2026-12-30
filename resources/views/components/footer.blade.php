<footer class="bg-slate-900 text-slate-300 pt-16 pb-12 border-t border-slate-800">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-10 lg:gap-8 pb-12 border-b border-slate-800">
            <!-- Col 1: Identity & Bio (2 cols wide on desktop) -->
            <div class="lg:col-span-2 space-y-4">
                <a href="{{ route('home') }}" class="flex items-center gap-3">
                    <div class="w-11 h-11 rounded-xl bg-gradient-to-tr from-blue-600 to-amber-400 p-0.5 shadow-md">
                        <div class="w-full h-full bg-slate-900 rounded-[10px] flex items-center justify-center text-white">
                            <svg class="w-6 h-6 text-amber-400" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M12 3L1 9l11 6 9-4.91V17h2V9L12 3z"/>
                                <path d="M3.47 12.59L12 17.25l8.53-4.66v2.96L12 20.21l-8.53-4.66v-2.96z"/>
                            </svg>
                        </div>
                    </div>
                    <div>
                        <span class="text-xl font-extrabold tracking-tight text-white">Dilesin<span class="text-orange-400">Academy</span></span>
                        <p class="text-xs font-medium text-slate-400">Kursus Pemrograman & IT Skills Terdepan</p>
                    </div>
                </a>

                <p class="text-sm text-slate-400 leading-relaxed max-w-sm">
                    Platform kursus pemrograman, bootcamp software engineering, dan pelatihan IT terpercaya dengan kurikulum berbasis proyek nyata (*project-based learning*), teknologi terkini, serta didampingi software engineer dan mentor praktisi industri.
                </p>

                <!-- Social media -->
                <div class="pt-2 flex items-center gap-3">
                    <a href="https://www.instagram.com/dilesin.academy" target="_blank" rel="noopener" class="w-9 h-9 rounded-lg bg-slate-800 hover:bg-orange-600 text-slate-300 hover:text-white flex items-center justify-center transition" aria-label="Instagram">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/></svg>
                    </a>
                    <a href="https://www.youtube.com/@DilesinAcademy" target="_blank" rel="noopener" class="w-9 h-9 rounded-lg bg-slate-800 hover:bg-red-600 text-slate-300 hover:text-white flex items-center justify-center transition" aria-label="YouTube">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M23.498 6.186a3.016 3.016 0 0 0-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 0 0 .502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 0 0 2.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 0 0 2.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z"/></svg>
                    </a>
                </div>
            </div>

            <!-- Col 2: Program Bimbingan -->
            <div>
                <h4 class="text-sm font-bold uppercase tracking-wider text-white mb-4">Program Kelas</h4>
                <ul class="space-y-2.5 text-sm">
                    <li><a href="{{ route('courses.index') }}" class="hover:text-orange-400 transition">Bootcamp Web Dev</a></li>
                    <li><a href="{{ route('courses.index') }}" class="hover:text-orange-400 transition">Bootcamp Class C#</a></li>
                    <li><a href="{{ route('courses.index') }}" class="hover:text-orange-400 transition">Bootcamp Basis Data</a></li>
                    <li><a href="{{ route('courses.index') }}" class="hover:text-orange-400 transition">Road to C++ dari Nol</a></li>
                    <li><a href="{{ route('courses.index') }}" class="hover:text-orange-400 transition">Visualisasi Data IT</a></li>
                    <li><a href="{{ route('courses.index') }}" class="hover:text-orange-400 transition">Git Flow & Kolaborasi Tim</a></li>
                </ul>
            </div>

            <!-- Col 3: Navigasi Cepat -->
            <div>
                <h4 class="text-sm font-bold uppercase tracking-wider text-white mb-4">Navigasi</h4>
                <ul class="space-y-2.5 text-sm">
                    <li><a href="{{ route('home') }}" class="hover:text-amber-400 transition">Beranda</a></li>
                    <li><a href="{{ route('about') }}" class="hover:text-amber-400 transition">Tentang Kami</a></li>
                    <li><a href="{{ route('courses.index') }}" class="hover:text-amber-400 transition">Daftar Kursus</a></li>
                    <li><a href="{{ route('articles.index') }}" class="hover:text-amber-400 transition">Informasi & Berita</a></li>
                    <li><a href="{{ route('contact.index') }}" class="hover:text-amber-400 transition">Hubungi Kami</a></li>
                    <li><a href="{{ route('login') }}" class="hover:text-amber-400 transition">Portal Akun Siswa</a></li>
                </ul>
            </div>

            <!-- Col 4: Hubungi Kami / Kantor -->
            <div>
                <h4 class="text-sm font-bold uppercase tracking-wider text-white mb-4">Pusat Layanan</h4>
                <ul class="space-y-3 text-sm text-slate-400">
                    <li class="flex items-start gap-2.5">
                        <svg class="w-5 h-5 text-amber-400 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                        <span>Jl. Kalibener, Purwanegara, Kec. Purwokerto Timur, Kab. Banyumas, Jawa Tengah</span>
                    </li>
                    <li class="flex items-center gap-2.5">
                        <svg class="w-5 h-5 text-emerald-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                        <span>WhatsApp: 0822-2074-9747</span>
                    </li>
                    <li class="flex items-center gap-2.5">
                        <svg class="w-5 h-5 text-blue-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                        <span>kontak@dilesin.com</span>
                    </li>
                </ul>
            </div>
        </div>

        <!-- Bottom bar -->
        <div class="pt-8 flex flex-col sm:flex-row items-center justify-between text-xs text-slate-500 gap-4">
            <p>© {{ date('Y') }} Dilesin Academy. All rights reserved. Platform Kursus & Bimbingan Belajar Digital.</p>
            <div class="flex items-center gap-6">
                <a href="{{ route('about') }}" class="hover:text-slate-400 transition">Syarat & Ketentuan</a>
                <a href="{{ route('about') }}" class="hover:text-slate-400 transition">Kebijakan Privasi</a>
                <a href="{{ route('contact.index') }}" class="hover:text-slate-400 transition">Bantuan</a>
            </div>
        </div>
    </div>
</footer>
