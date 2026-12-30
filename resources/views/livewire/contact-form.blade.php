<div>
    @if ($isSubmitted)
        <div class="rounded-3xl p-8 bg-emerald-50 border border-emerald-200 text-center text-emerald-900 shadow-sm animate-fade-in">
            <div class="w-16 h-16 rounded-full bg-emerald-100 text-emerald-600 flex items-center justify-center mx-auto mb-4">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
            </div>
            <h4 class="text-xl font-extrabold mb-2">Pesan Berhasil Terkirim!</h4>
            <p class="text-sm text-emerald-700 max-w-md mx-auto mb-6">
                Terima kasih telah menghubungi Dilesin Academy. Konselor akademik kami akan mempelajari kebutuhan belajar Anda dan menghubungi melalui WhatsApp/Email maksimal 1x24 jam.
            </p>
            <button type="button" wire:click="$set('isSubmitted', false)" class="px-5 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs shadow-md transition">
                Kirim Pesan Lainnya
            </button>
        </div>
    @else
        <form wire:submit.prevent="submit" class="space-y-5">
            <!-- Name and Email Row -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <div>
                    <label for="name" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">
                        Nama Lengkap <span class="text-red-500">*</span>
                    </label>
                    <input type="text" 
                           id="name"
                           wire:model="name"
                           placeholder="Contoh: Muhammad Farhan"
                           class="w-full px-4 py-3 rounded-2xl bg-slate-50 border @error('name') border-red-400 bg-red-50/30 @else border-slate-200 @enderror focus:bg-white focus:border-blue-500 focus:ring-4 focus:ring-blue-100 text-sm font-medium transition">
                    @error('name')
                        <span class="text-xs text-red-600 font-semibold mt-1 block">{{ $message }}</span>
                    @enderror
                </div>

                <div>
                    <label for="email" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">
                        Alamat Email <span class="text-red-500">*</span>
                    </label>
                    <input type="email" 
                           id="email"
                           wire:model="email"
                           placeholder="nama@email.com"
                           class="w-full px-4 py-3 rounded-2xl bg-slate-50 border @error('email') border-red-400 bg-red-50/30 @else border-slate-200 @enderror focus:bg-white focus:border-blue-500 focus:ring-4 focus:ring-blue-100 text-sm font-medium transition">
                    @error('email')
                        <span class="text-xs text-red-600 font-semibold mt-1 block">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            <!-- Phone and Subject Row -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <div>
                    <label for="phone" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">
                        Nomor WhatsApp / HP
                    </label>
                    <input type="tel" 
                           id="phone"
                           wire:model="phone"
                           placeholder="081234567890"
                           class="w-full px-4 py-3 rounded-2xl bg-slate-50 border @error('phone') border-red-400 bg-red-50/30 @else border-slate-200 @enderror focus:bg-white focus:border-blue-500 focus:ring-4 focus:ring-blue-100 text-sm font-medium transition">
                    @error('phone')
                        <span class="text-xs text-red-600 font-semibold mt-1 block">{{ $message }}</span>
                    @enderror
                </div>

                <div>
                    <label for="subject" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">
                        Subjek Pesan <span class="text-red-500">*</span>
                    </label>
                    <select id="subject" 
                            wire:model="subject"
                            class="w-full px-4 py-3 rounded-2xl bg-slate-50 border @error('subject') border-red-400 bg-red-50/30 @else border-slate-200 @enderror focus:bg-white focus:border-blue-500 focus:ring-4 focus:ring-blue-100 text-sm font-medium transition">
                        <option value="">Pilih topik pertanyaan...</option>
                        <option value="Bootcamp Web Development">Konsultasi Bootcamp Web Dev</option>
                        <option value="Bootcamp Class C#">Konsultasi Bootcamp C# & .NET</option>
                        <option value="Bootcamp Basis Data">Konsultasi Bootcamp Basis Data</option>
                        <option value="Webinar & Workshop Tech">Webinar & Event Coding</option>
                        <option value="Konsultasi Karier Developer">Roadmap Belajar & Karier IT</option>
                        <option value="Kendala Teknis Akun">Kendala Akun & Pembayaran</option>
                        <option value="Kerjasama Industri & Kemitraan">Kerjasama Industri & Kampus</option>
                        <option value="Lainnya">Pertanyaan Lainnya</option>
                    </select>
                    @error('subject')
                        <span class="text-xs text-red-600 font-semibold mt-1 block">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            <!-- Message Area -->
            <div>
                <label for="message" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">
                    Isi Pesan / Pertanyaan <span class="text-red-500">*</span>
                </label>
                <textarea id="message" 
                          wire:model="message"
                          rows="4" 
                          placeholder="Tuliskan pertanyaan, kelas yang diminati, atau kebutuhan bimbingan belajar Anda secara detail..."
                          class="w-full px-4 py-3 rounded-2xl bg-slate-50 border @error('message') border-red-400 bg-red-50/30 @else border-slate-200 @enderror focus:bg-white focus:border-blue-500 focus:ring-4 focus:ring-blue-100 text-sm font-medium transition"></textarea>
                @error('message')
                    <span class="text-xs text-red-600 font-semibold mt-1 block">{{ $message }}</span>
                @enderror
            </div>

            <!-- Submit Button with loading spinner -->
            <button type="submit" 
                    wire:loading.attr="disabled"
                    class="w-full sm:w-auto inline-flex items-center justify-center gap-2.5 px-8 py-4 rounded-2xl text-sm font-bold text-white bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-700 hover:to-blue-800 shadow-lg shadow-blue-500/25 active:scale-98 transition disabled:opacity-75">
                <span wire:loading.remove wire:target="submit">Kirim Pesan Sekarang</span>
                <span wire:loading wire:target="submit" class="flex items-center gap-2">
                    <svg class="animate-spin w-4 h-4 text-white" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                    Mengirimkan pesan...
                </span>
                <svg wire:loading.remove wire:target="submit" class="w-4 h-4 text-amber-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
            </button>
        </form>
    @endif
</div>
