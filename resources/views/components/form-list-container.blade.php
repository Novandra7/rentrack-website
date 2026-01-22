@php
    $isDetailActive = request()->query('vid') ? true : false;
@endphp

<div>
    {{ $buttonActionTop }}
    <div class="preview relative [&.hide]:overflow-hidden [&.hide]:h-0">
        <div>
            <ul data-tw-merge="" role="tablist" class="p-0.5 border bg-slate-50/70 border-slate-200/70 rounded-lg dark:border-darkmode-400 w-full flex" style="display: none;">
                <li id="list-content-tab" data-tw-merge="" role="presentation" class="flex-1 focus-visible:outline-none">
                    <button x-ref="buttonA" data-tw-merge="" data-tw-target="#list-content" role="tab" class="cursor-pointer block appearance-none px-3 border border-transparent text-slate-600 transition-colors dark:text-slate-400 [&.active]:text-slate-700 rounded-md py-1.5 dark:border-transparent [&.active]:border [&.active]:shadow-sm [&.active]:font-medium [&.active]:border-slate-200 [&.active]:bg-white [&.active]:dark:text-slate-300 [&.active]:dark:bg-darkmode-400 [&.active]:dark:border-darkmode-400 w-full" {{ !$isDetailActive ? 'active' : '' }}>List Data</button>
                </li>
                <li id="form-content-tab" data-tw-merge="" role="presentation" class="flex-1 focus-visible:outline-none">
                    <button x-ref="buttonB" data-tw-merge="" data-tw-target="#form-content" role="tab" class="cursor-pointer block appearance-none px-3 border border-transparent text-slate-600 transition-colors dark:text-slate-400 [&.active]:text-slate-700 rounded-md py-1.5 dark:border-transparent [&.active]:border [&.active]:shadow-sm [&.active]:font-medium [&.active]:border-slate-200 [&.active]:bg-white [&.active]:dark:text-slate-300 [&.active]:dark:bg-darkmode-400 [&.active]:dark:border-darkmode-400 w-full">Form Data</button>
                </li>
                <li id="detail-content-tab" data-tw-merge="" role="presentation" class="flex-1 focus-visible:outline-none">
                    <button x-ref="buttonC" data-tw-merge="" data-tw-target="#detail-content" role="tab" class="cursor-pointer block appearance-none px-3 border border-transparent text-slate-600 transition-colors dark:text-slate-400 [&.active]:text-slate-700 rounded-md py-1.5 dark:border-transparent [&.active]:border [&.active]:shadow-sm [&.active]:font-medium [&.active]:border-slate-200 [&.active]:bg-white [&.active]:dark:text-slate-300 [&.active]:dark:bg-darkmode-400 [&.active]:dark:border-darkmode-400 w-full {{ $isDetailActive ? 'active' : '' }}">Detail Data</button>
                </li>
            </ul>
            <div class="mt-5 tab-content">
                <div data-transition="" data-selector=".active" data-enter="transition-[visibility,opacity] ease-linear duration-150" data-enter-from="!p-0 !h-0 overflow-hidden invisible opacity-0" data-enter-to="visible opacity-100" data-leave="transition-[visibility,opacity] ease-linear duration-150" data-leave-from="visible opacity-100" data-leave-to="!p-0 !h-0 overflow-hidden invisible opacity-0" id="list-content" role="tabpanel" aria-labelledby="list-content-tab" class="leading-relaxed tab-pane {{ !$isDetailActive ? 'active' : '' }}">
                    {{ $listContent}}
                </div>
                <div data-transition="" data-selector=".active" data-enter="transition-[visibility,opacity] ease-linear duration-150" data-enter-from="!p-0 !h-0 overflow-hidden invisible opacity-0" data-enter-to="visible opacity-100" data-leave="transition-[visibility,opacity] ease-linear duration-150" data-leave-from="visible opacity-100" data-leave-to="!p-0 !h-0 overflow-hidden invisible opacity-0" id="form-content" role="tabpanel" aria-labelledby="form-content-tab" class="leading-relaxed tab-pane">
                    {{ $formContent }}
                </div>
                <div data-transition="" data-selector=".active" data-enter="transition-[visibility,opacity] ease-linear duration-150" data-enter-from="!p-0 !h-0 overflow-hidden invisible opacity-0" data-enter-to="visible opacity-100" data-leave="transition-[visibility,opacity] ease-linear duration-150" data-leave-from="visible opacity-100" data-leave-to="!p-0 !h-0 overflow-hidden invisible opacity-0" id="detail-content" role="tabpanel" aria-labelledby="detail-content-tab" class="leading-relaxed tab-pane {{ $isDetailActive ? 'active' : '' }}">
                    {{ $detailContent }}
                </div>
            </div>
        </div>
    </div>
</div>


@push('scripts-component')
@endpush
