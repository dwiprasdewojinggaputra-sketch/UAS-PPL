@props(['course'])

<div class="group flex flex-col bg-white rounded-2xl overflow-hidden border border-slate-200/90 hover:border-orange-300 shadow-sm hover:shadow-xl transition-all duration-300 hover:-translate-y-1">
    <!-- Thumbnail Image Container -->
    <a href="{{ route('courses.show', $course->slug) }}" class="relative block aspect-[16/10] overflow-hidden bg-slate-100">
        @if ($course->thumbnail)
            <img src="{{ $course->thumbnail }}" 
                 alt="{{ $course->title }}"
                 loading="lazy"
                 onerror="this.style.display='none'; this.nextElementSibling.classList.remove('hidden');"
                 class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
            <!-- Fallback if image fails -->
            <div class="hidden absolute inset-0 w-full h-full bg-gradient-to-br from-slate-100 to-slate-200 flex items-center justify-center p-6 text-center">
                <div class="text-slate-400">
                    <svg class="w-10 h-10 mx-auto mb-2 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    <span class="text-xs font-semibold line-clamp-1 text-slate-600">{{ $course->title }}</span>
                </div>
            </div>
        @else
            <div class="absolute inset-0 w-full h-full bg-gradient-to-br from-slate-100 to-slate-200 flex items-center justify-center p-6 text-center">
                <div class="text-slate-400">
                    <svg class="w-10 h-10 mx-auto mb-2 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    <span class="text-xs font-semibold line-clamp-1 text-slate-600">{{ $course->title }}</span>
                </div>
            </div>
        @endif
    </a>

    <!-- Card Content -->
    <div class="p-5 flex-1 flex flex-col justify-between">
        <div>
            <!-- Category and Rating Row -->
            <div class="flex items-center justify-between text-xs mb-3">
                <span class="inline-block px-3 py-1 rounded-full text-xs font-semibold text-slate-700 bg-slate-100">
                    {{ $course->category->name ?? 'Events' }}
                </span>
                <div class="flex items-center gap-1 text-xs font-semibold text-slate-500">
                    <svg class="w-3.5 h-3.5 fill-amber-400 text-amber-400" viewBox="0 0 20 20">
                        <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                    </svg>
                    <span>{{ number_format((float)($course->rating ?? 0), 1) }}</span>
                </div>
            </div>

            <!-- Title -->
            <h3 class="text-base font-bold text-slate-900 group-hover:text-orange-600 transition-colors line-clamp-2 leading-snug mb-1.5">
                <a href="{{ route('courses.show', $course->slug) }}">
                    {{ $course->title }}
                </a>
            </h3>

            <!-- Instructor Info -->
            <p class="text-xs text-slate-400 mb-5">
                By <span class="font-semibold text-slate-700">{{ $course->teacher->name ?? 'Instruktur' }}</span>
            </p>
        </div>

        <!-- Footer / Action Button & Price Row -->
        <div class="pt-3 border-t border-slate-100 flex items-center justify-between gap-3 mt-auto">
            @if ($course->is_registration_closed)
                <button type="button" 
                        disabled 
                        class="px-4 py-2 rounded-full text-xs font-semibold bg-[#F5B592] text-slate-700/90 shadow-xs cursor-not-allowed">
                    Registration Closed
                </button>
            @else
                <a href="{{ route('courses.show', $course->slug) }}" 
                   class="inline-flex items-center gap-1.5 px-4 py-2 rounded-full text-xs font-bold text-white bg-gradient-to-r from-orange-500 to-amber-500 hover:from-orange-600 hover:to-amber-600 shadow-md shadow-orange-500/20 transition-all hover:scale-105">
                    <span>Add To Cart</span>
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                </a>
            @endif

            <div class="text-right">
                @if ($course->price <= 0)
                    <span class="text-base sm:text-lg font-extrabold text-orange-500">Free</span>
                @else
                    <span class="text-base sm:text-lg font-extrabold text-orange-500">
                        Rp{{ number_format($course->price, 0, ',', '.') }}
                    </span>
                @endif
            </div>
        </div>
    </div>
</div>
