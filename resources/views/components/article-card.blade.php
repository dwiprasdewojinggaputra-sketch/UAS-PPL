@props(['article'])

<article class="group bg-white rounded-3xl overflow-hidden border border-slate-100 hover:border-blue-200 shadow-sm hover:shadow-xl transition-all duration-300 flex flex-col justify-between">
    <div>
        <!-- Image Thumbnail -->
        <a href="{{ route('articles.show', $article->slug) }}" class="relative block aspect-[16/10] overflow-hidden bg-gradient-to-tr from-slate-800 to-blue-900">
            @if ($article->thumbnail)
                <img src="{{ $article->thumbnail }}" 
                     alt="{{ $article->title }}" 
                     loading="lazy"
                     onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';"
                     class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                <div class="hidden absolute inset-0 w-full h-full bg-gradient-to-br from-blue-800 to-slate-900 items-center justify-center p-6 text-white text-center">
                    <span class="text-xs font-bold uppercase tracking-wider text-amber-300">{{ $article->category }}</span>
                </div>
            @else
                <div class="absolute inset-0 w-full h-full bg-gradient-to-br from-blue-800 to-slate-900 flex items-center justify-center p-6 text-white text-center">
                    <span class="text-xs font-bold uppercase tracking-wider text-amber-300">{{ $article->category }}</span>
                </div>
            @endif

            <!-- Category badge -->
            <div class="absolute top-3 left-3">
                <span class="px-3 py-1 rounded-lg text-xs font-bold bg-white/95 backdrop-blur-md text-blue-700 shadow-xs">
                    {{ $article->category }}
                </span>
            </div>
        </a>

        <!-- Content -->
        <div class="p-6">
            <div class="flex items-center gap-3 text-xs text-slate-400 mb-2.5">
                <span class="flex items-center gap-1">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    {{ $article->published_at ? $article->published_at->format('d M Y') : date('d M Y') }}
                </span>
                <span>•</span>
                <span class="flex items-center gap-1">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    {{ $article->reading_time ?? '5 menit' }}
                </span>
            </div>

            <h3 class="text-base sm:text-lg font-extrabold text-slate-900 group-hover:text-blue-600 transition-colors line-clamp-2 leading-snug mb-3">
                <a href="{{ route('articles.show', $article->slug) }}">
                    {{ $article->title }}
                </a>
            </h3>

            <p class="text-slate-500 text-xs sm:text-sm line-clamp-2 leading-relaxed">
                {{ $article->excerpt }}
            </p>
        </div>
    </div>

    <!-- Footer of card -->
    <div class="px-6 pb-6 pt-2 flex items-center justify-between border-t border-slate-50 mt-auto">
        <span class="text-xs font-semibold text-slate-500 truncate max-w-[150px]">
            Oleh: {{ $article->author_name }}
        </span>

        <a href="{{ route('articles.show', $article->slug) }}" 
           class="inline-flex items-center gap-1 text-xs font-bold text-blue-600 group-hover:text-blue-700 transition">
            <span>Baca</span>
            <svg class="w-3.5 h-3.5 transition-transform group-hover:translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"/></svg>
        </a>
    </div>
</article>
