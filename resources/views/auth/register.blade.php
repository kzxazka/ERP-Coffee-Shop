<x-guest-layout>
    <form method="POST" action="{{ route('register') }}">
        @csrf

        <div>
            <label class="block font-medium text-sm text-gray-700" for="name">Nama Lengkap</label>
            <input id="name" class="block mt-1 w-full rounded-lg border-gray-300 focus:border-[#6F4E37] focus:ring-[#6F4E37] shadow-sm" 
                   type="text" name="name" :value="old('name')" required autofocus autocomplete="name" />
            <x-input-error :messages="$errors->get('name')" class="mt-2" />
        </div>

        <div class="mt-4">
            <label class="block font-medium text-sm text-gray-700" for="email">Email (Untuk Info Promo)</label>
            <input id="email" class="block mt-1 w-full rounded-lg border-gray-300 focus:border-[#6F4E37] focus:ring-[#6F4E37] shadow-sm" 
                   type="email" name="email" :value="old('email')" required autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div class="mt-4">
            <label class="block font-medium text-sm text-gray-700" for="phone">Nomor WhatsApp (Aktif)</label>
            <input id="phone" class="block mt-1 w-full rounded-lg border-gray-300 focus:border-[#6F4E37] focus:ring-[#6F4E37] shadow-sm" 
                   type="text" name="phone" :value="old('phone')" required placeholder="0812..." />
            <x-input-error :messages="$errors->get('phone')" class="mt-2" />
        </div>

        <div class="mt-4">
            <label class="block font-medium text-sm text-gray-700" for="password">Password</label>
            <input id="password" class="block mt-1 w-full rounded-lg border-gray-300 focus:border-[#6F4E37] focus:ring-[#6F4E37] shadow-sm" 
                   type="password" name="password" required autocomplete="new-password" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <div class="mt-4">
            <label class="block font-medium text-sm text-gray-700" for="password_confirmation">Konfirmasi Password</label>
            <input id="password_confirmation" class="block mt-1 w-full rounded-lg border-gray-300 focus:border-[#6F4E37] focus:ring-[#6F4E37] shadow-sm" 
                   type="password" name="password_confirmation" required autocomplete="new-password" />
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>

        <div class="flex items-center justify-between mt-6">
            <a class="underline text-sm text-gray-600 hover:text-[#6F4E37] rounded-md focus:outline-none" href="{{ route('login') }}">
                Sudah punya akun?
            </a>

            <button type="submit" class="ms-3 inline-flex items-center px-4 py-2 bg-[#6F4E37] border border-transparent rounded-lg font-semibold text-xs text-white uppercase tracking-widest hover:bg-[#5a3f2b] focus:bg-[#5a3f2b] active:bg-[#4a332a] focus:outline-none focus:ring-2 focus:ring-[#6F4E37] focus:ring-offset-2 transition ease-in-out duration-150">
                Daftar Member
            </button>
        </div>
    </form>
</x-guest-layout>