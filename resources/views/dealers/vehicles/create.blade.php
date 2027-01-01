<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Add Vehicle | Nyasudi Automotive</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-gray-100 min-h-screen">

<main class="max-w-3xl mx-auto px-4 py-10">

    <div class="bg-white rounded-xl shadow p-8">

        <h1 class="text-3xl font-bold mb-2">
            Add a Vehicle
        </h1>

        <p class="text-gray-600 mb-8">
            Submit your vehicle for marketplace approval.
        </p>

        @if($errors->any())
            <div class="bg-red-50 text-red-700 p-4 rounded mb-6">
                <ul class="list-disc pl-5">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form
            method="POST"
            action="{{ route('dealer.vehicles.store') }}"
            enctype="multipart/form-data"
            class="space-y-5"
        >
            @csrf

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                <div>
                    <label for="brand" class="block mb-2">Brand</label>
                    <input id="brand" name="brand" required maxlength="100"
                        value="{{ old('brand') }}"
                        class="w-full border rounded-lg p-3">
                </div>

                <div>
                    <label for="model" class="block mb-2">Model</label>
                    <input id="model" name="model" required maxlength="100"
                        value="{{ old('model') }}"
                        class="w-full border rounded-lg p-3">
                </div>

                <div>
                    <label for="manufacture_year" class="block mb-2">Manufacture Year</label>
                    <input id="manufacture_year" type="number"
                        name="manufacture_year" min="1900" max="2100" required
                        value="{{ old('manufacture_year') }}"
                        class="w-full border rounded-lg p-3">
                </div>

                <div>
                    <label for="price" class="block mb-2">Price (KES)</label>
                    <input id="price" type="number" name="price"
                        min="1" step="0.01" required
                        value="{{ old('price') }}"
                        class="w-full border rounded-lg p-3">
                </div>

                <div>
                    <label for="mileage" class="block mb-2">Mileage (KM)</label>
                    <input id="mileage" type="number" name="mileage" min="0"
                        value="{{ old('mileage') }}"
                        class="w-full border rounded-lg p-3">
                </div>

                <div>
                    <label for="transmission" class="block mb-2">Transmission</label>
                    <select id="transmission" name="transmission" required
                        class="w-full border rounded-lg p-3">
                        <option value="">Select transmission</option>
                        <option value="automatic" @selected(old('transmission') === 'automatic')>Automatic</option>
                        <option value="manual" @selected(old('transmission') === 'manual')>Manual</option>
                    </select>
                </div>

                <div>
                    <label for="fuel_type" class="block mb-2">Fuel Type</label>
                    <select id="fuel_type" name="fuel_type" required
                        class="w-full border rounded-lg p-3">
                        <option value="">Select fuel type</option>
                        @foreach(['petrol', 'diesel', 'hybrid', 'electric'] as $fuel)
                            <option value="{{ $fuel }}" @selected(old('fuel_type') === $fuel)>
                                {{ ucfirst($fuel) }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="engine_capacity" class="block mb-2">Engine Capacity (CC)</label>
                    <input id="engine_capacity" type="number"
                        name="engine_capacity" min="0"
                        value="{{ old('engine_capacity') }}"
                        class="w-full border rounded-lg p-3">
                </div>

                <div>
                    <label for="condition" class="block mb-2">Condition</label>
                    <select id="condition" name="condition" required
                        class="w-full border rounded-lg p-3">
                        <option value="">Select condition</option>
                        <option value="brand_new" @selected(old('condition') === 'brand_new')>Brand New</option>
                        <option value="foreign_used" @selected(old('condition') === 'foreign_used')>Foreign Used</option>
                        <option value="locally_used" @selected(old('condition') === 'locally_used')>Locally Used</option>
                    </select>
                </div>

                <div>
                    <label for="location" class="block mb-2">Location</label>
                    <input id="location" name="location" maxlength="255"
                        value="{{ old('location') }}"
                        class="w-full border rounded-lg p-3">
                </div>

            </div>

            <div>
                <label for="description" class="block mb-2">Vehicle Description</label>
                <textarea id="description" name="description" rows="5"
                    maxlength="5000"
                    class="w-full border rounded-lg p-3">{{ old('description') }}</textarea>
            </div>

            <div>
                <label for="images" class="block mb-2">
                    Vehicle Photos (1–10 images, maximum 5 MB each)
                </label>

                <input id="images" type="file" name="images[]"
                    accept=".jpg,.jpeg,.png,.webp"
                    multiple required
                    class="w-full border rounded-lg p-3">
            </div>

            <button type="submit"
                class="bg-blue-700 text-white px-8 py-3 rounded-lg hover:bg-blue-800">
                Submit Vehicle
            </button>

        </form>

    </div>

</main>

</body>
</html>