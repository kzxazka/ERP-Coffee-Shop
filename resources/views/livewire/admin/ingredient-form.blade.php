<div class="max-w-4xl mx-auto">
    
    <div class="flex items-center justify-between mb-6">
        <h2 class="text-2xl font-bold text-gray-800">
            {{ $ingredientId ? 'Edit Bahan Baku' : 'Tambah Stok Baru' }}
        </h2>
        <a href="{{ route('admin.inventory') }}" class="text-sm text-gray-600 hover:text-[#6F4E37] underline">
            &larr; Kembali
        </a>
    </div>

    <div class="bg-white rounded-lg shadow-md overflow-hidden px-4 py-4">
        
        <div class="bg-gray-50 px-8 py-4 border-b border-gray-200">
            <p class="text-sm text-gray-500">Lengkapi data di bawah ini untuk database inventory.</p>
        </div>

        <div class="p-8">
            <form wire:submit.prevent="save" class="space-y-6">
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Nama Bahan</label>
                    <input type="text" wire:model="name" class="w-full rounded-md border-gray-300 shadow-sm focus:border-[#6F4E37] focus:ring focus:ring-[#6F4E37] focus:ring-opacity-50 py-2.5 px-3" placeholder="Contoh: Susu UHT">
                    @error('name') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Satuan</label>
                        <select wire:model="unit" class="w-full rounded-md border-gray-300 shadow-sm focus:border-[#6F4E37] focus:ring focus:ring-[#6F4E37] focus:ring-opacity-50 py-2.5 px-3">
                            <option value="kilogram">Kilogram (kg)</option>
                            <option value="gram">Gram (gr)</option>
                            <option value="ml">Mililiter (ml)</option>
                            <option value="pcs">Pieces (pcs)</option>
                            <option value="botol">Botol</option>
                            <option value="pack">Pack</option>
                        </select>
                        @error('unit') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Harga Modal (Rp)</label>
                        <input type="number" wire:model="cost_per_unit" class="w-full rounded-md border-gray-300 shadow-sm focus:border-[#6F4E37] focus:ring focus:ring-[#6F4E37] focus:ring-opacity-50 py-2.5 px-3" placeholder="0">
                        @error('cost_per_unit') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                    </div>
                </div>

                <div class="border-t border-gray-100 my-4"></div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Stok Saat Ini</label>
                        <input type="number" wire:model="stock" class="w-full rounded-md border-gray-300 shadow-sm focus:border-[#6F4E37] focus:ring focus:ring-[#6F4E37] focus:ring-opacity-50 py-2.5 px-3">
                        @error('stock') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Alert Batas Minim</label>
                        <input type="number" wire:model="min_stock" class="w-full rounded-md border-gray-300 shadow-sm focus:border-[#6F4E37] focus:ring focus:ring-[#6F4E37] focus:ring-opacity-50 py-2.5 px-3">
                        @error('min_stock') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                    </div>
                </div>

                <div class="flex justify-end gap-3 pt-4">
                    <a href="{{ route('admin.inventory') }}" class="px-4 py-2 bg-gray-100 text-gray-700 rounded-md hover:bg-gray-200 transition text-sm font-medium">Batal</a>
                    <button type="submit" class="px-4 py-2 bg-[#6F4E37] text-white rounded-md hover:bg-[#5a3f2b] transition text-sm font-medium shadow-sm">
                        Simpan Data
                    </button>
                </div>

            </form>
        </div>
    </div>
</div>