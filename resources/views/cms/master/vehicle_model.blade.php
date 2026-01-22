@extends('layouts.app')

@section('customcss')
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
            <a href="">Vehicle Model</a>
        </li>
    </ol>
@endsection

@section('content')
<div @selection-dxgrid.window="selectedData = $event.detail.selectedData">
    <x-card-grid title="Vehicle Model" subtitle="Manage merk of vehicles">
        <x-slot name="cardContent">
            <x-form-list-container x-ref="formListContainerComponent">
                <x-slot name="buttonActionTop">
                    <x-button-grid-action gridrefresh="gridContainer" buttonList="add,back" />
                    <x-button-grid-action gridrefresh="gridContainer" buttonList="delete-multiple" x-on:click="deleteData()" />
                    <x-button-grid-action gridrefresh="gridContainer" buttonList="refresh" />
                </x-slot>
                <x-slot name="listContent">
                    <div class="overflow-auto">
                        <div id="gridContainer"></div>
                    </div>
                </x-slot>
                <x-slot name="formContent">

                    <form x-ref="formData" @submit.prevent="submitForm($event, 'store')" novalidate="true">
                        <div class="grid gap-4 mt-10 lg:grid-cols-1 xl:grid-cols-1">
                            <x-input id="vehicle_merk_id" type="tom-select" required="required" placeholder="Please select vehicle merk" x-model="form.vehicle_merk_id"/>
                            <x-input id="vehicle_model" type="text" required="required" x-model="form.vehicle_model"/>
                        </div>
                        <div class="flex flex-col justify-end gap-4 pt-5 mt-5 border-t border-dashed border-slate-300/70 sm:flex-row sm:items-center">
                            <x-button-grid-action buttonList="cancel-form" />
                            <x-button-grid-action buttonList="submit-form" type="submit" />
                        </div>
                    </form>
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
    @vite('resources/js/vehicle_model.js')
@endsection
