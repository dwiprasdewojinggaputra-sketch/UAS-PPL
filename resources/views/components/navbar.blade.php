@props(['transparent' => false])

<header x-data="{ mobileMenuOpen: false, userDropdownOpen: false }" 
        class="sticky top-0 z-50 w-full transition-all duration-200 border-b border-slate-100 bg-white/95 backdrop-blur-md shadow-xs">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-20">
            <!-- Logo Brand -->
            <a href="{{ route('home') }}" class="flex items-center gap-3 group">
                <div class="w-12 h-12 rounded-2xl bg-gradient-to-tr from-blue-700 via-blue-600 to-amber-400 p-0.5 shadow-md shadow-blue-500/20 group-hover:scale-105 transition-transform duration-200">
                    <div class="w-full h-full bg-blue-700 rounded-[14px] flex items-center justify-center text-white">
                        <svg class="w-6 h-6 text-amber-300" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M12 3L1 9l11 6 9-4.91V17h2V9L12 3z"/>
                            <path d="M3.47 12.59L12 17.25l8.53-4.66v2.96L12 20.21l-8.53-4.66v-2.96z"/>
                        </svg>
                    </div>
                </div>
                <div>
                    <div class="flex items-center gap-1.5">
                        <span class="text-xl font-extrabold tracking-tight text-slate-900">Dilesin<span class="text-orange-500">Academy</span></span>
                        <span class="inline-flex items-center px-1.5 py-0.5 rounded text-[10px] font-bold bg-orange-100 text-orange-800 border border-orange-200 uppercase">Tech Academy</span>
                    </div>
                    <p class="text-xs font-medium text-slate-500 hidden sm:block">Kursus Pemrograman & IT Skills</p>
                </div>
            </a>

            <!-- Desktop Nav Menu -->
            <nav class="hidden md:flex items-center gap-1 lg:gap-2">
                <a href="{{ route('home') }}" 
                   class="px-3.5 py-2 rounded-lg text-sm font-semibold transition-colors duration-150 {{ request()->routeIs('home') ? 'text-blue-600 bg-blue-50/80 font-bold' : 'text-slate-700 hover:text-blue-600 hover:bg-slate-50' }}">
                    Beranda
                </a>
                <a href="{{ route('about') }}" 
                   class="px-3.5 py-2 rounded-lg text-sm font-semibold transition-colors duration-150 {{ request()->routeIs('about') ? 'text-blue-600 bg-blue-50/80 font-bold' : 'text-slate-700 hover:text-blue-600 hover:bg-slate-50' }}">
                    Tentang Kami
                </a>
                <a href="{{ route('courses.index') }}" 
                   class="px-3.5 py-2 rounded-lg text-sm font-semibold transition-colors duration-150 {{ request()->routeIs('courses.*') ? 'text-blue-600 bg-blue-50/80 font-bold' : 'text-slate-700 hover:text-blue-600 hover:bg-slate-50' }}">
                    Program Kelas
                </a>
                <a href="{{ route('articles.index') }}" 
                   class="px-3.5 py-2 rounded-lg text-sm font-semibold transition-colors duration-150 {{ request()->routeIs('articles.*') ? 'text-blue-600 bg-blue-50/80 font-bold' : 'text-slate-700 hover:text-blue-600 hover:bg-slate-50' }}">
                    Informasi & Berita
                </a>
                <a href="{{ route('contact.index') }}" 
                   class="px-3.5 py-2 rounded-lg text-sm font-semibold transition-colors duration-150 {{ request()->routeIs('contact.index') ? 'text-blue-600 bg-blue-50/80 font-bold' : 'text-slate-700 hover:text-blue-600 hover:bg-slate-50' }}">
                    Kontak
                </a>
            </nav>

            <!-- Desktop CTA & Auth Buttons -->
            <div class="hidden md:flex items-center gap-3">
                @auth
                    <!-- User Dropdown Menu -->
                    <div class="relative" @click.outside="userDropdownOpen = false">
                        <button @click="userDropdownOpen = !userDropdownOpen" 
                                class="flex items-center gap-2.5 px-3 py-1.5 rounded-full border border-slate-200 hover:border-blue-400 bg-slate-50/80 hover:bg-white transition text-left focus:outline-none">
                            <div class="w-8 h-8 rounded-full bg-blue-600 text-white flex items-center justify-center font-bold text-sm shadow-xs">
                                {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                            </div>
                            <div class="text-left leading-tight hidden lg:block">
                                <span class="text-xs font-bold text-slate-900 block truncate max-w-[120px]">{{ Auth::user()->name }}</span>
                                <span class="text-[10px] uppercase tracking-wider font-semibold text-blue-600">{{ ucfirst(Auth::user()->role ?? 'Siswa') }}</span>
                            </div>
                            <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                        </button>

                        <div x-show="userDropdownOpen" 
                             x-transition:enter="transition ease-out duration-100"
                             x-transition:enter-start="transform opacity-0 scale-95"
                             x-transition:enter-end="transform opacity-100 scale-100"
                             x-transition:leave="transition ease-in duration-75"
                             x-transition:leave-start="transform opacity-100 scale-100"
                             x-transition:leave-end="transform opacity-0 scale-95"
                             class="absolute right-0 mt-2 w-56 rounded-2xl bg-white shadow-xl ring-1 ring-black/5 divide-y divide-slate-100 py-1.5 z-50">
                            <div class="px-4 py-3 bg-slate-50/50">
                                <p class="text-xs text-slate-500 font-medium">Masuk sebagai</p>
                                <p class="text-sm font-bold text-slate-900 truncate">{{ Auth::user()->name }}</p>
                                <span class="mt-1 inline-block text-[11px] font-semibold text-blue-700 bg-blue-100 px-2 py-0.5 rounded-md uppercase tracking-wide">
                                    Role: {{ ucfirst(Auth::user()->role ?? 'Siswa') }}
                                </span>
                            </div>
                            <div class="py-1">
                                <a href="{{ route('dashboard') }}" class="flex items-center gap-2.5 px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-blue-50 hover:text-blue-600 transition">
                                    <svg class="w-4 h-4 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/></svg>
                                    Dashboard {{ ucfirst(Auth::user()->role ?? 'Siswa') }}
                                </a>
                                <a href="{{ route('courses.index') }}" class="flex items-center gap-2.5 px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-blue-50 hover:text-blue-600 transition">
                                    <svg class="w-4 h-4 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                                    Pilih Kelas Baru
                                </a>
                            </div>
                            <div class="py-1">
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="w-full flex items-center gap-2.5 px-4 py-2 text-sm font-semibold text-red-600 hover:bg-red-50 transition text-left">
                                        <svg class="w-4 h-4 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                                        Keluar Akun
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                @else
                    <a href="{{ route('login') }}" 
                       class="px-4 py-2 rounded-xl text-sm font-semibold text-slate-700 hover:text-blue-600 hover:bg-blue-50/60 transition duration-150">
                        Masuk
                    </a>
                    <a href="{{ route('register') }}" 
                       class="inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-xl text-sm font-bold text-white bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-700 hover:to-blue-800 shadow-md shadow-blue-500/25 hover:shadow-lg hover:shadow-blue-500/30 active:scale-95 transition-all duration-150">
                        <span>Mulai Belajar</span>
                        <svg class="w-4 h-4 text-amber-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                    </a>
                @endauth
            </div>

            <!-- Mobile Hamburger Button -->
            <div class="flex items-center gap-2 md:hidden">
                @auth
                    <a href="{{ route('dashboard') }}" class="w-9 h-9 rounded-full bg-blue-600 text-white flex items-center justify-center font-bold text-xs shadow-xs">
                        {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                    </a>
                @endauth
                <button @click="mobileMenuOpen = !mobileMenuOpen" 
                        class="p-2.5 rounded-xl text-slate-700 hover:text-blue-600 hover:bg-slate-100 focus:outline-none transition" 
                        aria-label="Toggle Menu">
                    <svg x-show="!mobileMenuOpen" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                    <svg x-show="mobileMenuOpen" x-cloak class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Mobile Drawer Navigation -->
    <div x-show="mobileMenuOpen" 
         x-cloak
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0 -translate-y-4"
         x-transition:enter-end="opacity-100 translate-y-0"
         x-transition:leave="transition ease-in duration-150"
         x-transition:leave-start="opacity-100 translate-y-0"
         x-transition:leave-end="opacity-0 -translate-y-4"
         class="md:hidden border-b border-slate-200 bg-white px-4 pt-3 pb-6 space-y-2 shadow-xl">
        <a href="{{ route('home') }}" class="block px-4 py-2.5 rounded-xl text-base font-semibold {{ request()->routeIs('home') ? 'bg-blue-50 text-blue-600 font-bold' : 'text-slate-700 hover:bg-slate-50' }}">
            Beranda
        </a>
        <a href="{{ route('about') }}" class="block px-4 py-2.5 rounded-xl text-base font-semibold {{ request()->routeIs('about') ? 'bg-blue-50 text-blue-600 font-bold' : 'text-slate-700 hover:bg-slate-50' }}">
            Tentang Kami
        </a>
        <a href="{{ route('courses.index') }}" class="block px-4 py-2.5 rounded-xl text-base font-semibold {{ request()->routeIs('courses.*') ? 'bg-blue-50 text-blue-600 font-bold' : 'text-slate-700 hover:bg-slate-50' }}">
            Program Kelas
        </a>
        <a href="{{ route('articles.index') }}" class="block px-4 py-2.5 rounded-xl text-base font-semibold {{ request()->routeIs('articles.*') ? 'bg-blue-50 text-blue-600 font-bold' : 'text-slate-700 hover:bg-slate-50' }}">
            Informasi & Berita
        </a>
        <a href="{{ route('contact.index') }}" class="block px-4 py-2.5 rounded-xl text-base font-semibold {{ request()->routeIs('contact.index') ? 'bg-blue-50 text-blue-600 font-bold' : 'text-slate-700 hover:bg-slate-50' }}">
            Kontak
        </a>

        <div class="pt-4 mt-2 border-t border-slate-100 space-y-2">
            @auth
                <div class="px-4 py-2 bg-slate-50 rounded-xl mb-3">
                    <p class="text-xs text-slate-500 font-medium">Masuk sebagai</p>
                    <p class="text-sm font-bold text-slate-900">{{ Auth::user()->name }} ({{ ucfirst(Auth::user()->role ?? 'Siswa') }})</p>
                </div>
                <a href="{{ route('dashboard') }}" class="block w-full text-center px-4 py-2.5 rounded-xl text-base font-bold text-white bg-blue-600 hover:bg-blue-700 shadow-md">
                    Buka Dashboard
                </a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="block w-full text-center px-4 py-2.5 rounded-xl text-base font-semibold text-red-600 bg-red-50 hover:bg-red-100 transition">
                        Keluar Akun
                    </button>
                </form>
            @else
                <div class="grid grid-cols-2 gap-3">
                    <a href="{{ route('login') }}" class="block text-center px-4 py-2.5 rounded-xl text-sm font-bold text-slate-700 bg-slate-100 hover:bg-slate-200 transition">
                        Masuk
                    </a>
                    <a href="{{ route('register') }}" class="block text-center px-4 py-2.5 rounded-xl text-sm font-bold text-white bg-blue-600 hover:bg-blue-700 shadow-md transition">
                        Daftar
                    </a>
                </div>
            @endauth
        </div>
    </div>
</header>
