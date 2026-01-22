@extends('layouts.app')

@section('customcss')
<style>
    [x-cloak] { display: none !important; }
</style>
@endsection

<div>

@section('breadcrumb')
    <ol class="flex items-center text-theme-1 dark:text-slate-300">
        <li class="">
            <a href="{{ route('app.home') }}">App</a>
        </li>
        <li
            class="relative ml-5 pl-0.5 before:content-[''] before:w-[14px] before:h-[14px] before:bg-chevron-black before:transform before:rotate-[-90deg] before:bg-[length:100%] before:-ml-[1.125rem] before:absolute before:my-auto before:inset-y-0 dark:before:bg-chevron-white">
            <a href="">Master</a>
        </li>
        <li
            class="relative ml-5 pl-0.5 before:content-[''] before:w-[14px] before:h-[14px] before:bg-chevron-black before:transform before:rotate-[-90deg] before:bg-[length:100%] before:-ml-[1.125rem] before:absolute before:my-auto before:inset-y-0 dark:before:bg-chevron-white text-slate-600 cursor-text dark:text-slate-400">
            <a href="">Vehicle</a>
        </li>
    </ol>
@endsection

@section('content')
<div @selection-dxgrid.window="selectedData = $event.detail.selectedData">
    <x-card-grid title="Vehicle" subtitle="Manage vehicle">
        <x-slot name="cardContent">
            <x-form-list-container x-ref="formListContainerComponent">
                <x-slot name="buttonActionTop">
                    <x-button-grid-action gridrefresh="gridContainer" buttonList="add,back"  classComponent="mt-2"/>
                    <x-button-grid-action gridrefresh="gridContainer" buttonList="delete-multiple" classComponent="mt-2" x-on:click="deleteData()" />
                    <x-button-grid-action gridrefresh="gridContainer" buttonList="refresh"  classComponent="mt-2"/>
                </x-slot>
                <x-slot name="listContent">
                    <div class="overflow-auto">
                        <div id="gridContainer"></div>
                    </div>
                </x-slot>
                <x-slot name="formContent">
                    <form x-ref="formData" @submit.prevent="submitForm($event, 'store')" novalidate="true">
                        <div class="relative mb-5 mt-10 h-4 text-xs uppercase text-slate-500/60 before:absolute before:inset-y-0 before:my-auto before:h-px before:w-full before:bg-slate-200/70 before:content-['']">
                            <span class="absolute ml-4 flex items-center bg-white px-2.5">
                                <i data-tw-merge="" data-lucide="info" class="mr-1.5 h-[15px] w-[15px] stroke-slate-400/70 stroke-[1.7]"></i>
                                Vehicle Information
                            </span>
                        </div>
                        <div class="grid gap-4 mt-5 lg:grid-cols-2 xl:grid-cols-2">
                            <x-input id="fuel_type_id" title="Fuel Type" type="tom-select" required="required" placeholder="Please select fuel type" x-model="form.fuel_type_id"/>
                            <x-input id="vehicle_type_id" title="Vehicle Type" type="tom-select" required="required" placeholder="Please select vehicle type" x-model="form.vehicle_type_id"/>
                            <x-input id="vehicle_model_id" title="Vehicle Model" type="tom-select" required="required" placeholder="Please select vehicle model" x-model="form.vehicle_model_id"/>
                            <x-input id="vendor_id" title="Vendor" type="tom-select" required="required" placeholder="Please select vendor" x-model="form.vendor_id"/>
                            <x-input id="manufacture_year" type="text" required="required" x-model="form.manufacture_year"/>
                            <x-input id="license_plate" type="text" required="required" x-model="form.license_plate"/>
                            <x-input id="vehicle_company_number" type="text" required="required" x-model="form.vehicle_company_number"/>
                        </div>
                        <div class="relative mb-5 mt-10 h-4 text-xs uppercase text-slate-500/60 before:absolute before:inset-y-0 before:my-auto before:h-px before:w-full before:bg-slate-200/70 before:content-['']">
                            <span class="absolute ml-4 flex items-center bg-white px-2.5">
                                <i data-tw-merge="" data-lucide="paperclip" class="mr-1.5 h-[15px] w-[15px] stroke-slate-400/70 stroke-[1.7]"></i>
                                Additional Information
                            </span>
                        </div>

                        <div class="max-w-3xl p-6 mx-auto bg-white rounded-lg">
                            <!-- Dropzone Area -->
                            <div class="flex flex-col items-center justify-center mb-6">
                                <div
                                    class="w-full p-5 text-center border-2 border-gray-300 border-dashed rounded-lg cursor-pointer bg-slate-50"
                                    @dragover.prevent
                                    x-on:drop="handleDropFile($event)"
                                    x-on:click="$refs.fileInput.click()"
                                >
                                    <div class="flex justify-center">
                                        <i data-tw-merge="" data-lucide="file-plus-2" class="mr-1.5 h-[50px] w-[50px] stroke-slate-400/70 stroke-[1.7]"></i>
                                    </div>
                                    <p class="mt-2 text-gray-600">Drag & Drop file here</p>
                                    <p class="text-sm text-gray-500">or click to choose file</p>
                                    <input type="file" multiple class="hidden" x-ref="fileInput" x-on:change="handleFileUpload">
                                </div>
                                <p class="my-3">OR</p>
                                <button type="button" data-tw-merge="" class="transition duration-200 border shadow-sm inline-flex items-center justify-center py-2 px-3 font-medium cursor-pointer focus:ring-4 focus:ring-primary focus:ring-opacity-20 focus-visible:outline-none dark:focus:ring-slate-700 dark:focus:ring-opacity-50 [&:not(button)]:text-center disabled:opacity-70 disabled:cursor-not-allowed bg-primary border-primary bg-opacity-20 border-opacity-5 text-primary dark:border-opacity-100 dark:bg-opacity-20 dark:border-primary [&:hover:not(:disabled)]:bg-opacity-10 [&:hover:not(:disabled)]:border-opacity-10 [&:hover:not(:disabled)]:dark:border-opacity-60 rounded-full w-56"
                                x-on:click="addFiles(null)">
                                    <i data-tw-merge="" data-lucide="book-up" class="mr-1.5 h-[15px] w-[15px] fill-primary/10 stroke-[1.7]"></i>
                                    Add External File
                                </button>
                            </div>

                            <!-- List Preview File -->
                            <div class="mt-4 space-y-2" x-cloak x-show="form.files.length > 0">
                                <template x-for="(file, index) in form.files" :key="index">
                                    <div class="flex items-end gap-3 mb-5 bg-gray-100 rounded-lg">
                                        <!-- Thumbnail -->
                                        <template x-if="file.type ? file.type.startsWith('image/') : false">
                                            <img x-bind:src="file.url" class="object-cover w-12 h-12 mr-3 rounded-md cursor-pointer"
                                            x-on:click="modalPreview.previewFile('#modalPreviewFile', true, 'image', file.url)">
                                        </template>
                                        <template x-if="file.type ? file.type === 'application/pdf' || (file.type != 'application/pdf' && !file.type.startsWith('image/')) : true">
                                            <div class="items-center justify-center hidden w-12 h-12 mr-3 rounded-md cursor-pointer sm:flex"
                                            x-on:click="modalPreview.previewFile('#modalPreviewFile', true, (file.type ? (file.type === 'application/pdf' ? 'pdf' : null) : null), file.url)">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" data-lucide="file-text" class="lucide lucide-file-text mr-1.5 h-[50px] w-[50px] fill-primary/10 stroke-[1.7]">
                                                    <path d="M14.5 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7.5L14.5 2z"></path>
                                                    <polyline points="14 2 14 8 20 8"></polyline>
                                                    <line x1="16" x2="8" y1="13" y2="13"></line>
                                                    <line x1="16" x2="8" y1="17" y2="17"></line>
                                                    <line x1="10" x2="8" y1="9" y2="9"></line>
                                                </svg>
                                            </div>
                                        </template>

                                        <!-- Nama File dan Input Deskripsi -->
                                        <div class="flex-1">
                                            <p class="text-sm font-medium truncate cursor-pointer" x-text="file.isExternal ? 'External File '+ (index+1) : (file.file ? file.file.name : file.name)"
                                            x-on:click="
                                            modalPreview.previewFile('#modalPreviewFile', true,
                                                (file.type ? (file.type === 'application/pdf' ? 'pdf'
                                                : (file.type.startsWith('image/') ? 'image' : null)) : null)
                                            , file.url)">
                                            </p>
                                            <template x-if="file.isExternal">
                                                <input type="text" x-model="file.url" class="disabled:bg-slate-100 disabled:cursor-not-allowed dark:disabled:bg-darkmode-800/50 dark:disabled:border-transparent [&[readonly]]:bg-slate-100 [&[readonly]]:cursor-not-allowed [&[readonly]]:dark:bg-darkmode-800/50 [&[readonly]]:dark:border-transparent transition duration-200 ease-in-out w-full text-sm border-slate-200 shadow-sm rounded-md placeholder:text-slate-400/90 focus:ring-4 focus:ring-primary focus:ring-opacity-20 focus:border-primary focus:border-opacity-40 dark:bg-darkmode-800 dark:border-transparent dark:focus:ring-slate-700 dark:focus:ring-opacity-50 dark:placeholder:text-slate-500/80 [&[type='file']]:border file:mr-4 file:py-2 file:px-4 file:rounded-l-md file:border-0 file:border-r-[1px] file:border-slate-100/10 file:text-sm file:font-semibold file:bg-slate-100 file:text-slate-500/70 hover:file:bg-200 group-[.form-inline]:flex-1 group-[.input-group]:rounded-none group-[.input-group]:[&:not(:first-child)]:border-l-transparent group-[.input-group]:first:rounded-l group-[.input-group]:last:rounded-r group-[.input-group]:z-10 form-control mt-1" placeholder="URL File...">
                                            </template>
                                            <input type="text" x-model="file.description" class="disabled:bg-slate-100 disabled:cursor-not-allowed dark:disabled:bg-darkmode-800/50 dark:disabled:border-transparent [&[readonly]]:bg-slate-100 [&[readonly]]:cursor-not-allowed [&[readonly]]:dark:bg-darkmode-800/50 [&[readonly]]:dark:border-transparent transition duration-200 ease-in-out w-full text-sm border-slate-200 shadow-sm rounded-md placeholder:text-slate-400/90 focus:ring-4 focus:ring-primary focus:ring-opacity-20 focus:border-primary focus:border-opacity-40 dark:bg-darkmode-800 dark:border-transparent dark:focus:ring-slate-700 dark:focus:ring-opacity-50 dark:placeholder:text-slate-500/80 [&[type='file']]:border file:mr-4 file:py-2 file:px-4 file:rounded-l-md file:border-0 file:border-r-[1px] file:border-slate-100/10 file:text-sm file:font-semibold file:bg-slate-100 file:text-slate-500/70 hover:file:bg-200 group-[.form-inline]:flex-1 group-[.input-group]:rounded-none group-[.input-group]:[&:not(:first-child)]:border-l-transparent group-[.input-group]:first:rounded-l group-[.input-group]:last:rounded-r group-[.input-group]:z-10 form-control mt-1" placeholder="Add caption...">
                                        </div>

                                        <!-- Tombol Hapus -->
                                        <button class="transition duration-200 border shadow-sm items-center justify-center py-2 px-3 rounded-md font-medium cursor-pointer focus:ring-4 focus:ring-primary focus:ring-opacity-20 focus-visible:outline-none dark:focus:ring-slate-700 dark:focus:ring-opacity-50 [&amp;:hover:not(:disabled)]:bg-opacity-90 [&amp;:hover:not(:disabled)]:border-opacity-90 [&amp;:not(button)]:text-center disabled:opacity-70 disabled:cursor-not-allowed border-danger text-danger dark:border-danger [&amp;:hover:not(:disabled)]:bg-danger/10"
                                        x-on:click="removeFile(index)">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" data-lucide="x" class="lucide lucide-x h-[20px] w-[20px] stroke-red-400/70 stroke-[1.7]"><path d="M18 6 6 18"></path><path d="m6 6 12 12"></path></svg>
                                        </button>
                                    </div>
                                </template>
                            </div>
                        </div>

                        <div class="flex flex-col justify-end gap-4 pt-5 mt-5 border-t border-dashed border-slate-300/70 sm:flex-row sm:items-center">
                            <x-button-grid-action buttonList="cancel-form" />
                            <x-button-grid-action buttonList="submit-form" type="submit" />
                        </div>
                    </form>
                </x-slot>
                <x-slot name="detailContent">
                    @include('cms.transaction.vehicle_rent.vehicle_detail')
                </x-slot>
            </x-form-list-container>
        </x-slot>
    </x-card-grid>
</div>
@endsection


@section('modals')
@endsection

</div>

@section('customjs')
    @vite('resources/assets/package_manager/pkgmgr-devextreme.js')
    @vite('resources/js/vehicle.js')
@endsection