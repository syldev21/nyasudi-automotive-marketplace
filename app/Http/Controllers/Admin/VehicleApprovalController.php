<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Vehicle;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class VehicleApprovalController extends Controller
{
    public function index(): View
    {
        $vehicles = Vehicle::with(['dealer.user', 'images'])
            ->latest()
            ->paginate(10);
        $status = 'all';

        return view('admin.vehicles.registrations', compact('vehicles', 'status'));
    }
    public function verified(): View
    {
        $vehicles = Vehicle::with(['dealer.user', 'images'])
            ->where('status', 'approved')
            ->latest()
            ->paginate(10);
        $status = 'verified';

        return view('admin.vehicles.registrations', compact('vehicles', 'status'));
    }
    public function pending(): View
    {
        $vehicles = Vehicle::with(['dealer.user', 'images'])
            ->where('status', 'pending')
            ->latest()
            ->paginate(10);
        $status = 'pending';

        return view('admin.vehicles.registrations', compact('vehicles', 'status'));
    }

    public function show(Vehicle $vehicle): View
    {
        $vehicle->load(['dealer.user', 'images']);

        return view('admin.vehicles.show', compact('vehicle'));
    }

    public function approve(Vehicle $vehicle): RedirectResponse
    {
        $approved = DB::transaction(function () use ($vehicle) {

            $listing = Vehicle::whereKey($vehicle->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($listing->status !== 'pending') {
                return false;
            }

            $listing->status = 'approved';
            $listing->reviewed_by = auth()->id();
            $listing->reviewed_at = now();
            $listing->rejection_reason = null;

            $listing->save();

            return true;
        });

        if (!$approved) {
            return back()->with(
                'error',
                'This vehicle has already been reviewed.'
            );
        }

        return redirect()
            ->route('admin.vehicles.pending')
            ->with('success', 'Vehicle approved successfully!');
    }

    public function reject(
        Request $request,
        Vehicle $vehicle
    ): RedirectResponse {

        $validated = $request->validate([
            'rejection_reason' => [
                'required',
                'string',
                'min:10',
                'max:1000'
            ],
        ]);

        $rejected = DB::transaction(function () use ($vehicle, $validated) {

            $listing = Vehicle::whereKey($vehicle->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($listing->status !== 'pending') {
                return false;
            }

            $listing->status = 'rejected';
            $listing->reviewed_by = auth()->id();
            $listing->reviewed_at = now();
            $listing->rejection_reason = $validated['rejection_reason'];

            $listing->save();

            return true;
        });

        if (!$rejected) {
            return back()->with(
                'error',
                'This vehicle has already been reviewed.'
            );
        }

        return redirect()
            ->route('admin.vehicles.pending')
            ->with('success', 'Vehicle rejected successfully.');
    }
}