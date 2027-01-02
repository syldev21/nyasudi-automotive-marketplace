@extends('layouts.dashboard-shell')

@section('title', 'Admin Dashboard | Nyasudi Automotive')

@section('page-title', 'Administrator Dashboard')

@section('content')

<div class="space-y-8">

    <div>
        <h2 class="text-2xl font-bold">
            Marketplace Overview
        </h2>

        <p class="mt-2 text-slate-500">
            Monitor vehicle listings and marketplace activity.
        </p>
    </div>

    <div class="grid gap-6 sm:grid-cols-2 xl:grid-cols-4">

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

    <div class="rounded-xl bg-white p-6 shadow-sm">

        <h3 class="text-xl font-bold">
            Quick Actions
        </h3>

        <div class="mt-5 flex flex-wrap gap-4">

            <a href="{{ route('admin.vehicles.pending') }}"
               class="rounded-lg bg-orange-500 px-5 py-3 font-semibold text-white hover:bg-orange-600">
                Review Pending Vehicles
            </a>

            @if(Route::has('admin.dealers.pending'))

                <a href="{{ route('admin.dealers.pending') }}"
                   class="rounded-lg bg-slate-900 px-5 py-3 font-semibold text-white">
                    Verify Dealerships
                </a>

            @endif

        </div>

    </div>

</div>

@endsection