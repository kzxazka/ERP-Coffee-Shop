<div class="max-w-3xl mx-auto mt-10">
    
    <div class="mb-6 flex items-center justify-between">
        <h2 class="text-2xl font-bold text-gray-800">Belanja Stok (Restock)</h2>
        <a href="{{ route('admin.inventory') }}" class="text-sm text-gray-600 hover:text-[#6F4E37] underline">&larr; Kembali</a>
    </div>

    <div class="bg-white rounded-xl shadow-md border border-gray-200 overflow-hidden">
        <div class="p-8">
            <form wire:submit.prevent="save" class="space-y-8">
                
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2">Bahan Apa yang Dibeli?</label>
                    <select wire:model.live="ingredient_id" class="w-full rounded-lg border-gray-300 focus:ring-[#6F4E37] focus:border-[#6F4E37] py-3">
                        <option value="">-- Pilih Bahan Baku --</option>
                        @foreach($ingredients as $ing)
                            <option value="{{ $ing->id }}">{{ $ing->name }} (Satuan Sistem: {{ $ing->unit }})</option>
                        @endforeach
                    </select>
                    @error('ingredient_id') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                </div>

                <div class="bg-blue-50 p-6 rounded-xl border border-blue-100">
                    <h3 class="text-blue-800 font-bold mb-4 text-sm uppercase tracking-wide">Detail Kemasan</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-1">Isi per Kemasan</label>
                            <div class="flex items-center">
                                <input type="number" wire:model.live="pack_size" class="w-full rounded-l-lg border-gray-300 focus:ring-[#6F4E37]" placeholder="Contoh: 1000">
                                <span class="bg-gray-200 px-4 py-2.5 rounded-r-lg border border-l-0 border-gray-300 text-gray-600 text-sm">
                                    Unit
                                </span>
                            </div>
                            <p class="text-xs text-gray-500 mt-1">Contoh: 1 Liter = isi 1000, 1 Kg = isi 1000. (ml/gr)</p>
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-1">Jumlah Dibeli (Qty)</label>
                            <div class="flex items-center">
                                <input type="number" wire:model.live="buy_qty" class="w-full rounded-l-lg border-gray-300 focus:ring-[#6F4E37]" placeholder="Contoh: 5">
                                <span class="bg-gray-200 px-4 py-2.5 rounded-r-lg border border-l-0 border-gray-300 text-gray-600 text-sm">
                                    Pcs/Botol
                                </span>
                            </div>
                        </div>
                    </div>

                    <div class="mt-6 flex items-center justify-between bg-white p-4 rounded-lg border border-blue-100 shadow-sm">
                        <span class="text-sm text-gray-600">Total masuk ke Gudang:</span>
                        <span class="text-xl font-bold text-blue-700">
                            + {{ number_format($this->totalAdded, 0, ',', '.') }} <span class="text-sm font-normal text-gray-500">Unit</span>
                        </span>
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2">Total Uang yang Dikeluarkan (Rp)</label>
                    <input type="number" wire:model="total_price" class="w-full rounded-lg border-gray-300 focus:ring-[#6F4E37] focus:border-[#6F4E37] py-3 text-lg font-bold text-gray-800" placeholder="0">
                    <p class="text-xs text-gray-500 mt-1">Sistem akan otomatis mencatat ini di Laporan Keuangan.</p>
                    @error('total_price') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                </div>

                <div class="flex justify-end pt-4">
                    <button type="submit" class="w-full md:w-auto px-8 py-3 bg-[#6F4E37] text-white rounded-xl hover:bg-[#5a3f2b] transition font-bold shadow-lg flex items-center justify-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path></svg>
                        Simpan Stok Masuk
                    </button>
                </div>

            </form>
        </div>
    </div>
</div>