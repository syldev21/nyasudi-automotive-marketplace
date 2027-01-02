@extends('layouts.dashboard-shell')

@section('title', 'Dealer Dashboard | Nyasudi Automotive')
@section('page-title', 'Dealer Dashboard')

@section('content')

<div class="space-y-8">

    <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">

        <div>
            <h2 class="text-2xl font-bold">
                {{ $dealer->business_name }}
            </h2>

            <p class="mt-1 text-slate-500">
                Manage your dealership and vehicle advertisements.
            </p>
        </div>

        @if($dealer->is_verified)
            <a href="{{ route('dealer.vehicles.create') }}"
               class="rounded-lg bg-orange-500 px-5 py-3 text-center font-semibold text-white hover:bg-orange-600">
                + Add Vehicle
            </a>
        @else
            <span class="rounded-lg bg-amber-100 px-4 py-3 text-sm text-amber-800">
                Dealership verification pending
            </span>
        @endif

    </div>

    <div class="grid gap-6 md:grid-cols-3">

        <x-ui.stat-card
            title="Total Vehicles"
            :value="$dealer->vehicles()->count()"
        />

        <x-ui.stat-card
            title="Approved Vehicles"
            :value="$dealer->vehicles()->where('status', 'approved')->count()"
            color="green"
        />

        <x-ui.stat-card
            title="Pending Approval"
            :value="$dealer->vehicles()->where('status', 'pending')->count()"
            color="orange"
        />

    </div>

    <div class="rounded-xl bg-white p-6 shadow-sm">

        <h3 class="mb-5 text-xl font-bold">
            Recent Vehicle Listings
        </h3>

        @forelse($vehicles as $vehicle)

            <div class="flex flex-col justify-between gap-4 border-b border-slate-100 py-4 sm:flex-row sm:items-center">

                <div>
                    <h4 class="font-semibold">
                        {{ $vehicle->manufacture_year }}
                        {{ $vehicle->brand }}
                        {{ $vehicle->model }}
                    </h4>

                    <p class="text-sm text-slate-500">
                        KES {{ number_format((float) $vehicle->price, 2) }}
                    </p>
                </div>

                <div class="flex items-center gap-3">

                    <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold">
                        {{ ucfirst($vehicle->status) }}
                    </span>

                    <a href="{{ route('dealer.vehicles.show', $vehicle) }}"
                       class="text-sm font-semibold text-orange-600 hover:underline">
                        View
                    </a>

                </div>

            </div>

        @empty

            <p class="py-8 text-center text-slate-500">
                You haven't added any vehicles yet.
            </p>

        @endforelse

        <div class="mt-6">
            {{ $vehicles->links() }}
        </div>

    </div>

</div>

@endsection