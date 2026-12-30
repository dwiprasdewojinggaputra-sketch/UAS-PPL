<x-layout.app title="Hubungi Kami" description="Layanan konsultasi dan pendaftaran kursus pemrograman & bimbingan belajar Dilesin Academy. Hubungi kami via formulir kontak, WhatsApp hotline, atau kunjungi kantor kami di Purwokerto.">

    <!-- Header Section -->
    <section class="bg-gradient-to-b from-blue-50/80 via-white to-slate-50 py-14 lg:py-20 border-b border-slate-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center max-w-3xl">
            <span class="text-xs font-extrabold uppercase tracking-widest text-blue-600 bg-blue-100/70 px-3.5 py-1 rounded-full border border-blue-200">
                Pusat Bantuan & Konsultasi
            </span>
            <h1 class="text-3xl sm:text-5xl font-extrabold text-slate-900 tracking-tight mt-4 mb-4">
                Kami Siap Mendengar & Membimbing Anda
            </h1>
            <p class="text-sm sm:text-base text-slate-600 leading-relaxed">
                Punya pertanyaan seputar kurikulum, jadwal kursus, atau butuh rekomendasi kelas yang tepat? Tim konselor akademik kami siap membantu Anda.
            </p>
        </div>
    </section>

    <!-- Main Contact Section (Grid) -->
    <section class="py-16 bg-slate-50 min-h-[600px]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-start">
                <!-- Left Column (5 cols): Contact Info & Map Card -->
                <div class="lg:col-span-5 space-y-6">
                    <!-- Contact Cards -->
                    <div class="bg-white rounded-3xl p-6 sm:p-8 shadow-sm border border-slate-100 space-y-6">
                        <h2 class="text-xl font-extrabold text-slate-900 pb-4 border-b border-slate-100">
                            Informasi Kontak Resmi
                        </h2>

                        <!-- Address -->
                        <div class="flex items-start gap-4">
                            <div class="w-12 h-12 rounded-2xl bg-blue-50 text-blue-600 flex items-center justify-center shrink-0">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                            </div>
                            <div>
                                <h3 class="text-sm font-bold text-slate-900 mb-1">Alamat Kantor Pusat</h3>
                                <p class="text-xs sm:text-sm text-slate-500 leading-relaxed">{{ $contactInfo['address'] }}</p>
                            </div>
                        </div>

                        <!-- WhatsApp -->
                        <div class="flex items-start gap-4">
                            <div class="w-12 h-12 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center shrink-0">
                                <svg class="w-6 h-6 fill-current" viewBox="0 0 24 24"><path d="M12.031 6.172c-3.181 0-5.767 2.586-5.768 5.766-.001 1.298.38 2.27 1.019 3.287l-.711 2.598 2.664-.698c.97.531 1.769.82 2.796.821 3.18 0 5.767-2.587 5.767-5.766.001-3.182-2.585-5.768-5.767-5.768zm0 10.421c-.887 0-1.636-.25-2.342-.668l-.168-.099-1.741.457.464-1.697-.109-.174c-.456-.724-.698-1.503-.697-2.472.001-2.569 2.09-4.658 4.66-4.658 2.568 0 4.657 2.089 4.658 4.659-.001 2.57-2.09 4.659-4.661 4.659zm9.969-4.658c0 5.514-4.486 10-10 10-1.758 0-3.411-.456-4.856-1.254l-5.144 1.348 1.373-5.018c-.876-1.488-1.373-3.228-1.373-5.076 0-5.514 4.486-10 10-10s10 4.486 10 10z"/></svg>
                            </div>
                            <div>
                                <h3 class="text-sm font-bold text-slate-900 mb-1">WhatsApp Hotline 24/7</h3>
                                <p class="text-xs sm:text-sm text-slate-500">{{ $contactInfo['whatsapp'] }}</p>
                                <a href="https://wa.me/6282220749747" target="_blank" rel="noopener" class="text-xs font-bold text-emerald-600 hover:text-emerald-700 inline-block mt-1">
                                    Chat Langsung Sekarang →
                                </a>
                            </div>
                        </div>

                        <!-- Email -->
                        <div class="flex items-start gap-4">
                            <div class="w-12 h-12 rounded-2xl bg-amber-50 text-amber-600 flex items-center justify-center shrink-0">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                            </div>
                            <div>
                                <h3 class="text-sm font-bold text-slate-900 mb-1">Email Resmi</h3>
                                <p class="text-xs sm:text-sm text-slate-500">{{ $contactInfo['email'] }}</p>
                            </div>
                        </div>

                        <!-- Hours -->
                        <div class="flex items-start gap-4">
                            <div class="w-12 h-12 rounded-2xl bg-purple-50 text-purple-600 flex items-center justify-center shrink-0">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            </div>
                            <div>
                                <h3 class="text-sm font-bold text-slate-900 mb-1">Jam Operasional Konsultasi</h3>
                                <p class="text-xs sm:text-sm text-slate-500 leading-relaxed">{{ $contactInfo['hours'] }}</p>
                            </div>
                        </div>
                    </div>

                    <!-- Map Simulation Card -->
                    <div class="bg-white rounded-3xl p-6 shadow-sm border border-slate-100 overflow-hidden">
                        <div class="flex items-center justify-between mb-4">
                            <h3 class="text-sm font-extrabold text-slate-900">Lokasi Kampus Bimbingan</h3>
                            <span class="text-xs text-blue-600 font-bold">Purwokerto - Banyumas</span>
                        </div>
                        <div class="aspect-[16/9] w-full rounded-2xl bg-gradient-to-tr from-slate-100 to-blue-50 border border-slate-200 flex flex-col items-center justify-center p-6 text-center">
                            <div class="w-12 h-12 rounded-full bg-blue-600 text-white flex items-center justify-center mb-2 shadow-md">
                                <svg class="w-6 h-6 text-amber-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                            </div>
                            <p class="text-xs font-bold text-slate-800">Dilesin Academy Learning Center</p>
                            <p class="text-[11px] text-slate-500 mt-1">Jl. Kalibener, Purwanegara, Purwokerto Timur</p>
                            <a href="https://www.google.com/maps/search/?api=1&query=Dilesin+Academy+Jl+Kalibener+Purwokerto" target="_blank" rel="noopener" class="mt-3 px-3 py-1.5 rounded-lg bg-white text-blue-600 text-xs font-bold border border-slate-200 shadow-2xs hover:bg-blue-50 transition">
                                Buka di Google Maps
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Right Column (7 cols): Interactive Livewire Contact Form -->
                <div class="lg:col-span-7 bg-white rounded-3xl p-6 sm:p-10 shadow-sm border border-slate-100">
                    <div class="mb-6 pb-6 border-b border-slate-100">
                        <h2 class="text-2xl font-extrabold text-slate-900 tracking-tight">Kirimkan Pesan atau Pertanyaan</h2>
                        <p class="text-xs sm:text-sm text-slate-500 mt-1">
                            Isi formulir di bawah ini dengan lengkap. Tim konselor kami akan merespons pesan Anda secepatnya.
                        </p>
                    </div>

                    <!-- Livewire 3 Contact Form Component -->
                    <livewire:contact-form />
                </div>
            </div>
        </div>
    </section>

</x-layout.app>
