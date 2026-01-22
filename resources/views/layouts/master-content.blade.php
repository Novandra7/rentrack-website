@extends('layouts.app')

@section('customcss')
@endsection

@section('breadcrumb')
	<ol class="text-theme-1 flex items-center text-white/90 dark:text-slate-300">
		<li class="">
			<a href="">App</a>
		</li>
		<li
			class="before:bg-chevron-white dark:before:bg-chevron-white relative ml-5 pl-0.5 before:absolute before:inset-y-0 before:my-auto before:-ml-[1.125rem] before:h-[14px] before:w-[14px] before:rotate-[-90deg] before:transform before:bg-[length:100%] before:content-['']">
			<a href="">Dashboards</a>
		</li>
		<li
			class="before:bg-chevron-white dark:before:bg-chevron-white relative ml-5 pl-0.5 text-white/70 before:absolute before:inset-y-0 before:my-auto before:-ml-[1.125rem] before:h-[14px] before:w-[14px] before:rotate-[-90deg] before:transform before:bg-[length:100%] before:content-['']">
			<a href="">Analytics</a>
		</li>
	</ol>
@endsection

@section('content')
	<div class="grid grid-cols-12 gap-x-6 gap-y-10">
		{{-- your content goes here --}}
	</div>
@endsection

@section('modals')
@endsection

@section('customjs')
@endsection
