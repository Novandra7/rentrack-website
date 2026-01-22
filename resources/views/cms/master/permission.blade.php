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
            <a href="">Manajemen Penguna</a>
        </li>
        <li
            class="relative ml-5 pl-0.5 before:content-[''] before:w-[14px] before:h-[14px] before:bg-chevron-black before:transform before:rotate-[-90deg] before:bg-[length:100%] before:-ml-[1.125rem] before:absolute before:my-auto before:inset-y-0 dark:before:bg-chevron-white text-slate-600 cursor-text dark:text-slate-400">
            <a href="">Data Permission</a>
        </li>
    </ol>
@endsection

@section('content')
	<div @selection-dxgrid.window="selectedData = $event.detail.selectedData">
		<x-card-grid title="Data Permission" subtitle="Kelola Data Permission">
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
								<select data-tw-merge="" aria-label="Default select example" required="required" id="groupPermission"
									class="w-full tom-select" placeholder="Pilih group permission" x-model="form.group">
									<option value="" disabled selected hidden>Pilih group permission</option>
									<optgroup label="Master Data">
										<option value="Fuel Type">Fuel Type</option>
										<option value="Location">Location</option>
										<option value="Vehicle Merk">Vehicle Merk</option>
										<option value="Vehicle Model">Vehicle Model</option>
										<option value="Vehicle Type">Vehicle Type</option>
										<option value="Vehicle">Vehicle</option>
										<option value="Vendor">Vendor</option>
										<option value="Work Unit">Work Unit</option>
									</optgroup>
									<optgroup label="Transaction">
										<option value="Vehicle Rent">Vehicle Rent</option>
									</optgroup>
									<optgroup label="User & Access Control">
										<option value="Permission">Permission</option>
										<option value="Role">Role</option>
										<option value="User">User</option>
									</optgroup>
								</select>
								<x-input id="name" type="text" required="required" x-model="form.name"
									x-on:keyup="formatPermissionName($event)" />
								<x-input id="description" type="textarea" x-model="form.description" />
							</div>
							<div
								class="flex flex-col justify-end gap-4 pt-5 mt-5 border-t border-dashed border-slate-300/70 sm:flex-row sm:items-center">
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
    @vite('resources/js/permission.js')
@endsection