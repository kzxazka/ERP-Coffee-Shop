<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sore Coffee</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body class="bg-[#FDFBF7] font-sans antialiased">
    
    <nav class="bg-white border-b border-gray-200 py-4 shadow-sm sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 flex justify-between items-center">
            <a href="/" class="text-2xl font-bold text-[#6F4E37] font-serif">Sore Coffee.</a>
            
            <div class="flex items-center space-x-6">
                <a href="/" class="text-gray-600 hover:text-[#6F4E37] font-medium">Menu</a>
                
                <a href="/cart" class="text-gray-600 hover:text-[#6F4E37] flex items-center relative">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                    </svg>
                    @if(session('cart'))
                        <span class="absolute -top-1 -right-1 bg-red-500 text-white text-xs rounded-full w-4 h-4 flex items-center justify-center">
                            {{ count(session('cart')) }}
                        </span>
                    @endif
                </a>

                @auth
                    <div x-data="{ open: false }" class="relative">
                        
                        <button @click="open = !open" class="flex items-center space-x-1 text-gray-700 font-bold hover:text-[#6F4E37] focus:outline-none">
                            <span>{{ Auth::user()->name }}</span>
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                            </svg>
                        </button>
                        
                        <div x-show="open" 
                            @click.outside="open = false"
                            x-transition
                            style="display: none;" 
                            class="absolute right-0 w-48 bg-white border border-gray-100 shadow-lg rounded-lg py-2 mt-2 z-50">
                            
                            @if(Auth::user()->role === 'admin')
                                <a href="/dashboard" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">
                                    Dapur Admin
                                </a>
                            @endif
                            
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="block w-full text-left px-4 py-2 text-sm text-red-600 hover:bg-gray-50">
                                    Keluar
                                </button>
                            </form>
                        </div>
                    </div>
                @else
                    <a href="/login" class="text-gray-600 hover:text-[#6F4E37] font-medium">Masuk</a>
                @endauth
            </div>
        </div>
    </nav>

    <main class="min-h-screen p-6">
        {{ $slot }}
    </main>

    <footer class="bg-[#6F4E37] text-[#E5E0D8] py-8 text-center mt-10">
        <p>© 2024 Sore Coffee. Menyeduh dengan Hati.</p>
    </footer>

    <livewire:order-status-checker />
</body>
</html>