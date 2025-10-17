<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<meta name="csrf-token" content="{{ csrf_token() }}">

	<title>@yield('title', config('app.name', 'Kosbututi'))</title>

	<!-- Favicon -->
	<link rel="icon" type="image/png" href="{{ asset('assets/logo-kosbututi.png') }}?v=2">


	<!-- Fonts -->
	<link rel="preconnect" href="https://fonts.googleapis.com">
	<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
	<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

	<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/glightbox/dist/css/glightbox.min.css">

	<!-- Laravel App CSS (Tailwind, etc.) -->
	@vite(['resources/css/app.css', 'resources/js/app.js'])

	@stack('styles')
</head>

<body class="@yield('bodyClass', 'font-sans antialiased bg-gray-100 text-gray-800')">

	{{-- Navbar (custom partial or auth-aware) --}}
	@include('partials.navbar')

	<main class="main">
		@yield('content')
	</main>

	{{-- Footer --}}
	@include('partials.footer')

	<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

	<script src="https://cdn.jsdelivr.net/npm/glightbox/dist/js/glightbox.min.js" defer></script>
	<script>
		// Inisialisasi GLightbox setelah DOM siap
		window.addEventListener('DOMContentLoaded', function() {
			if (window.__glightboxInitialized) return;
			window.__glightboxInitialized = true;

			GLightbox({
				selector: '.glightbox',
				touchNavigation: true,
				loop: true,
				openEffect: 'zoom',
				closeEffect: 'zoom',
			});
		});
	</script>

	@stack('scripts')
</body>

</html>