<nav class="bg-gray-50 border-b border-gray-200">
	@php
	$isHome = request()->routeIs('home') || request()->is('/');
	$isBooking = request()->routeIs('booking.*') || request()->is('booking*');
	$isOrders = request()->routeIs('orders.*') || request()->is('orders*');

	$active = 'text-primary font-semibold underline';
	$inactive = 'text-gray-700';
	@endphp

	<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
		<div class="flex justify-between h-16">

			{{-- Logo dan Navigasi Kiri --}}
			<div class="flex items-center">
				<a href="{{ url('/') }}" class="flex items-center gap-2" aria-label="Beranda Kosbututi">
					{{-- Logo kiri: gunakan file di public/assets/ --}}
					<img
						src="{{ asset('assets/logo-kosbututi.png') }}" {{-- ganti sesuai nama filemu --}}
						alt="Logo Kosbututi"
						class="h-8 w-auto" {{-- tinggi konsisten, lebar menyesuaikan --}}
						loading="eager" {{-- jangan lazy untuk brand/logo --}}
						fetchpriority="high" {{-- prioritaskan pemuatan logo --}}
						decoding="async" {{-- decoding non-blocking --}}>
					{{-- Teks merek --}}
					<span class="text-xl font-bold text-primary">Kosbututi</span>
				</a>

				{{-- Menu desktop --}}
				<div class="hidden lg:flex space-x-8 ml-10">
					<a href="{{ url('/') }}"
						class="hover:text-primary {{ $isHome ? $active : $inactive }}"
						@if($isHome) aria-current="page" @endif>
						Beranda
					</a>

					<a href="{{ route('booking.index') }}"
						class="hover:text-primary {{ $isBooking ? $active : $inactive }}"
						@if($isBooking) aria-current="page" @endif>
						Booking
					</a>

					<a href="{{ route('orders.index') }}"
						class="hover:text-primary {{ $isOrders ? $active : $inactive }}"
						@if($isOrders) aria-current="page" @endif>
						Order
					</a>
				</div>
			</div>


			{{-- Navigasi Kanan --}}
			<div class="hidden lg:flex items-center space-x-4">
				@guest
				<a href="{{ route('login') }}" class="px-5 py-2 rounded-full text-sm font-semibold bg-blue-600 text-white">Masuk</a>
				<a href="{{ route('register') }}" class="px-5 py-2 rounded-full text-sm font-semibold bg-blue-100 text-gray-800">Daftar</a>
				@else
				<div class="relative" x-data="{ open: false }">
					<button @click="open = !open" class="flex items-center space-x-2 px-4 py-2 text-sm font-medium text-gray-800 bg-gray-100 rounded-full hover:bg-gray-200 focus:outline-none">
						<!-- Avatar Inisial -->
						<div class="h-8 w-8 rounded-full bg-black text-gray-100 flex items-center justify-center text-xs font-bold uppercase">
							{{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
						</div>
					</button>

					<!-- Dropdown Menu -->
					<div x-show="open" @click.away="open = false" class="absolute right-0 mt-2 w-48 bg-white border border-gray-200 rounded-md shadow-lg z-50">
						<a href="{{ route('profile.edit') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
							Profil
						</a>
						<form method="POST" action="{{ route('logout') }}">
							@csrf
							<button type="submit" class="w-full text-left px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
								Logout
							</button>
						</form>
					</div>
				</div>
				@endguest
			</div>

			{{-- Mobile Toggle Button --}}
			<div class="flex items-center lg:hidden">
				<button id="menuToggle" class="p-2 rounded-md text-gray-600 hover:text-gray-800 hover:bg-gray-100 focus:outline-none">
					<!-- Heroicons outline menu icon -->
					<svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
						<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
					</svg>
				</button>
			</div>
		</div>
	</div>

	{{-- Mobile Menu --}}
	<div id="mobileMenu" class="hidden lg:hidden px-4 pt-4 pb-6 space-y-1 bg-white shadow-md border-t border-gray-200 z-50 relative">
		<a href="{{ url('/') }}"
			class="block px-3 py-2 rounded-md text-base font-medium hover:bg-gray-100 {{ $isHome ? $active : $inactive }}"
			@if($isHome) aria-current="page" @endif>
			Beranda
		</a>

		<a href="{{ route('booking.index') }}"
			class="block px-3 py-2 rounded-md text-base font-medium hover:bg-gray-100 {{ $isBooking ? $active : $inactive }}"
			@if($isBooking) aria-current="page" @endif>
			Booking
		</a>

		<a href="{{ route('orders.index') }}"
			class="block px-3 py-2 rounded-md text-base font-medium hover:bg-gray-100 {{ $isOrders ? $active : $inactive }}"
			@if($isOrders) aria-current="page" @endif>
			Order
		</a>

		<div class="mt-4 space-y-2">
			@guest
			<a href="{{ route('login') }}" class="block w-full text-center px-4 py-2 text-sm font-semibold bg-blue-50 text-gray-800 rounded-md hover:bg-blue-100">Masuk</a>
			<a href="{{ route('register') }}" class="block w-full text-center px-4 py-2 text-sm font-semibold bg-blue-50 text-gray-800 rounded-md hover:bg-blue-100">Daftar</a>
			@else
			<div class="relative" x-data="{ open: false }">
				<button @click="open = !open" class="flex items-center space-x-2 px-4 py-2 text-sm font-medium text-gray-800 bg-gray-100 rounded-full hover:bg-gray-200 focus:outline-none">
					<div class="h-8 w-8 rounded-full bg-black text-gray-100 flex items-center justify-center text-xs font-bold uppercase">
						{{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
					</div>
				</button>

				<div x-show="open" @click.away="open = false" class="absolute right-0 mt-2 w-48 bg-white border border-gray-200 rounded-md shadow-lg z-50">
					<a href="{{ route('profile.edit') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
						Profil
					</a>
					<form method="POST" action="{{ route('logout') }}">
						@csrf
						<button type="submit" class="w-full text-left px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
							Logout
						</button>
					</form>
				</div>
			</div>
			@endguest
		</div>
	</div>
</nav>

@push('scripts')
<script>
	document.addEventListener('DOMContentLoaded', function() {
		const toggleBtn = document.getElementById('menuToggle');
		const mobileMenu = document.getElementById('mobileMenu');

		toggleBtn?.addEventListener('click', () => {
			mobileMenu?.classList.toggle('hidden');
		});

		document.addEventListener('click', (e) => {
			if (!toggleBtn?.contains(e.target) && !mobileMenu?.contains(e.target)) {
				mobileMenu?.classList.add('hidden');
			}
		});
	});
</script>
@endpush