@extends('layouts.dashboard-shell')

@section('title', 'My Vehicles | Nyasudi Automotive')
@section('page-title', 'My Vehicles')

@section('content')

<div class="space-y-6">

    <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">

        <div>
            <h2 class="text-2xl font-bold">My Vehicle Listings</h2>
            <p class="text-slate-500">Manage your vehicle advertisements.</p>
        </div>

        <a href="{{ route('dealer.vehicles.create') }}"
           class="rounded-lg bg-orange-500 px-5 py-3 text-center font-semibold text-white">
            + Add Vehicle
        </a>

    </div>

    <div class="overflow-hidden rounded-xl bg-white shadow-sm">

        @forelse($vehicles as $vehicle)

            <div class="flex flex-col gap-4 border-b p-5 md:flex-row md:items-center">

                <div class="flex-1">

                    <h3 class="text-lg font-bold">
                        {{ $vehicle->manufacture_year }}
                        {{ $vehicle->brand }}
                        {{ $vehicle->model }}
                    </h3>

                    <p class="text-sm text-slate-500">
                        KES {{ number_format((float) $vehicle->price, 2) }}
                    </p>

                    <p class="mt-2 text-sm">
                        Status:
                        <span class="font-semibold">
                            {{ ucfirst($vehicle->status) }}
                        </span>
                    </p>

                </div>

                <div class="flex flex-wrap gap-3">

                    <a href="{{ route('dealer.vehicles.show', $vehicle) }}"
                       class="rounded-lg bg-slate-100 px-4 py-2 text-sm font-semibold">
                        View
                    </a>

                    @if(in_array($vehicle->status, ['pending', 'rejected']))
                        <a href="{{ route('dealer.vehicles.edit', $vehicle) }}"
                           class="rounded-lg bg-blue-100 px-4 py-2 text-sm font-semibold text-blue-700">
                            Edit
                        </a>

                        <form method="POST"
                              action="{{ route('dealer.vehicles.destroy', $vehicle) }}"
                              onsubmit="return confirm('Delete this vehicle?')">
                            @csrf
                            @method('DELETE')

                            <button type="submit"
                                    class="rounded-lg bg-red-100 px-4 py-2 text-sm font-semibold text-red-700">
                                Delete
                            </button>
                        </form>
                    @endif

                </div>

            </div>

        @empty

            <p class="p-10 text-center text-slate-500">
                No vehicles have been registered yet.
            </p>

        @endforelse

        <div class="p-5">
            {{ $vehicles->links() }}
        </div>

    </div>

</div>

@endsection