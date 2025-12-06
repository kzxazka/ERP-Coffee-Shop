<div class="max-w-2xl mx-auto py-6 px-4 pb-24">
    
    <div class="mb-6">
        <h1 class="text-2xl font-serif font-bold text-[#6F4E37]">Pesanan Saya</h1>
        <p class="text-sm text-gray-500">Riwayat jajan kopimu.</p>
    </div>

    <div class="space-y-4">
        @forelse($orders as $order)
            <div class="bg-white rounded-xl p-5 shadow-sm border border-gray-100 relative overflow-hidden transition hover:shadow-md">
                
                @php
                    $statusColor = match($order->status) {
                        'pending' => 'bg-yellow-400',
                        'paid' => 'bg-green-500',
                        'processing' => 'bg-blue-500',
                        'completed' => 'bg-[#6F4E37]',
                        'cancelled' => 'bg-red-500',
                        default => 'bg-gray-300'
                    };
                @endphp
                
                <div class="absolute left-0 top-0 bottom-0 w-1.5 {{ $statusColor }}"></div>

                <div class="flex justify-between items-start mb-3 pl-3">
                    <div>
                        <span class="text-[10px] font-bold tracking-wider text-gray-400 uppercase">#{{ substr($order->order_number, -6) }}</span>
                        <p class="text-xs text-gray-400">{{ $order->created_at->format('d M Y, H:i') }}</p>
                    </div>
                    <span class="px-2 py-1 rounded text-[10px] font-bold uppercase {{ $statusColor }} text-white">
                        {{ $order->status }}
                    </span>
                </div>

                <div class="pl-3 mb-4 flex items-center gap-3">
                    <div class="w-12 h-12 bg-gray-100 rounded-lg overflow-hidden flex-shrink-0">
                        @if($order->orderItems->first() && $order->orderItems->first()->product->image)
                            <img src="{{ asset('storage/'.$order->orderItems->first()->product->image) }}" class="w-full h-full object-cover">
                        @else
                            <div class="w-full h-full flex items-center justify-center text-gray-300 text-xs">☕</div>
                        @endif
                    </div>
                    <div>
                        <h3 class="font-bold text-gray-800 text-sm line-clamp-1">
                            {{ $order->orderItems->first()->product->name ?? 'Produk dihapus' }}
                        </h3>
                        <p class="text-xs text-gray-500">
                            {{ $order->orderItems->count() > 1 ? '+ ' . ($order->orderItems->count() - 1) . ' item lainnya' : 'x' . $order->orderItems->first()->quantity }}
                        </p>
                    </div>
                </div>

                <div class="pl-3 pt-3 border-t border-gray-50 flex justify-between items-center">
                    <div>
                        <span class="text-[10px] text-gray-400 uppercase">Total</span>
                        <p class="text-sm font-bold text-[#6F4E37]">Rp {{ number_format($order->total_price, 0, ',', '.') }}</p>
                    </div>
                    
                    @if($order->status == 'pending')
                        <a href="{{ route('customer.order.track', $order->id) }}" class="bg-[#6F4E37] text-white text-xs px-4 py-2 rounded-lg font-bold">Bayar</a>
                    @else
                        <a href="{{ route('customer.order.track', $order->id) }}" class="text-[#6F4E37] border border-[#6F4E37] text-xs px-4 py-2 rounded-lg font-bold">Detail</a>
                    @endif
                </div>
            </div>
        @empty
            <div class="text-center py-10">
                <p class="text-gray-400">Belum ada pesanan.</p>
                <a href="/" class="text-[#6F4E37] underline mt-2 block">Pesan Sekarang</a>
            </div>
        @endforelse
    </div>
</div>