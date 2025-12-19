<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Sore Coffee</title>
    <link rel="icon" href="{{ asset('sorecoffee.png') }}" type="image/png">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>body { font-family: 'Inter', sans-serif; }</style>
</head>
<body class="bg-gray-100 font-sans antialiased">

    <div class="flex h-screen overflow-hidden">

        <aside class="w-64 bg-[#2D2420] text-white flex flex-col flex-shrink-0 h-full transition-all duration-300 z-20 shadow-lg">
            
            <div class="h-16 flex items-center justify-center bg-[#241d1a] shadow-md border-b border-gray-700">
                <span class="text-xl font-bold tracking-wider text-[#6F4E37]">ADMIN PANEL</span>
            </div>

            <nav class="flex-1 px-3 py-6 space-y-2 overflow-y-auto">

                <a href="{{ route('admin.pos') }}" 
                    class="flex items-center px-3 py-3 rounded-lg transition-all duration-200 group
                    {{ request()->routeIs('admin.pos') ? 'bg-[#6F4E37] text-white shadow-lg' : 'text-gray-400 hover:bg-[#333] hover:text-white' }}">
                    <svg class="w-5 h-5 mr-3 {{ request()->routeIs('admin.pos') ? 'text-white' : 'text-gray-500 group-hover:text-white' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path></svg>
                    Kasir (POS)
                </a>
                
                <a href="{{ route('dashboard') }}" 
                   class="flex items-center px-4 py-3 rounded-lg transition-colors group
                   {{ request()->routeIs('dashboard') ? 'bg-[#6F4E37] text-white' : 'text-gray-400 hover:bg-[#3d312b] hover:text-white' }}">
                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"></path></svg>
                    Dashboard
                </a>

                <a href="{{ route('admin.inventory') }}" 
                   class="flex items-center px-4 py-3 rounded-lg transition-colors group
                   {{ request()->routeIs('admin.inventory') ? 'bg-[#6F4E37] text-white' : 'text-gray-400 hover:bg-[#3d312b] hover:text-white' }}">
                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path></svg>
                    Inventory
                </a>

                <a href="{{ route('admin.products') }}" 
                    class="flex items-center px-4 py-3 rounded-lg transition-colors group
                    {{ request()->routeIs('admin.products*') ? 'bg-[#6F4E37] text-white' : 'text-gray-400 hover:bg-[#3d312b] hover:text-white' }}">
                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
                    Daftar Menu
                </a>

                <a href="{{ route('admin.categories') }}" 
                    class="flex items-center px-3 py-3 rounded-lg transition-all duration-200 group
                    {{ request()->routeIs('admin.categories') ? 'bg-[#6F4E37] text-white shadow-lg' : 'text-gray-400 hover:bg-[#333] hover:text-white' }}">
                    <svg class="w-5 h-5 mr-3 {{ request()->routeIs('admin.categories') ? 'text-white' : 'text-gray-500 group-hover:text-white' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"></path></svg>
                    Kategori Menu
                </a>

                <a href="{{ route('admin.finance') }}" 
                    class="flex items-center px-3 py-3 rounded-lg transition-all duration-200 group
                    {{ request()->routeIs('admin.finance') ? 'bg-[#6F4E37] text-white shadow-lg' : 'text-gray-400 hover:bg-[#333] hover:text-white' }}">
                    <svg class="w-5 h-5 mr-3 {{ request()->routeIs('admin.finance') ? 'text-white' : 'text-gray-500 group-hover:text-white' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    Keuangan
                </a>

                <a href="{{ route('admin.promo') }}" 
                    class="flex items-center px-3 py-3 rounded-lg transition-all duration-200 group
                    {{ request()->routeIs('admin.promo') ? 'bg-[#6F4E37] text-white shadow-lg' : 'text-gray-400 hover:bg-[#333] hover:text-white' }}">
                    <svg class="w-5 h-5 mr-3 {{ request()->routeIs('admin.promo') ? 'text-white' : 'text-gray-500 group-hover:text-white' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z"></path></svg>
                    Promo Blast
                </a>
                
                <div class="pt-4 mt-4 border-t border-gray-700">
                    <a href="{{ route('home') }}" target="_blank" class="flex items-center px-4 py-3 text-gray-400 hover:text-white transition-colors">
                        <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path></svg>
                        Ke Website
                    </a>
                </div>
            </nav>

            <div class="p-4 bg-[#241d1a] border-t border-gray-700 flex items-center justify-between">
                <div class="flex items-center">
                    <div class="w-8 h-8 rounded-full bg-[#6F4E37] flex items-center justify-center text-xs font-bold">{{ substr(auth()->user()->name, 0, 1) }}</div>
                    <span class="ml-3 text-sm font-medium truncate w-24">{{ auth()->user()->name }}</span>
                </div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="text-gray-400 hover:text-red-400"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg></button>
                </form>
            </div>
        </aside>

        <main class="flex-1 overflow-x-hidden overflow-y-auto bg-gray-100">
            <div class="container mx-auto px-6 py-8">
                {{ $slot }}
            </div>
        </main>

    </div>

</body>
</html>