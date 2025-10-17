@extends('layouts.app')

@section('content')
<div class="container mx-auto py-10 px-4 min-h-screen">
    <h1 class="text-2xl font-bold mb-6">Daftar Kamar Kos</h1>

    @if (session('success'))
    <div class="bg-green-100 text-green-800 px-4 py-2 rounded mb-4">
        {{ session('success') }}
    </div>
    @endif

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
        @forelse ($rooms as $room)
        <div class="bg-white border border-gray-200 rounded-3xl overflow-hidden shadow-sm hover:shadow-md transition-all duration-300 flex flex-col">

            {{-- Thumbnail --}}
            @php
            $thumb = $room->thumbnail
            ? Storage::disk('public')->url($room->thumbnail)
            : asset('assets/images/thumbnails/kos-default.png');
            @endphp

            <a href="{{ $thumb }}"
                class="glightbox"
                data-gallery="room-{{ $room->id }}"
                data-title="Kamar {{ $room->number }}">
                <img
                    src="{{ $thumb }}"
                    alt="Kamar {{ $room->number }}"
                    class="w-full h-48 object-cover"
                    loading="lazy" />
            </a>

            {{-- Info --}}
            <div class="p-4 flex flex-col flex-grow">

                @php
                // Ambil transaksi terbaru (dari relasi yang sudah difilter pending/active di controller)
                $latestTransaction = $room->transactions->first();

                // Default: Tersedia
                $statusLabel = 'Tersedia';
                $statusClasses = 'bg-green-100 text-green-800';

                if ($latestTransaction) {
                if ($latestTransaction->status === 'active') {
                // Pembayaran berhasil → Terisi
                $statusLabel = 'Terisi';
                $statusClasses = 'bg-red-100 text-red-800';
                } elseif ($latestTransaction->status === 'pending') {
                // Masih menunggu pembayaran → Sudah di-booking
                $statusLabel = 'Booked';
                $statusClasses = 'bg-yellow-100 text-yellow-800';
                } else {
                // Status lain (fallback)
                $statusLabel = ucfirst($latestTransaction->status);
                $statusClasses = 'bg-gray-100 text-gray-800';
                }
                }
                @endphp

                {{-- Header: Judul + Badge Status (di dalam card, bukan button) --}}
                <div class="flex items-start justify-between gap-2 mb-1">
                    <h3 class="text-lg font-semibold text-gray-800">Kamar {{ $room->number }}</h3>
                    <span class="inline-flex items-center text-xs font-semibold px-2.5 py-1 rounded-full {{ $statusClasses }}">
                        {{ $statusLabel }}
                    </span>
                </div>

                <!-- <p class="text-sm text-gray-500 mb-3">{{ $room->square_feet }} m²</p> -->

                {{-- Fasilitas --}}
                <div class="mb-4">
                    <p class="text-sm font-medium text-gray-600 mb-1">Fasilitas:</p>
                    <div class="flex flex-wrap gap-2">
                        @forelse ($room->facilities as $facility)
                        <span class="inline-block bg-gray-100 text-xs text-gray-700 px-3 py-1 rounded-full">
                            {{ $facility->name }}
                        </span>
                        @empty
                        <span class="text-xs text-gray-400 italic">Tidak ada fasilitas</span>
                        @endforelse
                    </div>
                </div>

                {{-- Harga --}}
                <div class="mt-auto pt-4 border-t border-gray-100">
                    <p class="text-lg font-semibold text-orange-600">
                        Rp {{ number_format($room->price_per_month, 0, ',', '.') }}
                        <span class="text-sm text-gray-500 font-normal">/bulan</span>
                    </p>

                    {{-- Tombol aksi diseragamkan: selalu "Lihat Detail" --}}
                    <a href="{{ route('booking.form', $room->id) }}"
                        class="inline-block w-full text-center mt-3 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium px-4 py-2 rounded-full">
                        Lihat Detail
                    </a>
                </div>
            </div>
        </div>
        @empty
        <div class="col-span-3 text-center text-gray-500">
            Tidak ada kamar tersedia saat ini.
        </div>
        @endforelse
    </div>

    <div class="mt-8">
        {{ $rooms->links() }}
    </div>
</div>
@endsection