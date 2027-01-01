<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Dealer Registration | Nyasudi Automotive</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-gray-100 min-h-screen">

<main class="max-w-xl mx-auto py-12 px-4">

    <div class="bg-white rounded-xl shadow p-8">

        <h1 class="text-2xl font-bold mb-6">
            Register Your Dealership
        </h1>

        @if ($errors->any())
            <div class="bg-red-50 text-red-700 p-4 rounded mb-4">
                <ul class="list-disc pl-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('dealer.store') }}">
            @csrf

            <div class="mb-4">
                <label for="business_name" class="block mb-2">
                    Business Name
                </label>

                <input
                    id="business_name"
                    type="text"
                    name="business_name"
                    value="{{ old('business_name') }}"
                    required
                    maxlength="255"
                    class="w-full border rounded-lg p-3"
                >
            </div>

            <div class="mb-4">
                <label for="phone" class="block mb-2">
                    Phone Number
                </label>

                <input
                    id="phone"
                    type="tel"
                    name="phone"
                    value="{{ old('phone') }}"
                    required
                    maxlength="30"
                    class="w-full border rounded-lg p-3"
                >
            </div>

            <div class="mb-6">
                <label for="location" class="block mb-2">
                    Location
                </label>

                <input
                    id="location"
                    type="text"
                    name="location"
                    value="{{ old('location') }}"
                    required
                    maxlength="255"
                    class="w-full border rounded-lg p-3"
                >
            </div>

            <button
                type="submit"
                class="w-full bg-blue-700 text-white py-3 rounded-lg hover:bg-blue-800"
            >
                Register Dealership
            </button>
        </form>

    </div>

</main>

</body>
</html>