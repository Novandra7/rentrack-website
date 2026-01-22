@php
    $buttonSelected = explode(',', $buttonList);
@endphp
@if (in_array('add', $buttonSelected))
    <button data-tw-merge="" class="transition duration-200 border shadow-sm inline-flex items-center justify-center py-2 px-3 font-normal cursor-pointer focus:ring-4 focus:ring-primary focus:ring-opacity-20 focus-visible:outline-none dark:focus:ring-slate-700 dark:focus:ring-opacity-50 [&:not(button)]:text-center disabled:opacity-70 disabled:cursor-not-allowed bg-primary border-primary bg-opacity-20 border-opacity-5 text-primary dark:border-opacity-100 dark:bg-opacity-20 dark:border-primary [&:hover:not(:disabled)]:bg-opacity-10 [&:hover:not(:disabled)]:border-opacity-10 [&:hover:not(:disabled)]:dark:border-opacity-60 rounded-md w-24 {{ $classComponent}}"
    {{ $attributes }}
    x-show="isListShown"
    x-on:click="toggleView"
    x-bind:disabled="isSave || isAllDisabled"><i data-tw-merge="" data-lucide="plus" class="stroke-[1] mr-2 h-4 w-4"></i>
        Add 
    </button>
@endif
@if (in_array('delete-multiple', $buttonSelected))
    <button data-tw-merge="" class="transition duration-200 border shadow-sm inline-flex items-center justify-center py-2 px-3 font-normal cursor-pointer focus:ring-4 focus:ring-primary focus:ring-opacity-20 focus-visible:outline-none dark:focus:ring-slate-700 dark:focus:ring-opacity-50 [&:not(button)]:text-center disabled:opacity-70 disabled:cursor-not-allowed bg-primary border-primary bg-opacity-20 border-opacity-5 text-primary dark:border-opacity-100 dark:bg-opacity-20 dark:border-primary [&:hover:not(:disabled)]:bg-opacity-10 [&:hover:not(:disabled)]:border-opacity-10 [&:hover:not(:disabled)]:dark:border-opacity-60 rounded-md  {{ $classComponent}}"
    {{ $attributes }}
    id="{{ $gridTarget.'DeleteMultiple' }}"
    x-show="isListShown"
    x-on:click="toggleView"
    x-bind:disabled="isSave || isAllDisabled || selectedData.length <= 0"><i data-tw-merge="" data-lucide="x" class="stroke-[1] mr-2 h-4 w-4"></i>
        Delete Multiple <span x-show="selectedData.length > 0" class="px-2 py-0.3 ml-3 rounded-full badge-selected"><span x-text="selectedData.length"></span></span>
    </button>
@endif
@if (in_array('back', $buttonSelected))
    <button data-tw-merge="" class="transition duration-200 border shadow-sm inline-flex items-center justify-center py-2 px-3 font-normal cursor-pointer focus:ring-4 focus:ring-primary focus:ring-opacity-20 focus-visible:outline-none dark:focus:ring-slate-700 dark:focus:ring-opacity-50 [&:not(button)]:text-center disabled:opacity-70 disabled:cursor-not-allowed bg-primary border-primary bg-opacity-20 border-opacity-5 text-primary dark:border-opacity-100 dark:bg-opacity-20 dark:border-primary [&:hover:not(:disabled)]:bg-opacity-10 [&:hover:not(:disabled)]:border-opacity-10 [&:hover:not(:disabled)]:dark:border-opacity-60 rounded-md w-24  {{ $classComponent}}"
    {{ $attributes }}
    x-show="!isListShown"
    x-on:click="toggleView"
    x-bind:disabled="isSave || isAllDisabled"><i data-tw-merge="" data-lucide="chevron-left" class="stroke-[1] mr-2 h-4 w-4"></i>
        Back
    </button>
@endif
@if (in_array('refresh', $buttonSelected))
    <button data-tw-merge="" class="transition duration-200 border shadow-sm inline-flex items-center justify-center py-2.5 px-3 font-normal cursor-pointer focus:ring-4 focus:ring-primary focus:ring-opacity-20 focus-visible:outline-none dark:focus:ring-slate-700 dark:focus:ring-opacity-50 [&:not(button)]:text-center disabled:opacity-70 disabled:cursor-not-allowed bg-primary border-primary bg-opacity-20 border-opacity-5 text-primary dark:border-opacity-100 dark:bg-opacity-20 dark:border-primary [&:hover:not(:disabled)]:bg-opacity-10 [&:hover:not(:disabled)]:border-opacity-10 [&:hover:not(:disabled)]:dark:border-opacity-60 rounded-md w-10 {{ $gridTarget.'Refresh' }}  {{ $classComponent}}"
    {{ $attributes }}
    x-show="isListShown"
    x-bind:disabled="isSave || isAllDisabled"><i data-tw-merge="" data-lucide="refresh-ccw" class="font-semibold stroke-[1] h-4 w-4"></i>
    </button>
@endif
@if (in_array('cancel-form', $buttonSelected))
    <button data-tw-merge="" class="transition duration-200 border shadow-sm inline-flex items-center justify-center py-2 px-3 font-medium cursor-pointer focus:ring-4 focus:ring-primary focus:ring-opacity-20 focus-visible:outline-none dark:focus:ring-slate-700 dark:focus:ring-opacity-50 [&:hover:not(:disabled)]:border-opacity-90 [&:not(button)]:text-center disabled:opacity-70 disabled:cursor-not-allowed bg-slate-300 border-secondary bg-opacity-20 text-slate-500 dark:bg-darkmode-100/20 dark:border-darkmode-100/30 dark:text-slate-300 [&:hover:not(:disabled)]:bg-opacity-10 [&:hover:not(:disabled)]:dark:bg-darkmode-100/10 [&:hover:not(:disabled)]:dark:border-darkmode-100/20 rounded-md  {{ $classComponent}}"
    {{ $attributes }}
    type="button"
    x-on:click="toggleView"
    x-bind:disabled="isSave || isAllDisabled">Cancel</button>
    </button>
@endif
@if (in_array('submit-form', $buttonSelected))
    <button data-tw-merge="" class="transition duration-200 border shadow-sm inline-flex items-center justify-center py-2 px-3 rounded-md font-medium cursor-pointer focus:ring-4 focus:ring-primary focus:ring-opacity-20 focus-visible:outline-none dark:focus:ring-slate-700 dark:focus:ring-opacity-50 [&:hover:not(:disabled)]:bg-opacity-90 [&:hover:not(:disabled)]:border-opacity-90 [&:not(button)]:text-center disabled:opacity-70 disabled:cursor-not-allowed bg-primary border-primary text-white dark:border-primary  {{ $classComponent}}"
    {{ $attributes }}
    type="{{ $type }}"
    x-bind:disabled="isSave">
        <span x-show="!isSave">Save</span>
        <span x-show="isSave">Saving</span>
        <span class="w-4 h-4 ml-2" x-show="isSave">
            <svg class="w-full h-full" width="25" viewBox="-2 -2 42 42" xmlns="http://www.w3.org/2000/svg" stroke="white">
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
@endif
