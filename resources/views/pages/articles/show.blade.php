<x-layout.app :title="$article->title" :description="$article->excerpt">

    <!-- Breadcrumb -->
    <div class="bg-slate-900 text-slate-300 py-3.5 border-b border-slate-800">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <nav class="flex items-center gap-2 text-xs">
                <a href="{{ route('home') }}" class="hover:text-amber-400 transition">Beranda</a>
                <span>/</span>
                <a href="{{ route('articles.index') }}" class="hover:text-amber-400 transition">Informasi & Berita</a>
                <span>/</span>
                <span class="text-white font-semibold truncate">{{ $article->title }}</span>
            </nav>
        </div>
    </div>

    <!-- Article Content Container -->
    <article class="py-12 bg-white min-h-[600px]">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Article Header -->
            <div class="space-y-4 mb-8">
                <div class="flex items-center gap-2">
                    <span class="px-3 py-1 rounded-lg text-xs font-bold bg-blue-50 text-blue-700">
                        {{ $article->category }}
                    </span>
                    <span class="text-xs text-slate-400">•</span>
                    <span class="text-xs text-slate-500">{{ $article->reading_time ?? '5 menit baca' }}</span>
                </div>

                <h1 class="text-2xl sm:text-4xl font-extrabold text-slate-900 tracking-tight leading-tight">
                    {{ $article->title }}
                </h1>

                <!-- Meta Row -->
                <div class="flex flex-wrap items-center justify-between gap-4 py-4 border-y border-slate-100 text-xs text-slate-500">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-full bg-blue-600 text-white font-bold flex items-center justify-center text-sm shadow-xs">
                            {{ strtoupper(substr($article->author_name, 0, 1)) }}
                        </div>
                        <div>
                            <p class="font-bold text-slate-900">{{ $article->author_name }}</p>
                            <p class="text-[11px] text-slate-400">Dipublikasikan pada {{ $article->published_at ? $article->published_at->format('d F Y') : date('d F Y') }}</p>
                        </div>
                    </div>

                    <div class="flex items-center gap-2 text-slate-400">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                        <span>{{ $article->views }} Kali Dibaca</span>
                    </div>
                </div>
            </div>

            <!-- Featured Thumbnail -->
            @if ($article->thumbnail)
                <div class="aspect-[16/9] w-full rounded-3xl overflow-hidden shadow-lg bg-slate-900 mb-10">
                    <img src="{{ $article->thumbnail }}" alt="{{ $article->title }}" class="w-full h-full object-cover">
                </div>
            @endif

            <!-- Excerpt Callout -->
            <div class="p-6 rounded-2xl bg-blue-50/80 border-l-4 border-blue-600 text-slate-700 text-sm sm:text-base leading-relaxed italic mb-8 font-medium">
                {{ $article->excerpt }}
            </div>

            <!-- Body Text -->
            <div class="text-slate-700 text-base leading-relaxed space-y-6 font-normal">
                <p>{{ $article->content }}</p>
                
                <p>
                    Dalam menghadapi persaingan seleksi yang kian ketat, memiliki strategi belajar yang tepat jauh lebih menentukan keberhasilan dibandingkan sekadar menghabiskan waktu tanpa evaluasi terukur. Pastikan Anda memanfaatkan simulasi tryout yang menggunakan sistem bobot resmi seperti IRT, serta melatih daya tahan fokus belajar secara berkala.
                </p>

                <div class="my-8 p-6 rounded-3xl bg-slate-50 border border-slate-200">
                    <h3 class="text-base font-extrabold text-slate-900 mb-2">Ingin Diskusi Lebih Lanjut?</h3>
                    <p class="text-xs sm:text-sm text-slate-600 leading-relaxed mb-4">
                        Bergabunglah dengan komunitas belajar Dilesin Academy untuk berdiskusi langsung dengan para tutor pengampu dan ribuan teman seperjuangan dari berbagai kota.
                    </p>
                    <a href="{{ route('courses.index') }}" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white font-bold text-xs shadow-md transition">
                        <span>Lihat Program Bimbingan Terkait</span>
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                    </a>
                </div>
            </div>

            <!-- Share Buttons Row -->
            <div class="mt-12 pt-6 border-t border-slate-100 flex flex-col sm:flex-row items-center justify-between gap-4">
                <span class="text-xs font-bold text-slate-500 uppercase tracking-wider">Bagikan Artikel Ini:</span>
                <div class="flex items-center gap-2">
                    <a href="https://api.whatsapp.com/send?text={{ urlencode($article->title . ' - ' . url()->current()) }}" 
                       target="_blank" 
                       rel="noopener"
                       class="px-3.5 py-2 rounded-xl bg-emerald-50 text-emerald-700 hover:bg-emerald-100 font-bold text-xs flex items-center gap-1.5 transition">
                        <span>WhatsApp</span>
                    </a>
                    <a href="https://twitter.com/intent/tweet?text={{ urlencode($article->title) }}&url={{ urlencode(url()->current()) }}" 
                       target="_blank" 
                       rel="noopener"
                       class="px-3.5 py-2 rounded-xl bg-slate-100 text-slate-700 hover:bg-slate-200 font-bold text-xs flex items-center gap-1.5 transition">
                        <span>Twitter / X</span>
                    </a>
                </div>
            </div>

            <!-- Related Articles -->
            @if ($relatedArticles->count() > 0)
                <div class="mt-16 pt-12 border-t border-slate-200">
                    <h3 class="text-xl font-extrabold text-slate-900 mb-6">Artikel Terkait Lainnya</h3>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        @foreach ($relatedArticles as $rel)
                            <x-article-card :article="$rel" />
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </article>

</x-layout.app>
