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
            <a href="">Transaction</a>
        </li>
        <li
            class="relative ml-5 pl-0.5 before:content-[''] before:w-[14px] before:h-[14px] before:bg-chevron-black before:transform before:rotate-[-90deg] before:bg-[length:100%] before:-ml-[1.125rem] before:absolute before:my-auto before:inset-y-0 dark:before:bg-chevron-white text-slate-600 cursor-text dark:text-slate-400">
            <a href="">Vehicle Rent</a>
        </li>
    </ol>
@endsection

@section('content')
<div @selection-dxgrid.window="selectedData = $event.detail.selectedData">
    <x-card-grid title="Vehicle Rent" subtitle="Manage vehicle">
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
                    @include('cms.transaction.vehicle_rent.vehicle_rent_form')
                </x-slot>
                <x-slot name="detailContent">
                    @include('cms.transaction.vehicle_rent.vehicle_rent_detail')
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
    @vite('resources/js/vehicle_rent.js')
@endsection
