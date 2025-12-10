<h1>Halo, Sobat Senja! 👋</h1>
<p>{{ $promoData->message }}</p>

@if($promoData->voucher_code)
    <div style="background: #f4f4f4; padding: 10px; text-align: center; font-weight: bold;">
        Gunakan Kode: {{ $promoData->voucher_code }}
    </div>
@endif

<p>Buruan pesan sekarang sebelum kehabisan!</p>
<a href="{{ url('/') }}">Pesan Kopi Sekarang</a>