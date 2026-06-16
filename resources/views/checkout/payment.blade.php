@extends('layouts.app')

@section('content')
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">

        <div class="bg-white rounded-2xl shadow-xl border border-gray-100 p-8 text-center">

            <div class="mx-auto flex items-center justify-center h-20 w-20 rounded-full bg-yellow-100 mb-6">
                <svg class="h-10 w-10 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
            </div>

            <h2 class="text-3xl font-extrabold text-gray-900">Selesaikan Pembayaran</h2>
            <p class="text-gray-500 mt-2">Pesanan kamu belum dikonfirmasi.</p>

            <div class="mt-8 bg-gray-50 rounded-xl p-6 text-left">
                <div class="flex justify-between py-2 border-b border-gray-200">
                    <span class="text-gray-600">Kode Transaksi</span>
                    <span class="font-bold text-gray-900">{{ $transaction->transaction_code }}</span>
                </div>
                <div class="flex justify-between py-2 border-b border-gray-200">
                    <span class="text-gray-600">Event</span>
                    <span class="font-bold text-gray-900">{{ $transaction->event->name }}</span>
                </div>
                <div class="flex justify-between py-2 border-b border-gray-200">
                    <span class="text-gray-600">Jumlah Tiket</span>
                    <span class="font-bold text-gray-900">{{ $transaction->quantity }} x Rp
                        {{ number_format($transaction->event->price) }}</span>
                </div>
                <div class="flex justify-between py-2 mt-2">
                    <span class="text-lg font-bold text-gray-800">Total Bayar</span>
                    <span class="text-xl font-extrabold text-indigo-600">Rp
                        {{ number_format($transaction->total_amount) }}</span>
                </div>
            </div>

            <div class="mt-8">
                <button id="pay-button" data-code="{{ $transaction->transaction_code }}"
                    data-url="{{ route('checkout.pay', $transaction->transaction_code) }}"
                    class="w-full bg-green-600 text-white font-bold py-4 rounded-xl hover:bg-green-700 transition duration-300 shadow-lg flex justify-center items-center gap-2 cursor-pointer">

                    <span>Bayar Sekarang (Simulasi)</span>

                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z">
                        </path>
                    </svg>
                </button>

                <p class="text-xs text-gray-400 mt-3">*Ini adalah simulasi pembayaran tanpa potong saldo asli.</p>
            </div>

        </div>
    </div>

    <script>
        document.getElementById('pay-button').addEventListener('click', async function() {
            const button = this;
            const originalText = button.innerHTML;
            const url = button.getAttribute('data-url');

            // 1. Ubah tombol jadi Loading
            button.disabled = true;
            button.innerHTML = `
            <svg class="animate-spin h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
            </svg>
            <span>Memproses Pembayaran...</span>
        `;
            button.classList.remove('bg-green-600', 'hover:bg-green-700');
            button.classList.add('bg-gray-400', 'cursor-not-allowed');

            try {
                // 2. Tembak ke Server (Fetch API)
                const response = await fetch(url, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute(
                            'content'),
                        'Content-Type': 'application/json',
                        'Accept': 'application/json'
                    }
                });

                const result = await response.json();

                if (response.ok) {
                    // 3. Jika Sukses
                    button.classList.remove('bg-gray-400');
                    button.classList.add('bg-green-500');
                    button.innerHTML = `<span>✅ Berhasil! Mengalihkan...</span>`;

                    // Redirect halaman
                    setTimeout(() => {
                        window.location.href = result.redirect_url;
                    }, 1000);
                } else {
                    throw new Error('Gagal memproses pembayaran');
                }

            } catch (error) {
                // 4. Jika Error
                alert('Terjadi kesalahan: ' + error.message);
                button.disabled = false;
                button.innerHTML = originalText;
                button.classList.add('bg-green-600', 'hover:bg-green-700');
                button.classList.remove('bg-gray-400', 'cursor-not-allowed');
            }
        });
    </script>
@endsection
