@extends('layouts.dashboard-shell')

@section('title', 'Vehicle Details | Nyasudi Automotive')
@section('page-title', 'Vehicle Details')

@section('content')

<div class="space-y-6">

    <a href="{{ route('dealer.vehicles.index') }}"
       class="text-sm font-semibold text-orange-600">
        ← Back to My Vehicles
    </a>

    <div class="rounded-xl bg-white p-6 shadow-sm">

        <h2 class="text-2xl font-bold">
            {{ $vehicle->manufacture_year }}
            {{ $vehicle->brand }}
            {{ $vehicle->model }}
        </h2>

        <p class="mt-2 text-2xl font-bold text-orange-600">
            KES {{ number_format((float) $vehicle->price, 2) }}
        </p>

        <div class="mt-6 grid gap-4 sm:grid-cols-2">

            <p><strong>Mileage:</strong> {{ $vehicle->mileage ?? 'N/A' }} km</p>
            <p><strong>Transmission:</strong> {{ ucfirst($vehicle->transmission) }}</p>
            <p><strong>Fuel:</strong> {{ ucfirst($vehicle->fuel_type) }}</p>
            <p><strong>Condition:</strong> {{ ucwords(str_replace('_', ' ', $vehicle->condition)) }}</p>
            <p><strong>Location:</strong> {{ $vehicle->location ?? 'N/A' }}</p>
            <p><strong>Status:</strong> {{ ucfirst($vehicle->status) }}</p>

        </div>

        <div class="mt-8">
            <h3 class="font-bold">Description</h3>
            <p class="mt-2 text-slate-600">
                {{ $vehicle->description ?? 'No description provided.' }}
            </p>
        </div>

        @if($vehicle->status === 'rejected' && $vehicle->rejection_reason)
            <div class="mt-6 rounded-lg bg-red-50 p-4 text-red-700">
                <strong>Rejection reason:</strong>
                {{ $vehicle->rejection_reason }}
            </div>
        @endif

    </div>

    <div class="rounded-xl bg-white p-6 shadow-sm">

        <h3 class="mb-5 text-xl font-bold">Vehicle Photographs</h3>

        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">

            @forelse($vehicle->images as $image)

                <img
                    src="{{ asset('storage/' . $image->image_path) }}"
                    alt="Vehicle photograph"
                    class="h-52 w-full rounded-lg object-cover"
                >

            @empty

                <p class="text-slate-500">No photographs uploaded.</p>

            @endforelse

        </div>

    </div>

</div>

@endsection