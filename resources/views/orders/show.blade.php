@extends('layouts.app')

@section('content')
<div class="max-w-6xl mx-auto px-4 py-8 min-h-screen">
    {{-- Tombol Kembali --}}
    <div class="mb-4">
        <a href="{{ route('orders.index') }}" class="text-sm text-blue-600 hover:underline flex items-center">
            ← Kembali ke histori
        </a>
    </div>

    {{-- Konten utama (CARD) --}}
    <div class="bg-white rounded-2xl shadow p-6 space-y-6">
        {{-- Judul dan Nomor --}}
        <div class="flex justify-between items-start">
            <div class="flex items-center gap-2">
                <h2 class="text-2xl font-bold">{{ $transaction->room->name }}</h2>
                @if($transaction->room->number)
                <span class="bg-blue-100 text-gray-800 text-xs font-semibold px-3 py-1 rounded-full">
                    Nomor {{ $transaction->room->number }}
                </span>
                @endif
            </div>
        </div>

        {{-- [NEW] Konstruksi sumber gambar (cover + daftar thumb) --}}
        @php
        // Ambil daftar gambar dari room_images (ganti field jika namanya berbeda)
        $photoUrls = collect($transaction->room->room_images ?? [])
        ->map(fn($img) => asset('storage/' . ($img->image ?? $img->path ?? $img->image_path ?? '')))
        ->filter(fn($u) => !empty($u))
        ->values()
        ->all();

        // Prioritas cover: room->thumbnail -> first room_images -> placeholder
        $thumbFromField = $transaction->room->thumbnail
        ? asset('storage/' . $transaction->room->thumbnail)
        : null;
        $cover = $thumbFromField ?: ($photoUrls[0] ?? asset('assets/images/thumbnails/kos-default.png'));

        // Susun daftar thumbnail (unik): pastikan cover ikut ditampilkan juga
        $thumbList = $photoUrls;
        if ($thumbFromField && !in_array($thumbFromField, $thumbList, true)) {
        array_unshift($thumbList, $thumbFromField);
        }
        if (empty($thumbList)) {
        $thumbList = [asset('assets/images/thumbnails/kos-default.png')];
        }
        @endphp

        {{-- [NEW] Gallery di DALAM CARD: cover (kiri) + thumbs (kanan) --}}
        <div id="gallery-card" class="grid grid-cols-1 md:grid-cols-3 gap-4">
            {{-- Gambar utama --}}
            <div class="md:col-span-2">
                <div class="rounded-xl overflow-hidden border border-gray-200">
                    <img
                        id="main-photo"
                        src="{{ $cover }}"
                        alt="Foto Kamar"
                        class="w-full h-64 md:h-96 object-cover"
                        loading="lazy">
                </div>
            </div>

            {{-- Deretan thumbnail kecil (klik untuk ganti gambar utama) --}}
            <div class="grid grid-cols-4 md:grid-cols-1 gap-3">
                @foreach ($thumbList as $url)
                @php $active = $url === $cover; @endphp
                <button type="button"
                    class="js-thumb group relative block rounded-lg overflow-hidden border
                           {{ $active ? 'border-blue-500 ring-2 ring-blue-300' : 'border-gray-200 hover:border-gray-300' }}"
                    data-url="{{ $url }}"
                    aria-label="Lihat gambar">
                    <img src="{{ $url }}"
                        alt="Thumbnail Kamar"
                        class="h-20 w-full md:h-24 object-cover transition group-hover:opacity-90"
                        loading="lazy">
                    <!-- <span class="pointer-events-none absolute bottom-1 right-1 text-[10px] bg-black/50 text-white px-1.5 py-0.5 rounded opacity-0 group-hover:opacity-100">
                        Pilih
                    </span> -->
                </button>
                @endforeach
            </div>
        </div>
        {{-- [END NEW] --}}


        {{-- Info Ringkas --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-4 text-sm text-gray-700">
            <div><span class="font-semibold">Nama:</span> {{ $transaction->user->name }}</div>
            <div><span class="font-semibold">Mulai:</span> {{ \Carbon\Carbon::parse($transaction->start_date)->format('d M Y') }}</div>
            <div><span class="font-semibold">Durasi:</span> {{ $transaction->duration }} bulan</div>
        </div>

        {{-- Deskripsi --}}
        <div>
            <h3 class="font-semibold mb-2">Tentang Transaksi</h3>
            <p class="text-gray-700 text-sm">
                Kode: <strong>{{ $transaction->code }}</strong><br>
                Status: <strong>{{ ucfirst($transaction->status) }}</strong>
            </p>
        </div>

        {{-- Informasi Kamar --}}
        <div class="pt-4 border-t border-gray-100">
            <h3 class="font-semibold mb-2">Detail Kamar</h3>
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-4 text-sm text-gray-700">
                <div><strong>Ukuran:</strong> {{ $transaction->room->square_feet }} m²</div>
                <div><strong>Harga / bulan:</strong> Rp {{ number_format($transaction->room->price_per_month, 0, ',', '.') }}</div>
            </div>

            {{-- Fasilitas --}}
            <div class="mt-4">
                <p class="text-sm font-medium text-gray-600 mb-1">Fasilitas:</p>
                <div class="flex flex-wrap gap-2">
                    @forelse ($transaction->room->facilities as $facility)
                    <span class="inline-block bg-gray-100 text-xs text-gray-700 px-3 py-1 rounded-full">
                        {{ $facility->name }}
                    </span>
                    @empty
                    <span class="text-xs text-gray-400 italic">Tidak ada fasilitas</span>
                    @endforelse
                </div>
            </div>
        </div>

        {{-- Harga --}}
        <div class="flex justify-between items-center mt-6">
            <div class="text-xl font-bold text-black">
                Total: Rp {{ number_format($transaction->total_amount, 0, ',', '.') }}
            </div>
        </div>

        {{-- [FIX] Countdown sisa masa sewa (hasil bulat) --}}
        @php
        // Tgl mulai pada awal hari
        $start = \Carbon\Carbon::parse($transaction->start_date)->startOfDay();

        // Tgl akhir sewa = mulai + durasi (bulan), dibulatkan ke awal hari tgl akhir
        $end = $start->copy()->addMonths($transaction->duration)->startOfDay();

        // Hari ini pada awal hari, supaya selisih jadi integer (tanpa jam/menit)
        $today = now()->startOfDay();

        // Selisih hari integer; negatif jika sudah lewat
        $daysLeft = $today->diffInDays($end, false);
        @endphp

        @if ($transaction->status === 'active')
        <div class="mt-3 p-4 rounded-xl border border-blue-200 bg-blue-50 text-blue-900 text-sm">
            <span class="font-semibold">Sisa masa sewa:</span>
            @if ($daysLeft > 0)
            {{ $daysLeft }} hari lagi
            <span class="text-blue-700"> (berakhir {{ $end->translatedFormat('d M Y') }})</span>
            @elseif ($daysLeft === 0)
            berakhir hari ini
            <span class="text-blue-700"> ({{ $end->translatedFormat('d M Y') }})</span>
            @else
            telah berakhir {{ abs($daysLeft) }} hari yang lalu
            <span class="text-blue-700"> ({{ $end->translatedFormat('d M Y') }})</span>
            @endif
        </div>
        @endif


        @if ($transaction->status === 'active')
        <div class="mt-3 p-4 rounded-xl border border-blue-200 bg-blue-50 text-blue-900 text-sm">
            <span class="font-semibold">Detail informasi & tagihan.</span>
            <span>Silakan cek rincian sewa dan tagihan aktif pada transaksi ini.</span>
        </div>
        @endif

    </div>
</div>
@endsection

@push('scripts')
{{-- [NEW] Script kecil untuk mengganti gambar utama saat thumbnail diklik --}}
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const main = document.getElementById('main-photo');
        if (!main) return;

        const thumbs = document.querySelectorAll('.js-thumb');
        thumbs.forEach(btn => {
            btn.addEventListener('click', () => {
                const url = btn.dataset.url;
                if (!url) return;

                // ganti src gambar utama
                main.src = url;

                // update highlight thumbnail aktif
                thumbs.forEach(b => b.classList.remove('border-blue-500', 'ring-2', 'ring-blue-300'));
                thumbs.forEach(b => b.classList.add('border-gray-200'));
                btn.classList.remove('border-gray-200');
                btn.classList.add('border-blue-500', 'ring-2', 'ring-blue-300');
            });
        });
    });
</script>
@endpush