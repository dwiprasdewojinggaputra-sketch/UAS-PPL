<x-layout.app title="Katalog Program Kursus & Bootcamp IT" description="Daftar lengkap kursus pemrograman, web development, C#, C++, basis data, game development, dan webinar teknologi di Dilesin Academy.">

    <!-- Page Header Banner -->
    <section class="bg-gradient-to-b from-slate-900 via-slate-900 to-slate-950 py-16 lg:py-24 border-b border-slate-800 text-white relative overflow-hidden">
        <div class="absolute top-0 right-1/4 w-96 h-96 bg-orange-500/10 rounded-full blur-3xl pointer-events-none"></div>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center max-w-3xl relative z-10">
            <span class="text-xs font-extrabold uppercase tracking-widest text-orange-400 bg-orange-500/10 px-4 py-1.5 rounded-full border border-orange-500/30">
                Katalog Program Resmi
            </span>
            <h1 class="text-3xl sm:text-5xl font-extrabold text-white tracking-tight mt-4 mb-4">
                Pilih Program Belajar Sesuai Target Kariermu
            </h1>
            <p class="text-sm sm:text-base text-slate-300 leading-relaxed">
                Temukan kursus pemrograman terbaik dengan kurikulum berbasis industri, bimbingan langsung software engineer, dan proyek portofolio nyata.
            </p>
        </div>
    </section>

    <!-- Catalog Content with Livewire 3 Component -->
    <section class="py-12 bg-slate-50 min-h-[600px]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <livewire:course-catalog />
        </div>
    </section>

</x-layout.app>
