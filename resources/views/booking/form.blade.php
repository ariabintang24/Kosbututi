@extends('layouts.app')

@section('content')
<div class="container mx-auto py-10 px-4 min-h-screen">

    {{-- ✅ Banner error global (flash & validasi) --}}
    @if (session('error'))
        <div class="bg-red-600 text-white px-4 py-2 rounded-xl mb-6">
            {{ session('error') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="bg-red-600 text-white px-4 py-3 rounded-xl mb-6">
            <ul class="list-disc pl-5 space-y-1">
                @foreach ($errors->all() as $msg)
                    <li>{{ $msg }}</li>
                @endforeach
            </ul>
        </div>
    @endif
    {{-- ✅ /Banner error --}}

    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
        <!-- Image Gallery -->
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            @php
                $galleryGroup = "room-{$room->id}";
                $thumb = $room->thumbnail ? Storage::disk('public')->url($room->thumbnail) : null;
            @endphp

            @if ($thumb)
                <a href="{{ $thumb }}" class="glightbox" data-gallery="{{ $galleryGroup }}">
                    <img src="{{ $thumb }}" alt="Foto Kamar (Thumbnail)"
                         class="w-full h-64 object-cover rounded-2xl shadow cursor-zoom-in" loading="lazy" />
                </a>
            @endif

            @forelse ($room->room_images as $image)
                @php $url = Storage::disk('public')->url($image->image); @endphp
                <a href="{{ $url }}" class="glightbox" data-gallery="{{ $galleryGroup }}">
                    <img src="{{ $url }}" alt="Foto Kamar"
                         class="w-full h-56 md:h-64 object-cover rounded-2xl shadow cursor-zoom-in" loading="lazy" />
                </a>
            @empty
                <img src="https://via.placeholder.com/400x200"
                     class="w-full h-56 md:h-64 object-cover rounded-2xl shadow"
                     alt="Default Gambar" />
            @endforelse
        </div>

        <!-- Room Details -->
        <div class="flex flex-col justify-between space-y-6">
            <div>
                <h2 class="text-3xl font-bold text-gray-800 mb-2">
                    Kamar {{ $room->number }}
                </h2>
                <p class="text-gray-600 mb-1">
                    <strong>Luas:</strong> {{ $room->square_feet }} m²
                </p>
                <p class="text-gray-600 mb-4">
                    <strong>Harga:</strong>
                    <span class="text-lg font-semibold text-ngekos-orange">
                        Rp {{ number_format($room->price_per_month, 0, ',', '.') }}
                        <span class="text-sm text-gray-500 font-normal">/bulan</span>
                    </span>
                </p>

                <div>
                    <h4 class="text-base font-semibold text-gray-800 mb-3">Fasilitas Tersedia</h4>
                    <div class="flex flex-wrap gap-2">
                        @forelse ($room->facilities as $facility)
                            <span class="inline-flex items-center gap-1 bg-[#F1F2F6] text-gray-800 text-xs px-3 py-1 rounded-full shadow hover:bg-[#e0e0e0] transition">
                                {{ $facility->name }}
                            </span>
                        @empty
                            <span class="text-sm text-gray-500 italic">Belum ada fasilitas yang ditambahkan</span>
                        @endforelse
                    </div>
                </div>
            </div>

            <!-- Booking Section -->
            @if ($room->is_available)
                <form action="{{ route('booking.submit', $room->id) }}" method="POST" class="space-y-4">
                    @csrf

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Tanggal Mulai</label>
                        <input
                            type="date"
                            name="start_date"
                            value="{{ old('start_date') }}" {{-- ✅ pakai old() --}}
                            required
                            class="w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-200">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Durasi (bulan)</label>
                        <input
                            type="number"
                            name="duration"
                            min="1"
                            value="{{ old('duration', 1) }}" {{-- ✅ pakai old() dgn default 1 --}}
                            required
                            class="w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-200">
                    </div>

                    <button type="submit"
                            class="w-full bg-[#91BF77] hover:bg-[#7da763] text-white font-semibold py-2 rounded-lg transition">
                        Booking Sekarang
                    </button>
                </form>
            @else
                <div class="text-red-600 font-medium text-center bg-red-100 px-4 py-2 rounded-lg">
                    Kamar ini sudah terisi
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
