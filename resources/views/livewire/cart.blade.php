<div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8 pb-32 md:pb-12">
    
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-2xl font-serif font-bold text-[#6F4E37]">Keranjang Belanja</h1>
        <span class="text-sm text-gray-500">{{ count($cartItems) }} Item</span>
    </div>

    @if(count($cartItems) > 0)
        <div class="flex flex-col lg:flex-row gap-8">
            
            <div class="flex-1 space-y-4">
                
                <div class="md:hidden space-y-4">
                    @foreach($cartItems as $id => $item)
                    <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100 flex gap-4 relative">
                        <div class="w-20 h-20 bg-gray-100 rounded-lg overflow-hidden flex-shrink-0">
                            @if(isset($item['image']))
                                <img src="{{ asset('storage/'.$item['image']) }}" class="w-full h-full object-cover">
                            @else
                                <div class="w-full h-full flex items-center justify-center text-gray-300 text-xs">No Pic</div>
                            @endif
                        </div>
                        
                        <div class="flex-1">
                            <h3 class="font-bold text-gray-800 line-clamp-1">{{ $item['name'] }}</h3>
                            <p class="text-[#6F4E37] font-semibold mt-1">Rp {{ number_format($item['price'], 0, ',', '.') }}</p>
                            
                            <div class="flex items-center justify-between mt-3">
                                <span class="text-xs text-gray-500 bg-gray-100 px-2 py-1 rounded">Qty: {{ $item['quantity'] }}</span>
                                <button wire:click="removeItem({{ $id }})" class="text-red-500 p-1">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                </button>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>

                <div class="hidden md:block bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
                    <table class="w-full text-left">
                        <thead class="bg-[#FDFBF7] text-[#6F4E37] border-b border-gray-200">
                            <tr>
                                <th class="p-4 font-bold pl-6">Produk</th>
                                <th class="p-4 font-bold">Harga</th>
                                <th class="p-4 font-bold">Jumlah</th>
                                <th class="p-4 font-bold">Total</th>
                                <th class="p-4"></th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @foreach($cartItems as $id => $item)
                            <tr>
                                <td class="p-4 pl-6">
                                    <div class="flex items-center gap-4">
                                        <div class="w-12 h-12 bg-gray-100 rounded-md overflow-hidden flex-shrink-0">
                                            @if(isset($item['image']))
                                                <img src="{{ asset('storage/'.$item['image']) }}" class="w-full h-full object-cover">
                                            @endif
                                        </div>
                                        <div class="font-bold text-gray-800">{{ $item['name'] }}</div>
                                    </div>
                                </td>
                                <td class="p-4 text-gray-600">Rp {{ number_format($item['price'], 0, ',', '.') }}</td>
                                <td class="p-4">
                                    <span class="bg-gray-100 px-3 py-1 rounded-full text-sm font-bold">{{ $item['quantity'] }}</span>
                                </td>
                                <td class="p-4 font-bold text-[#6F4E37]">
                                    Rp {{ number_format($item['price'] * $item['quantity'], 0, ',', '.') }}
                                </td>
                                <td class="p-4 text-right pr-6">
                                    <button wire:click="removeItem({{ $id }})" class="text-red-400 hover:text-red-600 p-2 rounded-full hover:bg-red-50 transition">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                    </button>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="w-full lg:w-1/3">
                <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 md:sticky md:top-24">
                    <h3 class="font-bold text-lg mb-4 text-gray-800 border-b pb-2">Ringkasan Pesanan</h3>
                    
                    <div class="flex justify-between mb-3 text-gray-600">
                        <span>Total Item</span>
                        <span>{{ count($cartItems) }} pcs</span>
                    </div>
                    <div class="flex justify-between mb-6 text-xl font-bold text-[#6F4E37]">
                        <span>Total Bayar</span>
                        <span>Rp {{ number_format($total, 0, ',', '.') }}</span>
                    </div>

                    <a href="/checkout" class="hidden md:block w-full bg-[#6F4E37] text-white py-3 rounded-xl font-bold text-center hover:bg-[#5a3f2b] transition shadow-lg">
                        Lanjut Pembayaran
                    </a>
                </div>
            </div>
        </div>

        <div class="md:hidden fixed bottom-[65px] left-0 w-full bg-white border-t border-gray-200 p-4 shadow-[0_-4px_6px_-1px_rgba(0,0,0,0.1)] z-30">
            <div class="flex items-center justify-between gap-4 max-w-md mx-auto">
                <div class="flex flex-col">
                    <span class="text-xs text-gray-500">Total Pembayaran</span>
                    <span class="text-lg font-bold text-[#6F4E37]">Rp {{ number_format($total, 0, ',', '.') }}</span>
                </div>
                <a href="/checkout" class="bg-[#6F4E37] text-white px-6 py-3 rounded-xl font-bold text-sm shadow-md flex items-center gap-2">
                    Checkout <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                </a>
            </div>
        </div>

    @else
        <div class="flex flex-col items-center justify-center py-20 bg-white rounded-xl border border-dashed border-gray-200">
            <div class="w-20 h-20 bg-gray-50 rounded-full flex items-center justify-center mb-4 text-gray-300">
                <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
            </div>
            <p class="text-gray-500 mb-6 font-medium">Keranjang kamu masih kosong nih.</p>
            <a href="/" class="inline-block bg-[#6F4E37] text-white px-8 py-3 rounded-full font-bold hover:bg-[#5a3f2b] transition shadow-md">
                Mulai Jajan
            </a>
        </div>
    @endif
</div>