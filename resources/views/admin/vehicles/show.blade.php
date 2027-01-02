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

    <div class="mx-auto max-w-5xl space-y-6 p-6">

        <div>
            <h1 class="text-2xl font-bold">Review Vehicle</h1>
            <p class="text-gray-500">
                Examine the vehicle before making an approval decision.
            </p>
        </div>

        <div class="rounded-xl border p-6 space-y-4">

            <h2 class="text-xl font-bold">
                {{ $vehicle->manufacture_year }}
                {{ $vehicle->brand }}
                {{ $vehicle->model }}
            </h2>

            <div class="grid gap-4 md:grid-cols-2">

                <p><strong>Price:</strong> KES {{ number_format((float) $vehicle->price, 2) }}</p>
                <p><strong>Mileage:</strong> {{ $vehicle->mileage ?? 'Not specified' }} km</p>
                <p><strong>Transmission:</strong> {{ ucfirst($vehicle->transmission) }}</p>
                <p><strong>Fuel:</strong> {{ ucfirst($vehicle->fuel_type) }}</p>
                <p><strong>Engine capacity:</strong> {{ $vehicle->engine_capacity ?? 'Not specified' }} cc</p>
                <p><strong>Condition:</strong> {{ ucwords(str_replace('_', ' ', $vehicle->condition)) }}</p>
                <p><strong>Location:</strong> {{ $vehicle->location ?? 'Not specified' }}</p>
                <p><strong>Status:</strong> {{ ucfirst($vehicle->status) }}</p>

            </div>

            <div>
                <strong>Description</strong>
                <p class="mt-2 text-gray-600">
                    {{ $vehicle->description ?? 'No description provided.' }}
                </p>
            </div>

            <hr>

            <h3 class="text-lg font-semibold">Dealer Information</h3>

            <p><strong>Business:</strong> {{ $vehicle->dealer->business_name ?? 'N/A' }}</p>
            <p><strong>Dealer:</strong> {{ $vehicle->dealer->user->name ?? 'N/A' }}</p>
            <p><strong>Email:</strong> {{ $vehicle->dealer->user->email ?? 'N/A' }}</p>
            <p><strong>Phone:</strong> {{ $vehicle->dealer->phone ?? 'N/A' }}</p>

        </div>

        <div class="rounded-xl border p-6">

            <h2 class="mb-4 text-lg font-semibold">Vehicle Photographs</h2>

            <div class="grid grid-cols-2 gap-4 md:grid-cols-3">

                @forelse($vehicle->images as $image)

                    <div>
                        <img
                            src="{{ asset('storage/' . $image->image_path) }}"
                            alt="Vehicle photograph"
                            class="h-48 w-full rounded-lg object-cover"
                        >

                        @if($image->is_primary)
                            <span class="mt-2 inline-block text-sm font-semibold text-green-600">
                                Primary Image
                            </span>
                        @endif
                    </div>

                @empty

                    <p>No photographs available.</p>

                @endforelse

            </div>

        </div>

        @if($vehicle->status === 'pending')

            <div class="grid gap-6 md:grid-cols-2">

                <div class="rounded-xl border border-green-300 p-5">

                    <h3 class="mb-4 font-bold text-green-700">
                        Approve Vehicle
                    </h3>

                    <form method="POST"
                          action="{{ route('admin.vehicles.approve', $vehicle) }}">

                        @csrf
                        @method('PATCH')

                        <button type="submit"
                                onclick="return confirm('Are you sure you want to approve this vehicle?')"
                                class="w-full rounded-lg bg-green-600 px-5 py-3 text-white hover:bg-green-700">

                            Approve Vehicle

                        </button>

                    </form>

                </div>

                <div class="rounded-xl border border-red-300 p-5">

                    <h3 class="mb-4 font-bold text-red-700">
                        Reject Vehicle
                    </h3>

                    <form method="POST"
                          action="{{ route('admin.vehicles.reject', $vehicle) }}">

                        @csrf
                        @method('PATCH')

                        <label class="mb-2 block text-sm font-medium">
                            Reason for rejection
                        </label>

                        <textarea
                            name="rejection_reason"
                            rows="4"
                            required
                            minlength="10"
                            maxlength="1000"
                            class="w-full rounded-lg border p-3"
                            placeholder="Explain why this vehicle cannot be approved."
                        >{{ old('rejection_reason') }}</textarea>

                        @error('rejection_reason')
                            <p class="mt-2 text-sm text-red-600">
                                {{ $message }}
                            </p>
                        @enderror

                        <button type="submit"
                                onclick="return confirm('Are you sure you want to reject this vehicle?')"
                                class="mt-4 w-full rounded-lg bg-red-600 px-5 py-3 text-white hover:bg-red-700">

                            Reject Vehicle

                        </button>

                    </form>

                </div>

            </div>

        @else

            <div class="rounded-xl border p-5">
                <p class="font-semibold">
                    This vehicle has already been reviewed.
                </p>

                @if($vehicle->rejection_reason)
                    <p class="mt-2">
                        Rejection reason: {{ $vehicle->rejection_reason }}
                    </p>
                @endif
            </div>

        @endif

        <a href="{{ route('admin.vehicles.pending') }}"
           class="inline-block text-blue-600 hover:underline">
            ← Back to Pending Vehicles
        </a>

    </div>

</main>
</body>
</html>