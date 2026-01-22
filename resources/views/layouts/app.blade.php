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
	<meta property="og:title" content="MONSTERA - Pupuk Kaltim" />
	<meta property="og:url" content="https://pupukkaltim.com" />
	<meta property="og:site_name" content="Pupuk Kaltim | MONSTERA" />
	<meta name="csrf-token" id="token" content="{{ csrf_token() }}">

	<link rel="canonical" href="https://pupukkaltim.com" />
	<link rel="shortcut icon" href="{{ asset('assets/images/logos/logo-default.png') }}" />

	{{-- <link href="{{ mix('css/pkgmgr-app.css') }}" rel="stylesheet"> --}}
	@vite('resources/assets/package_manager/pkgmgr-app.css')

	@yield('customcss')

	<script>
		window.pkgmgrx = "{{ base64_encode(auth()->user()) }}";
	</script>


</head>

<body>
	<div id="app" x-data="appData">
		<div>
			@include('layouts.theme-sidebar')
			@include('layouts.loading-screen')
		</div>

		<div
			class="raze before:content-[''] before:bg-gradient-to-b before:from-slate-100 before:to-slate-50 before:h-screen before:w-full before:fixed before:top-0">
			<div class="[&.loading-page--before-hide]:h-screen [&.loading-page--before-hide]:relative loading-page loading-page--before-hide [&.loading-page--before-hide]:before:block [&.loading-page--hide]:before:opacity-0 before:content-[''] before:transition-opacity before:duration-300 before:hidden before:inset-0 before:h-screen before:w-screen before:fixed before:bg-gradient-to-b before:from-theme-1 before:to-theme-2 before:z-[60] [&.loading-page--before-hide]:after:block [&.loading-page--hide]:after:opacity-0 after:content-[''] after:transition-opacity after:duration-300 after:hidden after:h-16 after:w-16 after:animate-pulse after:fixed after:opacity-50 after:inset-0 after:m-auto after:bg-loading-puff after:bg-cover after:z-[61]">

				@include('layouts.sidebar-menu')

				<div class="content transition-[margin,width] duration-100 px-5 pt-[56px] pb-16 relative z-20 content--compact xl:ml-[275px] [&.content--compact]:xl:ml-[91px]">
					<div class="container mt-[65px]">
						<div class="container">
							@yield('content')
						</div>
					</div>
				</div>

			</div>
		</div>

		@yield('modals')

		<div x-data="modalPreview" data-tw-backdrop="static" aria-hidden="true" tabindex="-1" id="modalPreviewFile"
			class="modal from-theme-1/50 via-theme-2/50 group fixed left-0 top-0 h-screen w-screen bg-gradient-to-b to-black/50 backdrop-blur-md transition-[visibility,opacity] [&.show]:visible [&.show]:opacity-100 [&.show]:duration-[0s,0.4s] [&:not(.show)]:invisible [&:not(.show)]:opacity-0 [&:not(.show)]:delay-[0.2s,0s] [&:not(.show)]:duration-[0s,0.2s]">
			<button x-on:click="modalPreview.previewFile('#modalPreviewFile', false)" data-tw-merge=""
				class="focus:ring-primary border-secondary dark:bg-darkmode-100/20 dark:border-darkmode-100/30 [&:hover:not(:disabled)]:dark:bg-darkmode-100/10 [&:hover:not(:disabled)]:dark:border-darkmode-100/20 close-btn inline-flex cursor-pointer items-center justify-center rounded-full border bg-slate-300 bg-opacity-20 px-3 py-2 font-medium text-slate-500 shadow-sm transition duration-200 focus:ring-4 focus:ring-opacity-20 focus-visible:outline-none disabled:cursor-not-allowed disabled:opacity-70 dark:text-slate-300 dark:focus:ring-slate-700 dark:focus:ring-opacity-50 [&:hover:not(:disabled)]:border-opacity-90 [&:hover:not(:disabled)]:bg-opacity-10 [&:not(button)]:text-center">
				<i data-tw-merge="" data-lucide="x" class="h-[20px] w-[20px] stroke-[1.7] text-white"></i>
			</button>
			<div id="wrapperPreview" data-tw-merge=""
				class="dark:bg-darkmode-600 relative mx-auto -mt-16 w-[90%] rounded-md bg-transparent px-5 py-10 transition-[margin-top,transform] duration-[0.4s,0.3s] group-[.show]:mt-16 group-[.modal-static]:scale-[1.05]">

				<div id="contentFilePreview">
					<template x-if="modalPreview.previewType === 'image'">
						<div class="relative flex justify-center overflow-hidden">
							<img x-bind:src="modalPreview.previewUrl" class="transition-transform duration-300 select-none cursor-grab">
						</div>
					</template>

					<!-- Preview PDF -->
					<template x-if="modalPreview.previewType === 'pdf'">
						<embed x-bind:src="modalPreview.previewUrl" type="application/pdf"
							class="h-full max-h-[90vh] w-full max-w-[90vw]">
					</template>
				</div>
			</div>

		</div>
	</div>
	{{-- <script src="{{ mix('js/pkgmgr-app.js') }}" defer></script> --}}
	{{-- <script src="{{ mix('js/app.js') }}"></script> --}}
	@vite('resources/js/app.js')
	@vite('resources/assets/package_manager/pkgmgr-app.js')
	@yield('customjs')

	@stack('scripts-component')
	<script src="https://unpkg.com/@dotlottie/player-component@2.7.12/dist/dotlottie-player.mjs" type="module"></script>


</body>

</html>
