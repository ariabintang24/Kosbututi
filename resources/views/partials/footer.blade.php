<footer class="bg-black text-white">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 space-y-16">

    {{-- Footer Main Content --}}
    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-8 gap-10">

      {{-- Brand + Description --}}
      <div class="xl:col-span-2 space-y-6">
        {{-- Logo merek (ganti teks jadi gambar) --}}
        <a href="{{ url('/') }}" class="inline-flex items-center gap-3 lg:gap-4" aria-label="Beranda Kosbututi">
          <img
            src="{{ asset('assets/logo-kosbututi.png') }}" {{-- path logo di public/assets/ --}}
            alt="Logo Kosbututi" {{-- aksesibilitas --}}
            class="h-8 w-auto" {{-- tinggi konsisten, lebar menyesuaikan --}}
            loading="lazy"
            decoding="async">
          <span class="text-white text-xl font-bold">
            Kosbututi
          </span>
        </a>

        <p class="text-sm text-gray-300">
          Kosbututi adalah platform terpercaya untuk sewa kamar kos dengan mudah dan aman.
          Temukan hunian yang nyaman untukmu sekarang juga!
        </p>
      </div>


      {{-- Dynamic Link Sections --}}
      @php
      $menus = [
      'Tautan' => [
      ['label' => 'Beranda', 'url' => url('/')],
      ['label' => 'Booking', 'url' => route('booking.index')],
      ['label' => 'Order', 'url' => route('orders.index')],
      ],
      ];
      @endphp

      @foreach ($menus as $title => $links)
      <div class="xl:col-span-1">
        <h6 class="text-lg font-semibold mb-4">{{ $title }}</h6>
        <ul class="space-y-2 text-sm text-gray-300">
          @foreach ($links as $link)
          <li>
            <a href="{{ $link['url'] }}" class="hover:text-white transition">
              {{ $link['label'] }}
            </a>
          </li>
          @endforeach
        </ul>
      </div>
      @endforeach

      {{-- Contact Info --}}
      <div class="xl:col-span-2 space-y-4">
        <h6 class="text-lg font-semibold">Hubungi Kami</h6>
        <ul class="space-y-3 text-sm text-gray-300">
          <li class="flex items-start gap-2">
            <span>Jalan Industri, RT01/RW06, Desa Mekarmukti, Kec. Cikarang Utara, Kab. Bekasi</span>
          </li>
          <li class="flex items-start gap-2">
            <span>+62 813 1489 9502</span>
          </li>
          <li class="flex items-start gap-2">
            <span>bintangjaya0912@gmail.com</span>
          </li>
        </ul>
      </div>

      {{-- Kolom Google Maps --}}
      <div class="md:col-span-2 xl:col-span-3 xl:pl-8">
        <!-- <h6 class="text-lg font-semibold mb-4">Lokasi Kami</h6> -->

        {{-- Wrapper responsif 16:9 (tanpa plugin aspect-ratio) --}}
        <div class="relative w-full rounded-xl overflow-hidden shadow-md"
          style="padding-top: 56.25%;"> {{-- 16:9 = 9/16 * 100 --}}
          <iframe
            class="absolute inset-0 w-full h-full"
            src="https://www.google.com/maps/embed?pb=!4v1755690684738!6m8!1m7!1su6nFalmVefmg25vHgfhtrw!2m2!1d-6.289778096962043!2d107.1536759138243!3f278.50598!4f0!5f0.7820865974627469"
            style="border:0;"
            allowfullscreen
            loading="lazy"
            referrerpolicy="no-referrer-when-downgrade">
          </iframe>
        </div>
      </div>
    </div>
  </div>

  {{-- Bottom Bar --}}
  <div class="border-t border-gray-700">
    <div class="max-w-7xl mx-auto px-4 py-6 flex flex-col lg:flex-row justify-between items-center text-sm text-gray-400 space-y-2 lg:space-y-0">
      <div>Kosbututi © {{ now()->year }} - Semua hak cipta dilindungi.</div>
    </div>
  </div>
</footer>