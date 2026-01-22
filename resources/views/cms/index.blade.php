@extends('layouts.app')

@section('customcss')
@endsection

@section('breadcrumb')
  <ol class="flex items-center text-theme-1 dark:text-slate-300">
        <li class="">
            <a href="">App</a>
        </li>
        <li class="relative ml-5 pl-0.5 before:content-[''] before:w-[14px] before:h-[14px] before:bg-chevron-black before:transform before:rotate-[-90deg] before:bg-[length:100%] before:-ml-[1.125rem] before:absolute before:my-auto before:inset-y-0 dark:before:bg-chevron-white">
            <a href="">Dashboards</a>
        </li>
        <li class="relative ml-5 pl-0.5 before:content-[''] before:w-[14px] before:h-[14px] before:bg-chevron-black before:transform before:rotate-[-90deg] before:bg-[length:100%] before:-ml-[1.125rem] before:absolute before:my-auto before:inset-y-0 dark:before:bg-chevron-white text-slate-600 cursor-text dark:text-slate-400">
            <a href="">Analytics</a>
        </li>
    </ol>
@endsection

@section('content')
    <div class="grid grid-cols-12 gap-x-6 gap-y-10">
        <div class="col-span-12 md:col-span-12 lg:col-span-3">
            <div>
                <div class="flex flex-col gap-y-3 md:h-10 md:flex-row md:items-center">
                    <div class="text-base font-medium xl:group-[.mode--light]:text-white">
                        Locale Weather
                    </div>
                </div>
                <div class=" mt-3.5 p-5 box box--stacked">
                    <div class="relative">
                        <!-- Background Image -->
                        <div class="h-48 overflow-hidden rounded-lg image-fit before:absolute before:left-0 before:top-0 before:z-10 before:block before:h-5/6 before:w-full before:bg-gradient-to-t before:from-transparent before:to-theme-2/70">
                            <img class="rounded-md saturate-150" src="{{ asset('assets/images/placeholders/banner-pkt.jpg') }}" alt="Weather Widget">
                        </div>

                        <!-- Weather Information -->
                        <div class="absolute inset-0 z-10 flex flex-col items-center justify-center gap-2 ">
                            <div class="flex flex-col items-center justify-center text-base text-white/90">
                                <div x-text="currentDate"></div>
                                <div style="font-size: 30px;font-family: monospace; font-weight:bold;" x-text="currentTime"></div>
                            </div>
                            <div class="text-4xl text-white mt-7" x-text="(weatherData.temperature ? weatherData.temperature : '-') + '°C'">--</div>
                            <div class="flex flex-row items-center justify-center">
                                <img x-show="weatherData.image" x-bind:src="weatherData.image" alt="" style="height: 35px;">
                                <div class="ml-3 text-white/90" style="font-size: 25px;" x-text="(weatherData.description ? weatherData.description : '')">--</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-span-12 md:col-span-9 xl:col-span-9">
            <div>
                <div class="flex flex-col gap-y-3 md:h-10 md:flex-row md:items-center">
                    <div class="text-base font-medium group-[.mode--light]:text-white">
                        General Report
                    </div>
                </div>
                <div class="box box--stacked mt-3.5 p-5">
                    <div class="grid w-full grid-cols-4 gap-2">
                        <div class="box relative col-span-4 flex-1 overflow-hidden rounded-[0.6rem] border-0 border-slate-200/60 bg-slate-50 bg-gradient-to-b from-theme-2/90 to-theme-1/[0.85] p-5 before:absolute before:right-0 before:top-0 before:-mr-[62%] before:h-[130%] before:w-full before:rotate-45 before:bg-gradient-to-b before:from-black/[0.15] before:to-transparent before:content-[''] sm:col-span-2 xl:col-span-1">
                            <div class="flex items-center justify-center w-12 h-12 border rounded-full border-white/10 bg-white/10">
                                <i data-tw-merge="" data-lucide="car" class="stroke-[1] h-6 w-6 fill-white/10 text-white"></i>
                            </div>
                            <div class="flex items-center mt-12">
                                <div class="text-2xl font-medium text-white">
                                    {{ Genie::numberFormat($vehicleActive) }}
                                </div>
                            </div>
                            <div class="mt-1 text-base text-white/70">
                                Vehicle Active
                            </div>
                        </div>
                        <div class="relative col-span-4 flex-1 overflow-hidden rounded-[0.6rem] border bg-slate-50/50 p-5 sm:col-span-2 xl:col-span-1">
                            <div class="flex items-center justify-center w-12 h-12 border rounded-full border-primary/10 bg-primary/10">
                                <i data-tw-merge="" data-lucide="circle-dollar-sign" class="stroke-[1] h-6 w-6 fill-primary/10 text-primary"></i>
                            </div>
                            <div class="flex items-center mt-12">
                                <div class="text-2xl font-medium">Rp {{ Genie::truncateTerbilang($activeRentalValue) }}</div>
                            </div>
                            <div class="mt-1 text-base text-slate-500">
                                Active Rental Value
                            </div>
                        </div>
                        <div class="relative col-span-4 flex-1 overflow-hidden rounded-[0.6rem] border bg-slate-50/50 p-5 sm:col-span-2 xl:col-span-1">
                            <div class="flex items-center justify-center w-12 h-12 border rounded-full border-info/10 bg-info/10">
                                <i data-tw-merge="" data-lucide="list-end" class="stroke-[1] h-6 w-6 fill-info/10 text-info"></i>
                            </div>
                            <div class="flex items-center mt-12">
                                <div class="text-2xl font-medium">{{ Genie::numberFormat(count($endContractThisYear ? $endContractThisYear : [])) }}</div>
                            </div>
                            <div class="mt-1 text-base text-slate-500">
                                End Contract This Year
                            </div>
                        </div>
                        <div class="relative col-span-4 flex-1 overflow-hidden rounded-[0.6rem] border bg-slate-50/50 p-5 sm:col-span-2 xl:col-span-1">
                            <div class="flex items-center justify-center w-12 h-12 border rounded-full border-primary/10 bg-primary/10">
                                <i data-tw-merge="" data-lucide="align-end-vertical" class="stroke-[1] h-6 w-6 fill-primary/10 text-primary"></i>
                            </div>
                            <div class="flex items-center mt-12">
                                <div class="text-2xl font-medium">{{ $averageDuration }} Years</div>
                            </div>
                            <div class="mt-1 text-base text-slate-500">
                                Avg. Contract Duration
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="grid grid-cols-12 mt-16 gap-x-6 gap-y-10">
        <div class="col-span-12">
            <div class="flex flex-col gap-y-3 md:h-10 md:flex-row md:items-center">
                <div class="text-base font-medium">End Contract This Year</div>
                <div class="flex flex-col gap-x-3 gap-y-2 sm:flex-row md:ml-auto">
                    <a href="{{ route('app.vehicle-rent.index') }}" data-tw-merge="" class="transition duration-200 border shadow-sm inline-flex items-center justify-center py-1 px-3 rounded-full font-medium cursor-pointer focus:ring-4 focus:ring-primary focus:ring-opacity-20 focus-visible:outline-none dark:focus:ring-slate-700 dark:focus:ring-opacity-50 [&:hover:not(:disabled)]:bg-opacity-90 [&:hover:not(:disabled)]:border-opacity-90 [&:not(button)]:text-center disabled:opacity-70 disabled:cursor-not-allowed border-primary text-primary dark:border-primary [&:hover:not(:disabled)]:bg-primary/10 mt-5">
                        Show All
                    </a>
                </div>
            </div>
            <div class="mt-2 overflow-auto lg:overflow-visible">
                <table data-tw-merge="" class="w-full text-left border-separate border-spacing-y-[10px]">
                    <tbody>
                        @forelse ($endContractThisYear as $item)
                        <tr data-tw-merge="" class="" style="cursor: pointer" x-on:click="goToDetailRent('{{ $item->id }}')">
                            <td data-tw-merge="" class="px-5 py-3 border-b dark:border-darkmode-300 box rounded-l-none rounded-r-none border-x-0 shadow-[5px_3px_5px_#00000005] first:rounded-l-[0.6rem] first:border-l last:rounded-r-[0.6rem] last:border-r dark:bg-darkmode-600">
                                <div class="flex items-center">
                                    <i data-tw-merge="" data-lucide="car" class="h-6 w-6 fill-primary/10 stroke-[0.8] text-theme-1"></i>
                                    <div class="ml-3.5">
                                        <div class="font-medium whitespace-nowrap">
                                            {{ $item->spk_number }}
                                        </div>
                                        <div class="mt-1 text-xs whitespace-nowrap text-slate-500">
                                            {{ $item->license_plate }} / {{ $item->vehicle_company_number }}
                                        </div>
                                    </div>
                                </div>
                            </td>
                            <td data-tw-merge="" class="px-5 py-3 border-b dark:border-darkmode-300 box w-60 rounded-l-none rounded-r-none border-x-0 shadow-[5px_3px_5px_#00000005] first:rounded-l-[0.6rem] first:border-l last:rounded-r-[0.6rem] last:border-r dark:bg-darkmode-600">
                                <div class="mb-1 text-xs whitespace-nowrap text-slate-500">
                                    Vendor
                                </div>
                                <div class="flex items-center text-primary">
                                    <div class="whitespace-nowrap">
                                        {{ $item->vendor_name }}
                                    </div>
                                </div>
                            </td>
                            <td data-tw-merge="" class="px-5 py-3 border-b dark:border-darkmode-300 box w-60 rounded-l-none rounded-r-none border-x-0 shadow-[5px_3px_5px_#00000005] first:rounded-l-[0.6rem] first:border-l last:rounded-r-[0.6rem] last:border-r dark:bg-darkmode-600">
                                <div class="mb-1 text-xs whitespace-nowrap text-slate-500">
                                    User Work Unit
                                </div>
                                <div class="flex items-center text-primary">
                                    <div class="whitespace-nowrap">
                                        {{ $item->work_unit_name }}
                                    </div>
                                </div>
                            </td>
                            <td data-tw-merge="" class="px-5 py-3 border-b dark:border-darkmode-300 box w-44 rounded-l-none rounded-r-none border-x-0 shadow-[5px_3px_5px_#00000005] first:rounded-l-[0.6rem] first:border-l last:rounded-r-[0.6rem] last:border-r dark:bg-darkmode-600">
                                <div class="mb-1 text-xs whitespace-nowrap text-slate-500">
                                    Contract Duration
                                </div>
                                <div class="flex items-center text-primary">
                                    <div class="whitespace-nowrap">
                                        {{ Genie::tanggal($item->start_rent) }} - {{ Genie::tanggal($item->end_rent) }}
                                    </div>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr data-tw-merge="" class="">
                            <td data-tw-merge="" class="px-5 py-3 border-b dark:border-darkmode-300 box rounded-l-none rounded-r-none border-x-0 shadow-[5px_3px_5px_#00000005] first:rounded-l-[0.6rem] first:border-l last:rounded-r-[0.6rem] last:border-r dark:bg-darkmode-600">
                                <div class="flex items-center justify-center">
                                    <i data-tw-merge="" data-lucide="search-x" class="h-6 w-6 fill-primary/10 stroke-[0.8] text-theme-1"></i>
                                    <div class="ml-3.5">
                                        <div class="font-medium whitespace-nowrap">
                                            No contract end this year.
                                        </div>
                                    </div>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection

@section('modals')
@endsection


@section('customjs')
{{-- <script src="{{ mix("js/dashboard.js") }}"></script> --}}
    @vite('resources/js/dashboard.js')
@endsection
