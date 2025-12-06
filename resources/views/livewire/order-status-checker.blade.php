<div wire:poll.5s="checkStatus">
    {{-- Komponen ini invisible (gak ada tampilan HTML), cuma jalan di background --}}
</div>

@script
<script>
    Livewire.on('status-updated', (event) => {
        let status = event.status;
        let title = '';
        let text = '';
        let icon = 'info';

        // Tentukan Pesan berdasarkan Status
        if (status === 'paid') {
            title = 'Pembayaran Diterima!';
            text = 'Terima kasih, pesananmu sudah masuk antrian dapur.';
            icon = 'success';
        } else if (status === 'processing') {
            title = 'Sedang Dibuat ☕';
            text = 'Barista kami sedang meracik pesananmu. Mohon ditunggu ya!';
            icon = 'info';
        } else if (status === 'completed') {
            title = 'Pesanan Siap! 🔔';
            text = 'Silakan ambil pesananmu di meja baris/kasir. Enjoy!';
            icon = 'success';
        } else if (status === 'cancelled') {
            title = 'Pesanan Dibatalkan';
            text = 'Yah, pesananmu dibatalkan. Hubungi kasir jika ada kesalahan.';
            icon = 'error';
        }

        // Munculin Popup SweetAlert
        if (title !== '') {
            Swal.fire({
                title: title,
                text: text,
                icon: icon,
                confirmButtonText: 'Oke, Siap!',
                confirmButtonColor: '#6F4E37', // Warna Kopi
                timer: 5000, // Otomatis nutup dalam 5 detik
                timerProgressBar: true
            });
        }
    });
</script>
@endscript