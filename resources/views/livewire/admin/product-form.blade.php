<div class="max-w-5xl mx-auto">
    
    <div class="flex items-center justify-between mb-6">
        <h2 class="text-2xl font-bold text-gray-800">
            {{ $productId ? 'Edit Menu' : 'Tambah Menu Baru' }}
        </h2>
        <a href="{{ route('dashboard') }}" class="text-sm text-gray-600 hover:text-[#6F4E37] underline">&larr; Kembali</a>
    </div>

    <form wire:submit.prevent="save">
        
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            
            <div class="lg:col-span-2 space-y-6">
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                    <h3 class="text-lg font-bold text-gray-800 mb-4 border-b pb-2">Informasi Produk</h3>
                    
                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Nama Menu</label>
                            <input type="text" wire:model="name" class="w-full rounded-lg border-gray-300 focus:ring-[#6F4E37] focus:border-[#6F4E37]">
                            @error('name') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                        </div>

                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Harga Jual (Rp)</label>
                                <input type="number" wire:model="price" class="w-full rounded-lg border-gray-300 focus:ring-[#6F4E37] focus:border-[#6F4E37]">
                                @error('price') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Kategori</label>
                                <select wire:model="category_id" class="w-full rounded-lg border-gray-300 focus:ring-[#6F4E37] focus:border-[#6F4E37]">
                                    <option value="">-- Pilih --</option>
                                    @foreach($categories as $cat)
                                        <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                                    @endforeach
                                </select>
                                @error('category_id') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700">Deskripsi</label>
                            <textarea wire:model="description" rows="3" class="w-full rounded-lg border-gray-300 focus:ring-[#6F4E37] focus:border-[#6F4E37]"></textarea>
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Foto Produk</label>
                            @if ($newImage)
                                <img src="{{ $newImage->temporaryUrl() }}" class="w-32 h-32 object-cover rounded-lg mb-2 border">
                            @elseif($image)
                                <img src="{{ asset('storage/'.$image) }}" class="w-32 h-32 object-cover rounded-lg mb-2 border">
                            @endif
                            <input type="file" wire:model="newImage" class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-[#6F4E37] file:text-white hover:file:bg-[#5a3f2b]">
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                    <div class="flex justify-between items-center mb-4 border-b pb-2">
                        <h3 class="text-lg font-bold text-gray-800">Resep & Takaran</h3>
                        <button type="button" wire:click="addIngredient" class="text-sm text-[#6F4E37] font-bold hover:underline">+ Tambah Bahan</button>
                    </div>

                    <div class="space-y-3">
                        @foreach($recipeItems as $index => $item)
                            <div class="flex gap-4 items-start">
                                <div class="flex-1">
                                    <select wire:model="recipeItems.{{ $index }}.ingredient_id" class="w-full rounded-lg border-gray-300 text-sm focus:ring-[#6F4E37]">
                                        <option value="">-- Pilih Bahan --</option>
                                        @foreach($ingredients as $ing)
                                            <option value="{{ $ing->id }}">
                                                {{ $ing->name }} (Stok: {{ $ing->stock }} {{ $ing->unit }})
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('recipeItems.'.$index.'.ingredient_id') <span class="text-red-500 text-xs">Wajib isi</span> @enderror
                                </div>

                                <div class="w-24">
                                    <input type="number" wire:model="recipeItems.{{ $index }}.quantity" placeholder="Qty" class="w-full rounded-lg border-gray-300 text-sm focus:ring-[#6F4E37]">
                                    @error('recipeItems.'.$index.'.quantity') <span class="text-red-500 text-xs">Wajib</span> @enderror
                                </div>

                                <button type="button" wire:click="removeIngredient({{ $index }})" class="text-red-500 hover:text-red-700 p-2">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                </button>
                            </div>
                        @endforeach

                        @if(empty($recipeItems))
                            <p class="text-sm text-gray-400 italic text-center py-4">Belum ada bahan. Klik tambah bahan di atas.</p>
                        @endif
                    </div>
                </div>
            </div>

            <div class="lg:col-span-1">
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 sticky top-6">
                    <h3 class="text-lg font-bold text-gray-800 mb-4">Publish</h3>
                    
                    <div class="flex items-center mb-6">
                        <input type="checkbox" wire:model="is_active" class="rounded border-gray-300 text-[#6F4E37] focus:ring-[#6F4E37] h-5 w-5">
                        <label class="ml-2 text-sm text-gray-700">Tampilkan di Menu?</label>
                    </div>

                    <button type="submit" class="w-full bg-[#6F4E37] text-white py-3 rounded-lg font-bold hover:bg-[#5a3f2b] transition shadow-lg">
                        Simpan Menu
                    </button>
                </div>
            </div>

        </div>
    </form>
</div>