@extends('layouts.marketplace')

@section('title', 'Browse Vehicles | Nyasudi Automotive')

@section('content')

<section class="bg-slate-950 py-16 text-white">

    <div class="mx-auto max-w-7xl px-4">

        <h1 class="text-4xl font-black">
            Find Your Next Vehicle
        </h1>

        <p class="mt-4 max-w-2xl text-slate-300">
            Explore vehicles from registered automotive dealers.
        </p>

    </div>

</section>

<section class="mx-auto max-w-7xl px-4 py-12">

    <div class="mb-8 flex items-center justify-between">

        <h2 class="text-2xl font-bold">
            Available Vehicles
        </h2>

        <span class="text-sm text-slate-500">
            {{ $vehicles->total() }} vehicles
        </span>

    </div>

    <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">

        @forelse($vehicles as $vehicle)

            <article class="overflow-hidden rounded-xl bg-white shadow-sm transition hover:shadow-lg">

                @php
                    $image = $vehicle->images->firstWhere('is_primary', true)
                        ?? $vehicle->images->first();
                @endphp

                @if($image)
                    <img
                        src="{{ asset('storage/' . $image->image_path) }}"
                        alt="{{ $vehicle->brand }} {{ $vehicle->model }}"
                        class="h-56 w-full object-cover">
                @else
                    <div class="flex h-56 items-center justify-center bg-slate-200 text-slate-500">
                        No Image Available
                    </div>
                @endif

                <div class="p-6">

                    <h3 class="text-xl font-bold">
                        {{ $vehicle->manufacture_year }}
                        {{ $vehicle->brand }}
                        {{ $vehicle->model }}
                    </h3>

                    <p class="mt-2 text-sm text-slate-500">
                        {{ ucfirst($vehicle->transmission) }}
                        • {{ ucfirst($vehicle->fuel_type) }}
                        • {{ $vehicle->location ?? 'Kenya' }}
                    </p>

                    <p class="mt-5 text-2xl font-black text-orange-600">
                        KES {{ number_format((float) $vehicle->price, 2) }}
                    </p>

                </div>

            </article>

        @empty

            <div class="col-span-full rounded-xl bg-white p-12 text-center shadow-sm">
                <h3 class="text-xl font-bold">No Vehicles Available</h3>
                <p class="mt-2 text-slate-500">
                    Approved vehicle listings will appear here.
                </p>
            </div>

        @endforelse

    </div>

    <div class="mt-10">
        {{ $vehicles->links() }}
    </div>

</section>

@endsection