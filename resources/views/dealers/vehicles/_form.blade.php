@php
    $editing = isset($vehicle);
@endphp

<div class="grid gap-5 md:grid-cols-2">

    <div>
        <label for="brand" class="mb-2 block font-medium">Brand</label>
        <input id="brand" name="brand" required maxlength="100"
               value="{{ old('brand', $vehicle->brand ?? '') }}"
               class="w-full rounded-lg border p-3">
    </div>

    <div>
        <label for="model" class="mb-2 block font-medium">Model</label>
        <input id="model" name="model" required maxlength="100"
               value="{{ old('model', $vehicle->model ?? '') }}"
               class="w-full rounded-lg border p-3">
    </div>

    <div>
        <label for="manufacture_year" class="mb-2 block font-medium">Manufacture Year</label>
        <input id="manufacture_year" type="number" name="manufacture_year"
               min="1900" max="2100" required
               value="{{ old('manufacture_year', $vehicle->manufacture_year ?? '') }}"
               class="w-full rounded-lg border p-3">
    </div>

    <div>
        <label for="price" class="mb-2 block font-medium">Price (KES)</label>
        <input id="price" type="number" name="price" min="1" step="0.01" required
               value="{{ old('price', $vehicle->price ?? '') }}"
               class="w-full rounded-lg border p-3">
    </div>

    <div>
        <label for="mileage" class="mb-2 block font-medium">Mileage (KM)</label>
        <input id="mileage" type="number" name="mileage" min="0"
               value="{{ old('mileage', $vehicle->mileage ?? '') }}"
               class="w-full rounded-lg border p-3">
    </div>

    <div>
        <label for="transmission" class="mb-2 block font-medium">Transmission</label>
        <select id="transmission" name="transmission" required
                class="w-full rounded-lg border p-3">
            <option value="">Select transmission</option>
            @foreach(['automatic', 'manual'] as $option)
                <option value="{{ $option }}"
                    @selected(old('transmission', $vehicle->transmission ?? '') === $option)>
                    {{ ucfirst($option) }}
                </option>
            @endforeach
        </select>
    </div>

    <div>
        <label for="fuel_type" class="mb-2 block font-medium">Fuel Type</label>
        <select id="fuel_type" name="fuel_type" required
                class="w-full rounded-lg border p-3">
            <option value="">Select fuel type</option>
            @foreach(['petrol', 'diesel', 'hybrid', 'electric'] as $option)
                <option value="{{ $option }}"
                    @selected(old('fuel_type', $vehicle->fuel_type ?? '') === $option)>
                    {{ ucfirst($option) }}
                </option>
            @endforeach
        </select>
    </div>

    <div>
        <label for="engine_capacity" class="mb-2 block font-medium">Engine Capacity (CC)</label>
        <input id="engine_capacity" type="number" name="engine_capacity" min="0"
               value="{{ old('engine_capacity', $vehicle->engine_capacity ?? '') }}"
               class="w-full rounded-lg border p-3">
    </div>

    <div>
        <label for="condition" class="mb-2 block font-medium">Condition</label>
        <select id="condition" name="condition" required
                class="w-full rounded-lg border p-3">
            <option value="">Select condition</option>
            @foreach(['brand_new', 'foreign_used', 'locally_used'] as $option)
                <option value="{{ $option }}"
                    @selected(old('condition', $vehicle->condition ?? '') === $option)>
                    {{ ucwords(str_replace('_', ' ', $option)) }}
                </option>
            @endforeach
        </select>
    </div>

    <div>
        <label for="location" class="mb-2 block font-medium">Location</label>
        <input id="location" name="location" maxlength="255"
               value="{{ old('location', $vehicle->location ?? '') }}"
               class="w-full rounded-lg border p-3">
    </div>

</div>

<div class="mt-5">
    <label for="description" class="mb-2 block font-medium">Description</label>
    <textarea id="description" name="description" rows="5" maxlength="5000"
              class="w-full rounded-lg border p-3">{{ old('description', $vehicle->description ?? '') }}</textarea>
</div>

@if(!$editing)
    <div class="mt-5">
        <label for="images" class="mb-2 block font-medium">
            Vehicle Photographs (1–10, maximum 5 MB each)
        </label>

        <input id="images" type="file" name="images[]"
               accept=".jpg,.jpeg,.png,.webp"
               multiple required
               class="w-full rounded-lg border p-3">
    </div>
@endif