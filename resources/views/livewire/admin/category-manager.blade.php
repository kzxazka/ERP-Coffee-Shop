<div class="max-w-5xl mx-auto">
    
    <div class="flex items-center justify-between mb-6">
        <h2 class="text-2xl font-bold text-gray-800">Kelola Kategori Menu</h2>
    </div>

    @if (session()->has('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-6">
            {{ session('success') }}
        </div>
    @endif

    <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
        
        <div class="md:col-span-1">
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 sticky top-6">
                
                <h3 class="text-lg font-bold text-gray-800 mb-4 border-b pb-2">
                    {{ $editingId ? 'Edit Kategori' : 'Tambah Baru' }}
                </h3>
                
                <form wire:submit.prevent="save">
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Nama Kategori</label>
                        <input type="text" 
                               wire:model="name" 
                               placeholder="Contoh: Snack" 
                               class="w-full rounded-lg border-gray-300 focus:ring-[#6F4E37] focus:border-[#6F4E37]">
                        @error('name') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                    </div>

                    <div class="flex gap-2">
                        <button type="submit" class="flex-1 bg-[#6F4E37] text-white py-2 rounded-lg font-bold hover:bg-[#5a3f2b] transition flex justify-center items-center">
                            <span wire:loading.remove>{{ $editingId ? 'Update' : 'Simpan' }}</span>
                            <span wire:loading class="text-sm">Proses...</span>
                        </button>

                        @if($editingId)
                            <button type="button" wire:click="cancelEdit" class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition">
                                Batal
                            </button>
                        @endif
                    </div>
                </form>
            </div>
        </div>

        <div class="md:col-span-2">
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
                <table class="w-full text-left border-collapse">
                    <thead class="bg-gray-50 border-b">
                        <tr>
                            <th class="p-4 text-sm font-semibold text-gray-600">Nama Kategori</th>
                            <th class="p-4 text-sm font-semibold text-gray-600">Slug</th>
                            <th class="p-4 text-sm font-semibold text-gray-600 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse($categories as $cat)
                        <tr class="hover:bg-gray-50 {{ $editingId == $cat->id ? 'bg-yellow-50' : '' }}">
                            <td class="p-4 text-gray-800 font-medium">{{ $cat->name }}</td>
                            <td class="p-4 text-gray-500 text-sm italic">{{ $cat->slug }}</td>
                            <td class="p-4 text-right">
                                <div class="flex justify-end gap-3">
                                    <button wire:click="edit({{ $cat->id }})" 
                                            class="text-yellow-600 hover:text-yellow-800 text-sm font-medium transition">
                                        Edit
                                    </button>
                                    
                                    <span class="text-gray-300">|</span>

                                    <button wire:click="delete({{ $cat->id }})" 
                                            wire:confirm="Yakin mau hapus kategori '{{ $cat->name }}'?"
                                            class="text-red-500 hover:text-red-700 text-sm font-medium transition">
                                        Hapus
                                    </button>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="3" class="p-8 text-center text-gray-400 italic">
                                Belum ada kategori. Silakan tambah di samping.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </div>
</div>