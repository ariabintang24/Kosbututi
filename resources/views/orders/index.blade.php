@extends('layouts.app')

@section('content')
<div class="container mx-auto py-10 px-4 min-h-screen">
    <h1 class="text-2xl font-bold text-gray-800 mb-6">Histori Transaksi</h1>

    {{-- ✅ Banner flash: tampilkan alasan blokir booking aktif (BUKAN SweetAlert) --}}
    @if (session('error'))
    <div class="bg-red-100 text-red-800 px-4 py-2 rounded mb-4">
        {{ session('error') }}
    </div>
    @endif

    {{-- Banner sukses (tetap pakai banner biasa) --}}
    @if (session('success'))
    <div class="bg-green-100 text-green-800 px-4 py-2 rounded mb-4">
        {{ session('success') }}
    </div>
    @endif

    {{-- (opsional) tampilkan error validasi kalau ada --}}
    @if ($errors->any())
    <div class="bg-red-50 text-red-700 px-4 py-3 rounded mb-4">
        <ul class="list-disc pl-5 space-y-1">
            @foreach ($errors->all() as $msg)
            <li>{{ $msg }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    <div class="overflow-x-auto bg-white shadow-md rounded-lg">
        <table class="min-w-full text-sm text-left">
            <thead class="bg-gray-100 text-xs uppercase text-gray-600">
                <tr>
                    <th class="px-6 py-3">Kamar</th>
                    <th class="px-6 py-3">Tanggal Mulai</th>
                    <th class="px-6 py-3">Durasi</th>
                    <th class="px-6 py-3">Total</th>
                    <th class="px-6 py-3">Status</th>
                    <th class="px-6 py-3 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse ($transactions as $tx)
                <tr class="hover:bg-gray-50 transition">
                    <td class="px-6 py-4 font-medium text-gray-900">Kamar {{ $tx->room->number ?? '-' }}</td>
                    <td class="px-6 py-4">{{ \Carbon\Carbon::parse($tx->start_date)->format('d M Y') }}</td>
                    <td class="px-6 py-4">{{ $tx->duration }} bulan</td>
                    <td class="px-6 py-4">Rp {{ number_format($tx->total_amount, 0, ',', '.') }}</td>
                    <td class="px-6 py-4">
                        @php
                        $badgeClass = match($tx->status) {
                        'pending' => 'bg-yellow-100 text-yellow-800',
                        'active' => 'bg-green-100 text-green-800',
                        'cancelled' => 'bg-red-100 text-red-700',
                        'completed' => 'bg-blue-100 text-blue-700',
                        default => 'bg-gray-100 text-gray-800',
                        };
                        @endphp
                        <span class="inline-block px-3 py-1 rounded-full text-xs font-semibold {{ $badgeClass }}">
                            {{ ucfirst($tx->status) }}
                        </span>
                    </td>
                    <td class="px-6 py-4 text-center">
                        <div class="flex flex-wrap justify-center gap-2">
                            <a href="{{ route('orders.show', $tx->id) }}"
                                class="inline-block bg-gray-100 text-gray-700 text-xs font-medium px-3 py-1 rounded-full hover:bg-gray-200 transition">
                                Lihat Detail
                            </a>

                            @if ($tx->status === 'pending')
                            <form method="POST" action="{{ route('orders.pay', $tx->id) }}" class="inline">
                                @csrf
                                <button type="submit"
                                    class="inline-block bg-gray-100 text-gray-700 text-xs font-medium px-3 py-1 rounded-full hover:bg-gray-200 transition">
                                    Bayar Sekarang
                                </button>
                            </form>

                            {{-- Form cancel --}}
                            <form id="cancel-form-{{ $tx->id }}" method="POST" action="{{ route('orders.cancel', $tx->id) }}" class="inline">
                                @csrf
                                {{-- @method('DELETE') <!-- aktifkan kalau route cancel pakai DELETE --> --}}
                                <button type="button"
                                    class="js-cancel-btn inline-block bg-gray-100 text-gray-700 text-xs font-medium px-3 py-1 rounded-full hover:bg-gray-200 transition"
                                    data-id="{{ $tx->id }}">
                                    Batalkan
                                </button>
                            </form>
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center py-6 text-gray-500 italic">Belum ada transaksi.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-6">
        {{ $transactions->links() }}
    </div>
</div>

@push('scripts')
<script>
    // ✅ Tetap: konfirmasi pembatalan pakai SweetAlert
    document.addEventListener('DOMContentLoaded', function() {
        document.addEventListener('click', function(e) {
            const btn = e.target.closest('.js-cancel-btn');
            if (!btn) return;

            const id = btn.dataset.id;
            if (!id) return;

            Swal.fire({
                title: 'Batalkan transaksi?',
                text: 'Tindakan ini akan membatalkan pembayaran.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Ya, batalkan',
                cancelButtonText: 'Kembali'
            }).then((result) => {
                if (result.isConfirmed) {
                    const form = document.getElementById('cancel-form-' + id);
                    if (form) form.submit();
                }
            });
        });
    });
</script>
@endpush
@endsection