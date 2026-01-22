<div>
    <div data-tw-backdrop="" aria-hidden="true" tabindex="-1" id="notifications-panel"
        class="modal from-theme-1/50 via-theme-2/50 group fixed left-0 top-0 h-screen w-screen bg-gradient-to-b to-black/50 transition-[visibility,opacity] [&.show]:visible [&.show]:opacity-100 [&.show]:duration-[0s,0.4s] [&:not(.show)]:invisible [&:not(.show)]:opacity-0 [&:not(.show)]:delay-[0.2s,0s] [&:not(.show)]:duration-[0s,0.2s]">
        <div data-tw-merge=""
            class="dark:bg-darkmode-600 relative -mr-[100%] ml-auto flex h-screen w-72 flex-col rounded-[0.75rem_0_0_0.75rem/1.1rem_0_0_1.1rem] bg-white shadow-md transition-[margin-right] duration-[0.6s] group-[.show]:mr-0 sm:w-[460px]">
            <a
                class="absolute inset-y-0 left-0 right-auto my-auto -ml-[60px] flex h-8 w-8 items-center justify-center rounded-full border border-white/90 bg-white/5 text-white/90 transition-all hover:rotate-180 hover:scale-105 hover:bg-white/10 focus:outline-none sm:-ml-[105px] sm:h-14 sm:w-14"
                data-tw-dismiss="modal" href="javascript:;">
                <i data-tw-merge="" data-lucide="x" class="h-8 w-8 stroke-[1]"></i>
            </a>
            <div data-tw-merge=""
                class="flex items-center px-6 py-5 border-b dark:border-darkmode-400 border-slate-200/60">
                <h2 class="mr-auto text-base font-medium">
                    Notifications
                </h2>
                <button data-tw-merge=""
                    class="focus:ring-primary border-secondary dark:border-darkmode-100/40 [&:hover:not(:disabled)]:bg-secondary/20 [&:hover:not(:disabled)]:dark:bg-darkmode-100/10 hidden cursor-pointer items-center justify-center rounded-md border px-3 py-2 font-medium text-slate-500 shadow-sm transition duration-200 focus:ring-4 focus:ring-opacity-20 focus-visible:outline-none disabled:cursor-not-allowed disabled:opacity-70 dark:text-slate-300 dark:focus:ring-slate-700 dark:focus:ring-opacity-50 sm:flex [&:hover:not(:disabled)]:border-opacity-90 [&:hover:not(:disabled)]:bg-opacity-90 [&:not(button)]:text-center">
                    <i data-tw-merge="" data-lucide="shield-check" class="mr-2 h-4 w-4 stroke-[1]"></i>
                    Mark all as read
                </button>
            </div>
            <div data-tw-merge="" class="flex-1 p-0 overflow-y-auto">
                <div class="flex flex-col gap-0.5 p-3">
                    <div x-show="userNotification.data.length <= 0" class="flex flex-col items-center justify-center h-full">
                        <div class="mt-10">
                            <i data-tw-merge="" data-lucide="alert-circle" class="h-16 w-16 stroke-[1] text-gray-400"></i>
                        </div>
                        <div class="mt-3 text-gray-600 text-md">
                            No notification for you
                        </div>
                    </div>
                    <div class="flex flex-col" x-show="userNotification.data.length > 0">
                        <template x-for="item in userNotification.data">
                            <a class="flex items-center rounded-xl px-3 py-2.5 hover:bg-slate-100/80" href="">
                                <div>
                                    <div class="overflow-hidden border-2 rounded-full image-fit h-11 w-11 border-slate-200/70">
                                        {{-- <img src="{{ asset('assets/images/logos/user8-50x50.jpg') }}" alt="Tailwise - Admin Dashboard Template" /> --}}
                                        <img src="{{ asset('assets/images/logos/logo-default.png') }}" alt="Tailwise - Admin Dashboard Template" />
                                    </div>
                                </div>
                                <div class="sm:ml-5">
                                    <div class="font-medium" x-text="item.title"></div>
                                    <div class="mt-0.5 text-slate-500" x-text="item.detail.message"></div>
                                    {{-- <div class="my-3.5 w-40 rounded-[0.6rem] border bg-slate-50/80 p-1 sm:w-56">
                                        <div class="grid grid-cols-3 overflow-hidden rounded-[0.6rem]">
                                            <div
                                                class="image-fit h-12 cursor-pointer overflow-hidden border border-slate-100 saturate-[.6] hover:saturate-100 sm:h-16">
                                                <img src="{{ asset('assets/images/projects/project1-400x400.jpg') }}" alt="Tailwise - Admin Dashboard Template" />
                                            </div>
                                            <div
                                                class="image-fit h-12 cursor-pointer overflow-hidden border border-slate-100 saturate-[.6] hover:saturate-100 sm:h-16">
                                                <img src="{{ asset('assets/images/projects/project4-400x400.jpg') }}" alt="Tailwise - Admin Dashboard Template" />
                                            </div>
                                            <div
                                                class="image-fit h-12 cursor-pointer overflow-hidden border border-slate-100 saturate-[.6] hover:saturate-100 sm:h-16">
                                                <img src="{{ asset('assets/images/projects/project7-400x400.jpg') }}" alt="Tailwise - Admin Dashboard Template" />
                                            </div>
                                        </div>
                                    </div> --}}
                                    <div class="mt-1.5 text-xs text-slate-500" x-text="DateHelper.formatFullDateTime(item.sent_at)"></div>
                                </div>
                                <div class="flex-none w-2.5 h-2.5 ml-auto border rounded-full border-info/60 bg-info/60" x-show="!item.isRead"></div>
                            </a>

                        </template>
                        <button data-tw-merge="" class="transition duration-200 border shadow-sm inline-flex items-center justify-center py-2 px-3 rounded-full font-medium cursor-pointer focus:ring-4 focus:ring-primary focus:ring-opacity-20 focus-visible:outline-none dark:focus:ring-slate-700 dark:focus:ring-opacity-50 [&:hover:not(:disabled)]:bg-opacity-90 [&:hover:not(:disabled)]:border-opacity-90 [&:not(button)]:text-center disabled:opacity-70 disabled:cursor-not-allowed border-primary text-primary dark:border-primary [&:hover:not(:disabled)]:bg-primary/10 mt-5"
                        x-on:click="fetchNotification(true, false)"
                        x-show="userNotification.hasMorePages"
                        x-bind:disabled="isLoadMore">
                            <span x-show="!isLoadMore">Load more</span>
                            <span x-show="isLoadMore">Loading...</span>
                            <span class="w-4 h-4 ml-2" x-show="isLoadMore">
                                <svg class="w-full h-full" width="25" viewBox="-2 -2 42 42" xmlns="http://www.w3.org/2000/svg" stroke="blue">
                                    <g fill="none" fill-rule="evenodd">
                                        <g transform="translate(1 1)" stroke-width="4">
                                            <circle stroke-opacity=".5" cx="18" cy="18" r="18" />
                                            <path d="M36 18c0-9.94-8.06-18-18-18">
                                                <animateTransform type="rotate" attributeName="transform" from="0 18 18" to="360 18 18" dur="1s" repeatCount="indefinite" />
                                            </path>
                                        </g>
                                    </g>
                                </svg>
                            </span>
                        </button>
                        <div class="flex justify-center mt-3 text-gray-600 text-md" x-show="!userNotification.hasMorePages && userNotification.data.length > 0 && userNotification.currentPage > 1">
                            No notification anymore.
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
