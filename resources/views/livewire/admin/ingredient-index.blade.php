<div class="max-w-7xl mx-auto"> <div class="bg-white rounded-xl shadow-sm border border-gray-200">
        
        <div class="flex justify-between items-center p-6 border-b border-gray-100">
            <div>
                <h1 class="text-xl font-bold text-gray-800">Stok Bahan Baku</h1>
                <p class="text-sm text-gray-500 mt-1">Monitoring inventory real-time</p>
            </div>
            
            <div class="flex gap-2 mt-4 md:mt-0">
                <a href="{{ route('admin.inventory.create') }}" class="bg-gray-100 text-gray-700 px-4 py-2 rounded-lg hover:bg-gray-200 transition text-sm font-bold border border-gray-300">
                    + Master Data Baru
                </a>

                <a href="{{ route('admin.inventory.restock') }}" class="bg-[#6F4E37] text-white px-4 py-2 rounded-lg hover:bg-[#5a3f2b] transition flex items-center gap-2 text-sm font-bold shadow-sm">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                    Restock / Belanja
                </a>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Nama Bahan</th>
                        <th class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Stok</th>
                        <th class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Satuan</th>
                        <th class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Modal</th>
                        <th class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Status</th>
                        <th class="px-6 py-4 text-right text-xs font-bold text-gray-500 uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @foreach($ingredients as $item)
                    <tr class="hover:bg-gray-50 transition duration-150">
                        <td class="px-6 py-4 font-medium text-gray-900">{{ $item->name }}</td>
                        
                        <td class="px-6 py-4 text-sm">
                            <span class="font-bold {{ $item->stock < $item->min_stock ? 'text-red-600' : 'text-gray-900' }}">
                                {{ number_format($item->stock, 0, ',', '.') }}
                            </span>
                        </td>
                        
                        <td class="px-6 py-4 text-sm text-gray-500">{{ $item->unit }}</td>
                        <td class="px-6 py-4 text-sm text-gray-500">Rp {{ number_format($item->cost_per_unit, 0, ',', '.') }}</td>
                        
                        <td class="px-6 py-4">
                            @if($item->stock <= 0)
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800">
                                    Habis
                                </span>
                            @elseif($item->stock < $item->min_stock)
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">
                                    Menipis
                                </span>
                            @else
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                    Aman
                                </span>
                            @endif
                        </td>

                        <td class="px-6 py-4 text-right text-sm font-medium">
                            <a href="{{ route('admin.inventory.edit', $item->id) }}" class="text-[#6F4E37] hover:text-[#4A332A] hover:underline">
                                Edit
                            </a>

                            <span class="text-gray-300">|</span>
                            
                            <button wire:click="delete({{ $item->id }})" 
                                    wire:confirm="Yakin mau hapus stok {{ $item->name }}? Data tidak bisa dikembalikan."
                                    class="text-red-500 hover:text-red-700 transition">
                                Hapus
                            </button>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>