<?php

namespace App\Http\Controllers;

use App\Models\Vehicle;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class DealerVehicleController extends Controller
{
    /**
     * Ensure the authenticated user has a verified dealership.
     */
    private function verifiedDealer(Request $request)
    {
        $dealer = $request->user()?->dealer;

        abort_unless($dealer, 403, 'You must register a dealership first.');

        abort_unless(
            $dealer->is_verified,
            403,
            'Your dealership must be verified before managing vehicles.'
        );

        return $dealer;
    }

    /**
     * Ensure the vehicle belongs to the authenticated dealer.
     */
    private function ownedVehicle(Request $request, Vehicle $vehicle): Vehicle
    {
        $dealer = $this->verifiedDealer($request);

        abort_unless(
            $vehicle->dealer_id === $dealer->id,
            403,
            'You are not authorized to manage this vehicle.'
        );

        return $vehicle;
    }

    /**
     * Display dealer's vehicles.
     */
    public function index(Request $request): View
    {
        $dealer = $this->verifiedDealer($request);

        $vehicles = $dealer->vehicles()
            ->with('images')
            ->latest()
            ->paginate(10);

        return view('dealers.vehicles.index', compact('vehicles'));
    }

    /**
     * Display vehicle registration form.
     */
    public function create(Request $request): View
    {
        $this->verifiedDealer($request);

        return view('dealers.vehicles.create');
    }

    /**
     * Save a new vehicle listing.
     */
    public function store(Request $request): RedirectResponse
    {
        $dealer = $this->verifiedDealer($request);

        $validated = $request->validate($this->vehicleRules(true));

        $storedPaths = [];

        try {
            DB::transaction(function () use ($dealer, $validated, $request, &$storedPaths) {

                $vehicle = $dealer->vehicles()->create(
                    $this->vehicleData($validated) + [
                        'status' => 'pending',
                    ]
                );

                foreach ($request->file('images', []) as $index => $image) {

                    $path = $image->store('vehicles', 'public');

                    if ($path === false) {
                        throw new \RuntimeException('Image upload failed.');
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

    /**
     * Display a dealer's vehicle.
     */
    public function show(Request $request, Vehicle $vehicle): View
    {
        $vehicle = $this->ownedVehicle($request, $vehicle);

        $vehicle->load('images');

        return view('dealers.vehicles.show', compact('vehicle'));
    }

    /**
     * Display vehicle editing form.
     */
    public function edit(Request $request, Vehicle $vehicle): View
    {
        $vehicle = $this->ownedVehicle($request, $vehicle);

        abort_unless(
            in_array($vehicle->status, ['pending', 'rejected'], true),
            403,
            'Only pending or rejected vehicles can be edited.'
        );

        $vehicle->load('images');

        return view('dealers.vehicles.edit', compact('vehicle'));
    }

    /**
     * Update vehicle details.
     */
    public function update(
        Request $request,
        Vehicle $vehicle
    ): RedirectResponse {

        $vehicle = $this->ownedVehicle($request, $vehicle);

        abort_unless(
            in_array($vehicle->status, ['pending', 'rejected'], true),
            403,
            'This vehicle cannot be edited.'
        );

        $validated = $request->validate($this->vehicleRules(false));

        DB::transaction(function () use ($vehicle, $validated) {

            $vehicle->fill($this->vehicleData($validated));

            // Editing a rejected listing submits it for another review.
            $vehicle->status = 'pending';
            $vehicle->reviewed_by = null;
            $vehicle->reviewed_at = null;
            $vehicle->rejection_reason = null;

            $vehicle->save();
        });

        return redirect()
            ->route('dealer.dashboard')
            ->with('success', 'Vehicle updated and submitted for approval!');
    }

    /**
     * Delete a vehicle and its images.
     */
    public function destroy(
        Request $request,
        Vehicle $vehicle
    ): RedirectResponse {

        $vehicle = $this->ownedVehicle($request, $vehicle);

        abort_unless(
            in_array($vehicle->status, ['pending', 'rejected'], true),
            403,
            'Approved vehicles cannot be deleted by dealers.'
        );

        $paths = $vehicle->images()->pluck('image_path')->all();

        DB::transaction(function () use ($vehicle) {
            $vehicle->delete();
        });

        foreach ($paths as $path) {
            Storage::disk('public')->delete($path);
        }

        return redirect()
            ->route('dealer.dashboard')
            ->with('success', 'Vehicle deleted successfully.');
    }

    /**
     * Shared vehicle validation rules.
     */
    private function vehicleRules(bool $creating): array
    {
        return [
            'brand' => ['required', 'string', 'max:100'],
            'model' => ['required', 'string', 'max:100'],
            'manufacture_year' => ['required', 'integer', 'between:1900,2100'],
            'price' => ['required', 'numeric', 'min:1', 'max:9999999999999.99'],
            'mileage' => ['nullable', 'integer', 'min:0'],
            'transmission' => ['required', Rule::in(['automatic', 'manual'])],
            'fuel_type' => ['required', Rule::in(['petrol', 'diesel', 'hybrid', 'electric'])],
            'engine_capacity' => ['nullable', 'integer', 'min:0'],
            'condition' => [
                'required',
                Rule::in(['brand_new', 'foreign_used', 'locally_used']),
            ],
            'location' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:5000'],

            'images' => [
                $creating ? 'required' : 'sometimes',
                'array',
                'min:1',
                'max:10',
            ],

            'images.*' => [
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:5120',
            ],
        ];
    }

    /**
     * Extract only permitted vehicle fields.
     */
    private function vehicleData(array $validated): array
    {
        return collect($validated)
            ->only([
                'brand',
                'model',
                'manufacture_year',
                'price',
                'mileage',
                'transmission',
                'fuel_type',
                'engine_capacity',
                'condition',
                'location',
                'description',
            ])
            ->all();
    }
}