@extends('layouts.app')

@section('content')
<div class="container mx-auto py-20 px-4 max-w-md text-center">
    <h2 class="text-2xl font-bold text-gray-800 mb-6">Proses Pembayaran</h2>

    <div id="snap-container" class="border border-gray-200 rounded-lg shadow p-6 bg-white"></div>

    <div class="mt-6 text-sm text-gray-500">
        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 inline-block mr-1 text-yellow-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M12 20h.01M4.293 6.707a1 1 0 011.414 0L12 13.586l6.293-6.879a1 1 0 011.414 1.414l-7 7.646a1 1 0 01-1.414 0l-7-7.646a1 1 0 010-1.414z" />
        </svg>
        Harap jangan menutup atau memuat ulang halaman ini saat proses pembayaran berlangsung.
    </div>
</div>

{{-- Midtrans Snap --}}
<script src="https://app.sandbox.midtrans.com/snap/snap.js" data-client-key="{{ config('services.midtrans.client_key') }}"></script>
<script type="text/javascript">
    window.snap.embed('{{ $snapToken }}', {
        embedId: 'snap-container',
        onSuccess: function(result) {
            window.location.href = "{{ route('orders.index') }}";
        },
        onPending: function(result) {
            window.location.href = "{{ route('orders.index') }}";
        },
        onError: function(result) {
            alert('Terjadi kesalahan saat memproses pembayaran. Silakan coba lagi.');
        },
        onClose: function() {
            alert('Transaksi dibatalkan. Anda dapat mencoba kembali pembayaran.');
        }
    });
</script>
@endsection
