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

        <h1 class="text-3xl font-bold mb-8">
            Explore Our Vehicles
        </h1>

        @if($vehicles->isEmpty())

            <div class="bg-white rounded-lg p-8 text-center shadow">
                <h2 class="text-xl font-semibold">
                    No vehicles available yet
                </h2>

                <p class="text-gray-500 mt-2">
                    New vehicles will appear here soon.
                </p>
            </div>

        @else

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">

                @foreach($vehicles as $vehicle)

                    <article class="bg-white rounded-xl shadow overflow-hidden">

                        @if($vehicle->images->isNotEmpty())
                            <img
                                src="{{ asset('storage/' . $vehicle->images->first()->image_path) }}"
                                alt="{{ $vehicle->brand }} {{ $vehicle->model }}"
                                class="w-full h-48 object-cover"
                            >
                        @else
                            <div class="h-48 bg-gray-200 flex items-center justify-center">
                                No Image
                            </div>
                        @endif

                        <div class="p-5">

                            <h2 class="text-xl font-bold">
                                {{ $vehicle->brand }} {{ $vehicle->model }}
                            </h2>

                            <p class="text-gray-600 mt-2">
                                {{ $vehicle->manufacture_year }}
                                • {{ $vehicle->transmission }}
                                • {{ $vehicle->fuel_type }}
                            </p>

                            <p class="text-green-700 text-xl font-bold mt-4">
                                KES {{ number_format($vehicle->price, 2) }}
                            </p>

                            <p class="text-gray-500 mt-2">
                                {{ $vehicle->location }}
                            </p>

                        </div>

                    </article>

                @endforeach

            </div>

            <div class="mt-8">
                {{ $vehicles->links() }}
            </div>

        @endif

    </main>

</body>
</html>