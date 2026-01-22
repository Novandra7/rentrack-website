<div class="relative mb-4 mt-7 rounded-[0.6rem] border border-slate-200/80 dark:border-darkmode-400">
    <div class="absolute left-0 px-3 ml-4 -mt-2 text-xs uppercase bg-white text-slate-500">
        <div class="-mt-px">Rental Information</div>
    </div>
    <div class="m-5">
        <div class="relative mb-5 mt-10 h-4 text-xs uppercase text-slate-500/60 before:absolute before:inset-y-0 before:my-auto before:h-px before:w-full before:bg-slate-200/70 before:content-['']">
            <span class="absolute ml-4 flex items-center bg-white px-2.5">
                <i data-tw-merge="" data-lucide="info" class="mr-1.5 h-[15px] w-[15px] stroke-slate-400/70 stroke-[1.7]"></i>
                Vehicle Rent Information
            </span>
        </div>
        <div class="grid gap-4 mt-5 lg:grid-cols-2 xl:grid-cols-2">
            <x-detail title="SPK Number">
                <x-slot name="contentDetail">
                    <div class="text-detail" x-text="detail.spk_number"></div>
                </x-slot>
            </x-detail>
            <x-detail title="User Work Unit">
                <x-slot name="contentDetail">
                    <div class="text-detail" x-text="detail.work_unit_name"></div>
                </x-slot>
            </x-detail>
            <x-detail title="Location">
                <x-slot name="contentDetail">
                    <div class="text-detail" x-html="detail.location+(detail.location_detail ? '<br/>Detail Location : '+detail.location_detail : '')"></div>
                </x-slot>
            </x-detail>
            <x-detail title="Notes">
                <x-slot name="contentDetail">
                    <div class="text-detail" x-html="detail.note"></div>
                </x-slot>
            </x-detail>
            <x-detail title="Start Contract">
                <x-slot name="contentDetail">
                    <div class="text-detail" x-text="moment(detail.start_rent).format('DD MMMM YYYY')"></div>
                </x-slot>
            </x-detail>
            <x-detail title="End Contract">
                <x-slot name="contentDetail">
                    <div class="text-detail" x-text="moment(detail.end_rent).format('DD MMMM YYYY')"></div>
                </x-slot>
            </x-detail>
            <x-detail title="Contract Value">
                <x-slot name="contentDetail">
                    <div class="text-detail" x-text="'Rp ' + new Intl.NumberFormat('id-ID', {
                                style: 'decimal',
                                minimumFractionDigits: 3
                            }).format(detail.rent_price)"></div>
                </x-slot>
            </x-detail>
            <x-detail title="Amount in Words">
                <x-slot name="contentDetail">
                    <div class="italic text-detail" x-text="Terbilang(detail.rent_price)"></div>
                </x-slot>
            </x-detail>
        </div>
        <div class="relative mb-5 mt-10 h-4 text-xs uppercase text-slate-500/60 before:absolute before:inset-y-0 before:my-auto before:h-px before:w-full before:bg-slate-200/70 before:content-['']">
            <span class="absolute ml-4 flex items-center bg-white px-2.5">
                <i data-tw-merge="" data-lucide="info" class="mr-1.5 h-[15px] w-[15px] stroke-slate-400/70 stroke-[1.7]"></i>
                Additional Information About Rent
            </span>
        </div>
        <div class="mx-auto custom-container">
            <div class="custom-grid">
                <template x-for="file in detail.attachment" x-bind:key="file.id">
                    <div class="custom-file-container"
                        x-on:click="modalPreview.previewFile('#modalPreviewFile', true,
                            (file.mime_type ?
                                (
                                    file.mime_type === 'application/pdf' ? 'pdf' :
                                    (
                                        file.mime_type.startsWith('image/') ? 'image' : null)
                                    ) : null
                                )
                        , file.is_external ? file.url_external : window.location.origin+'/filehub/'+file.file_path)">
                        <template x-if="!file.is_external && file.mime_type.startsWith('image/')">
                            <div class="custom-file-frame">
                                <img x-bind:src="file.is_external ? file.url_external : window.location.origin+'/filehub/'+file.file_path" class="custom-file-image" alt="File Image">
                            </div>
                        </template>
                        <template x-if="file.is_external || file.mime_type === 'application/pdf'">
                            <div class="custom-file-frame">
                                <span style="font-size: 18px; font-weight: bold; color: #4b5563;"
                                x-text="file.mime_type === 'application/pdf' ? 'PDF' : 'FILE'"></span>
                            </div>
                        </template>
                        <div class="custom-file-name" x-text="file.file_name ? file.file_name : 'External File'"></div>
                        <div class="mt-1 text-xs text-center truncate text-slate-500" x-text="file.description ? file.description : ''"></div>
                    </div>
                </template>
            </div>
        </div>
    </div>
</div>