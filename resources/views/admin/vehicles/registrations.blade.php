@extends('layouts.dashboard-shell')

@section('title', 'Vehicle Approvals | Nyasudi Automotive')
@section('page-title', 'Vehicle Approvals')

@section('content')

    <main class="max-w-7xl mx-auto px-4 py-10">
        <div class="p-6 space-y-6">

            <div>
                @php
                    $currentStatus = $status ?? 'pending';
                    $route = match($currentStatus) {
                        'verified' => 'admin.vehicles.verified',
                        'all' => 'admin.vehicles.index',
                        default => 'admin.vehicles.pending',
                    };
                @endphp

                <h1 class="text-2xl font-bold">
                    @if ($currentStatus == "pending")
                        Pending Vehicle Approvals
                    @elseif ($currentStatus == "verified")
                        Verified Vehicles
                    @else
                        All Vehicle Registrations
                    @endif
                </h1>

                <p class="text-gray-500">
                    Review vehicles submitted by registered dealers.
                </p>
            </div>

            @if(session('success'))
                <div class="rounded-lg bg-green-100 p-4 text-green-800">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="rounded-lg bg-red-100 p-4 text-red-800">
                    {{ session('error') }}
                </div>
            @endif

            @forelse($vehicles as $vehicle)

                <div class="rounded-xl border p-5 space-y-4">

                    <div class="flex flex-col gap-4 md:flex-row">

                        @php
                            $primaryImage = $vehicle->images->firstWhere('is_primary', true)
                                ?? $vehicle->images->first();
                        @endphp

                        @if($primaryImage)
                            <img
                                src="{{ asset('storage/' . $primaryImage->image_path) }}"
                                class="h-40 w-full rounded-lg object-cover md:w-56"
                                alt="{{ $vehicle->brand }} {{ $vehicle->model }}"
                            >
                        @endif

                        <div class="flex-1">

                            <h2 class="text-xl font-bold">
                                {{ $vehicle->manufacture_year }}
                                {{ $vehicle->brand }}
                                {{ $vehicle->model }}
                            </h2>

                            <p class="text-lg font-semibold text-blue-600">
                                KES {{ number_format((float) $vehicle->price, 2) }}
                            </p>

                            <p class="text-sm text-gray-500">
                                Dealer:
                                {{ $vehicle->dealer->business_name ?? 'N/A' }}
                            </p>

                            <p class="text-sm text-gray-500">
                                Submitted:
                                {{ $vehicle->created_at->format('d M Y, H:i') }}
                            </p>

                            @if($vehicle->status == 'approved')
                                <span class="mt-3 inline-block rounded-full bg-green-100 px-3 py-1 text-sm font-semibold text-green-800">
                                    Verified Vehicle
                                </span>
                            @elseif($vehicle->status == 'rejected')
                                <span class="mt-3 inline-block rounded-full bg-red-100 px-3 py-1 text-sm font-semibold text-red-800">
                                    Rejected
                                </span>
                            @else
                                <span class="mt-3 inline-block rounded-full bg-yellow-100 px-3 py-1 text-sm font-semibold text-yellow-800">
                                    Pending Approval
                                </span>
                            @endif

                            <div class="mt-4">
                                <a href="{{ route('admin.vehicles.show', ['vehicle' => $vehicle, 'status' => $currentStatus, 'route' => $route]) }}"
                                   class="inline-block rounded-lg bg-blue-600 px-5 py-2 text-white hover:bg-blue-700">
                                    Review Vehicle
                                </a>
                            </div>

                        </div>

                    </div>

                </div>

            @empty

                <div class="rounded-xl border p-10 text-center">

                    <h2 class="text-lg font-semibold">
                        No Vehicles Found
                    </h2>

                    <p class="mt-2 text-gray-500">
                        There are currently no vehicles in this category.
                    </p>

                </div>

            @endforelse

            {{ $vehicles->links() }}

        </div>
        <div class="border-t border-slate-800">
            <a href="{{ route('admin.dashboard') }}"
                class="inline-block text-blue-600 hover:underline">
                    ←Back to Dashboard
            </a>
        </div>
    </main>

@endsection
