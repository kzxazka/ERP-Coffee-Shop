<div class="max-w-5xl mx-auto">
    
    <div class="flex items-center justify-between mb-6">
        <h2 class="text-2xl font-bold text-gray-800">
            {{ $productId ? 'Edit Menu' : 'Tambah Menu Baru' }}
        </h2>
        <a href="{{ route('admin.products') }}" class="text-sm text-gray-600 hover:text-[#6F4E37] underline">&larr; Kembali</a>
    </div>

    @if (session()->has('error'))
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-6" role="alert">
            <strong class="font-bold">Gagal Menyimpan!</strong>
            <span class="block sm:inline">{{ session('error') }}</span>
        </div>
    @endif
    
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
                                    <option value="">-- Pilih Kategori --</option>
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
                            
                            <div class="mb-2">
                                @if ($newImage)
                                    <img src="{{ $newImage->temporaryUrl() }}" class="w-32 h-32 object-cover rounded-lg border">
                                @elseif($image)
                                    <img src="{{ asset('storage/'.$image) }}" class="w-32 h-32 object-cover rounded-lg border">
                                @else
                                    <div class="w-32 h-32 bg-gray-100 rounded-lg flex items-center justify-center text-gray-400 border border-dashed border-gray-300">
                                        No Image
                                    </div>
                                @endif
                            </div>

                            <input type="file" wire:model="newImage" accept="image/*" class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-[#6F4E37] file:text-white hover:file:bg-[#5a3f2b]">
                            
                            <div wire:loading wire:target="newImage" class="text-sm text-[#6F4E37] mt-1">Uploading...</div>
                            @error('newImage') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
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
                            <div class="flex gap-4 items-start bg-gray-50 p-3 rounded-lg border border-gray-100">
                                <div class="flex-1">
                                    <select wire:model="recipeItems.{{ $index }}.ingredient_id" class="w-full rounded-lg border-gray-300 text-sm focus:ring-[#6F4E37]">
                                        <option value="">-- Pilih Bahan --</option>
                                        @foreach($ingredients as $ing)
                                            <option value="{{ $ing->id }}">
                                                {{ $ing->name }} (Stok: {{ $ing->stock }} {{ $ing->unit }})
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('recipeItems.'.$index.'.ingredient_id') <span class="text-red-500 text-xs">Pilih bahan</span> @enderror
                                </div>

                                <div class="w-24">
                                    <input type="number" wire:model="recipeItems.{{ $index }}.quantity" placeholder="Qty" class="w-full rounded-lg border-gray-300 text-sm focus:ring-[#6F4E37]">
                                    @error('recipeItems.'.$index.'.quantity') <span class="text-red-500 text-xs">Isi jumlah</span> @enderror
                                </div>

                                <button type="button" wire:click="removeIngredient({{ $index }})" class="text-red-500 hover:text-red-700 p-2" title="Hapus baris ini">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                </button>
                            </div>
                        @endforeach

                        @if(empty($recipeItems))
                            <p class="text-sm text-gray-400 italic text-center py-4 bg-gray-50 rounded-lg border border-dashed border-gray-300">
                                Belum ada bahan baku. Klik tombol tambah di atas.
                            </p>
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

                    <button type="submit" wire:loading.attr="disabled" class="w-full bg-[#6F4E37] text-white py-3 rounded-lg font-bold hover:bg-[#5a3f2b] transition shadow-lg flex justify-center items-center">
                        <span wire:loading.remove>Simpan Menu</span>
                        <span wire:loading>Menyimpan...</span>
                    </button>
                </div>
            </div>

        </div>
    </form>
</div>

<script>
    document.addEventListener('livewire:init', () => {
        // Mendengarkan error upload spesifik dari Livewire
        Livewire.hook('upload:error', (name, error) => {
            alert("DEBUG JS: Upload Gagal!\n\nPesan Error: " + error);
            console.error("Detail Error Upload:", error);
        });

        // Mendengarkan progress (buat mastiin jalan)
        Livewire.hook('upload:progress', (name, progress) => {
            console.log("Sedang upload: " + progress + "%");
        });
    });
</script>