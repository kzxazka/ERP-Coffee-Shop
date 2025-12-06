<x-app-layout>
    <div class="py-6 pb-24 max-w-2xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <div class="mb-6">
            <h1 class="text-2xl font-serif font-bold text-[#6F4E37]">Pesanan Saya</h1>
            <p class="text-sm text-gray-500">Riwayat dan status pesananmu.</p>
        </div>

        <div class="space-y-4">
            @forelse($orders as $order)
                <div class="bg-white rounded-xl p-5 shadow-sm border border-gray-100 relative overflow-hidden transition hover:shadow-md">
                    
                    @php
                        $statusColor = match($order->status) {
                            'pending' => 'bg-yellow-400',
                            'paid' => 'bg-green-500',
                            'processing' => 'bg-blue-500',
                            'completed' => 'bg-[#6F4E37]', // Coklat mateng
                            'cancelled' => 'bg-red-500',
                            default => 'bg-gray-300'
                        };
                        
                        $statusText = match($order->status) {
                            'pending' => 'Menunggu Pembayaran',
                            'paid' => 'Sudah Dibayar',
                            'processing' => 'Sedang Dibuat',
                            'completed' => 'Selesai',
                            'cancelled' => 'Dibatalkan',
                            default => 'Unknown'
                        };
                    @endphp
                    <div class="absolute left-0 top-0 bottom-0 w-1.5 {{ $statusColor }}"></div>

                    <div class="flex justify-between items-start mb-3 pl-3">
                        <div>
                            <span class="text-xs font-bold tracking-wider text-gray-400 uppercase">Order #{{ substr($order->order_number, -6) }}</span>
                            <p class="text-xs text-gray-400">{{ $order->created_at->format('d M Y, H:i') }}</p>
                        </div>
                        <span class="px-2.5 py-1 rounded-md text-[10px] font-bold uppercase tracking-wide {{ $statusColor }} text-white bg-opacity-90">
                            {{ $order->status }}
                        </span>
                    </div>

                    <div class="pl-3 mb-4">
                        <div class="flex items-center gap-3">
                            <div class="w-12 h-12 bg-gray-100 rounded-lg overflow-hidden flex-shrink-0">
                                @if($order->orderItems->first()->product->image)
                                    <img src="{{ asset('storage/'.$order->orderItems->first()->product->image) }}" class="w-full h-full object-cover">
                                @else
                                    <div class="w-full h-full flex items-center justify-center text-gray-300 text-xs">☕</div>
                                @endif
                            </div>
                            <div>
                                <h3 class="font-bold text-gray-800 text-sm line-clamp-1">
                                    {{ $order->orderItems->first()->product->name }}
                                </h3>
                                <p class="text-xs text-gray-500">
                                    {{ $order->orderItems->count() > 1 ? '+ ' . ($order->orderItems->count() - 1) . ' item lainnya' : 'x' . $order->orderItems->first()->quantity }}
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="pl-3 pt-3 border-t border-gray-50 flex justify-between items-center">
                        <div class="flex flex-col">
                            <span class="text-[10px] text-gray-400 uppercase">Total Tagihan</span>
                            <span class="text-sm font-bold text-[#6F4E37]">Rp {{ number_format($order->total_price, 0, ',', '.') }}</span>
                        </div>

                        @if($order->status == 'pending')
                            <a href="{{ route('customer.order.track', $order->id) }}" class="bg-[#6F4E37] text-white text-xs px-4 py-2 rounded-lg font-bold hover:bg-[#5a3f2b] transition shadow-sm">
                                Bayar Sekarang
                            </a>
                        @else
                            <a href="{{ route('customer.order.track', $order->id) }}" class="text-[#6F4E37] bg-[#FDFBF7] border border-[#6F4E37] text-xs px-4 py-2 rounded-lg font-bold hover:bg-[#6F4E37] hover:text-white transition">
                                Lacak / Detail
                            </a>
                        @endif
                    </div>

                </div>
            @empty
                <div class="text-center py-16">
                    <div class="w-24 h-24 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4 text-gray-300">
                        <svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path></svg>
                    </div>
                    <h3 class="text-lg font-bold text-gray-800">Belum ada pesanan</h3>
                    <p class="text-gray-500 text-sm mb-6">Kamu belum pernah ngopi di sini nih.</p>
                    <a href="/" class="inline-block bg-[#6F4E37] text-white px-6 py-2.5 rounded-full font-bold shadow-lg hover:bg-[#5a3f2b] transition">
                        Pesan Sekarang
                    </a>
                </div>
            @endforelse
        </div>
    </div>
</x-app-layout>