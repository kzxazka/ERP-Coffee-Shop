<div> {{-- <<--- INI PEMBUNGKUS UTAMA YANG WAJIB ADA --}}
    
    <div class="max-w-7xl mx-auto py-10 px-4">
        <h1 class="text-3xl font-serif font-bold text-[#6F4E37] mb-8 text-center">Konfirmasi Pesanan</h1>
    
        <div class="grid grid-cols-1 md:grid-cols-2 gap-10">
            
            <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100">
                <h3 class="font-bold text-lg mb-4 text-gray-800 border-b pb-2">Informasi Pembeli</h3>
                
                <form wire:submit.prevent="processCheckout" class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Nama Lengkap</label>
                        <input type="text" wire:model="name" class="w-full rounded-lg border-gray-300 focus:border-[#6F4E37] focus:ring focus:ring-[#6F4E37] focus:ring-opacity-20 transition">
                        @error('name') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                    </div>
    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                        <input type="email" wire:model="email" class="w-full rounded-lg border-gray-300 focus:border-[#6F4E37] focus:ring focus:ring-[#6F4E37] focus:ring-opacity-20 transition">
                        @error('email') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                    </div>
    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Nomor WhatsApp</label>
                        <input type="text" wire:model="phone" class="w-full rounded-lg border-gray-300 focus:border-[#6F4E37] focus:ring focus:ring-[#6F4E37] focus:ring-opacity-20 transition">
                        @error('phone') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                    </div>
                </form>
            </div>
    
            <div class="bg-[#FDFBF7] p-6 rounded-xl border border-[#E5E0D8] h-fit sticky top-24">
                <h3 class="font-bold text-lg mb-4 text-gray-800 border-b border-gray-300 pb-2">Ringkasan Order</h3>
    
                <div class="space-y-3 mb-6 max-h-60 overflow-y-auto">
                    @foreach($cartItems as $item)
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-600">{{ $item['quantity'] }}x {{ $item['name'] }}</span>
                            <span class="font-medium">Rp {{ number_format($item['price'] * $item['quantity'], 0, ',', '.') }}</span>
                        </div>
                    @endforeach
                </div>
    
                <div class="border-t border-gray-300 pt-4 flex justify-between items-center mb-6">
                    <span class="text-lg font-bold text-gray-800">Total Tagihan</span>
                    <span class="text-2xl font-bold text-[#6F4E37]">Rp {{ number_format($total, 0, ',', '.') }}</span>
                </div>
    
                <button wire:click="processCheckout" wire:loading.attr="disabled" class="w-full bg-[#6F4E37] text-white py-4 rounded-lg font-bold text-lg hover:bg-[#5a3f2b] transition shadow-lg flex justify-center items-center">
                    <span wire:loading.remove>Proses Pesanan</span>
                    <span wire:loading class="text-sm">Menyimpan Order...</span>
                </button>
            </div>
        </div>
    </div>

    {{-- Container ini penting buat nyimpen Client Key --}}
    <div id="snap-container" data-client-key="{{ config('services.midtrans.client_key') }}"></div>

</div>

@script
<script>
    // 1. SETUP MIDTRANS SCRIPT OTOMATIS (SANDBOX / PRODUCTION)
    const clientKey = document.getElementById('snap-container').getAttribute('data-client-key');
    const script = document.createElement('script');
    
    // Logic Blade buat nentuin URL Script
    const isProduction = {{ config('services.midtrans.is_production') ? 'true' : 'false' }};
    script.src = isProduction 
        ? "https://app.midtrans.com/snap/snap.js" 
        : "https://app.sandbox.midtrans.com/snap/snap.js";
        
    script.setAttribute('data-client-key', clientKey);
    document.head.appendChild(script);

    // 2. EVENT LISTENER PEMBAYARAN
    Livewire.on('trigger-payment', (data) => {
        // Livewire 3 kadang ngirim data dalam bentuk array, kadang object langsung
        // Kita handle dua-duanya biar aman
        const payload = Array.isArray(data) ? data[0] : data;

        console.log("PAYLOAD RECEIVED:", payload);

        const snapToken = payload.token;
        const orderId = payload.orderId; // <--- INI PENTING BUAT REDIRECT

        if (!snapToken) {
            alert("Error: Token pembayaran tidak ditemukan.");
            return;
        }

        window.snap.pay(snapToken, {
            onSuccess: function(result){
                // Redirect ke halaman tracking pakai ID yang bener
                window.location.href = "/order/track/" + orderId;
            },
            onPending: function(result){
                window.location.href = "/order/track/" + orderId;
            },
            onError: function(result){
                alert("Pembayaran Gagal! Silakan coba lagi.");
                console.error(result);
            },
            onClose: function(){
                console.log('Customer tutup popup tanpa bayar');
            }
        });
    });
</script>
@endscript