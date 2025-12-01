<div class="max-w-7xl mx-auto py-10">
    <h1 class="text-3xl font-serif font-bold text-[#6F4E37] mb-8">Keranjang Belanja</h1>

    @if(count($cartItems) > 0)
        <div class="flex flex-col md:flex-row gap-8">
            <div class="flex-1 bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
                <table class="w-full text-left">
                    <thead class="bg-[#FDFBF7] text-[#6F4E37] border-b border-gray-200">
                        <tr>
                            <th class="p-4 font-bold">Produk</th>
                            <th class="p-4 font-bold">Harga</th>
                            <th class="p-4 font-bold">Jumlah</th>
                            <th class="p-4 font-bold">Total</th>
                            <th class="p-4"></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach($cartItems as $id => $item)
                        <tr>
                            <td class="p-4">
                                <div class="font-bold text-gray-800">{{ $item['name'] }}</div>
                            </td>
                            <td class="p-4 text-gray-600">
                                Rp {{ number_format($item['price'], 0, ',', '.') }}
                            </td>
                            <td class="p-4">
                                <span class="bg-gray-100 px-3 py-1 rounded-full text-sm font-bold">{{ $item['quantity'] }}</span>
                            </td>
                            <td class="p-4 font-bold text-[#6F4E37]">
                                Rp {{ number_format($item['price'] * $item['quantity'], 0, ',', '.') }}
                            </td>
                            <td class="p-4 text-right">
                                <button wire:click="removeItem({{ $id }})" class="text-red-400 hover:text-red-600 text-sm underline">
                                    Hapus
                                </button>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="w-full md:w-1/3">
                <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 sticky top-24">
                    <h3 class="font-bold text-lg mb-4 text-gray-800">Ringkasan</h3>
                    
                    <div class="flex justify-between mb-2 text-gray-600">
                        <span>Subtotal</span>
                        <span>Rp {{ number_format($total, 0, ',', '.') }}</span>
                    </div>
                    
                    <div class="flex justify-between mb-6 text-xl font-bold text-[#6F4E37]">
                        <span>Total</span>
                        <span>Rp {{ number_format($total, 0, ',', '.') }}</span>
                    </div>

                    <a href="/checkout" class="block w-full bg-[#6F4E37] text-white py-3 rounded-lg font-bold text-center hover:bg-[#5a3f2b] transition">
                        Lanjut Pembayaran
                    </a>
                </div>
            </div>
        </div>
    @else
        <div class="text-center py-20 bg-white rounded-xl border border-dashed border-gray-300">
            <p class="text-gray-500 mb-4">Keranjang kamu masih kosong nih.</p>
            <a href="/" class="inline-block bg-[#6F4E37] text-white px-6 py-2 rounded-lg hover:bg-[#5a3f2b] transition">
                Mulai Belanja
            </a>
        </div>
    @endif
</div>