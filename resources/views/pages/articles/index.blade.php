<x-layout.app title="Artikel & Wawasan Teknologi" description="Kumpulan artikel edukasi teknologi, panduan belajar coding, tips software engineering, dan info perkembangan IT di Dilesin Academy.">

    <!-- Header Section -->
    <section class="bg-gradient-to-b from-slate-900 via-slate-900 to-slate-950 py-16 lg:py-24 border-b border-slate-800 text-white relative overflow-hidden">
        <div class="absolute top-0 right-1/4 w-96 h-96 bg-orange-500/10 rounded-full blur-3xl pointer-events-none"></div>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center max-w-3xl relative z-10">
            <span class="text-xs font-extrabold uppercase tracking-widest text-orange-400 bg-orange-500/10 px-4 py-1.5 rounded-full border border-orange-500/30">
                Tech Insights & Articles
            </span>
            <h1 class="text-3xl sm:text-5xl font-extrabold text-white tracking-tight mt-4 mb-4">
                Informasi, Panduan, & Tips Coding Terkini
            </h1>
            <p class="text-sm sm:text-base text-slate-300 leading-relaxed">
                Dapatkan artikel berkualitas seputar roadmap karier developer, tips best practices clean code, dan eksplorasi teknologi modern dari mentor praktisi kami.
            </p>
        </div>
    </section>

    <!-- Main Content Area -->
    <section class="py-12 bg-slate-50 min-h-[600px]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Search & Category Filters Bar -->
            <div class="bg-white rounded-3xl p-6 shadow-sm border border-slate-100 mb-10">
                <form action="{{ route('articles.index') }}" method="GET" class="flex flex-col md:flex-row items-stretch md:items-center justify-between gap-4">
                    <!-- Search input -->
                    <div class="relative flex-1">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-slate-400">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                        </div>
                        <input type="text" 
                               name="q" 
                               value="{{ $search ?? '' }}" 
                               placeholder="Cari artikel, tips belajar, atau kata kunci..."
                               class="w-full pl-11 pr-4 py-3 rounded-2xl bg-slate-50 border border-slate-200 text-sm font-medium focus:bg-white focus:border-blue-500 focus:ring-2 focus:ring-blue-100">
                    </div>

                    <!-- Category filter links -->
                    <div class="flex items-center gap-2 overflow-x-auto pb-1">
                        <a href="{{ route('articles.index') }}" 
                           class="px-4 py-2.5 rounded-xl text-xs font-bold whitespace-nowrap transition {{ empty($category) ? 'bg-blue-600 text-white shadow-md' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
                            Semua
                        </a>
                        @foreach ($categories as $catName)
                            <a href="{{ route('articles.index', ['kategori' => $catName]) }}" 
                               class="px-4 py-2.5 rounded-xl text-xs font-bold whitespace-nowrap transition {{ $category === $catName ? 'bg-blue-600 text-white shadow-md' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
                                {{ $catName }}
                            </a>
                        @endforeach
                    </div>
                </form>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
                <!-- Articles List (8 cols) -->
                <div class="lg:col-span-8 space-y-8">
                    @if ($articles->count() > 0)
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            @foreach ($articles as $article)
                                <x-article-card :article="$article" />
                            @endforeach
                        </div>

                        <!-- Pagination -->
                        <div class="mt-8">
                            {{ $articles->links() }}
                        </div>
                    @else
                        <div class="bg-white rounded-3xl p-12 text-center border border-slate-100 shadow-sm">
                            <h3 class="text-lg font-bold text-slate-800 mb-2">Artikel Tidak Ditemukan</h3>
                            <p class="text-xs text-slate-500 mb-4">Tidak ada artikel yang cocok dengan pencarian Anda.</p>
                            <a href="{{ route('articles.index') }}" class="inline-block px-5 py-2.5 rounded-xl bg-blue-600 text-white text-xs font-bold">
                                Tampilkan Semua Artikel
                            </a>
                        </div>
                    @endif
                </div>

                <!-- Sidebar (4 cols): Popular Articles & WhatsApp Banner -->
                <div class="lg:col-span-4 space-y-6">
                    <!-- Popular Articles Widget -->
                    <div class="bg-white rounded-3xl p-6 shadow-sm border border-slate-100">
                        <h3 class="text-base font-extrabold text-slate-900 mb-4 pb-3 border-b border-slate-100 flex items-center gap-2">
                            <svg class="w-5 h-5 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 18.657A8 8 0 016.343 7.343S7 9 9 10c0-2 .5-5 2.986-7C14 5 16.09 5.777 17.656 7.343A7.975 7.975 0 0120 13a7.975 7.975 0 01-2.343 5.657z"/></svg>
                            <span>Artikel Paling Banyak Dibaca</span>
                        </h3>
                        <div class="space-y-4">
                            @foreach ($popularArticles as $pIndex => $popArticle)
                                <a href="{{ route('articles.show', $popArticle->slug) }}" class="group flex items-start gap-3">
                                    <span class="w-6 h-6 rounded-lg bg-blue-50 text-blue-600 font-extrabold text-xs flex items-center justify-center shrink-0 mt-0.5">
                                        {{ $pIndex + 1 }}
                                    </span>
                                    <div>
                                        <h4 class="text-xs font-bold text-slate-800 group-hover:text-blue-600 line-clamp-2 transition leading-snug">
                                            {{ $popArticle->title }}
                                        </h4>
                                        <p class="text-[11px] text-slate-400 mt-1">{{ $popArticle->views }} kali dibaca</p>
                                    </div>
                                </a>
                            @endforeach
                        </div>
                    </div>

                    <!-- Consultation Mini Card -->
                    <div class="rounded-3xl p-6 bg-gradient-to-br from-blue-700 to-indigo-800 text-white shadow-xl">
                        <h4 class="text-base font-extrabold mb-2">Ingin Konsultasi Jurusan PTN?</h4>
                        <p class="text-xs text-blue-100 leading-relaxed mb-4">
                            Diskusikan nilai tryout dan peluang jurusan impianmu langsung dengan konselor bimbingan belajar kami.
                        </p>
                        <a href="{{ route('contact.index') }}" class="block w-full py-3 rounded-xl bg-amber-400 hover:bg-amber-500 text-slate-950 text-center font-bold text-xs shadow-md transition">
                            Konsultasi Sekarang
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

</x-layout.app>
