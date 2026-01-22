<div class="relative hidden flex-1 justify-center xl:flex" data-tw-toggle="modal" data-tw-target="#quick-search">
    <div class="flex w-[350px] cursor-pointer items-center rounded-[0.5rem] border bg-slate-50 px-3.5 py-2 text-slate-400 transition-colors hover:bg-slate-100">
        <i data-tw-merge="" data-lucide="search" class="stroke-[1] h-[18px] w-[18px]"></i>
        <div class="ml-2.5 mr-auto">Quick search...</div>
        <div>⌘K</div>
    </div>
</div>
<div id="quick-search" aria-hidden="true" tabindex="-1" class="modal group bg-gradient-to-b from-theme-1/50 via-theme-2/50 to-black/50 transition-[visibility,opacity] w-screen h-screen fixed left-0 top-0 overflow-y-hidden z-[60] [&:not(.show)]:duration-[0s,0.2s] [&:not(.show)]:delay-[0.2s,0s] [&:not(.show)]:invisible [&:not(.show)]:opacity-0 [&.show]:visible [&.show]:opacity-100 [&.show]:duration-[0s,0.1s]">
    <div class="relative mx-auto my-2 w-[95%] scale-95 transition-transform group-[.show]:scale-100 sm:mt-40 sm:w-[600px] lg:w-[700px]">
        <div class="relative">
            <div class="absolute inset-y-0 left-0 flex w-12 items-center justify-center">
                <i data-tw-merge="" data-lucide="search" class="stroke-[1] w-5 h-5 -mr-1.5 text-slate-500"></i>
            </div>
            <input data-tw-merge="" type="text" placeholder="Quick search..."
                class="disabled:bg-slate-100 disabled:cursor-not-allowed dark:disabled:bg-darkmode-800/50 dark:disabled:border-transparent [&[readonly]]:bg-slate-100 [&[readonly]]:cursor-not-allowed [&[readonly]]:dark:bg-darkmode-800/50 [&[readonly]]:dark:border-transparent transition duration-200 ease-in-out w-full border-slate-200 placeholder:text-slate-400/90 focus:ring-primary focus:ring-opacity-20 focus:border-primary focus:border-opacity-40 dark:bg-darkmode-800 dark:border-transparent dark:focus:ring-slate-700 dark:focus:ring-opacity-50 dark:placeholder:text-slate-500/80 [&[type='file']]:border file:mr-4 file:py-2 file:px-4 file:rounded-l-md file:border-0 file:border-r-[1px] file:border-slate-100/10 file:text-sm file:font-semibold file:bg-slate-100 file:text-slate-500/70 hover:file:bg-200 group-[.form-inline]:flex-1 group-[.input-group]:rounded-none group-[.input-group]:[&:not(:first-child)]:border-l-transparent group-[.input-group]:first:rounded-l group-[.input-group]:last:rounded-r group-[.input-group]:z-10 rounded-lg border-0 py-3.5 pl-12 pr-14 text-base shadow-lg focus:ring-0"
                x-model="keywordSearch"
                @input.debounce.500ms="globalSearch()" />
            <div class="absolute inset-y-0 right-0 flex w-14 items-center">
                <div class="mr-auto rounded-[0.4rem] border bg-slate-100 px-2 py-1 text-xs text-slate-500/80">
                    ESC
                </div>
            </div>
        </div>
        <div
            x-data="globalSearchValue"
            class="global-search global-search--show-result group relative z-10 mt-1 max-h-[468px] overflow-y-auto rounded-lg bg-white pb-1 shadow-lg sm:max-h-[615px]">
            <div class="flex flex-col items-center justify-center pb-28 pt-20 group-[.global-search--show-result]" x-show="isSearching">
                <span class="w-12 h-12">
                    <svg class="w-full h-full" width="100" viewBox="0 0 44 44" xmlns="http://www.w3.org/2000/svg" stroke="#64748b">
                        <g fill="none" fill-rule="evenodd" stroke-width="4">
                            <circle cx="22" cy="22" r="1">
                                <animate values="1; 20" attributeName="r" begin="0s" dur="1.8s" calcMode="spline" keyTimes="0; 1" keySplines="0.165, 0.84, 0.44, 1" repeatCount="indefinite" />
                                <animate values="1; 0" attributeName="stroke-opacity" begin="0s" dur="1.8s" calcMode="spline" keyTimes="0; 1" keySplines="0.3, 0.61, 0.355, 1" repeatCount="indefinite" />
                            </circle>
                            <circle cx="22" cy="22" r="1">
                                <animate values="1; 20" attributeName="r" begin="-0.9s" dur="1.8s" calcMode="spline" keyTimes="0; 1" keySplines="0.165, 0.84, 0.44, 1" repeatCount="indefinite" />
                                <animate values="1; 0" attributeName="stroke-opacity" begin="-0.9s" dur="1.8s" calcMode="spline" keyTimes="0; 1" keySplines="0.3, 0.61, 0.355, 1" repeatCount="indefinite" />
                            </circle>
                        </g>
                    </svg>
                </span>
                <div class="mt-5 text-xl font-medium">
                    Searching...
                </div>
            </div>
            <div class="flex flex-col items-center justify-center pb-28 pt-20 group-[.global-search--show-result]" x-show="!isSearching && (Object.keys(globalSearchValue).length <= 0 || Object.values(globalSearchValue).reduce((total, obj) => total + (obj.data?.length ?? 0), 0) <= 0)">
                <i data-tw-merge="" data-lucide="search-x" class="fill-theme-1/5 text-theme-1/20 h-20 w-20 stroke-[0.5]"></i>
                <div class="mt-5 text-xl font-medium">
                    No result found
                </div>
                <div class="w-2/3 mt-3 leading-relaxed text-center text-slate-500">
                    No results found for
                    <span class="italic font-medium global-search__keyword"></span>
                    . Please try a different search term or check your
                    spelling.
                </div>
            </div>
            <div class="group-[.global-search--show-result]:block"
            x-show="!isSearching && (Object.values(globalSearchValue).reduce((total, obj) => total + (obj.data?.length ?? 0), 0) > 0)">
                {{-- <div class="px-5 py-4">
                    <div class="flex items-center">
                        <div class="text-xs uppercase text-slate-500">
                            Start your search here...
                        </div>
                    </div>
                    <div class="mt-3.5 flex flex-wrap gap-2">
                        <a class="flex items-center gap-x-1.5 rounded-full border border-slate-300/70 px-3 py-0.5 hover:bg-slate-50"
                            href="">
                            <i data-tw-merge="" data-lucide="users2" class="h-4 w-4 stroke-[1.3]"></i>
                            Users
                        </a>
                        <a class="flex items-center gap-x-1.5 rounded-full border border-slate-300/70 px-3 py-0.5 hover:bg-slate-50"
                            href="">
                            <i data-tw-merge="" data-lucide="building2" class="h-4 w-4 stroke-[1.3]"></i>
                            Departments
                        </a>
                        <a class="flex items-center gap-x-1.5 rounded-full border border-slate-300/70 px-3 py-0.5 hover:bg-slate-50"
                            href="">
                            <i data-tw-merge="" data-lucide="kanban-square" class="h-4 w-4 stroke-[1.3]"></i>
                            Products
                        </a>
                        <a class="flex items-center gap-x-1.5 rounded-full border border-slate-300/70 px-3 py-0.5 hover:bg-slate-50"
                            href="">
                            <i data-tw-merge="" data-lucide="mail-check" class="h-4 w-4 stroke-[1.3]"></i>
                            Mails
                        </a>
                        <div data-tw-merge="" data-tw-placement="bottom-end" class="relative dropdown">
                            <a data-tw-toggle="dropdown" aria-expanded="false" href="javascript:;"
                                class="flex cursor-pointer items-center gap-x-1.5 rounded-full border border-slate-300/70 px-3 py-0.5 hover:bg-slate-50">More
                                <i data-tw-merge="" data-lucide="chevron-down" class="-ml-0.5 h-4 w-4 stroke-[1.3]"></i>
                            </a>
                            <div data-transition="" data-selector=".show" data-enter="transition-all ease-linear duration-150"
                                data-enter-from="absolute !mt-5 invisible opacity-0 translate-y-1"
                                data-enter-to="!mt-1 visible opacity-100 translate-y-0"
                                data-leave="transition-all ease-linear duration-150"
                                data-leave-from="!mt-1 visible opacity-100 translate-y-0"
                                data-leave-to="absolute !mt-5 invisible opacity-0 translate-y-1"
                                class="dropdown-menu absolute z-[9999] hidden">
                                <div data-tw-merge=""
                                    class="dropdown-content dark:bg-darkmode-600 w-40 rounded-md border-transparent bg-white p-2 shadow-[0px_3px_10px_#00000017] dark:border-transparent">
                                    <a
                                        class="flex items-center p-2 transition duration-300 ease-in-out rounded-md cursor-pointer dark:bg-darkmode-600 dark:hover:bg-darkmode-400 dropdown-item hover:bg-slate-200/60"><i
                                            data-tw-merge="" data-lucide="map" class="mr-2 h-4 w-4 stroke-[1]"></i>
                                        Locations</a>
                                    <a
                                        class="flex items-center p-2 transition duration-300 ease-in-out rounded-md cursor-pointer dark:bg-darkmode-600 dark:hover:bg-darkmode-400 dropdown-item hover:bg-slate-200/60"><i
                                            data-tw-merge="" data-lucide="file-check" class="mr-2 h-4 w-4 stroke-[1]"></i>
                                        Projects</a>
                                    <a
                                        class="flex items-center p-2 transition duration-300 ease-in-out rounded-md cursor-pointer dark:bg-darkmode-600 dark:hover:bg-darkmode-400 dropdown-item hover:bg-slate-200/60"><i
                                            data-tw-merge="" data-lucide="printer" class="mr-2 h-4 w-4 stroke-[1]"></i>
                                        Devices</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div> --}}
                {{-- <div class="px-5 py-4 border-t border-dashed">
                    <div class="flex items-center">
                        <div class="text-xs uppercase text-slate-500">
                            Users
                        </div>
                        <a class="ml-auto text-xs text-slate-500" href="">
                            See All
                        </a>
                    </div>
                    <div class="mt-3.5 flex flex-col gap-1">
                        <a
                            class="flex items-center gap-2.5 rounded-md border border-transparent p-1 hover:border-slate-100 hover:bg-slate-50/80"
                            href="">
                            <div class="w-6 h-6 overflow-hidden border-2 rounded-full image-fit zoom-in box border-slate-200/70">
                                <img src="{{ asset('assets/images/users/user9-50x50.jpg') }}" alt="Tailwise - Admin Dashboard Template" />
                            </div>
                            <div class="font-medium truncate">
                                Denzel Washington
                            </div>
                            <div class="hidden text-slate-500 sm:block">
                                Atlanta, USA
                            </div>
                        </a>
                        <a
                            class="flex items-center gap-2.5 rounded-md border border-transparent p-1 hover:border-slate-100 hover:bg-slate-50/80"
                            href="">
                            <div class="w-6 h-6 overflow-hidden border-2 rounded-full image-fit zoom-in box border-slate-200/70">
                                <img src="{{ asset('assets/images/users/user3-50x50.jpg') }}" alt="Tailwise - Admin Dashboard Template" />
                            </div>
                            <div class="font-medium truncate">
                                Leonardo DiCaprio
                            </div>
                            <div class="hidden text-slate-500 sm:block">
                                Chicago, USA
                            </div>
                        </a>
                        <a
                            class="flex items-center gap-2.5 rounded-md border border-transparent p-1 hover:border-slate-100 hover:bg-slate-50/80"
                            href="">
                            <div class="w-6 h-6 overflow-hidden border-2 rounded-full image-fit zoom-in box border-slate-200/70">
                                <img src="{{ asset('assets/images/users/user2-50x50.jpg') }}" alt="Tailwise - Admin Dashboard Template" />
                            </div>
                            <div class="font-medium truncate">
                                Meryl Streep
                            </div>
                            <div class="hidden text-slate-500 sm:block">
                                Los Angeles, USA
                            </div>
                        </a>
                    </div>
                </div> --}}
                <template x-for="category in Object.keys(globalSearchValue)">
                    <template x-if="globalSearchValue[category].data.length > 0">
                        <div class="px-5 py-4 border-b border-dashed">
                            <div class="flex items-center">
                                <div class="text-xs uppercase text-slate-500" x-text="globalSearchValue[category].name">
                                </div>
                                <a class="ml-auto text-xs text-slate-500" x-bind:href="globalSearchValue[category].link">
                                    See All
                                </a>
                            </div>
                            <div class="mt-3.5 flex flex-col gap-1">
                                <template x-for="itemSearch in globalSearchValue[category].data">
                                    <a class="flex items-center gap-2.5 rounded-md border border-transparent p-1 hover:border-slate-100 hover:bg-slate-50/80"
                                      x-bind:href="`${globalSearchValue[category].link}?vid=${itemSearch.id}`">
                                        {{-- <div class="flex items-center justify-center w-6 h-6 overflow-hidden border rounded-md zoom-in box border-theme-1/10 bg-theme-1/10">
                                            <i data-tw-merge="" data-lucide="store" class="text-theme-1 h-3.5 w-3.5 stroke-[1.3]"></i>
                                        </div> --}}
                                        <div class="font-medium truncate" x-text="itemSearch.field1"></div>
                                        <div class="hidden text-slate-500 sm:block" x-text="(itemSearch.field2 ? itemSearch.field2 : '') + (itemSearch.field3 ? ' - ' + itemSearch.field3 : '')"></div>
                                    </a>
                                </template>
                            </div>
                        </div>
                    </template>
                </template>
                {{-- <div class="px-5 py-4 border-t border-dashed">
                    <div class="flex items-center">
                        <div class="text-xs uppercase text-slate-500">
                            Products
                        </div>
                        <a class="ml-auto text-xs text-slate-500" href="">
                            See All
                        </a>
                    </div>
                    <div class="mt-3.5 flex flex-col gap-1">
                        <a
                            class="flex items-center gap-2.5 rounded-md border border-transparent p-1 hover:border-slate-100 hover:bg-slate-50/80"
                            href="">
                            <div class="w-6 h-6 overflow-hidden border-2 rounded-full image-fit zoom-in box border-slate-200/70">
                                <img src="{{ asset('assets/images/products/product8-400x400.jpg') }}" alt="Tailwise - Admin Dashboard Template" />
                            </div>
                            <div class="font-medium truncate">
                                Smartphone Charging Dock
                            </div>
                            <div class="hidden text-slate-500 sm:block">
                                Home & Garden
                            </div>
                        </a>
                        <a
                            class="flex items-center gap-2.5 rounded-md border border-transparent p-1 hover:border-slate-100 hover:bg-slate-50/80"
                            href="">
                            <div class="w-6 h-6 overflow-hidden border-2 rounded-full image-fit zoom-in box border-slate-200/70">
                                <img src="{{ asset('assets/images/products/product9-400x400.jpg') }}" alt="Tailwise - Admin Dashboard Template" />
                            </div>
                            <div class="font-medium truncate">
                                8-Cup Coffee Maker
                            </div>
                            <div class="hidden text-slate-500 sm:block">
                                Beauty & Personal Care
                            </div>
                        </a>
                        <a
                            class="flex items-center gap-2.5 rounded-md border border-transparent p-1 hover:border-slate-100 hover:bg-slate-50/80"
                            href="">
                            <div class="w-6 h-6 overflow-hidden border-2 rounded-full image-fit zoom-in box border-slate-200/70">
                                <img src="{{ asset('assets/images/products/product7-400x400.jpg') }}" alt="Tailwise - Admin Dashboard Template" />
                            </div>
                            <div class="font-medium truncate">
                                Wireless Earbuds with Mic
                            </div>
                            <div class="hidden text-slate-500 sm:block">
                                Furniture
                            </div>
                        </a>
                    </div>
                </div> --}}
            </div>
        </div>
    </div>
</div>
