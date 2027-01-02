<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Vehicles | Nyasudi Automotive Marketplace</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-gray-100">

    <main class="max-w-7xl mx-auto px-4 py-10">
        <div class="p-6 space-y-6">

        <div>
            <h1 class="text-2xl font-bold">
                Pending Vehicle Approvals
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

                        <span class="mt-3 inline-block rounded-full bg-yellow-100 px-3 py-1 text-sm text-yellow-800">
                            Pending Approval
                        </span>

                        <div class="mt-4">

                            <a href="{{ route('admin.vehicles.show', $vehicle) }}"
                               class="rounded-lg bg-blue-600 px-5 py-2 text-white hover:bg-blue-700">

                                Review Vehicle

                            </a>

                        </div>

                    </div>

                </div>

            </div>

        @empty

            <div class="rounded-xl border p-10 text-center">

                <h2 class="text-lg font-semibold">
                    No Pending Vehicles
                </h2>

                <p class="mt-2 text-gray-500">
                    There are currently no vehicles awaiting approval.
                </p>

            </div>

        @endforelse

        {{ $vehicles->links() }}

    </div>
</main>
</body>