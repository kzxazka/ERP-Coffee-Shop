<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    
    <div class="flex overflow-x-auto pb-4 mb-6 gap-3 no-scrollbar">
        <button wire:click="filterCategory(null)" class="px-4 py-2 rounded-full text-sm font-medium whitespace-nowrap transition-colors {{ is_null($selectedCategory) ? 'bg-[#6F4E37] text-white' : 'bg-gray-100 text-gray-600 hover:bg-gray-200' }}">
            Semua Menu
        </button>
        @foreach($categories as $cat)
            <button wire:click="filterCategory({{ $cat->id }})" class="px-4 py-2 rounded-full text-sm font-medium whitespace-nowrap transition-colors {{ $selectedCategory == $cat->id ? 'bg-[#6F4E37] text-white' : 'bg-gray-100 text-gray-600 hover:bg-gray-200' }}">
                {{ $cat->name }}
            </button>
        @endforeach
    </div>

    <div class="grid grid-cols-2 md:grid-cols-4 gap-3 md:gap-6 items-stretch">
        @forelse($products as $product)
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden hover:shadow-md transition group flex flex-col h-full">
                
                <a href="{{ route('product.detail', $product->slug) }}" class="block relative aspect-square overflow-hidden bg-gray-100">
                    <img src="{{ $product->image ? asset('storage/'.$product->image) : 'https://placehold.co/400x400/E5E0D8/6F4E37?text='.urlencode($product->name) }}" 
                         alt="{{ $product->name }}" 
                         class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                    @if(!$product->is_active)
                         <div class="absolute inset-0 bg-black/50 flex items-center justify-center">
                             <span class="text-white font-bold text-sm px-3 py-1 bg-red-500 rounded-full">Habis</span>
                         </div>
                    @endif
                </a>

                <div class="p-4 flex flex-col flex-1 justify-between">
                    <div>
                        <span class="text-[10px] uppercase tracking-wider text-gray-500 block mb-1">
                            {{ $product->category->name ?? 'Menu' }}
                        </span>
                        <a href="{{ route('product.detail', $product->slug) }}" class="text-sm md:text-base font-bold text-gray-800 hover:text-[#6F4E37] line-clamp-2 leading-tight mb-2">
                            {{ $product->name }}
                        </a>
                    </div>
                    
                    <div class="mt-3">
                         <span class="block text-lg font-bold text-[#6F4E37] mb-3">
                            Rp {{ number_format($product->price, 0, ',', '.') }}
                        </span>
                        <a href="{{ route('product.detail', $product->slug) }}" class="block w-full text-center text-sm bg-[#6F4E37] text-white py-2.5 rounded-lg font-medium hover:bg-[#5a3f2b] transition">
                            Lihat Detail
                        </a>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-span-full text-center py-12 text-gray-500">
                <svg class="w-16 h-16 mx-auto text-gray-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                <p class="text-lg font-medium">Belum ada menu di kategori ini.</p>
                <button wire:click="filterCategory(null)" class="text-[#6F4E37] underline text-sm mt-2">Lihat semua menu</button>
            </div>
        @endforelse
    </div>
</div>