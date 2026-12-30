@props(['teacher'])

<div class="group bg-white rounded-3xl p-6 border border-slate-100 hover:border-orange-300 shadow-sm hover:shadow-xl transition-all duration-300 text-center flex flex-col items-center hover:-translate-y-1">
    <!-- Teacher Avatar -->
    <div class="relative w-28 h-28 mb-5">
        <div class="w-full h-full rounded-2xl overflow-hidden bg-slate-100 shadow-md ring-4 ring-orange-50 group-hover:ring-orange-200 transition-all duration-300">
            @if ($teacher->photo)
                <img src="{{ $teacher->photo }}" 
                     alt="{{ $teacher->name }}" 
                     loading="lazy"
                     class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
            @else
                <div class="w-full h-full bg-gradient-to-tr from-slate-900 to-slate-800 flex items-center justify-center text-white text-3xl font-extrabold">
                    {{ strtoupper(substr($teacher->name, 0, 1)) }}
                </div>
            @endif
        </div>
        <!-- Rating badge -->
        <div class="absolute -bottom-2 inset-x-0 mx-auto w-max px-2.5 py-0.5 rounded-full bg-slate-900 text-amber-400 text-xs font-bold shadow-md flex items-center gap-1">
            <svg class="w-3.5 h-3.5 fill-amber-400" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
            <span>{{ $teacher->rating }}</span>
        </div>
    </div>

    <!-- Info -->
    <h4 class="text-base font-extrabold text-slate-900 group-hover:text-orange-600 transition-colors mb-1">
        {{ $teacher->name }}
    </h4>
    <p class="text-xs font-semibold text-orange-600 mb-2">
        {{ $teacher->specialty }}
    </p>
    <div class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-slate-50 text-[11px] font-medium text-slate-500 mb-4 border border-slate-100">
        <svg class="w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
        <span class="truncate max-w-[200px]">{{ $teacher->university }}</span>
    </div>

    <!-- Bio excerpt -->
    <p class="text-xs text-slate-500 leading-relaxed line-clamp-3 mb-4">
        {{ $teacher->bio }}
    </p>

    <!-- Experience tag -->
    <div class="mt-auto pt-3 border-t border-slate-100 w-full flex items-center justify-center gap-2 text-xs font-semibold text-slate-600">
        <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
        <span>{{ $teacher->experience_years }}+ Tahun Pengalaman Industri</span>
    </div>
</div>
