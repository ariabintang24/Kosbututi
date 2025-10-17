@extends('layouts.app')

@section('title', 'Kosbututi')

@section('content')
{{-- Hero Section --}}
<section class="bg-gray-100 py-16">
    <div class="max-w-7xl mx-auto flex flex-col-reverse lg:flex-row items-center gap-10 px-4">
        <div class="w-full lg:w-1/2">
            <div class="swiper header-slider">
                <div class="swiper-wrapper">
                    <div class="swiper-slide">
                        <h1 class="text-4xl md:text-5xl font-bold text-gray-800 mb-6">
                            Selamat datang di <span class="text-primary">Kos Bu Tuti</span>
                        </h1>
                        <p class="text-lg text-gray-600 mb-8">
                            Pilih kamar kos dengan mudah dan nyaman untuk kamu.
                        </p>
                    </div>
                </div>
                <div class="mt-6">
                    <a href="/booking" class="inline-block bg-blue-600 text-white px-6 py-3 rounded-full font-semibold hover:bg-blue-700">Booking Sekarang</a>
                </div>
            </div>
        </div>
        <div class="w-full lg:w-1/2">
            <img src="{{ asset('assets/pages/index/header/heroImage.png') }}" alt="Hero Image" class="w-full" />
        </div>
    </div>
</section>

{{-- Langkah Booking --}}
<section class="py-20 bg-white">
    <div class="max-w-7xl mx-auto px-4 grid grid-cols-1 lg:grid-cols-2 gap-10 items-center">
        
        <div class="relative">
            <img src="{{ asset('assets/why-choose-us.jpg') }}" alt="How it works" class="rounded-3xl" />
        </div>

        <div>
            <div class="mb-8">
                <h2 class="text-3xl md:text-4xl font-bold text-gray-800">Booking kos jadi lebih mudah dalam 3 langkah</h2>
            </div>
            <div class="space-y-6">
                <div class="border-l-4 border-blue-500 pl-4">
                    <h3 class="text-xl font-semibold text-gray-800">1. Daftar</h3>
                    <p class="text-gray-600">Buat akun dan lengkapi data diri kamu agar bisa booking kos dengan aman.</p>
                </div>
                <div class="border-l-4 border-blue-500 pl-4">
                    <h3 class="text-xl font-semibold text-gray-800">2. Pilih Kamar</h3>
                    <p class="text-gray-600">Temukan kamar yang kamu inginkan sesuai dengan harga dan fasilitas yang dimiliki.</p>
                </div>
                <div class="border-l-4 border-blue-500 pl-4">
                    <h3 class="text-xl font-semibold text-gray-800">3. Booking & Bayar</h3>
                    <p class="text-gray-600">Pilih durasi sewa, lakukan pembayaran, dan nikmati hunian barumu!</p>
                </div>
            </div>
        </div>
    </div>
</section>


{{-- Gallery Section --}}
<section class="py-20 bg-white">
    <div class="max-w-7xl mx-auto px-4">
        <h2 class="text-3xl md:text-4xl font-bold text-gray-800 text-center mb-10">
            Galeri Kos
        </h2>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
            <div>
                <img src="{{ asset('assets/galeri-kos1.jpg') }}"
                    alt="Kamar 1"
                    class="w-full h-64 object-cover rounded-xl shadow-md">
            </div>
            <div>
                <img src="{{ asset('assets/galeri-kos2.jpg') }}"
                    alt="Kamar 2"
                    class="w-full h-64 object-cover rounded-xl shadow-md">
            </div>
            <div>
                <img src="{{ asset('assets/galeri-kos3.jpg') }}"
                    alt="Kamar 3"
                    class="w-full h-64 object-cover rounded-xl shadow-md">
            </div>
            <div>
                <img src="{{ asset('assets/galeri-kos4.jpg') }}"
                    alt="Kamar 4"
                    class="w-full h-64 object-cover rounded-xl shadow-md">
            </div>
        </div>
    </div>
</section>

{{-- Why Choose Us --}}
<section class="py-20 bg-gray-50">
    <div class="max-w-4xl mx-auto text-center mb-12 px-4">
        <h2 class="text-3xl md:text-4xl font-bold text-gray-800">Kenapa Pilih Kosbututi?</h2>
        <p class="text-gray-600 mt-4">Kosbututi hadir untuk menyediakan kamar kos yang nyaman, aman, dan terpercaya.</p>
    </div>
    <div class="max-w-7xl mx-auto grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 px-4">

        {{-- Lokasi Strategis--}}
        <div class="bg-white p-6 rounded-xl shadow">
            <div class="flex flex-col items-center mb-4">
                <div class="bg-orange-500 w-12 h-12 flex items-center justify-center rounded-full text-white mb-3">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                        fill="currentColor" class="w-6 h-6">
                        <path fill-rule="evenodd" d="m11.54 22.351.07.04.028.016a.76.76 0 0 0 .723 0l.028-.015.071-.041a16.975 16.975 0 0 0 1.144-.742 19.58 19.58 0 0 0 2.683-2.282c1.944-1.99 3.963-4.98 3.963-8.827a8.25 8.25 0 0 0-16.5 0c0 3.846 2.02 6.837 3.963 8.827a19.58 19.58 0 0 0 2.682 2.282 16.975 16.975 0 0 0 1.145.742ZM12 13.5a3 3 0 1 0 0-6 3 3 0 0 0 0 6Z" clip-rule="evenodd" />
                    </svg>
                </div>
                <h3 class="text-xl font-semibold text-gray-800">Lokasi Strategis</h3>
            </div>
            <p class="text-gray-600 text-left">
                Akses lokasi kos mudah ke berbagai fasilitas umum seperti tempat kerja,
                transportasi, pelayanan kesehatan, dan fasilitas lainnya.
            </p>
        </div>


        <div class="bg-white p-6 rounded-xl shadow">
            <div class="flex flex-col items-center mb-4">
                <div class="bg-purple-500 w-12 h-12 flex items-center justify-center rounded-full text-white mb-3">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                        fill="currentColor" class="w-6 h-6">
                        <path fill-rule="evenodd" d="M12 6.75a5.25 5.25 0 0 1 6.775-5.025.75.75 0 0 1 .313 1.248l-3.32 3.319c.063.475.276.934.641 1.299.365.365.824.578 1.3.64l3.318-3.319a.75.75 0 0 1 1.248.313 5.25 5.25 0 0 1-5.472 6.756c-1.018-.086-1.87.1-2.309.634L7.344 21.3A3.298 3.298 0 1 1 2.7 16.657l8.684-7.151c.533-.44.72-1.291.634-2.309A5.342 5.342 0 0 1 12 6.75ZM4.117 19.125a.75.75 0 0 1 .75-.75h.008a.75.75 0 0 1 .75.75v.008a.75.75 0 0 1-.75.75h-.008a.75.75 0 0 1-.75-.75v-.008Z" clip-rule="evenodd" />
                        <path d="m10.076 8.64-2.201-2.2V4.874a.75.75 0 0 0-.364-.643l-3.75-2.25a.75.75 0 0 0-.916.113l-.75.75a.75.75 0 0 0-.113.916l2.25 3.75a.75.75 0 0 0 .643.364h1.564l2.062 2.062 1.575-1.297Z" />
                        <path fill-rule="evenodd" d="m12.556 17.329 4.183 4.182a3.375 3.375 0 0 0 4.773-4.773l-3.306-3.305a6.803 6.803 0 0 1-1.53.043c-.394-.034-.682-.006-.867.042a.589.589 0 0 0-.167.063l-3.086 3.748Zm3.414-1.36a.75.75 0 0 1 1.06 0l1.875 1.876a.75.75 0 1 1-1.06 1.06L15.97 17.03a.75.75 0 0 1 0-1.06Z" clip-rule="evenodd" />
                    </svg>
                </div>
                <h3 class="text-xl font-semibold text-gray-800">Fasilitas Lengkap</h3>
            </div>
            <p class="text-gray-600 text-left">
                Fasilitas Kosbututi mencakup Wifi, parkiran motor yang luas, dan lainnya.
            </p>
        </div>


        <div class="bg-white p-6 rounded-xl shadow">
            <div class="flex flex-col items-center mb-4">
                <div class="bg-blue-400 w-12 h-12 flex items-center justify-center rounded-full text-white mb-3">
                    {{-- Icon: Aman & Nyaman --}}
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                        fill="currentColor" class="w-6 h-6">
                        <path fill-rule="evenodd" d="M12 2.25c-5.385 0-9.75 4.365-9.75 9.75s4.365 9.75 9.75 9.75 9.75-4.365 9.75-9.75S17.385 2.25 12 2.25Zm-2.625 6c-.54 0-.828.419-.936.634a1.96 1.96 0 0 0-.189.866c0 .298.059.605.189.866.108.215.395.634.936.634.54 0 .828-.419.936-.634.13-.26.189-.568.189-.866 0-.298-.059-.605-.189-.866-.108-.215-.395-.634-.936-.634Zm4.314.634c.108-.215.395-.634.936-.634.54 0 .828.419.936.634.13.26.189.568.189.866 0 .298-.059.605-.189.866-.108.215-.395.634-.936.634-.54 0-.828-.419-.936-.634a1.96 1.96 0 0 1-.189-.866c0-.298.059-.605.189-.866Zm2.023 6.828a.75.75 0 1 0-1.06-1.06 3.75 3.75 0 0 1-5.304 0 .75.75 0 0 0-1.06 1.06 5.25 5.25 0 0 0 7.424 0Z" clip-rule="evenodd" />
                    </svg>
                </div>
                <h3 class="text-xl font-semibold text-gray-800">Aman dan Nyaman</h3>
            </div>
            <p class="text-gray-600 text-left">
                Kosbututi dilengkapi dengan kamera CCTV 24 jam untuk menjaga keamanan
                dan pastinya nyaman untuk dihuni.
            </p>
        </div>

    </div>
</section>

{{-- FAQ Section --}}
<section class="bg-white text-white py-16">
    <div class="max-w-5xl mx-auto px-4">
        <h2 class="text-center text-3xl md:text-4xl font-bold mb-10 text-gray-800">Frequently Asked Questions</h2>

        <div class="space-y-2">
            <details class="group shadow p-5 bg-gray-50">
                <summary class="list-none flex items-center justify-between cursor-pointer">
                    <span class="sm:text-xl text-base font-semibold text-gray-800">Bagaimana cara melakukan pemesanan kamar kos?</span>
                    <svg class="w-5 h-5 text-gray-800 transition-transform duration-300 group-open:rotate-180"
                        viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd"
                            d="M5.23 7.21a.75.75 0 011.06.02L10 10.94l3.71-3.71a.75.75 0 111.06 1.06l-4.24 4.24a.75.75 0 01-1.06 0L5.21 8.29a.75.75 0 01.02-1.08z"
                            clip-rule="evenodd" />
                    </svg>
                </summary>
                <div class="pt-4 text-md leading-7 text-gray-800">
                    Calon penyewa atau penghuni bisa mendaftar akun, memilih kamar yang tersedia, lalu melakukan booking dan pembayaran melalui website.
                </div>
            </details>

            <details class="group shadow p-5 bg-gray-50">
                <summary class="list-none flex items-center justify-between cursor-pointer">
                    <span class="sm:text-xl text-base font-semibold text-gray-800">Apakah pembayaran di website ini aman?</span>
                    <svg class="w-5 h-5 text-gray-800 transition-transform duration-300 group-open:rotate-180"
                        viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd"
                            d="M5.23 7.21a.75.75 0 011.06.02L10 10.94l3.71-3.71a.75.75 0 111.06 1.06l-4.24 4.24a.75.75 0 01-1.06 0L5.21 8.29a.75.75 0 01.02-1.08z"
                            clip-rule="evenodd" />
                    </svg>
                </summary>
                <div class="pt-4 text-md leading-7 text-gray-800">
                    Ya. Pembayaran diproses melalui <strong>Midtrans</strong> sebagai payment gateway tepercaya.
                    Anda akan diarahkan ke halaman pembayaran Midtrans (Snap) yang aman.
                    Tersedia berbagai metode diantaranya Virtual Account bank, e-wallet (GoPay), QRIS.
                    Setelah berhasil, sistem langsung mencatat transaksi.
                </div>
            </details>

            <details class="group shadow p-5 bg-gray-50">
                <summary class="list-none flex items-center justify-between cursor-pointer">
                    <span class="sm:text-xl text-base font-semibold text-gray-800">Apa saja fasilitas yang tersedia di Kos Bu Tuti?</span>
                    <svg class="w-5 h-5 text-gray-800  transition-transform duration-300 group-open:rotate-180"
                        viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd"
                            d="M5.23 7.21a.75.75 0 011.06.02L10 10.94l3.71-3.71a.75.75 0 111.06 1.06l-4.24 4.24a.75.75 0 01-1.06 0L5.21 8.29a.75.75 0 01.02-1.08z"
                            clip-rule="evenodd" />
                    </svg>
                </summary>
                <div class="pt-4 text-md leading-7 text-gray-800">
                    Fasilitas standar meliputi WiFi, listrik, air, parkiran motor, dan keamanan dengan CCTV 24 jam. Beberapa kamar memiliki fasilitas tambahan seperti AC, Kipas Angin dan lainnya.
                </div>
            </details>

            <details class="group shadow p-5 bg-gray-50">
                <summary class="list-none flex items-center justify-between cursor-pointer">
                    <span class="sm:text-xl text-base font-semibold text-gray-800">Apakah ada aturan mengenai tamu atau jam malam di kos?</span>
                    <svg class="w-5 h-5 text-gray-800 transition-transform duration-300 group-open:rotate-180"
                        viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd"
                            d="M5.23 7.21a.75.75 0 011.06.02L10 10.94l3.71-3.71a.75.75 0 111.06 1.06l-4.24 4.24a.75.75 0 01-1.06 0L5.21 8.29a.75.75 0 01.02-1.08z"
                            clip-rule="evenodd" />
                    </svg>
                </summary>
                <div class="pt-4 text-md leading-7 text-gray-800">
                    Ya, untuk kenyamanan bersama, tamu lawan jenis tidak diperbolehkan masuk ke kamar. Jam malam maksimal pukul 22.00 kecuali ada izin khusus.
                </div>
            </details>

            <details class="group shadow p-5 bg-gray-50">
                <summary class="list-none flex items-center justify-between cursor-pointer">
                    <span class="sm:text-xl text-base font-semibold text-gray-800">Apakah biaya listrik dan air sudah termasuk harga sewa?</span>
                    <svg class="w-5 h-5 text-gray-800 transition-transform duration-300 group-open:rotate-180"
                        viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd"
                            d="M5.23 7.21a.75.75 0 011.06.02L10 10.94l3.71-3.71a.75.75 0 111.06 1.06l-4.24 4.24a.75.75 0 01-1.06 0L5.21 8.29a.75.75 0 01.02-1.08z"
                            clip-rule="evenodd" />
                    </svg>
                </summary>
                <div class="pt-4 text-md leading-7 text-gray-800">
                    Biaya air sudah termasuk dalam harga sewa, sedangkan listrik menggunakan sistem token prabayar yang ditanggung penyewa.
                </div>
            </details>

        </div>
    </div>
</section>
@endsection