<div class="w-full max-w-xl mx-auto md:py-8" wire:poll.5s>
    
    <div class="bg-white md:rounded-2xl md:shadow-xl overflow-hidden min-h-[calc(100vh-140px)] relative">
        
        <div class="bg-[#6F4E37] px-6 pt-8 pb-14 text-white text-center relative rounded-b-[2rem] shadow-sm">
            
            <a href="{{ route('customer.orders') }}" class="absolute top-8 left-6 text-white/80 hover:text-white md:hidden">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
            </a>

            <h1 class="text-xl font-bold font-serif tracking-wide">Lacak Pesanan</h1>
            <p class="text-white/70 text-xs mt-1 uppercase tracking-wider">ID: #{{ $order->order_number }}</p>
        </div>

        <div class="px-6 -mt-7 mb-8 relative z-10 text-center">
            <div class="inline-block bg-white px-8 py-3 rounded-full shadow-lg border border-gray-100 ring-4 ring-gray-50">
                
                @if($order->status == 'pending')
                    <div class="flex items-center gap-2 text-yellow-600">
                        <span class="animate-pulse text-lg">⏳</span>
                        <div class="text-left leading-tight">
                            <p class="text-[10px] text-gray-400 font-bold uppercase">Status</p>
                            <p class="text-sm font-bold">Menunggu Bayar</p>
                        </div>
                    </div>
                @elseif($order->status == 'paid')
                    <div class="flex items-center gap-2 text-green-600">
                        <span class="text-lg">💰</span>
                        <div class="text-left leading-tight">
                            <p class="text-[10px] text-gray-400 font-bold uppercase">Status</p>
                            <p class="text-sm font-bold">Sudah Dibayar</p>
                        </div>
                    </div>
                @elseif($order->status == 'processing')
                    <div class="flex items-center gap-2 text-blue-600">
                        <span class="animate-spin text-lg">⚙️</span>
                        <div class="text-left leading-tight">
                            <p class="text-[10px] text-gray-400 font-bold uppercase">Status</p>
                            <p class="text-sm font-bold">Sedang Dibuat</p>
                        </div>
                    </div>
                @elseif($order->status == 'completed')
                    <div class="flex items-center gap-2 text-[#6F4E37]">
                        <span class="text-lg">✅</span>
                        <div class="text-left leading-tight">
                            <p class="text-[10px] text-gray-400 font-bold uppercase">Status</p>
                            <p class="text-sm font-bold">Selesai</p>
                        </div>
                    </div>
                @else
                    <div class="flex items-center gap-2 text-red-600">
                        <span class="text-lg">❌</span>
                        <div class="text-left leading-tight">
                            <p class="text-[10px] text-gray-400 font-bold uppercase">Status</p>
                            <p class="text-sm font-bold">Dibatalkan</p>
                        </div>
                    </div>
                @endif

            </div>
        </div>

        <div class="px-8 pb-8 space-y-8">
            
            <div class="relative pl-4 border-l-2 border-gray-100 space-y-8">
                <div class="relative">
                    <div class="absolute -left-[21px] w-4 h-4 bg-[#6F4E37] rounded-full border-4 border-white shadow-sm"></div>
                    <h3 class="text-sm font-bold text-gray-800">Pesanan Dibuat</h3>
                    <p class="text-xs text-gray-500">{{ $order->created_at->format('d M Y, H:i') }}</p>
                </div>

                <div class="relative">
                    <div class="absolute -left-[21px] w-4 h-4 {{ in_array($order->status, ['processing', 'completed']) ? 'bg-[#6F4E37]' : 'bg-gray-200' }} rounded-full border-4 border-white shadow-sm"></div>
                    <h3 class="text-sm font-bold {{ in_array($order->status, ['processing', 'completed']) ? 'text-gray-800' : 'text-gray-400' }}">Dapur / Barista</h3>
                    <p class="text-xs text-gray-500">Pesanan disiapkan.</p>
                </div>

                <div class="relative">
                    <div class="absolute -left-[21px] w-4 h-4 {{ $order->status == 'completed' ? 'bg-[#6F4E37]' : 'bg-gray-200' }} rounded-full border-4 border-white shadow-sm"></div>
                    <h3 class="text-sm font-bold {{ $order->status == 'completed' ? 'text-gray-800' : 'text-gray-400' }}">Siap Diambil</h3>
                    <p class="text-xs text-gray-500">Silakan ambil di kasir.</p>
                </div>
            </div>

            <hr class="border-dashed border-gray-200">

            <div>
                <h3 class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-4">Rincian Menu</h3>
                <div class="space-y-4">
                    @foreach($order->orderItems as $item)
                    <div class="flex justify-between items-center">
                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 rounded bg-gray-100 flex items-center justify-center text-xs font-bold text-gray-500">
                                x{{ $item->quantity }}
                            </div>
                            <div>
                                <p class="text-sm font-bold text-gray-800">{{ $item->product->name }}</p>
                                <p class="text-[10px] text-gray-500">@ Rp {{ number_format($item->price, 0, ',', '.') }}</p>
                            </div>
                        </div>
                        <p class="text-sm font-bold text-gray-700">Rp {{ number_format($item->price * $item->quantity, 0, ',', '.') }}</p>
                    </div>
                    @endforeach
                </div>
            </div>

            <div class="bg-gray-50 rounded-xl p-4 mt-4">
                <div class="flex justify-between items-center mb-4">
                    <span class="text-sm font-bold text-gray-600">Total Pembayaran</span>
                    <span class="text-xl font-bold text-[#6F4E37]">Rp {{ number_format($order->total_price, 0, ',', '.') }}</span>
                </div>

                <div class="pb-4" x-data>
                    @if($order->status == 'pending')
                        <button onclick="window.payOrder('{{ $order->snap_token }}')" 
                                class="w-full bg-[#6F4E37] text-white py-3.5 rounded-xl font-bold shadow-lg hover:bg-[#5a3f2b] transition active:scale-95 flex justify-center items-center gap-2 cursor-pointer">
                            <span>Bayar Sekarang</span>
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                        </button>
                    @else
                        <a href="/" class="block w-full border border-gray-300 text-gray-600 text-center py-3 rounded-xl font-bold hover:bg-gray-50">
                            Pesan Lagi
                        </a>
                    @endif
                </div>
            </div>

        </div>
    </div>
</div>

@if($order->status == 'pending')
    @script
    <script src="https://app.sandbox.midtrans.com/snap/snap.js" data-client-key="{{ config('services.midtrans.client_key') }}"></script>

    <script>
        // Kita bikin fungsi ini Global biar bisa dipanggil dari mana aja
        window.payOrder = function(snapToken) {
            
            console.log("Tombol Bayar Diklik! Token:", snapToken);

            // 1. Cek apakah Token Kosong?
            if (!snapToken) {
                alert("Error: Token Pembayaran Kosong (Null). Cek Backend!");
                return;
            }

            // 2. Cek apakah Library Midtrans (Snap) sudah ke-load?
            if (typeof window.snap === 'undefined') {
                alert("Error: Library Midtrans Gagal Dimuat. Cek Koneksi Internet atau Client Key.");
                console.error("Snap JS belum ready. Pastikan data-client-key benar.");
                return;
            }

            // 3. Eksekusi Popup
            try {
                window.snap.pay(snapToken, {
                    onSuccess: function(result){ 
                        console.log("Sukses:", result);
                        window.location.reload(); 
                    },
                    onPending: function(result){ 
                        console.log("Pending:", result);
                        window.location.reload(); 
                    },
                    onError: function(result){ 
                        console.error("Error Midtrans:", result);
                        alert("Pembayaran Gagal!"); 
                    },
                    onClose: function(){ 
                        console.log('Popup ditutup user'); 
                    }
                });
            } catch (error) {
                alert("Terjadi kesalahan sistem: " + error.message);
            }
        }
    </script>
    @endscript
@endif