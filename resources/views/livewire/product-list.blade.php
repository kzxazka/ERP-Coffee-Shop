<div class="max-w-7xl mx-auto py-8">
    <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
        
        @foreach($products as $product) 
            
            <div class="bg-white rounded-lg shadow-sm p-4 border border-gray-100 hover:shadow-md transition group">
                <a href="{{ route('product.detail', $product->slug) }}">
                    <div class="h-40 bg-gray-200 rounded mb-4 overflow-hidden relative">
                        <img src="{{ $product->image ? asset('storage/'.$product->image) : 'https://placehold.co/400x300/E5E0D8/6F4E37?text='.urlencode($product->name) }}" 
                        alt="{{ $product->name }}" 
                        class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                    </div>
                </a>
                
                <a href="{{ route('product.detail', $product->slug) }}">
                    <h2 class="font-bold text-lg hover:text-[#6F4E37] text-gray-800 line-clamp-1">{{ $product->category->name ?? 'Umum' }}</h2>
                </a>

                <p class="text-[#6F4E37] font-semibold mt-1">Rp {{ number_format($product->price, 0, ',', '.') }}</p>
                
                <a href="{{ route('product.detail', $product->slug) }}" class="block mt-3 w-full bg-[#6F4E37] text-white py-2 rounded text-center text-sm hover:bg-[#5a3f2b] transition">
                    Lihat Detail
                </a>
            </div>

        @endforeach 
        </div>
</div>