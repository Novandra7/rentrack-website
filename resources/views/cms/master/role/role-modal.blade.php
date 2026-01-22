<div data-tw-backdrop="static" aria-hidden="true" tabindex="-1" id="roleModal"
	class="modal group bg-gradient-to-b from-theme-1/50 via-theme-2/50 to-black/50 transition-[visibility,opacity] w-screen h-screen fixed left-0 top-0 [&:not(.show)]:duration-[0s,0.2s] [&:not(.show)]:delay-[0.2s,0s] [&:not(.show)]:invisible [&:not(.show)]:opacity-0 [&.show]:visible [&.show]:opacity-100 [&.show]:duration-[0s,0.4s]">
	<div data-tw-merge=""
		class="w-[90%] mx-auto bg-white relative rounded-md shadow-md transition-[margin-top,transform] duration-[0.4s,0.3s] -mt-16 group-[.show]:mt-16 group-[.modal-static]:scale-[1.05] dark:bg-darkmode-600   sm:w-[600px]  p-10 text-center">
		<div class="dark:border-darkmode-400 flex items-center border-b border-slate-200/60 px-4 py-2">
			<h2 class="mr-auto text-base font-medium">
				Form Role
			</h2>
			<a class="absolute right-0 top-0 mr-3 mt-3" data-tw-dismiss="modal" href="#"
				x-bind:disabled="isSave || isAllDisabled">
				<i data-tw-merge="" data-lucide="x" class="h-6 w-6 stroke-[1] text-slate-400"></i>
			</a>
		</div>
		<div data-tw-merge="" class="p-5">
			<form x-ref="formData" @submit.prevent="submitForm($event, 'store')" novalidate="true">
				<div class="mt-10 grid gap-4 lg:grid-cols-1 xl:grid-cols-1">
					<x-input id="name" type="text" required="required" x-model="form.name" />
					<x-input id="description" type="textarea" x-model="form.description" />
				</div>
				<div
					class="mt-5 flex flex-col justify-end gap-4 border-t border-dashed border-slate-300/70 pt-5 sm:flex-row sm:items-center">
					<button data-tw-merge="" data-tw-dismiss="modal"
						class="focus:ring-primary border-secondary dark:bg-darkmode-100/20 dark:border-darkmode-100/30 [&:hover:not(:disabled)]:dark:bg-darkmode-100/10 [&:hover:not(:disabled)]:dark:border-darkmode-100/20 inline-flex cursor-pointer items-center justify-center rounded-md border bg-slate-300 bg-opacity-20 px-3 py-2 font-medium text-slate-500 shadow-sm transition duration-200 focus:ring-4 focus:ring-opacity-20 focus-visible:outline-none disabled:cursor-not-allowed disabled:opacity-70 dark:text-slate-300 dark:focus:ring-slate-700 dark:focus:ring-opacity-50 [&:hover:not(:disabled)]:border-opacity-90 [&:hover:not(:disabled)]:bg-opacity-10 [&:not(button)]:text-center"
						type="button" x-bind:disabled="isSave || isAllDisabled">Cancel</button>
					</button>
					<button data-tw-merge="" type="submit"
						class="focus:ring-primary bg-primary border-primary dark:border-primary inline-flex cursor-pointer items-center justify-center rounded-md border px-3 py-2 font-medium text-white shadow-sm transition duration-200 focus:ring-4 focus:ring-opacity-20 focus-visible:outline-none disabled:cursor-not-allowed disabled:opacity-70 dark:focus:ring-slate-700 dark:focus:ring-opacity-50 [&:hover:not(:disabled)]:border-opacity-90 [&:hover:not(:disabled)]:bg-opacity-90 [&:not(button)]:text-center"
						x-bind:disabled="isSave">
						<span x-show="!isSave">Save</span>
						<span x-show="isSave">Saving</span>
						<span class="ml-2 h-4 w-4" x-show="isSave">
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
			</form>
		</div>
	</div>
</div>
