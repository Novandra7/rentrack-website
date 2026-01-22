<div class="grid grid-cols-12 gap-x-6 gap-y-10">
	<div class="col-span-12">
		<div class="mt-4 flex flex-col gap-y-3 md:mt-0 md:h-10 md:flex-row md:items-center">
			<div class="text-base font-medium group-[.mode--light]:text-white">
				Role
			</div>
			<div class="flex flex-col gap-x-3 gap-y-2 sm:flex-row md:ml-auto">
				<button data-tw-merge data-tw-toggle="modal" data-tw-target="#roleModal" x-on:click="resetForm"
					class="transition duration-200 border shadow-sm inline-flex items-center justify-center py-2 px-3 rounded-md font-medium cursor-pointer focus:ring-4 focus:ring-primary focus:ring-opacity-20 focus-visible:outline-none dark:focus:ring-slate-700 dark:focus:ring-opacity-50 [&:hover:not(:disabled)]:bg-opacity-90 [&:hover:not(:disabled)]:border-opacity-90 [&:not(button)]:text-center disabled:opacity-70 disabled:cursor-not-allowed bg-primary border-primary text-white dark:border-primary"><i
						data-tw-merge="" data-lucide="user-cog" class="mr-2 h-4 w-4 stroke-[1.3]"></i>
					Add Role</button>
			</div>
		</div>
		<div class="mt-3.5 flex flex-col gap-x-6 gap-y-10 lg:flex-row">
			<div class="w-full flex-none lg:w-[23rem]">
				<div class="flex flex-col gap-y-7">
					<div class="box box--stacked flex flex-col p-5" id="customLoadingPanelTarget1">
						<div class="tab-content">
							<div data-transition="" data-selector=".active"
								data-enter="transition-[visibility,opacity] ease-linear duration-150"
								data-enter-from="!p-0 !h-0 overflow-hidden invisible opacity-0" data-enter-to="visible opacity-100"
								data-leave="transition-[visibility,opacity] ease-linear duration-150" data-leave-from="visible opacity-100"
								data-leave-to="!p-0 !h-0 overflow-hidden invisible opacity-0" id="example-1" role="tabpanel"
								aria-labelledby="example-1-tab" class="tab-pane active">
								<div class="">
									<div class="relative">
										<i data-tw-merge="" data-lucide="search"
											class="absolute inset-y-0 left-0 z-10 my-auto ml-4 h-4 w-4 stroke-[1.3] text-slate-500/90"></i>
										<input data-tw-merge="" type="text" placeholder="Search for role..."
											x-on:keyup.debounce.300ms="filterRole($event)"
											class="dark:disabled:bg-darkmode-800/50 [&[readonly]]:dark:bg-darkmode-800/50 focus:ring-primary focus:border-primary dark:bg-darkmode-800 hover:file:bg-200 w-full rounded-full border-slate-200 py-2.5 pl-10 text-sm shadow-sm transition duration-200 ease-in-out file:mr-4 file:rounded-l-md file:border-0 file:border-r-[1px] file:border-slate-100/10 file:bg-slate-100 file:px-4 file:py-2 file:text-sm file:font-semibold file:text-slate-500/70 placeholder:text-slate-400/90 focus:border-opacity-40 focus:ring-4 focus:ring-opacity-20 disabled:cursor-not-allowed disabled:bg-slate-100 group-[.input-group]:z-10 group-[.form-inline]:flex-1 group-[.input-group]:rounded-none group-[.input-group]:first:rounded-l group-[.input-group]:last:rounded-r dark:border-transparent dark:placeholder:text-slate-500/80 dark:focus:ring-slate-700 dark:focus:ring-opacity-50 dark:disabled:border-transparent group-[.input-group]:[&:not(:first-child)]:border-l-transparent [&[readonly]]:cursor-not-allowed [&[readonly]]:bg-slate-100 [&[readonly]]:dark:border-transparent [&[type='file']]:border">
									</div>
									<div class="mt-4 flex flex-col gap-1">
										<template x-if="dsRole.length > 0">
											<template x-for="item in dsRole">
												<div class="-mx-2 flex cursor-pointer items-center gap-4 rounded-lg px-2 py-2.5 hover:bg-slate-50"
													x-on:click="findPermission('' + item.id)">
													<div class="w-full">
														<div class="flex flex-row items-center gap-3">
															<div
																class="tooltip border-primary/30 bg-primary/5 flex h-8 w-8 cursor-pointer items-center justify-center rounded-full border">
																<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
																	stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
																	data-lucide="user" class="lucide lucide-user fill-primary/10 text-primary h-4 w-4 stroke-[1]">
																	<path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"></path>
																	<circle cx="12" cy="7" r="4"></circle>
																</svg>
															</div>
															<div class="flex flex-1 flex-col">
																<div class="flex w-full items-center gap-3">
																	<div class="max-w-[7rem] truncate font-medium md:max-w-[8rem]" x-text="ucwords(item?.name)"></div>
																	<div class="ml-auto flex items-center gap-2">
																		<div class="text-xs text-slate-500/90"></div>
																	</div>
																</div>
																<div class="mt-0 flex items-center">
																	<div class="max-w-[7rem] truncate text-slate-500/90 md:max-w-[10rem]" x-text="item?.description"></div>
																	<div class="ml-auto flex items-center gap-2">
																	</div>
																</div>
															</div>
														</div>
													</div>
												</div>
											</template>
										</template>
										<template x-if="dsRole.length <= 0">
											<div class="flex flex-col items-center justify-center">
												<dotlottie-player class="my-5" src="{{ asset('lottie/nodata.lottie') }}" background="transparent"
													speed="1" style="width: 300px; height: 300px !important;" loop autoplay></dotlottie-player>
												<div class="text-muted text-center font-medium">No Data</div>
											</div>
										</template>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
			<div class="flex w-full flex-col gap-y-7">
				<div class="box box--stacked flex flex-col p-5" id="customLoadingPanelTarget2">
					<div x-show="selectedRole">
						<div class="flex items-center gap-3.5 border-b border-dashed pb-5">
							<div>
								<div class="max-w-[9rem] truncate font-medium md:max-w-none" x-text="selectedRole?.role?.name">
								</div>
								<div class="mt-0.5 max-w-[9rem] truncate text-slate-500 md:max-w-none"
									x-text="selectedRole?.role?.description ?? '-'"></div>
							</div>
							<div class="ml-auto flex gap-2">
								<a data-placement="bottom" title="Edit Role" x-on:click="editData"
									class="tooltip border-primary/30 bg-primary/5 flex h-9 w-9 cursor-pointer items-center justify-center rounded-full border"><i
										data-tw-merge="" data-lucide="pencil" class="fill-primary/10 text-primary h-4 w-4 stroke-[1]"></i></a>
								<a data-placement="bottom" title="Delete Role" x-on:click="deleteData(selectedRole?.role?.id)"
									class="tooltip border-primary/30 bg-primary/5 flex h-9 w-9 cursor-pointer items-center justify-center rounded-full border"><i
										data-tw-merge="" data-lucide="trash-2" class="fill-primary/10 text-primary h-4 w-4 stroke-[1]"></i></a>
							</div>
						</div>
						<div
							class="-mx-3 overflow-y-auto [&:-webkit-scrollbar]:w-0 [&:-webkit-scrollbar]:bg-transparent [&_.simplebar-content]:p-0 [&_.simplebar-track.simplebar-vertical]:mr-0.5 [&_.simplebar-track.simplebar-vertical]:w-[10px] [&_.simplebar-track.simplebar-vertical_.simplebar-scrollbar]:before:bg-slate-400/20">
							<form @submit.prevent="syncPermission">
								<div class="mb-1 flex flex-col gap-y-2 p-5 sm:flex-row sm:items-center">
									<div>
										<div class="relative">
											<i data-tw-merge="" data-lucide="search"
												class="absolute inset-y-0 left-0 z-10 my-auto ml-3 h-4 w-4 stroke-[1.3] text-slate-500"></i>
											<input data-tw-merge="" type="text" placeholder="Search permission..."
												x-on:keyup.debounce.300ms="filterPermission($event)"
												class="dark:disabled:bg-darkmode-800/50 [&[readonly]]:dark:bg-darkmode-800/50 focus:ring-primary focus:border-primary dark:bg-darkmode-800 hover:file:bg-200 w-full rounded-[0.5rem] border-slate-200 pl-9 text-sm shadow-sm transition duration-200 ease-in-out file:mr-4 file:rounded-l-md file:border-0 file:border-r-[1px] file:border-slate-100/10 file:bg-slate-100 file:px-4 file:py-2 file:text-sm file:font-semibold file:text-slate-500/70 placeholder:text-slate-400/90 focus:border-opacity-40 focus:ring-4 focus:ring-opacity-20 disabled:cursor-not-allowed disabled:bg-slate-100 group-[.input-group]:z-10 group-[.form-inline]:flex-1 group-[.input-group]:rounded-none group-[.input-group]:first:rounded-l group-[.input-group]:last:rounded-r sm:w-64 dark:border-transparent dark:placeholder:text-slate-500/80 dark:focus:ring-slate-700 dark:focus:ring-opacity-50 dark:disabled:border-transparent group-[.input-group]:[&:not(:first-child)]:border-l-transparent [&[readonly]]:cursor-not-allowed [&[readonly]]:bg-slate-100 [&[readonly]]:dark:border-transparent [&[type='file']]:border">
										</div>
									</div>
									<div class="flex flex-col gap-x-3 gap-y-2 sm:ml-auto sm:flex-row">
									</div>
								</div>

								<div class="flex flex-col gap-6 px-5">
									<div>
										<template x-if="dsPermission.length > 0">
											<template x-for="grp in dsPermission">
												<div class="mb-8">
													<div
														class="relative mb-5 mt-1 h-4 text-xs uppercase text-slate-500/60 before:absolute before:inset-y-0 before:my-auto before:h-px before:w-full before:bg-slate-200/70 before:content-['']">
														<span class="absolute ml-4 flex items-center bg-white px-2.5">
															<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
																fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
																stroke-linejoin="round" data-lucide="component"
																class="lucide lucide-component mr-1.5 h-[15px] w-[15px] stroke-slate-400/70 stroke-[1.7]">
																<path d="M5.5 8.5 9 12l-3.5 3.5L2 12l3.5-3.5Z"></path>
																<path d="m12 2 3.5 3.5L12 9 8.5 5.5 12 2Z"></path>
																<path d="M18.5 8.5 22 12l-3.5 3.5L15 12l3.5-3.5Z"></path>
																<path d="m12 15 3.5 3.5L12 22l-3.5-3.5L12 15Z"></path>
															</svg>
															<span x-text="grp.group"></span>
														</span>
													</div>
													<div class="grid grid-cols-1 gap-x-4 gap-y-3.5 md:grid-cols-2">
														<template x-for="(item, index) in grp.permissions">
															<div>
																<div x-on:click="$event.currentTarget.querySelector('input[type=checkbox]').click();"
																	class="relative flex cursor-pointer items-center rounded-[0.6rem] border border-slate-200/80 px-3 py-2.5 shadow-sm transition hover:bg-slate-50 sm:px-5">
																	<div class="">
																		<input data-tw-merge="" type="checkbox" @click.stop x-bind:checked="isHasPermission(item.id)"
																			x-on:change="assignPermission($event, item.id)"
																			class="focus:ring-primary dark:bg-darkmode-800 [&[type='radio']]:checked:bg-primary [&[type='radio']]:checked:border-primary [&[type='checkbox']]:checked:bg-primary [&[type='checkbox']]:checked:border-primary [&:disabled:not(:checked)]:dark:bg-darkmode-800/50 [&:disabled:checked]:dark:bg-darkmode-800/50 -mt-1 cursor-pointer rounded border border-slate-200 shadow-sm transition-all duration-100 ease-in-out focus:ring-4 focus:ring-opacity-20 focus:ring-offset-0 dark:border-transparent dark:focus:ring-slate-700 dark:focus:ring-opacity-50 [&:disabled:checked]:cursor-not-allowed [&:disabled:checked]:opacity-70 [&:disabled:not(:checked)]:cursor-not-allowed [&:disabled:not(:checked)]:bg-slate-100 [&[type='checkbox']]:checked:border-opacity-10 [&[type='radio']]:checked:border-opacity-10">
																	</div>
																	<div class="ml-3 flex w-full flex-col gap-y-1 lg:flex-row lg:items-center">
																		<div class="block truncate font-medium capitalize">
																			<span x-text="item.name"></span>
																			<div class="text-xs text-slate-500/80" x-text="item.description"> </div>
																		</div>
																	</div>
																</div>
															</div>
														</template>
													</div>
												</div>
											</template>
										</template>
										<template x-if="dsPermission.length <= 0">
											<div class="flex flex-col items-center justify-center">
												<dotlottie-player class="my-5" src="{{ asset('lottie/nodata.lottie') }}" background="transparent"
													speed="1" style="width: 300px; height: 300px !important;" loop autoplay></dotlottie-player>
												<div class="text-muted text-center font-medium">No Data</div>
											</div>
										</template>
									</div>
									<x-button-grid-action buttonList="submit-form" type="submit" />
								</div>
							</form>
						</div>
					</div>
					<div class="my-5 flex flex-col items-center gap-5" x-show="!selectedRole">
						<dotlottie-player class="ml-10" src="{{ asset('lottie/role.lottie') }}" background="transparent"
							speed="1" style="width: 300px; height: 300px !important;" loop autoplay></dotlottie-player>
						<div class="text-center font-medium">Silakan pilih role untuk mengatur permission.</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>
