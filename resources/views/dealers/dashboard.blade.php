<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Dealer Dashboard | Nyasudi Automotive</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-gray-100 min-h-screen">

<main class="max-w-6xl mx-auto py-10 px-4">

    <h1 class="text-3xl font-bold mb-2">
        {{ $dealer->business_name }}
    </h1>

    <p class="text-gray-600 mb-8">
        Dealer Dashboard
    </p>

    @if(session('success'))
        <div class="bg-green-100 text-green-800 p-4 rounded mb-6">
            {{ session('success') }}
        </div>
    @endif

    <div class="bg-white rounded-xl shadow p-6 mb-8">

        <h2 class="text-xl font-semibold mb-4">
            Dealership Information
        </h2>

        <p><strong>Phone:</strong> {{ $dealer->phone }}</p>
        <p><strong>Location:</strong> {{ $dealer->location }}</p>

        <p class="mt-3">
            <strong>Verification:</strong>

            {{ $dealer->is_verified ? 'Verified' : 'Pending Verification' }}
        </p>

    </div>

    <div class="bg-white rounded-xl shadow p-6">

        <h2 class="text-xl font-semibold mb-4">
            My Vehicle Listings
        </h2>

        <a href="{{ route('dealer.vehicles.create') }}"
            class="bg-blue-700 text-white px-5 py-3 rounded-lg hover:bg-blue-800">
                + Add Vehicle
        </a>

        @forelse($vehicles as $vehicle)

            <div class="border-b py-4">
                <h3 class="font-semibold">
                    {{ $vehicle->brand }} {{ $vehicle->model }}
                </h3>

                <p>KES {{ number_format($vehicle->price, 2) }}</p>
                <p>Status: {{ ucfirst($vehicle->status) }}</p>
            </div>

        @empty

            <p class="text-gray-500">
                You haven't added any vehicles yet.
            </p>

        @endforelse

        <div class="mt-6">
            {{ $vehicles->links() }}
        </div>

    </div>

</main>

</body>
</html>