<x-guest-layout>
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <div>
            <label class="block font-medium text-sm text-gray-700" for="email">Email</label>
            <input id="email" class="block mt-1 w-full rounded-lg border-gray-300 focus:border-[#6F4E37] focus:ring-[#6F4E37] shadow-sm" 
                   type="email" name="email" :value="old('email')" required autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div class="mt-4">
            <label class="block font-medium text-sm text-gray-700" for="password">Password</label>
            <input id="password" class="block mt-1 w-full rounded-lg border-gray-300 focus:border-[#6F4E37] focus:ring-[#6F4E37] shadow-sm" 
                   type="password" name="password" required autocomplete="current-password" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <div class="block mt-4">
            <label for="remember_me" class="inline-flex items-center">
                <input id="remember_me" type="checkbox" class="rounded border-gray-300 text-[#6F4E37] shadow-sm focus:ring-[#6F4E37]" name="remember">
                <span class="ms-2 text-sm text-gray-600">Ingat Saya</span>
            </label>
        </div>

        <div class="flex items-center justify-between mt-6">
            @if (Route::has('register'))
                <a class="underline text-sm text-gray-600 hover:text-[#6F4E37] rounded-md focus:outline-none" href="{{ route('register') }}">
                    Belum punya akun?
                </a>
            @endif

            <button type="submit" class="ms-3 inline-flex items-center px-4 py-2 bg-[#6F4E37] border border-transparent rounded-lg font-semibold text-xs text-white uppercase tracking-widest hover:bg-[#5a3f2b] focus:bg-[#5a3f2b] active:bg-[#4a332a] focus:outline-none focus:ring-2 focus:ring-[#6F4E37] focus:ring-offset-2 transition ease-in-out duration-150">
                Masuk
            </button>
        </div>
    </form>
</x-guest-layout>