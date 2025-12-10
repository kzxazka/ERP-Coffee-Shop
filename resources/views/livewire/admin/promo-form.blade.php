<div class="max-w-4xl mx-auto mt-8">
    
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-800">Broadcast Promo</h1>
        <p class="text-sm text-gray-500">Kirim info diskon/menu baru ke Email & WhatsApp pelanggan.</p>
    </div>

    @if (session()->has('success'))
        <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-6 rounded-r shadow-sm flex items-center gap-3">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
            {{ session('success') }}
        </div>
    @endif

    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
        <div class="p-8">
            <form wire:submit.prevent="sendPromo" class="space-y-6">
                
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2">Judul Promo (Subject Email)</label>
                    <input type="text" wire:model="title" class="w-full rounded-lg border-gray-300 focus:ring-[#6F4E37] focus:border-[#6F4E37] py-2.5 px-4" placeholder="Contoh: Diskon Gajian 50%!">
                    @error('title') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2">Kode Voucher (Opsional)</label>
                    <input type="text" wire:model="voucher_code" class="w-full md:w-1/2 rounded-lg border-gray-300 focus:ring-[#6F4E37] focus:border-[#6F4E37] py-2.5 px-4 uppercase tracking-widest" placeholder="SOREHEMAT">
                </div>

                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2">Isi Pesan (Body Email/WA)</label>
                    <textarea wire:model="message" rows="6" class="w-full rounded-lg border-gray-300 focus:ring-[#6F4E37] focus:border-[#6F4E37] py-3 px-4" placeholder="Halo kak, mampir yuk ke Sore Coffee..."></textarea>
                    <p class="text-xs text-gray-400 mt-2 text-right">Tips: Gunakan bahasa yang santai dan mengajak.</p>
                    @error('message') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                </div>

                <div class="bg-blue-50 p-4 rounded-lg flex items-start gap-3">
                    <svg class="w-6 h-6 text-blue-500 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    <div>
                        <h4 class="text-sm font-bold text-blue-800">Target Penerima</h4>
                        <p class="text-xs text-blue-600 mt-1">Pesan ini akan dikirim ke <strong>{{ \App\Models\User::where('role', 'customer')->count() }} Pelanggan</strong> terdaftar.</p>
                    </div>
                </div>

                <div class="flex justify-end pt-4 border-t border-gray-100">
                    <button type="submit" wire:loading.attr="disabled" class="bg-[#6F4E37] text-white px-8 py-3 rounded-xl font-bold hover:bg-[#5a3f2b] transition shadow-lg flex items-center gap-2">
                        <span wire:loading.remove>🚀 Kirim Blast Sekarang</span>
                        <span wire:loading>Sedang Memproses...</span>
                    </button>
                </div>

            </form>
        </div>
    </div>
</div>