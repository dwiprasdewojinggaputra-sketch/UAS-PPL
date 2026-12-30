<div>
    <!-- Filter & Search Toolbar -->
    <div class="bg-white rounded-3xl p-6 lg:p-8 shadow-sm border border-slate-100 mb-10">
        <!-- Top Search and Sorting Row -->
        <div class="flex flex-col md:flex-row items-stretch md:items-center justify-between gap-4 mb-6">
            <!-- Search bar -->
            <div class="relative flex-1">
                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-slate-400">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                </div>
                <input type="text" 
                       wire:model.live.debounce.300ms="search" 
                       placeholder="Cari nama kelas, materi, atau nama tutor..."
                       class="w-full pl-11 pr-10 py-3.5 rounded-2xl bg-slate-50 border border-slate-200 focus:bg-white focus:border-blue-500 focus:ring-4 focus:ring-blue-100 text-sm font-medium transition duration-200">
                @if ($search)
                    <button wire:click="$set('search', '')" class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-slate-400 hover:text-slate-600">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                @endif
            </div>

            <!-- Level & Price Dropdown / Quick Selectors -->
            <div class="flex flex-wrap items-center gap-3">
                <!-- Level Select -->
                <div class="relative min-w-[130px]">
                    <select wire:model.live="selectedLevel" 
                            class="w-full appearance-none pl-4 pr-9 py-3 rounded-2xl bg-slate-50 border border-slate-200 text-xs sm:text-sm font-semibold text-slate-700 focus:bg-white focus:border-blue-500 focus:ring-2 focus:ring-blue-100">
                        <option value="">Semua Jenjang</option>
                        <option value="SD">SD</option>
                        <option value="SMP">SMP</option>
                        <option value="SMA">SMA</option>
                        <option value="Umum">Umum</option>
                    </select>
                    <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none text-slate-400">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                    </div>
                </div>

                <!-- Price Filter -->
                <div class="relative min-w-[130px]">
                    <select wire:model.live="priceFilter" 
                            class="w-full appearance-none pl-4 pr-9 py-3 rounded-2xl bg-slate-50 border border-slate-200 text-xs sm:text-sm font-semibold text-slate-700 focus:bg-white focus:border-blue-500 focus:ring-2 focus:ring-blue-100">
                        <option value="">Semua Biaya</option>
                        <option value="gratis">Kelas Gratis</option>
                        <option value="berbayar">Program Berbayar</option>
                    </select>
                    <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none text-slate-400">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                    </div>
                </div>

                <!-- Sorting Select -->
                <div class="relative min-w-[140px]">
                    <select wire:model.live="sortBy" 
                            class="w-full appearance-none pl-4 pr-9 py-3 rounded-2xl bg-slate-50 border border-slate-200 text-xs sm:text-sm font-semibold text-slate-700 focus:bg-white focus:border-blue-500 focus:ring-2 focus:ring-blue-100">
                        <option value="terbaru">Terbaru</option>
                        <option value="terpopuler">Terpopuler</option>
                        <option value="harga-terendah">Biaya Terendah</option>
                        <option value="harga-tertinggi">Biaya Tertinggi</option>
                    </select>
                    <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none text-slate-400">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                    </div>
                </div>
            </div>
        </div>

        <!-- Categories horizontal pills -->
        <div class="pt-4 border-t border-slate-100">
            <div class="flex items-center gap-2 overflow-x-auto pb-2 scrollbar-none">
                <button type="button" 
                        wire:click="$set('selectedCategory', '')" 
                        class="px-4 py-2 rounded-xl text-xs sm:text-sm font-bold whitespace-nowrap transition-all duration-150 {{ $selectedCategory === '' ? 'bg-orange-500 text-white shadow-md shadow-orange-500/20' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
                    Semua Kategori ({{ $courses->total() }})
                </button>
                @foreach ($categories as $cat)
                    <button type="button" 
                            wire:click="$set('selectedCategory', '{{ $cat->id }}')" 
                            class="px-4 py-2 rounded-xl text-xs sm:text-sm font-bold whitespace-nowrap transition-all duration-150 {{ $selectedCategory == $cat->id ? 'bg-orange-500 text-white shadow-md shadow-orange-500/20' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
                        {{ $cat->name }}
                        <span class="ml-1 text-[11px] opacity-75">({{ $cat->courses_count }})</span>
                    </button>
                @endforeach
            </div>
        </div>

        <!-- Active Filter Indicator & Reset Button -->
        @if ($search || $selectedCategory || $selectedLevel || $priceFilter || $sortBy !== 'terbaru')
            <div class="mt-4 pt-3 border-t border-slate-100 flex items-center justify-between flex-wrap gap-2 text-xs">
                <div class="flex items-center gap-2 text-slate-500">
                    <span>Filter aktif:</span>
                    @if ($search)
                        <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-md bg-blue-50 text-blue-700 font-semibold">
                            Cari: "{{ $search }}"
                        </span>
                    @endif
                    @if ($selectedCategory)
                        <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-md bg-blue-50 text-blue-700 font-semibold">
                            Kategori dipilih
                        </span>
                    @endif
                    @if ($selectedLevel)
                        <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-md bg-blue-50 text-blue-700 font-semibold">
                            Jenjang: {{ $selectedLevel }}
                        </span>
                    @endif
                    @if ($priceFilter)
                        <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-md bg-blue-50 text-blue-700 font-semibold">
                            Biaya: {{ ucfirst($priceFilter) }}
                        </span>
                    @endif
                </div>
                <button wire:click="resetFilters" class="font-bold text-red-500 hover:text-red-700 transition flex items-center gap-1">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                    Reset Semua Filter
                </button>
            </div>
        @endif
    </div>

    <!-- Livewire Loading State Indicator -->
    <div wire:loading.delay class="w-full text-center py-6">
        <div class="inline-flex items-center gap-3 px-5 py-2.5 rounded-full bg-white shadow-md border border-slate-100 text-blue-600 font-semibold text-sm">
            <svg class="animate-spin w-5 h-5 text-blue-600" fill="none" viewBox="0 0 24 24">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
            </svg>
            <span>Memperbarui daftar kelas...</span>
        </div>
    </div>

    <!-- Course Cards Grid -->
    @if ($courses->count() > 0)
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach ($courses as $course)
                <x-course-card :course="$course" />
            @endforeach
        </div>

        <!-- Pagination -->
        <div class="mt-12">
            {{ $courses->links() }}
        </div>
    @else
        <!-- Empty State -->
        <div class="bg-white rounded-3xl p-12 text-center border border-slate-100 shadow-sm max-w-xl mx-auto my-8">
            <div class="w-20 h-20 rounded-full bg-blue-50 text-blue-600 flex items-center justify-center mx-auto mb-4">
                <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
            </div>
            <h3 class="text-xl font-extrabold text-slate-900 mb-2">Program Tidak Ditemukan</h3>
            <p class="text-sm text-slate-500 mb-6 leading-relaxed">
                Tidak ada program kelas yang cocok dengan kata kunci atau filter yang Anda pilih. Silakan coba gunakan kata kunci lain.
            </p>
            <button type="button" 
                    wire:click="resetFilters" 
                    class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl font-bold text-sm text-white bg-blue-600 hover:bg-blue-700 shadow-md transition">
                <span>Tampilkan Semua Program</span>
            </button>
        </div>
    @endif
</div>
