<div>
    <div class="grid grid-cols-12 gap-x-6 gap-y-10">
		<div class="col-span-12">
			<div class="mt-3.5 grid grid-cols-12 gap-x-6 gap-y-7 lg:gap-y-10 xl:grid-cols-10">
				<div class="relative flex flex-col col-span-12 gap-y-7 lg:col-span-12 xl:col-span-12">
					<div class="flex flex-col p-5 box">
						<div class="preview-component">
							<div class="flex flex-col pb-5 mb-5 border-b border-dashed border-slate-300/70 sm:flex-row gap-x-4 sm:items-left">
                                <div class="sm:flex-column">
                                    <div class="text-[0.94rem] font-medium">{{ $title }}</div>
                                    <div class="text-xs !text-gray-100">
                                        {{ $subtitle }}
                                    </div>
                                </div>
                                {{ $toolbar ? $toolbar : '' }}
							</div>
							<div>
                                {{ $cardContent }}
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>
