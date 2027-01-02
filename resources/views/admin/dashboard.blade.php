@extends('layouts.dashboard-shell')

@section('title', 'Admin Dashboard | Nyasudi Automotive')

@section('page-title', 'Administrator Dashboard')

@section('content')

<div class="space-y-8">

    <div>
        <h2 class="text-2xl font-bold text-slate-900">
            Marketplace Overview
        </h2>

        <p class="mt-2 text-slate-500">
            Monitor vehicle listings and marketplace activity.
        </p>
    </div>

    <!-- Vehicles Overview -->
    <div class="rounded-xl bg-white p-6 shadow-sm">
        <h3 class="flex items-center gap-2 text-sm font-bold tracking-wider text-slate-500 uppercase">
            <svg class="h-5 w-5 text-orange-500" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 18.75a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m3 0h6m-9 0H3.375a1.125 1.125 0 0 1-1.125-1.125V14.25m17.25 4.5a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m3 0h1.125c.621 0 1.129-.504 1.09-1.124a17.902 17.902 0 0 0-3.213-9.193 2.056 2.056 0 0 0-1.58-.86H14.25M16.5 18.75h-2.25m0-11.177v-.958c0-.568-.422-1.048-.987-1.106a48.554 48.554 0 0 0-10.026 0 1.106 1.106 0 0 0-.987 1.106v7.635m12-6.677v6.677m0 4.5v-4.5m0 0h-12" />
            </svg>
            Vehicles Overview
        </h3>

        <div class="mt-4 grid gap-6 sm:grid-cols-2 xl:grid-cols-4">
            <x-ui.stat-card
                title="Total Vehicles"
                :value="$totalVehicles"
            />

            <x-ui.stat-card
                title="Pending Approval"
                :value="$pendingVehicles"
                color="orange"
            />

            <x-ui.stat-card
                title="Approved Vehicles"
                :value="$approvedVehicles"
                color="green"
            />

            <x-ui.stat-card
                title="Rejected Vehicles"
                :value="$rejectedVehicles"
                color="red"
            />
        </div>
    </div>

    <!-- Dealerships Overview -->
    <div class="rounded-xl bg-white p-6 shadow-sm">
        <h3 class="flex items-center gap-2 text-sm font-bold tracking-wider text-slate-500 uppercase">
            <svg class="h-5 w-5 text-slate-700" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 21v-7.5a.75.75 0 0 1 .75-.75h3a.75.75 0 0 1 .75.75V21m-4.5 0H2.36m11.14 0H18m0 0h3.64m-1.39 0V9.349M3.75 21V9.349m0 0a3.001 3.001 0 0 0 3.75-.615A2.993 2.993 0 0 0 9.75 9.75c.896 0 1.7-.393 2.25-1.016a2.993 2.993 0 0 0 2.25 1.016c.896 0 1.7-.393 2.25-1.015a3.001 3.001 0 0 0 3.75.614m-16.5 0a3.004 3.004 0 0 1-.621-4.72l1.189-1.19A1.5 1.5 0 0 1 5.378 3h13.243a1.5 1.5 0 0 1 1.06.44l1.19 1.189a3 3 0 0 1-.621 4.72M6.75 18h3.75a.75.75 0 0 0 .75-.75V13.5a.75.75 0 0 0-.75-.75H6.75a.75.75 0 0 0-.75.75v3.75c0 .414.336.75.75.75Z" />
            </svg>
            Dealerships Overview
        </h3>

        <div class="mt-4 grid gap-6 sm:grid-cols-2 xl:grid-cols-4">
            <x-ui.stat-card
                title="All Dealers"
                :value="$totalDealers"
            />

            <x-ui.stat-card
                title="Dealers Pending Approval"
                :value="$pendingDealers"
                color="orange"
            />

            <x-ui.stat-card
                title="Verified Dealers"
                :value="$verifiedDealers"
                color="green"
            />

            <x-ui.stat-card
                title="Rejected Dealers"
                :value="$rejectedDealers"
                color="red"
            />
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="rounded-xl bg-white p-6 shadow-sm">
        <h3 class="text-xl font-bold text-slate-900">
            Quick Actions
        </h3>

        <!-- Vehicles Section -->
        <div class="mt-6">
            <h4 class="flex items-center gap-2 text-sm font-bold tracking-wider text-slate-500 uppercase">
                <svg class="h-5 w-5 text-orange-500" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 18.75a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m3 0h6m-9 0H3.375a1.125 1.125 0 0 1-1.125-1.125V14.25m17.25 4.5a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m3 0h1.125c.621 0 1.129-.504 1.09-1.124a17.902 17.902 0 0 0-3.213-9.193 2.056 2.056 0 0 0-1.58-.86H14.25M16.5 18.75h-2.25m0-11.177v-.958c0-.568-.422-1.048-.987-1.106a48.554 48.554 0 0 0-10.026 0 1.106 1.106 0 0 0-.987 1.106v7.635m12-6.677v6.677m0 4.5v-4.5m0 0h-12" />
                </svg>
                Vehicles
            </h4>

            <div class="mt-3 flex flex-wrap gap-4">
                <a href="{{ route('admin.vehicles.pending') }}"
                   class="inline-flex items-center gap-2 rounded-lg bg-orange-500 px-5 py-3 font-semibold text-white transition hover:bg-orange-600">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                    </svg>
                    Review Pending Vehicles
                </a>

                <a href="{{ route('admin.vehicles.index') }}"
                   class="inline-flex items-center gap-2 rounded-lg bg-gray-600 px-5 py-3 font-semibold text-white transition hover:bg-gray-700">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 6.75h12M8.25 12h12m-12 5.25h12M3.75 6.75h.007v.008H3.75V6.75Zm.375 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0ZM3.75 12h.007v.008H3.75V12Zm.375 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Zm-.375 5.25h.007v.008H3.75v-.008Zm.375 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Z" />
                    </svg>
                    All Vehicles
                </a>

                <a href="{{ route('admin.vehicles.verified') }}"
                   class="inline-flex items-center gap-2 rounded-lg bg-green-600 px-5 py-3 font-semibold text-white transition hover:bg-green-700">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                    </svg>
                    Verified Vehicles
                </a>
            </div>
        </div>

        <!-- Dealerships Section -->
        <div class="mt-8">
            <h4 class="flex items-center gap-2 text-sm font-bold tracking-wider text-slate-500 uppercase">
                <svg class="h-5 w-5 text-slate-700" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 21v-7.5a.75.75 0 0 1 .75-.75h3a.75.75 0 0 1 .75.75V21m-4.5 0H2.36m11.14 0H18m0 0h3.64m-1.39 0V9.349M3.75 21V9.349m0 0a3.001 3.001 0 0 0 3.75-.615A2.993 2.993 0 0 0 9.75 9.75c.896 0 1.7-.393 2.25-1.016a2.993 2.993 0 0 0 2.25 1.016c.896 0 1.7-.393 2.25-1.015a3.001 3.001 0 0 0 3.75.614m-16.5 0a3.004 3.004 0 0 1-.621-4.72l1.189-1.19A1.5 1.5 0 0 1 5.378 3h13.243a1.5 1.5 0 0 1 1.06.44l1.19 1.189a3 3 0 0 1-.621 4.72M6.75 18h3.75a.75.75 0 0 0 .75-.75V13.5a.75.75 0 0 0-.75-.75H6.75a.75.75 0 0 0-.75.75v3.75c0 .414.336.75.75.75Z" />
                </svg>
                Dealerships
            </h4>

            <div class="mt-3 flex flex-wrap gap-4">
                <a href="{{ route('admin.dealers.pending') }}"
                   class="inline-flex items-center gap-2 rounded-lg bg-red-700 px-5 py-3 font-semibold text-white transition hover:bg-red-800">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                    </svg>
                    Review Pending Dealerships
                </a>

                <a href="{{ route('admin.dealers.registered') }}"
                   class="inline-flex items-center gap-2 rounded-lg bg-green-700 px-5 py-3 font-semibold text-white transition hover:bg-green-800">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12c0 1.268-.63 2.39-1.593 3.068a3.745 3.745 0 0 1-1.043 3.296 3.745 3.745 0 0 1-3.296 1.043A3.745 3.745 0 0 1 12 21c-1.268 0-2.39-.63-3.068-1.593a3.746 3.746 0 0 1-3.296-1.043 3.745 3.745 0 0 1-1.043-3.296A3.745 3.745 0 0 1 3 12c0-1.268.63-2.39 1.593-3.068a3.745 3.745 0 0 1 1.043-3.296 3.746 3.746 0 0 1 3.296-1.043A3.746 3.746 0 0 1 12 3c1.268 0 2.39.63 3.068 1.593a3.746 3.746 0 0 1 3.296 1.043 3.746 3.746 0 0 1 1.043 3.296A3.745 3.745 0 0 1 21 12Z" />
                    </svg>
                    Registered Dealers
                </a>

                <a href="{{ route('admin.dealers.all') }}"
                   class="inline-flex items-center gap-2 rounded-lg bg-gray-700 px-5 py-3 font-semibold text-white transition hover:bg-gray-800">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 12h16.5m-16.5 3.75h16.5M3.75 19.5h16.5M5.625 4.5h12.75a1.875 1.875 0 0 1 0 3.75H5.625a1.875 1.875 0 0 1 0-3.75Z" />
                    </svg>
                    All Dealership Registrations
                </a>

                @if(Route::has('admin.dealers.pending'))
                    <a href="{{ route('admin.dealers.pending') }}"
                       class="inline-flex items-center gap-2 rounded-lg bg-slate-900 px-5 py-3 font-semibold text-white transition hover:bg-slate-800">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75m-3-7.036A11.959 11.959 0 0 1 3.598 6 11.99 11.99 0 0 0 3 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285Z" />
                        </svg>
                        Verify Dealerships
                    </a>
                @endif
            </div>
        </div>
    </div>

</div>

@endsection
