<div class="flex-col items-start block">
    <div class="flex-1 mb-2 sm:mb-3 xl:mr-5 sm:text-right">
        <div class="text-left">
            <div class="flex items-center">
                <div class="font-medium text-slate-400">{{ $title }}</div>
                <div class="ml-2.5 rounded-md {{ $infoText ? 'info-cap' : '' }} px-2 py-0.5  dark:bg-darkmode-300">
                    {{ $infoText ? $infoText : '' }}
                </div>
            </div>
            <div class="mt-3 input-form [&.has-error_.form-control]:border-danger">
                {{ $contentDetail }}
            </div>
            <div class="mt-1.5 text-xs leading-relaxed text-slate-500/80 xl:mt-3">
                {{ $helperText ? $helperText : '' }}
            </div>
        </div>
    </div>
</div>
