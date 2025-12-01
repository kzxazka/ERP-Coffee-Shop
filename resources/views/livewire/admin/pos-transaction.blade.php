<div class="h-[calc(100vh-6rem)] flex gap-6 overflow-hidden"> <div class="flex-1 flex flex-col bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
        
        <div class="p-4 border-b border-gray-100 bg-gray-50/50">
            <div class="relative">
                <input type="text" wire:model.live="search" placeholder="Cari menu..." class="w-full pl-10 rounded-lg border-gray-300 focus:ring-[#6F4E37] focus:border-[#6F4E37]">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                    <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                </div>
            </div>
        </div>

        <div class="flex-1 overflow-y-auto p-4 bg-gray-50">
            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
                @foreach($products as $product)
                <button wire:click="addToCart({{ $product->id }})" class="bg-white p-3 rounded-xl shadow-sm border border-gray-100 hover:shadow-md hover:border-[#6F4E37] transition text-left group flex flex-col h-full">
                    <div class="aspect-square bg-gray-200 rounded-lg mb-3 overflow-hidden">
                        @if($product->image)
                            <img src="{{ asset('storage/'.$product->image) }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
                        @else
                            <div class="w-full h-full flex items-center justify-center text-gray-400 text-xs">No Image</div>
                        @endif
                    </div>
                    <h3 class="font-bold text-gray-800 text-sm leading-tight mb-1">{{ $product->name }}</h3>
                    <p class="text-[#6F4E37] font-bold text-sm mt-auto">Rp {{ number_format($product->price, 0, ',', '.') }}</p>
                </button>
                @endforeach
            </div>
        </div>
    </div>

    <div class="w-96 bg-white rounded-xl shadow-sm border border-gray-200 flex flex-col">
        
        <div class="p-4 border-b border-gray-100 bg-[#6F4E37] text-white rounded-t-xl">
            <h2 class="font-bold text-lg flex items-center gap-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                Current Order
            </h2>
        </div>

        <div class="flex-1 overflow-y-auto p-4 space-y-3">
            @forelse($cart as $id => $item)
                <div class="flex justify-between items-center bg-gray-50 p-3 rounded-lg border border-gray-100">
                    <div class="flex-1">
                        <h4 class="font-bold text-sm text-gray-800">{{ $item['name'] }}</h4>
                        <div class="text-xs text-gray-500">
                            Rp {{ number_format($item['price'], 0, ',', '.') }} x 
                            <input type="number" wire:change="updateQuantity({{ $id }}, $event.target.value)" value="{{ $item['quantity'] }}" class="w-12 p-0 text-center border-none bg-transparent font-bold focus:ring-0">
                        </div>
                    </div>
                    <div class="text-right">
                        <p class="font-bold text-sm text-[#6F4E37]">
                            {{ number_format($item['price'] * $item['quantity'], 0, ',', '.') }}
                        </p>
                        <button wire:click="removeFromCart({{ $id }})" class="text-xs text-red-400 hover:text-red-600 underline">Hapus</button>
                    </div>
                </div>
            @empty
                <div class="h-full flex flex-col items-center justify-center text-gray-400 space-y-2">
                    <svg class="w-12 h-12 opacity-20" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path></svg>
                    <p class="text-sm">Keranjang kosong</p>
                </div>
            @endforelse
        </div>

        <div class="p-4 bg-gray-50 border-t border-gray-200">
            <div class="flex justify-between items-center mb-4">
                <span class="text-gray-600 font-medium">Total Tagihan</span>
                <span class="text-2xl font-bold text-gray-800">Rp {{ number_format($grandTotal, 0, ',', '.') }}</span>
            </div>

            <div class="mb-4">
                <select wire:model="paymentMethod" class="w-full rounded-lg border-gray-300 text-sm mb-2">
                    <option value="cash">Uang Tunai (Cash)</option>
                    <option value="qris_manual">QRIS Manual</option>
                    <option value="transfer">Transfer Bank</option>
                </select>

                @if($paymentMethod == 'cash')
                    <div class="relative">
                        <span class="absolute left-3 top-2 text-gray-500 text-sm">Rp</span>
                        <input type="number" wire:model.live="paidAmount" class="w-full pl-8 rounded-lg border-gray-300 text-sm" placeholder="Uang diterima">
                    </div>
                    
                    @if($paidAmount > 0)
                        <div class="flex justify-between items-center mt-2 text-sm">
                            <span class="text-gray-500">Kembalian:</span>
                            <span class="font-bold {{ $changeAmount < 0 ? 'text-red-500' : 'text-green-600' }}">
                                Rp {{ number_format($changeAmount, 0, ',', '.') }}
                            </span>
                        </div>
                    @endif
                @endif
            </div>

            <button wire:click="submitOrder" 
                class="w-full bg-[#6F4E37] text-white py-3 rounded-xl font-bold shadow-lg hover:bg-[#5a3f2b] transition disabled:opacity-50 disabled:cursor-not-allowed"
                {{ $grandTotal == 0 ? 'disabled' : '' }}>
                PROSES TRANSAKSI
            </button>

            @if (session()->has('success'))
                <p class="text-center text-green-600 text-xs mt-2 font-bold">{{ session('success') }}</p>
            @endif
            @if (session()->has('error'))
                <p class="text-center text-red-500 text-xs mt-2 font-bold">{{ session('error') }}</p>
            @endif
        </div>
    </div>
</div>