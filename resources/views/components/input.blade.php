<div class="{{ $parentclass }} block flex-col items-start">
	<div class="flex-1 mb-2 sm:mb-3 sm:text-right xl:mr-5">
		<div class="text-left">
			<div class="flex items-center">
				<div class="font-medium">{{ $title }}</div>
				<div
					class="{{ $required ? 'error-cap' : ($infoText ? 'info-cap' : '') }} dark:bg-darkmode-300 ml-2.5 rounded-md px-2 py-0.5">
					{{ $required ? '* Required' : ($infoText ? $infoText : '') }}
				</div>
			</div>
			<div class="input-form [&.has-error_.form-control]:border-danger mt-3">

				@if ($type == 'password')
					<div class="relative">
						<input data-tw-merge="" :type="!showPass ? 'password' : 'text'"
							class="{{ $inputclass }} dark:disabled:bg-darkmode-800/50 [&[readonly]]:dark:bg-darkmode-800/50 focus:ring-primary focus:border-primary dark:bg-darkmode-800 hover:file:bg-200 block w-full rounded-[0.6rem] border-slate-300/80 px-4 py-3.5 pr-10 text-sm shadow-sm transition duration-200 ease-in-out file:mr-4 file:rounded-l-md file:border-0 file:border-r-[1px] file:border-slate-100/10 file:bg-slate-100 file:px-4 file:py-2 file:text-sm file:font-semibold file:text-slate-500/70 placeholder:text-slate-400/90 focus:border-opacity-40 focus:ring-4 focus:ring-opacity-20 disabled:cursor-not-allowed disabled:bg-slate-100 group-[.input-group]:z-10 group-[.form-inline]:flex-1 group-[.input-group]:rounded-none group-[.input-group]:first:rounded-l group-[.input-group]:last:rounded-r dark:border-transparent dark:placeholder:text-slate-500/80 dark:focus:ring-slate-700 dark:focus:ring-opacity-50 dark:disabled:border-transparent group-[.input-group]:[&:not(:first-child)]:border-l-transparent [&[readonly]]:cursor-not-allowed [&[readonly]]:bg-slate-100 [&[readonly]]:dark:border-transparent [&[type='file']]:border"
							{{ $attributes }} autocomplete="off" id="{{ $id }}" name="{{ $id }}"
							placeholder="{{ $placeholder ? $placeholder : $title }}" {{ $required ? $required : '' }}>
						<div class="absolute inset-y-0 right-0 flex items-center pr-3 mr-3 text-sm leading-5">
							<i x-show="!showPass" x-on:click="showPass = !showPass" data-lucide="eye"
								class="h-5 w-5 cursor-pointer stroke-[1]"></i>
							<i x-show="showPass" x-on:click="showPass = !showPass" data-lucide="eye-off"
								class="h-5 w-5 cursor-pointer stroke-[1]"></i>
						</div>
					</div>
				@elseif ($type == 'checkbox' || $type == 'checkbox-inline' || $type == 'switch' || $type == 'switch-inline')
					<div class="{{ $type == 'checkbox-inline' ? 'flex flex-col mt-2 sm:flex-row' : '' }}">
						@foreach ($dataList as $item)
							@if ($type == 'checkbox' || $type == 'checkbox-inline')
								<div data-tw-merge="" class="flex items-center mt-2">
									<input data-tw-merge="" type="checkbox"
										class="focus:ring-primary dark:bg-darkmode-800 [&[type='radio']]:checked:bg-primary [&[type='radio']]:checked:border-primary [&[type='checkbox']]:checked:bg-primary [&[type='checkbox']]:checked:border-primary [&:disabled:not(:checked)]:dark:bg-darkmode-800/50 [&:disabled:checked]:dark:bg-darkmode-800/50 form-control cursor-pointer rounded border-slate-200 shadow-sm transition-all duration-100 ease-in-out focus:ring-4 focus:ring-opacity-20 focus:ring-offset-0 dark:border-transparent dark:focus:ring-slate-700 dark:focus:ring-opacity-50 [&:disabled:checked]:cursor-not-allowed [&:disabled:checked]:opacity-70 [&:disabled:not(:checked)]:cursor-not-allowed [&:disabled:not(:checked)]:bg-slate-100 [&[type='checkbox']]:checked:border-opacity-10 [&[type='radio']]:checked:border-opacity-10"
										{{ $attributes }} id="ckb-{{ $item->id }}" name="ckb-{{ $item->id }}"
										value="{{ $item->value }}">
									<label data-tw-merge="" for="ckb-{{ $item->id }}" class="ml-2 cursor-pointer">{{ $item->text }}</label>
								</div>
							@else
								<div data-tw-merge="" class="flex items-center">
									<input data-tw-merge="" type="checkbox"
										class="focus:ring-primary dark:bg-darkmode-800 [&[type='radio']]:checked:bg-primary [&[type='radio']]:checked:border-primary [&[type='checkbox']]:checked:bg-primary [&[type='checkbox']]:checked:border-primary [&:disabled:not(:checked)]:dark:bg-darkmode-800/50 [&:disabled:checked]:dark:bg-darkmode-800/50 before:dark:bg-darkmode-600 checked:bg-primary checked:border-primary form-control relative h-[24px] w-[38px] cursor-pointer rounded-full border-slate-200 p-px shadow-sm transition-all duration-100 ease-in-out before:absolute before:inset-y-0 before:my-auto before:h-[20px] before:w-[20px] before:rounded-full before:shadow-[1px_1px_3px_rgba(0,0,0,0.25)] before:transition-[margin-left] before:duration-200 before:ease-in-out checked:bg-none before:checked:ml-[14px] before:checked:bg-white focus:ring-4 focus:ring-opacity-20 focus:ring-offset-0 dark:border-transparent dark:focus:ring-slate-700 dark:focus:ring-opacity-50 [&:disabled:checked]:cursor-not-allowed [&:disabled:checked]:opacity-70 [&:disabled:not(:checked)]:cursor-not-allowed [&:disabled:not(:checked)]:bg-slate-100 [&[type='checkbox']]:checked:border-opacity-10 [&[type='radio']]:checked:border-opacity-10"
										{{ $attributes }} name="swc-{{ $item->id }}" value="{{ $item->value }}">
									<label data-tw-merge="" for="swc-{{ $item->id }}" class="ml-2 cursor-pointer">{{ $item->text }}</label>
								</div>
							@endif
						@endforeach
					</div>
				@elseif ($type == 'date' || $type == 'date-range')
					<input data-tw-merge="" type="text" {{ $type == 'date' ? 'data-single-mode="false"' : '' }}
						class="dark:disabled:bg-darkmode-800/50 [&[readonly]]:dark:bg-darkmode-800/50 focus:ring-primary focus:border-primary dark:bg-darkmode-800 hover:file:bg-200 form-control datepicker {{ $inputclass }} w-full rounded-md border-slate-200 text-sm shadow-sm transition duration-200 ease-in-out file:mr-4 file:rounded-l-md file:border-0 file:border-r-[1px] file:border-slate-100/10 file:bg-slate-100 file:px-4 file:py-2 file:text-sm file:font-semibold file:text-slate-500/70 placeholder:text-slate-400/90 focus:border-opacity-40 focus:ring-4 focus:ring-opacity-20 disabled:cursor-not-allowed disabled:bg-slate-100 group-[.input-group]:z-10 group-[.form-inline]:flex-1 group-[.input-group]:rounded-none group-[.input-group]:first:rounded-l group-[.input-group]:last:rounded-r dark:border-transparent dark:placeholder:text-slate-500/80 dark:focus:ring-slate-700 dark:focus:ring-opacity-50 dark:disabled:border-transparent group-[.input-group]:[&:not(:first-child)]:border-l-transparent [&[readonly]]:cursor-not-allowed [&[readonly]]:bg-slate-100 [&[readonly]]:dark:border-transparent [&[type='file']]:border"
						{{ $attributes }} autocomplete="off" id="{{ $id }}" name="{{ $id }}"
						placeholder="{{ $placeholder ? $placeholder : $title }}" {{ $required ? $required : '' }}>
				@elseif ($type == 'textarea')
					<textarea placeholder="Type a message..."
					 class="dark:disabled:bg-darkmode-800/50 [&amp;[readonly]]:bg-slate-100 [&amp;[readonly]]:cursor-not-allowed [&amp;[readonly]]:dark:bg-darkmode-800/50 [&amp;[readonly]]:dark:border-transparent focus:ring-primary focus:border-primary dark:bg-darkmode-800 group-[.input-group]:[&amp;:not(:first-child)]:border-l-transparent {{ $inputclass }} -mb-1.5 w-full rounded-xl border-slate-200 text-sm shadow-sm transition duration-200 ease-in-out placeholder:text-slate-400/90 focus:border-opacity-40 focus:ring-4 focus:ring-opacity-20 disabled:cursor-not-allowed disabled:bg-slate-100 group-[.input-group]:z-10 group-[.form-inline]:flex-1 group-[.input-group]:rounded-none group-[.input-group]:first:rounded-l group-[.input-group]:last:rounded-r dark:border-transparent dark:placeholder:text-slate-500/80 dark:focus:ring-slate-700 dark:focus:ring-opacity-50 dark:disabled:border-transparent"
					 {{ $attributes }} autocomplete="off" id="{{ $id }}" name="{{ $id }}"
					 placeholder="{{ $placeholder ? $placeholder : $title }}"></textarea>
				@elseif ($type == 'div')
					<div id="{{ $id }}"></div>
				@elseif ($type == 'tom-select')
					<select class="w-full tom-select" id="{{ $id }}" name="{{ $id }}"
						data-placeholder="{{ $placeholder ? $placeholder : $title }}" {{ $attributes }}></select>
				@else
					<input data-tw-merge=""
						class="dark:disabled:bg-darkmode-800/50 [&[readonly]]:dark:bg-darkmode-800/50 focus:ring-primary focus:border-primary dark:bg-darkmode-800 hover:file:bg-200 form-control {{ $inputclass }} w-full rounded-md border-slate-200 text-sm shadow-sm transition duration-200 ease-in-out file:mr-4 file:rounded-l-md file:border-0 file:border-r-[1px] file:border-slate-100/10 file:bg-slate-100 file:px-4 file:py-2 file:text-sm file:font-semibold file:text-slate-500/70 placeholder:text-slate-400/90 focus:border-opacity-40 focus:ring-4 focus:ring-opacity-20 disabled:cursor-not-allowed disabled:bg-slate-100 group-[.input-group]:z-10 group-[.form-inline]:flex-1 group-[.input-group]:rounded-none group-[.input-group]:first:rounded-l group-[.input-group]:last:rounded-r dark:border-transparent dark:placeholder:text-slate-500/80 dark:focus:ring-slate-700 dark:focus:ring-opacity-50 dark:disabled:border-transparent group-[.input-group]:[&:not(:first-child)]:border-l-transparent [&[readonly]]:cursor-not-allowed [&[readonly]]:bg-slate-100 [&[readonly]]:dark:border-transparent [&[type='file']]:border"
						{{ $attributes }} autocomplete="off" id="{{ $id }}" name="{{ $id }}"
						type="{{ $type ? $type : 'search' }}" placeholder="{{ $placeholder ? $placeholder : $title }}"
						{{ $required ? $required : '' }} {{ $accept ? 'accept="{$accept}"' : '' }}>
				@endif
			</div>
			<div class="mt-1.5 text-xs leading-relaxed text-slate-500/80 xl:mt-3">
				{{ $helperText ? $helperText : '' }}
			</div>
		</div>
	</div>
</div>
