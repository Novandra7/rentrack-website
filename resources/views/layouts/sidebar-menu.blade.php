<div
	class="xl:ml-0 shadow-xl transition-[margin] duration-300 xl:shadow-none fixed top-0 left-0 z-50 side-menu group after:content-[''] after:fixed after:inset-0 after:bg-black/80 after:xl:hidden side-menu--collapsed [&.side-menu--mobile-menu-open]:ml-0 [&.side-menu--mobile-menu-open]:after:block -ml-[275px] after:hidden">
	<div
		class="close-mobile-menu fixed ml-[275px] w-10 h-10 items-center justify-center xl:hidden z-50 [&.close-mobile-menu--mobile-menu-open]:flex hidden">
		<a class="mt-5 ml-5" href="">
			<i data-tw-merge="" data-lucide="x" class="h-8 w-8 stroke-[1] text-white"></i>
		</a>
	</div>
	<div class="side-menu__content bg-gradient-to-b from-theme-1 to-theme-2 z-20 relative w-[275px] duration-300 transition-[width] xl:rounded-[0_1.2rem_1.2rem_0/0_1.7rem_1.7rem_0] group-[.side-menu--collapsed]:xl:w-[91px] group-[.side-menu--collapsed.side-menu--on-hover]:xl:shadow-[6px_0_12px_-4px_#0000000f] group-[.side-menu--collapsed.side-menu--on-hover]:xl:w-[275px] overflow-hidden h-screen flex flex-col after:content-[''] after:absolute after:inset-0 after:-mr-4 after:bg-texture-white after:bg-contain after:bg-fixed after:bg-[center_-20rem] after:bg-no-repeat">
		<div class="relative z-10 hidden h-[65px] w-[275px] flex-none items-center overflow-hidden px-5 duration-300 xl:flex group-[.side-menu--collapsed.side-menu--on-hover]:xl:w-[275px] group-[.side-menu--collapsed]:xl:w-[91px]">
			<a class="flex items-center transition-[margin] duration-300 group-[.side-menu--collapsed.side-menu--on-hover]:xl:ml-0 group-[.side-menu--collapsed]:xl:ml-2" href="">
				<div class="flex h-[34px] w-[34px] items-center justify-center rounded-lg bg-white/[0.08] transition-transform ease-in-out group-[.side-menu--collapsed.side-menu--on-hover]:xl:-rotate-180">
					<div class="relative h-[16px] w-[16px] -rotate-45 [&_div]:bg-white">
						<div class="absolute inset-y-0 left-0 my-auto h-[75%] w-[21%] rounded-full opacity-50">
						</div>
						<div class="absolute inset-0 m-auto h-[120%] w-[21%] rounded-full"></div>
						<div class="absolute inset-y-0 right-0 my-auto h-[75%] w-[21%] rounded-full opacity-50">
						</div>
					</div>
				</div>
				<div
					class="ml-3.5 font-medium text-white transition-opacity group-[.side-menu--collapsed.side-menu--on-hover]:xl:opacity-100 group-[.side-menu--collapsed]:xl:opacity-0">
					{{ env('APP_NAME_ALIAS', 'DUMMY') }}
				</div>
			</a>
			<a
				class="toggle-compact-menu 3xl:flex ml-auto hidden h-[20px] w-[20px] items-center justify-center rounded-full border border-slate-600/40 transition-[opacity,transform] hover:bg-slate-600/5 group-[.side-menu--collapsed]:xl:rotate-180 group-[.side-menu--collapsed.side-menu--on-hover]:xl:opacity-100 group-[.side-menu--collapsed]:xl:opacity-0"
				href="">
				<i data-tw-merge="" data-lucide="arrow-left" class="h-3.5 w-3.5 stroke-[1.3]"></i>
			</a>
		</div>
		<div
			class="scrollable-ref w-full h-full z-20 px-5 overflow-y-auto overflow-x-hidden pb-3 [-webkit-mask-image:-webkit-linear-gradient(top,rgba(0,0,0,0),black_30px)] [&:-webkit-scrollbar]:w-0 [&:-webkit-scrollbar]:bg-transparent [&_.simplebar-content]:p-0 [&_.simplebar-track.simplebar-vertical]:w-[10px] [&_.simplebar-track.simplebar-vertical]:mr-0.5 [&_.simplebar-track.simplebar-vertical_.simplebar-scrollbar]:before:bg-slate-400/30">
			<ul class="scrollable">
				@php $menuItems = config('app_menu'); @endphp

				@foreach ($menuItems as $item)
					@php
						$hasRole = empty($item['roles']) || auth()->user()->hasAnyRole($item['roles']);
						$hasPerm = empty($item['permission']) || auth()->user()->hasAnyPermission($item['permission']);
					@endphp

					@if ($hasRole || $hasPerm)
						{{-- Divider --}}
						@if ($item['type'] === 'divider')
							<li class="side-menu__divider">{{ $item['title'] }}</li>

							{{-- Children langsung di bawah divider --}}
							@foreach ($item['children'] ?? [] as $child)
								@php
									$canViewChild =
									    empty($child['roles']) ||
									    auth()->user()->hasAnyRole($child['roles']) ||
									    (empty($child['permission']) || auth()->user()->hasAnyPermission($child['permission']));
								@endphp

								@if ($canViewChild)
									<li>
										@if (!empty($child['children']))
											{{-- ini dropdown kedua level --}}
											@php
												$parentClass = Genie::set_active($child['active'], 'side-menu__link--active-dropdown');
											@endphp
											<a href="javascript:;" class="side-menu__link {{ $parentClass }}">
												<i data-tw-merge data-lucide="{{ $child['icon'] }}" class="side-menu__link__icon h-5 w-5 stroke-[1]"></i>
												<div class="side-menu__link__title">{{ $child['title'] }}</div>
												<i data-tw-merge data-lucide="chevron-down" class="side-menu__link__chevron h-5 w-5 stroke-[1]"></i>
											</a>
											<ul class="hidden">
												@foreach ($child['children'] as $grand)
													@php
														$canViewGrand =
														    empty($grand['roles']) ||
														    auth()->user()->hasAnyRole($grand['roles']) ||
														    (empty($grand['permission']) || auth()->user()->hasAnyPermission($grand['permission']));
													@endphp
													@if ($canViewGrand)
														<li>
															<a href="{{ $grand['route'] ? route($grand['route']) : 'javascript:;' }}"
																class="side-menu__link {{ Genie::set_active($grand['active']) }}">
																<i data-tw-merge data-lucide="{{ $grand['icon'] }}"
																	class="side-menu__link__icon h-5 w-5 stroke-[1]"></i>
																<div class="side-menu__link__title">{{ $grand['title'] }}</div>
															</a>
														</li>
													@endif
												@endforeach
											</ul>
										@else
											{{-- link biasa --}}
											<a href="{{ $child['route'] ? route($child['route']) : 'javascript:;' }}"
												class="side-menu__link {{ Genie::set_active($child['active']) }}">
												<i data-tw-merge data-lucide="{{ $child['icon'] }}" class="stroke-[1] w-5 h-5 side-menu__link__icon"></i>
												<div class="side-menu__link__title">{{ $child['title'] }}</div>
											</a>
										@endif
									</li>
								@endif
							@endforeach
						@endif
					@endif
				@endforeach
			</ul>
		</div>
	</div>
	<div
		class="fixed h-[65px] transition-[margin] duration-100 xl:ml-[275px] group-[.side-menu--collapsed]:xl:ml-[90px] mt-3.5 inset-x-0 top-0 before:content-[''] before:mx-5 before:absolute before:top-0 before:inset-x-0 before:-mt-[15px] before:h-[20px] before:backdrop-blur">
		<div
			class="box absolute inset-x-0 mx-5 h-full before:absolute before:inset-x-4 before:top-0 before:z-[-1] before:mx-auto before:mt-3 before:h-full before:rounded-lg before:border before:border-slate-200 before:bg-slate-50 before:shadow-sm before:content-[''] before:dark:border-darkmode-500/60 before:dark:bg-darkmode-600/70">
			<div
				class="flex h-full w-full items-center px-5">
				 <div class="flex items-center gap-1 xl:hidden">
					<a class="open-mobile-menu rounded-full p-2 hover:bg-slate-100" href="">
						<i data-tw-merge="" data-lucide="align-justify" class="stroke-[1] h-[18px] w-[18px]"></i>
					</a>
					<a class="rounded-full p-2 hover:bg-slate-100" data-tw-toggle="modal" data-tw-target="#quick-search" href="">
						<i data-tw-merge="" data-lucide="search" class="stroke-[1] h-[18px] w-[18px]"></i>
					</a>
				</div>
				<!-- BEGIN: Breadcrumb -->
				<nav aria-label="breadcrumb" class="hidden flex-1 xl:block">
					@yield('breadcrumb')
				</nav>
				<!-- END: Breadcrumb -->
				<!-- BEGIN: Search -->
				@include('layouts.global-search')
				<!-- END: Search -->
				<!-- BEGIN: Notification & User Menu -->
				<div class="flex flex-1 items-center">
					<div class="ml-auto flex items-center gap-1">
						<a class="rounded-full p-2 hover:bg-slate-100" data-tw-toggle="modal" data-tw-target="#activities-panel"
							href="javascript:;">
							<i data-tw-merge="" data-lucide="layout-grid" class="stroke-[1] h-[18px] w-[18px]"></i>
						</a>
						<a class="request-full-screen rounded-full p-2 hover:bg-slate-100" href="">
							<i data-tw-merge="" data-lucide="expand" class="stroke-[1] h-[18px] w-[18px]"></i>
						</a>
						<a class="rounded-full p-2 hover:bg-slate-100" data-tw-toggle="modal"
							data-tw-target="#notifications-panel" href="javascript:;">
							<!-- Icon Bell -->
							<i data-tw-merge="" data-lucide="bell" class="stroke-[1] h-[18px] w-[18px]"></i>
							<div class="absolute right-0 top-0 mr-1.5 mt-1" x-show="userNotification.unread > 0">
								<!-- Animasi Pulse -->
								<div class="bg-success/80 ping-animation absolute h-2.5 w-2.5 rounded-full opacity-75"></div>
								<!-- Badge Utama -->
								<div class="bg-success/80 relative h-2.5 w-2.5 rounded-full border border-white"></div>
							</div>

						</a>

					</div>
					<div data-tw-merge="" data-tw-placement="bottom-end" class="relative ml-5 dropdown">
						<button data-tw-toggle="dropdown" aria-expanded="false"
							class="image-fit h-[36px] w-[36px] cursor-pointer overflow-hidden rounded-full border-[3px] border-white/[0.15]">
							<img src="{{ Avatar::create(Auth::user()->name)->toBase64() }}" alt="User Rentrack" />
						</button>
						<div data-transition="" data-selector=".show" data-enter="transition-all ease-linear duration-150"
							data-enter-from="absolute !mt-5 invisible opacity-0 translate-y-1"
							data-enter-to="!mt-1 visible opacity-100 translate-y-0" data-leave="transition-all ease-linear duration-150"
							data-leave-from="!mt-1 visible opacity-100 translate-y-0"
							data-leave-to="absolute !mt-5 invisible opacity-0 translate-y-1"
							class="dropdown-menu absolute z-[9999] hidden">
							<div data-tw-merge=""
								class="dropdown-content dark:bg-darkmode-600 mt-1 w-56 rounded-md border-transparent bg-white p-2 shadow-[0px_3px_10px_#00000017] dark:border-transparent">
								{{-- <a data-tw-toggle="modal" data-tw-target="#switch-account"
									class="flex items-center p-2 transition duration-300 ease-in-out rounded-md cursor-pointer dark:bg-darkmode-600 dark:hover:bg-darkmode-400 dropdown-item hover:bg-slate-200/60"><i
										data-tw-merge="" data-lucide="toggle-left" class="mr-2 h-4 w-4 stroke-[1]"></i>
									Switch Account</a> --}}
								{{-- <div class="h-px my-2 -mx-2 dark:bg-darkmode-400 bg-slate-200/60"></div> --}}
								{{-- <a href="echo-settings-connected-services.html"
									class="flex items-center p-2 transition duration-300 ease-in-out rounded-md cursor-pointer dark:bg-darkmode-600 dark:hover:bg-darkmode-400 dropdown-item hover:bg-slate-200/60"><i
										data-tw-merge="" data-lucide="settings" class="mr-2 h-4 w-4 stroke-[1]"></i>
									Connected Services</a>
								<a href="echo-settings-email-settings.html"
									class="flex items-center p-2 transition duration-300 ease-in-out rounded-md cursor-pointer dark:bg-darkmode-600 dark:hover:bg-darkmode-400 dropdown-item hover:bg-slate-200/60"><i
										data-tw-merge="" data-lucide="inbox" class="mr-2 h-4 w-4 stroke-[1]"></i>
									Email Settings</a>
								<a href="echo-settings-security.html"
									class="flex items-center p-2 transition duration-300 ease-in-out rounded-md cursor-pointer dark:bg-darkmode-600 dark:hover:bg-darkmode-400 dropdown-item hover:bg-slate-200/60"><i
										data-tw-merge="" data-lucide="lock" class="mr-2 h-4 w-4 stroke-[1]"></i>
									Reset Password</a>
								<div class="h-px my-2 -mx-2 dark:bg-darkmode-400 bg-slate-200/60"></div> --}}
								<a href="echo-settings.html"
									class="flex items-center p-2 transition duration-300 ease-in-out rounded-md cursor-pointer dark:bg-darkmode-600 dark:hover:bg-darkmode-400 dropdown-item hover:bg-slate-200/60"><i
										data-tw-merge="" data-lucide="users" class="mr-2 h-4 w-4 stroke-[1]"></i>
									Profile Info</a>
								<a href="{{ route('app.signOut') }}"
									class="flex items-center p-2 transition duration-300 ease-in-out rounded-md cursor-pointer dark:bg-darkmode-600 dark:hover:bg-darkmode-400 dropdown-item hover:bg-slate-200/60"><i
										data-tw-merge="" data-lucide="power" class="mr-2 h-4 w-4 stroke-[1]"></i>
									Logout</a>
							</div>
						</div>
					</div>
				</div>

				@include('layouts.log-user-sidebar')

				@include('layouts.notification-sidebar')


				<!-- END: Notification & User Menu -->
			</div>
		</div>
	</div>
</div>
