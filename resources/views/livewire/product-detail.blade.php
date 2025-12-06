<div class="max-w-7xl mx-auto py-10">
    <a href="/" class="text-gray-500 hover:text-[#6F4E37] mb-6 inline-block">&larr; Kembali ke Menu</a>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-10 bg-white p-6 rounded-xl shadow-sm border border-gray-100">
        
        <div class="aspect-square bg-gray-100 rounded-lg overflow-hidden relative">
            <img src="{{ $product->image ? asset('storage/'.$product->image) : 'https://placehold.co/600x600/E5E0D8/6F4E37?text='.urlencode($product->name) }}" 
            alt="{{ $product->name }}" 
            class="w-full h-full object-cover">
            
            @if(!$product->is_active)
                <div class="absolute inset-0 bg-white/80 flex items-center justify-center">
                    <span class="text-red-500 font-bold text-xl border-2 border-red-500 px-4 py-1 rounded">HABIS</span>
                </div>
            @endif
        </div>

        <div class="flex flex-col justify-center">
            <h1 class="text-4xl font-serif font-bold text-[#6F4E37] mb-2">{{ $product->name }}</h1>
            <span class="inline-block px-3 py-1 bg-[#FDFBF7] border border-[#6F4E37] text-[#6F4E37] text-xs font-bold rounded-full w-fit mb-4 uppercase">
                {{ $product->category->name }}
            </span>
            
            <p class="text-3xl font-bold text-gray-800 mb-6">Rp {{ number_format($product->price, 0, ',', '.') }}</p>
            
            <div class="prose text-gray-600 mb-8">
                <p>{{ $product->description }}</p>
            </div>

            <div class="border-t pt-6">
                <div class="flex items-center space-x-4 mb-4">
                    <button wire:click="decrementQuantity" class="w-10 h-10 rounded-full border border-gray-300 flex items-center justify-center hover:bg-gray-100" {{ $quantity <= 1 ? 'disabled' : '' }}>-</button>
                    <span class="text-xl font-bold w-8 text-center">{{ $quantity }}</span>
                    <button wire:click="incrementQuantity" class="w-10 h-10 rounded-full border border-gray-300 flex items-center justify-center hover:bg-gray-100">+</button>
                </div>

                <button wire:click="addToCart" class="w-full bg-[#6F4E37] text-white py-4 rounded-lg font-bold text-lg hover:bg-[#5a3f2b] transition shadow-lg">
                    Masukkan Keranjang
                </button>
            </div>
        </div>
    </div>
</div>