<?php

namespace App\Http\Controllers;

use App\Models\Vehicle;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class DealerVehicleController extends Controller
{
    public function create(Request $request): View
    {
        abort_unless($request->user()->dealer, 403);

        return view('dealers.vehicles.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $dealer = $request->user()->dealer;

        abort_unless($dealer, 403);

        $validated = $request->validate([
            'brand' => ['required', 'string', 'max:100'],
            'model' => ['required', 'string', 'max:100'],
            'manufacture_year' => ['required', 'integer', 'between:1900,2100'],
            'price' => ['required', 'numeric', 'min:1', 'max:9999999999999.99'],
            'mileage' => ['nullable', 'integer', 'min:0'],
            'transmission' => ['required', 'in:automatic,manual'],
            'fuel_type' => ['required', 'in:petrol,diesel,hybrid,electric'],
            'engine_capacity' => ['nullable', 'integer', 'min:0'],
            'condition' => ['required', 'in:brand_new,foreign_used,locally_used'],
            'location' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:5000'],
            'images' => ['required', 'array', 'min:1', 'max:10'],
            'images.*' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ]);

        $storedPaths = [];

        try {
            DB::transaction(function () use ($dealer, $request, $validated, &$storedPaths) {
                $vehicle = $dealer->vehicles()->create([
                    'brand' => $validated['brand'],
                    'model' => $validated['model'],
                    'manufacture_year' => $validated['manufacture_year'],
                    'price' => $validated['price'],
                    'mileage' => $validated['mileage'] ?? null,
                    'transmission' => $validated['transmission'],
                    'fuel_type' => $validated['fuel_type'],
                    'engine_capacity' => $validated['engine_capacity'] ?? null,
                    'condition' => $validated['condition'],
                    'location' => $validated['location'] ?? null,
                    'description' => $validated['description'] ?? null,
                    'status' => 'pending',
                ]);

                foreach ($request->file('images') as $index => $image) {
                    $path = $image->store('vehicles', 'public');

                    if ($path === false) {
                        throw new \RuntimeException('Image storage failed.');
                    }

                    $storedPaths[] = $path;

                    $vehicle->images()->create([
                        'image_path' => $path,
                        'is_primary' => $index === 0,
                        'sort_order' => $index,
                    ]);
                }
            });
        } catch (\Throwable $exception) {
            foreach ($storedPaths as $path) {
                Storage::disk('public')->delete($path);
            }

            report($exception);

            return back()
                ->withInput()
                ->withErrors([
                    'images' => 'Unable to save the vehicle. Please try again.',
                ]);
        }

        return redirect()
            ->route('dealer.dashboard')
            ->with('success', 'Vehicle submitted for approval!');
    }
}