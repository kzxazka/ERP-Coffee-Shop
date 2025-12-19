<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Sore Coffee</title>
    <link rel="icon" href="{{ asset('sorecoffee.png') }}" type="image/png">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        .font-serif { font-family: 'Playfair Display', serif; }
        /* Hilangkan scrollbar di menu kategori tapi tetap bisa discroll */
        .no-scrollbar::-webkit-scrollbar { display: none; }
        .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
    </style>

    <!-- MIDTRANS SNAP JS GLOBAL UNTUK PEMBAYARAN -->
    @if(config('services.midtrans.is_production'))
        <script src="https://app.midtrans.com/snap/snap.js" data-client-key="{{ config('services.midtrans.client_key') }}"></script>
    @else
        <script src="https://app.sandbox.midtrans.com/snap/snap.js" data-client-key="{{ config('services.midtrans.client_key') }}"></script>
    @endif
    <script>
        function payOrderGlobal(snapToken) {
            console.log("Memulai pembayaran dengan token:", snapToken);
            
            if (!snapToken) {
                alert("Token Pembayaran belum ada. Mohon tunggu sebentar atau refresh halaman.");
                return;
            }

            if (typeof window.snap === 'undefined') {
                alert("Sistem Pembayaran sedang memuat... Coba klik lagi dalam 3 detik.");
                return;
            }

            window.snap.pay(snapToken, {
                onSuccess: function(result){ window.location.reload(); },
                onPending: function(result){ window.location.reload(); },
                onError: function(result){ alert("Pembayaran Gagal!"); },
                onClose: function(){ console.log('Popup ditutup'); }
            });
        }
    </script>
</head>
</head>
<body class="bg-gray-50 text-gray-800 antialiased pb-24 md:pb-0">

    <nav class="md:hidden fixed top-0 w-full bg-white z-40 px-5 h-16 flex items-center justify-between shadow-[0_2px_15px_-3px_rgba(0,0,0,0.07)] transition-all duration-300">
        
        <a href="/" class="flex items-center gap-2">
            <span class="text-2xl font-serif font-bold text-[#6F4E37] tracking-tight">Sore Coffee.</span>
        </a>

        <div class="flex items-center gap-2">
            @auth
                <div class="flex flex-col items-end justify-center mr-1">
                    <span class="text-[10px] text-gray-400 leading-none mb-0.5">Hai, {{ \Illuminate\Support\Str::limit(Auth::user()->name, 8, '') }}</span>
                </div>
            
            @else
                <a href="/login" class="text-xs font-bold bg-[#6F4E37] text-white px-4 py-2 rounded-full shadow-md shadow-[#6F4E37]/20">
                    Masuk
                </a>
            @endauth
        </div>
    </nav>


    <nav class="hidden md:block bg-white border-b border-gray-200 sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-20 items-center">
                <a href="/" class="text-3xl font-serif font-bold text-[#6F4E37]">Sore Coffee.</a>
                <div class="flex items-center space-x-8">
                    <a href="/" class="text-gray-600 hover:text-[#6F4E37] font-medium">Menu</a>
                    <a href="{{ route('cart') }}" class="text-gray-600 hover:text-[#6F4E37] font-medium">Keranjang</a>
                    @auth
                        <a href="/dashboard" class="font-bold text-[#6F4E37]">{{ Auth::user()->name }}</a>
                    @else
                        <a href="/login" class="bg-[#6F4E37] text-white px-6 py-2 rounded-full font-bold hover:bg-[#5a3f2b]">Login</a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>


    <main class="pt-24 md:pt-0 min-h-screen pb-24">
        {{ $slot }}
    </main>


    <div class="md:hidden fixed bottom-0 left-0 z-50 w-full h-[65px] bg-white border-t border-gray-100 shadow-[0_-4px_20px_rgba(0,0,0,0.03)] flex justify-around items-center px-2">
        
        <a href="{{ route('home') }}" class="flex flex-col items-center justify-center w-full h-full group {{ request()->routeIs('home') ? 'text-[#6F4E37]' : 'text-gray-400' }}">
            <div class="mb-1 transition-transform group-active:scale-90">
                @if(request()->routeIs('home'))
                    <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20"><path d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h2a1 1 0 001-1v-2a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 001 1h2a1 1 0 001-1v-6.586l.293.293a1 1 0 001.414-1.414l-7-7z"></path></svg>
                @else
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
                @endif
            </div>
            <span class="text-[10px] font-semibold tracking-wide">Menu</span>
        </a>

        <a href="{{ route('cart') }}" class="flex flex-col items-center justify-center w-full h-full group relative {{ request()->routeIs('cart') ? 'text-[#6F4E37]' : 'text-gray-400' }}">
            <div class="mb-1 transition-transform group-active:scale-90 relative">
                @if(request()->routeIs('cart'))
                    <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 2a4 4 0 00-4 4v1H5a1 1 0 00-.994.89l-1 9A1 1 0 004 18h12a1 1 0 001-.11l-1-9A1 1 0 0015 7h-1V6a4 4 0 00-4-4zm2 5V6a2 2 0 10-4 0v1h4zm-6 3a1 1 0 112 0 1 1 0 01-2 0zm7-1a1 1 0 100 2 1 1 0 000-2z" clip-rule="evenodd"></path></svg>
                @else
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path></svg>
                @endif

                @if(session('cart') && count(session('cart')) > 0)
                    <span class="absolute -top-1.5 -right-2 flex items-center justify-center min-w-[18px] h-[18px] bg-[#D32F2F] text-white text-[9px] font-bold rounded-full px-1 border-2 border-white">
                        {{ count(session('cart')) }}
                    </span>
                @endif
            </div>
            <span class="text-[10px] font-semibold tracking-wide">Keranjang</span>
        </a>

        <a href="{{ route('customer.orders') }}" class="inline-flex flex-col items-center justify-center px-5 hover:bg-gray-50 group {{ request()->routeIs('customer.orders') || request()->routeIs('customer.order.track') ? 'text-[#6F4E37]' : 'text-gray-400' }}">
            <div class="mb-1 transition-transform group-active:scale-90">
                @if(request()->routeIs('customer.orders') || request()->routeIs('customer.order.track'))
                    <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M4 4a2 2 0 012-2h4.586A2 2 0 0112 2.586L15.414 6A2 2 0 0116 7.414V16a2 2 0 01-2 2H6a2 2 0 01-2-2V4z" clip-rule="evenodd"></path></svg>
                @else
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                @endif
            </div>
            <span class="text-[10px] font-semibold tracking-wide {{ request()->routeIs('customer.orders') ? 'text-[#6F4E37]' : 'text-gray-500' }}">Pesanan</span>
        </a>

        <a href="{{ route('profile.edit') }}" class="flex flex-col items-center justify-center w-full h-full group {{ request()->routeIs('profile.edit') ? 'text-[#6F4E37]' : 'text-gray-400' }}">
            <div class="mb-1 transition-transform group-active:scale-90">
                @if(request()->routeIs('profile.edit'))
                    <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"></path></svg>
                @else
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                @endif
            </div>
            <span class="text-[10px] font-semibold tracking-wide">Akun</span>
        </a>

    </div>

    <livewire:order-status-checker />

</body>
</html>