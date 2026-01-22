@extends('layouts.home')

@section('customcss')
@endsection

@section('breadcrumb')
@endsection

@section('content')
	<div
		class="container grid grid-cols-12 px-5 py-10 sm:px-10 sm:py-14 md:px-36 lg:h-screen lg:max-w-[1550px] lg:py-0 lg:pl-14 lg:pr-12 xl:px-24 2xl:max-w-[1750px]">
		<div
			class="relative z-50 col-span-12 h-full rounded-2xl bg-white p-7 before:absolute before:inset-0 before:mx-5 before:-mb-3.5 before:rounded-2xl before:bg-white/40 before:content-[''] sm:p-14 lg:col-span-5 lg:bg-transparent lg:p-0 lg:pr-10 xl:pr-24 2xl:col-span-4">
			<div class="relative z-10 flex h-full w-full flex-col justify-center py-2 lg:py-32">
				<div class="border-primary/30 flex h-[55px] w-[55px] items-center justify-center rounded-[0.8rem] border">
					<div
						class="from-theme-1/90 to-theme-2/90 relative flex h-[50px] w-[50px] items-center justify-center rounded-[0.6rem] bg-white bg-gradient-to-b">
						<div class="relative h-[26px] w-[26px] -rotate-45 [&_div]:bg-white">
							<div class="absolute inset-y-0 left-0 my-auto h-[75%] w-[20%] rounded-full opacity-50"></div>
							<div class="absolute inset-0 m-auto h-[120%] w-[20%] rounded-full"></div>
							<div class="absolute inset-y-0 right-0 my-auto h-[75%] w-[20%] rounded-full opacity-50"></div>
						</div>
					</div>
				</div>
				<div class="mt-10" x-data="auth">
					<div id="login-form" x-show="showLoginForm" x-transition>
						<div class="text-2xl font-medium">Sign In</div>
						<div class="mt-2.5 text-slate-600">
							Please sign in with your credentials
						</div>
						<div role="alert" x-show="errorAuth.length > 0"
							class="animate__animated animate__shakeX alert border-danger text-danger dark:border-danger border-danger/20 bg-danger/5 relative my-7 flex items-center rounded-md border px-4 py-4 leading-[1.7]">
							<i data-tw-merge="" data-lucide="alert-triangle" class="fill-danger/10 mr-2 h-7 w-7 stroke-[0.8]"></i>
							<div class="ml-1 mr-8">
								<ul>
									<template x-for="errMsg in errorAuth">
										<li x-text="errMsg"></li>
									</template>
								</ul>
							</div>
							<button data-tw-merge data-tw-dismiss="alert" type="button" aria-label="Close" x-on:click="errorAuth = []"
								class="btn-close text-danger absolute right-0 my-auto mr-2 px-3 py-2"><i data-tw-merge="" data-lucide="x"
									class="h-5 w-5 stroke-[1]"></i></button>
						</div>
						<div class="mt-6">
							<form @submit.prevent="signIn">
								<div>
									<label data-tw-merge=""
										class="mb-2 inline-block group-[.form-inline]:mb-2 group-[.form-inline]:sm:mb-0 group-[.form-inline]:sm:mr-5 group-[.form-inline]:sm:text-right">
										Username
									</label>
									<input data-tw-merge="" type="text" placeholder="Input your username" x-model="credential.username"
										class="dark:disabled:bg-darkmode-800/50 [&[readonly]]:dark:bg-darkmode-800/50 focus:ring-primary focus:border-primary dark:bg-darkmode-800 hover:file:bg-200 block w-full rounded-[0.6rem] border-slate-300/80 px-4 py-3.5 text-sm shadow-sm transition duration-200 ease-in-out file:mr-4 file:rounded-l-md file:border-0 file:border-r-[1px] file:border-slate-100/10 file:bg-slate-100 file:px-4 file:py-2 file:text-sm file:font-semibold file:text-slate-500/70 placeholder:text-slate-400/90 focus:border-opacity-40 focus:ring-4 focus:ring-opacity-20 disabled:cursor-not-allowed disabled:bg-slate-100 group-[.input-group]:z-10 group-[.form-inline]:flex-1 group-[.input-group]:rounded-none group-[.input-group]:first:rounded-l group-[.input-group]:last:rounded-r dark:border-transparent dark:placeholder:text-slate-500/80 dark:focus:ring-slate-700 dark:focus:ring-opacity-50 dark:disabled:border-transparent group-[.input-group]:[&:not(:first-child)]:border-l-transparent [&[readonly]]:cursor-not-allowed [&[readonly]]:bg-slate-100 [&[readonly]]:dark:border-transparent [&[type='file']]:border">
									<label data-tw-merge=""
										class="mb-2 mt-4 inline-block group-[.form-inline]:mb-2 group-[.form-inline]:sm:mb-0 group-[.form-inline]:sm:mr-5 group-[.form-inline]:sm:text-right">
										Password
									</label>
									<div class="relative">
										<input data-tw-merge="" :type="!showPass ? 'password' : 'text'" placeholder="Input your password"
											x-model="credential.password" autocomplete="off"
											class="dark:disabled:bg-darkmode-800/50 [&[readonly]]:dark:bg-darkmode-800/50 focus:ring-primary focus:border-primary dark:bg-darkmode-800 hover:file:bg-200 block w-full rounded-[0.6rem] border-slate-300/80 px-4 py-3.5 pr-10 text-sm shadow-sm transition duration-200 ease-in-out file:mr-4 file:rounded-l-md file:border-0 file:border-r-[1px] file:border-slate-100/10 file:bg-slate-100 file:px-4 file:py-2 file:text-sm file:font-semibold file:text-slate-500/70 placeholder:text-slate-400/90 focus:border-opacity-40 focus:ring-4 focus:ring-opacity-20 disabled:cursor-not-allowed disabled:bg-slate-100 group-[.input-group]:z-10 group-[.form-inline]:flex-1 group-[.input-group]:rounded-none group-[.input-group]:first:rounded-l group-[.input-group]:last:rounded-r dark:border-transparent dark:placeholder:text-slate-500/80 dark:focus:ring-slate-700 dark:focus:ring-opacity-50 dark:disabled:border-transparent group-[.input-group]:[&:not(:first-child)]:border-l-transparent [&[readonly]]:cursor-not-allowed [&[readonly]]:bg-slate-100 [&[readonly]]:dark:border-transparent [&[type='file']]:border">
										<div class="absolute inset-y-0 right-0 mr-3 flex items-center pr-3 text-sm leading-5">
											<i x-show="!showPass" x-on:click="showPass = !showPass" data-lucide="eye"
												class="h-5 w-5 cursor-pointer stroke-[1]"></i>
											<i x-show="showPass" x-on:click="showPass = !showPass" data-lucide="eye-off"
												class="h-5 w-5 cursor-pointer stroke-[1]"></i>
										</div>
									</div>
									<div class="mt-4 flex text-xs text-slate-500 sm:text-sm">
										<div class="mr-auto flex items-center">
											<input data-tw-merge="" type="checkbox" x-model="credential.isRemember" value="1"
												class="focus:ring-primary dark:bg-darkmode-800 [&[type='radio']]:checked:bg-primary [&[type='radio']]:checked:border-primary [&[type='checkbox']]:checked:bg-primary [&[type='checkbox']]:checked:border-primary [&:disabled:not(:checked)]:dark:bg-darkmode-800/50 [&:disabled:checked]:dark:bg-darkmode-800/50 mr-2.5 cursor-pointer rounded border border-slate-200 shadow-sm transition-all duration-100 ease-in-out focus:ring-4 focus:ring-opacity-20 focus:ring-offset-0 dark:border-transparent dark:focus:ring-slate-700 dark:focus:ring-opacity-50 [&:disabled:checked]:cursor-not-allowed [&:disabled:checked]:opacity-70 [&:disabled:not(:checked)]:cursor-not-allowed [&:disabled:not(:checked)]:bg-slate-100 [&[type='checkbox']]:checked:border-opacity-10 [&[type='radio']]:checked:border-opacity-10"
												id="remember-me">
											<label class="cursor-pointer select-none" for="remember-me">
												Remember me
											</label>
										</div>
										<span class="text-primary cursor-pointer font-medium"
											x-on:click="showLoginForm = !isLoading ? !showLoginForm : showLoginForm">Forgot
											Password?</span>
									</div>
									<div class="mt-5 text-center xl:mt-8 xl:text-left">
										<button type="submit" :disabled="isLoading"
											class="focus:ring-primary bg-primary border-primary dark:border-primary from-theme-1/70 to-theme-2/70 inline-flex w-full cursor-pointer items-center justify-center rounded-full border bg-gradient-to-r px-3 py-3.5 font-medium text-white shadow-sm transition duration-200 focus:ring-4 focus:ring-opacity-20 focus-visible:outline-none disabled:cursor-not-allowed disabled:opacity-70 xl:mr-3 dark:focus:ring-slate-700 dark:focus:ring-opacity-50 [&:hover:not(:disabled)]:border-opacity-90 [&:hover:not(:disabled)]:bg-opacity-90 [&:not(button)]:text-center">
											<span x-text="isLoading ? 'Verify' : 'Sign in'"></span>
											<span class="ml-2 h-4 w-4" x-show="isLoading">
												<svg class="h-full w-full" width="25" viewBox="-2 -2 42 42" xmlns="http://www.w3.org/2000/svg"
													stroke="white">
													<g fill="none" fill-rule="evenodd">
														<g transform="translate(1 1)" stroke-width="4">
															<circle stroke-opacity=".5" cx="18" cy="18" r="18" />
															<path d="M36 18c0-9.94-8.06-18-18-18">
																<animateTransform type="rotate" attributeName="transform" from="0 18 18" to="360 18 18" dur="1s"
																	repeatCount="indefinite" />
															</path>
														</g>
													</g>
												</svg>
											</span>
										</button>
									</div>
								</div>
							</form>
						</div>
					</div>
					<div id="resetpass-form" x-show="!showLoginForm" x-transition>
						<div class="text-2xl font-medium">Reset Password</div>
						<div class="mt-2.5 text-slate-600">
							Input your registered email address
						</div>
						<div role="alert" x-show="errorReset.length > 0"
							class="alert border-danger text-danger dark:border-danger border-danger/20 bg-danger/5 relative my-7 flex items-center rounded-md border px-4 py-4 leading-[1.7]">
							<i data-tw-merge="" data-lucide="alert-triangle" class="fill-danger/10 mr-2 h-7 w-7 stroke-[0.8]"></i>
							<div class="ml-1 mr-8">
								<ul>
									<template x-for="errMsg in errorReset">
										<li x-text="errMsg"></li>
									</template>
								</ul>
							</div>
							<button data-tw-merge data-tw-dismiss="alert" type="button" aria-label="Close" x-on:click="errorReset = []"
								class="btn-close text-danger absolute right-0 my-auto mr-2 px-3 py-2"><i data-tw-merge="" data-lucide="x"
									class="h-5 w-5 stroke-[1]"></i></button>
						</div>
						<div class="mt-6">
							<form>
								<div>
									<label data-tw-merge=""
										class="mb-2 inline-block group-[.form-inline]:mb-2 group-[.form-inline]:sm:mb-0 group-[.form-inline]:sm:mr-5 group-[.form-inline]:sm:text-right">
										Email
									</label>
									<input data-tw-merge="" type="email" placeholder="Email Address"
										class="dark:disabled:bg-darkmode-800/50 [&[readonly]]:dark:bg-darkmode-800/50 focus:ring-primary focus:border-primary dark:bg-darkmode-800 hover:file:bg-200 block w-full rounded-[0.6rem] border-slate-300/80 px-4 py-3.5 text-sm shadow-sm transition duration-200 ease-in-out file:mr-4 file:rounded-l-md file:border-0 file:border-r-[1px] file:border-slate-100/10 file:bg-slate-100 file:px-4 file:py-2 file:text-sm file:font-semibold file:text-slate-500/70 placeholder:text-slate-400/90 focus:border-opacity-40 focus:ring-4 focus:ring-opacity-20 disabled:cursor-not-allowed disabled:bg-slate-100 group-[.input-group]:z-10 group-[.form-inline]:flex-1 group-[.input-group]:rounded-none group-[.input-group]:first:rounded-l group-[.input-group]:last:rounded-r dark:border-transparent dark:placeholder:text-slate-500/80 dark:focus:ring-slate-700 dark:focus:ring-opacity-50 dark:disabled:border-transparent group-[.input-group]:[&:not(:first-child)]:border-l-transparent [&[readonly]]:cursor-not-allowed [&[readonly]]:bg-slate-100 [&[readonly]]:dark:border-transparent [&[type='file']]:border">
									<div class="mt-5 text-center xl:mt-8 xl:text-left">
										<button type="button" :disabled="isLoading" x-on:click="isLoading = !isLoading"
											class="focus:ring-primary bg-primary border-primary dark:border-primary from-theme-1/70 to-theme-2/70 inline-flex w-full cursor-pointer items-center justify-center rounded-full border bg-gradient-to-r px-3 py-3.5 font-medium text-white shadow-sm transition duration-200 focus:ring-4 focus:ring-opacity-20 focus-visible:outline-none disabled:cursor-not-allowed disabled:opacity-70 xl:mr-3 dark:focus:ring-slate-700 dark:focus:ring-opacity-50 [&:hover:not(:disabled)]:border-opacity-90 [&:hover:not(:disabled)]:bg-opacity-90 [&:not(button)]:text-center">
											<span x-text="isLoading ? 'Sending Email' : 'Reset Password'"></span>
											<span class="ml-2 h-4 w-4" x-show="isLoading">
												<svg class="h-full w-full" width="25" viewBox="-2 -2 42 42" xmlns="http://www.w3.org/2000/svg"
													stroke="white">
													<g fill="none" fill-rule="evenodd">
														<g transform="translate(1 1)" stroke-width="4">
															<circle stroke-opacity=".5" cx="18" cy="18" r="18" />
															<path d="M36 18c0-9.94-8.06-18-18-18">
																<animateTransform type="rotate" attributeName="transform" from="0 18 18" to="360 18 18"
																	dur="1s" repeatCount="indefinite" />
															</path>
														</g>
													</g>
												</svg>
											</span>
										</button>

										<button type="button" x-on:click="showLoginForm = !isLoading ? !showLoginForm : showLoginForm"
											class="focus:ring-primary border-secondary dark:border-darkmode-100/40 [&:hover:not(:disabled)]:bg-secondary/20 [&:hover:not(:disabled)]:dark:bg-darkmode-100/10 mt-3 inline-flex w-full cursor-pointer items-center justify-center rounded-full border bg-white/70 px-3 py-3.5 font-medium text-slate-500 shadow-sm transition duration-200 focus:ring-4 focus:ring-opacity-20 focus-visible:outline-none disabled:cursor-not-allowed disabled:opacity-70 dark:text-slate-300 dark:focus:ring-slate-700 dark:focus:ring-opacity-50 [&:hover:not(:disabled)]:border-opacity-90 [&:hover:not(:disabled)]:bg-opacity-90 [&:not(button)]:text-center">Back</button>
									</div>
								</div>
							</form>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
	<div
		class="container fixed inset-0 grid h-screen w-screen grid-cols-12 pl-14 pr-12 lg:max-w-[1550px] xl:px-24 2xl:max-w-[1750px]">
		<div
			class="relative z-20 col-span-12 h-screen before:absolute before:inset-y-0 before:right-0 before:my-6 before:-mr-4 before:hidden before:w-[800%] before:rounded-[0_1.2rem_1.2rem_0/0_1.7rem_1.7rem_0] before:bg-white/50 before:bg-gradient-to-b before:from-white/10 before:to-slate-50/10 before:content-[''] after:absolute after:inset-y-0 after:right-0 after:hidden after:w-[800%] after:rounded-[0_1.2rem_1.2rem_0/0_1.7rem_1.7rem_0] after:bg-white after:bg-gradient-to-b after:from-white after:to-slate-100/80 after:content-[''] lg:col-span-5 before:lg:block after:lg:block 2xl:col-span-4">
		</div>
		<div
			class="before:from-theme-1 before:to-theme-2 after:bg-texture-white col-span-7 h-full before:absolute before:inset-y-0 before:left-0 before:w-screen before:bg-gradient-to-b before:content-[''] after:absolute after:inset-y-0 after:left-0 after:w-screen after:bg-fixed after:bg-center after:bg-no-repeat after:content-[''] lg:relative before:lg:-ml-10 before:lg:w-[800%] after:lg:w-[800%] after:lg:bg-[25rem_-25rem] 2xl:col-span-8">
			<div class="sticky top-0 z-10 ml-16 hidden h-screen flex-col justify-center lg:flex xl:ml-28 2xl:ml-36">
				<div class="text-[2.6rem] font-medium leading-[1.4] text-white xl:text-5xl xl:leading-[1.2]">
					Hello Welcome to <br> Monstera App
				</div>
				<div class="mt-5 text-base leading-relaxed text-white/70 xl:text-lg">
					Optimize Your Vehicle Rental Management, Track Contracts, Monitor Renewals, Monthly and yearly Reporting in One App
				</div>
				<div class="mt-10 flex flex-col gap-3 xl:flex-row xl:items-center">

					<div class="text-base text-white/70 xl:ml-2 2xl:ml-3">
						{!! $quote !!}
					</div>
				</div>
			</div>
		</div>
	</div>
@endsection

@section('modals')
@endsection

@section('customjs')
	@vite('resources/js/home.js')
@endsection
