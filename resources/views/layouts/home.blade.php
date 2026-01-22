<!DOCTYPE html>

<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
	<base href="">
	<title>{{ config('app.name', 'Pupuk Kaltim') }}</title>
	<meta charset="utf-8" />
	<meta name="description" content="Aplikasi Pengelolaan Sewa Kendaraan" />
	<meta name="keywords" content="Sewa kendaraan, Rent, Track, Pupuk Kaltim" />
	<meta name="viewport" content="width=device-width, initial-scale=1" />
	<meta name="author" content="pupukkaltim" />
	<meta property="og:locale" content="en_US" />
	<meta property="og:type" content="website" />
	<meta property="og:title" content="RenTrack - Pupuk Kaltim" />
	<meta property="og:url" content="https://pupukkaltim.com" />
	<meta property="og:site_name" content="Pupuk Kaltim | RenTrack" />
	<meta name="csrf-token" id="token" content="{{ csrf_token() }}">

	<link rel="canonical" href="https://pupukkaltim.com" />
	<link rel="shortcut icon" href="{{ asset('assets/media/logos/logo.svg') }}" />

    {{-- <link href="{{ mix("css/pkgmgr-home.css") }}" rel="stylesheet"> --}}
	@vite('resources/assets/package_manager/pkgmgr-home.css')

	@yield('customcss')
</head>

<body>
	<div class="d-none scrollable-ref"></div>
	<div id="app" class="">

		<div
			class="loading-page loading-page--before-hide before:from-theme-1 before:to-theme-2 after:bg-loading-puff before:fixed before:inset-0 before:z-[60] before:hidden before:h-screen before:w-screen before:bg-gradient-to-b before:transition-opacity before:duration-300 before:content-[''] after:fixed after:inset-0 after:z-[61] after:m-auto after:hidden after:h-16 after:w-16 after:animate-pulse after:bg-cover after:opacity-50 after:transition-opacity after:duration-300 after:content-[''] [&.loading-page--before-hide]:relative [&.loading-page--before-hide]:h-screen [&.loading-page--before-hide]:before:block [&.loading-page--before-hide]:after:block [&.loading-page--hide]:before:opacity-0 [&.loading-page--hide]:after:opacity-0">


			@yield('content')

		</div>

		@yield('modals')

	</div>
	
	@vite('resources/assets/package_manager/pkgmgr-home.js')
	@yield('customjs')

</body>

</html>
