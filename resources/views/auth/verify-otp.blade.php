<x-guest-layout>
    <div class="mb-4 text-sm text-gray-600">
        Kami telah mengirimkan kode OTP ke email <strong>{{ session('email') }}</strong>. 
        Masukkan kode tersebut untuk verifikasi akun Anda.
    </div>

    <form method="POST" action="{{ route('otp.check') }}">
        @csrf

        <input type="hidden" name="email" value="{{ session('email') ?? old('email') }}">

        <div>
            <x-input-label for="otp" :value="__('Kode OTP')" />
            <x-text-input id="otp" class="block mt-1 w-full text-center text-2xl tracking-widest" 
                            type="text" name="otp" required autofocus maxlength="6" />
            <x-input-error :messages="$errors->get('otp')" class="mt-2" />
        </div>

        <div class="flex items-center justify-end mt-4">
            <x-primary-button class="ms-4 bg-[#6F4E37]">
                {{ __('Verifikasi') }}
            </x-primary-button>
        </div>
    </form>

    
    <div class="mt-6 text-center">
        <p class="text-sm text-gray-600">
            Belum terima kode?
        </p>
        
        <form method="POST" action="{{ route('otp.resend') }}" class="mt-2">
            @csrf
            {{-- Ambil value email dari input yang diatas tadi pakai Javascript atau Session --}}
            {{-- Cara paling aman: Pakai value dari old input atau session --}}
            <input type="hidden" name="email" value="{{ session('email') ?? old('email') }}">

            <button type="submit" class="text-sm text-[#6F4E37] hover:underline font-bold focus:outline-none">
                Kirim Ulang Kode
            </button>
        </form>

        {{-- Pesan Sukses (Muncul kalau berhasil kirim ulang) --}}
        @if (session('status'))
            <div class="mt-4 p-2 bg-green-100 text-green-700 text-sm rounded">
                {{ session('status') }}
            </div>
        @endif
    </div>
</x-guest-layout>

<script>
    // Setiap kali user ngetik di kolom email utama...
    document.getElementById('email').addEventListener('input', function() {
        // ...copy isinya ke input hidden milik tombol Resend
        document.querySelector('form[action="{{ route('otp.resend') }}"] input[name="email"]').value = this.value;
    });
</script>