<?php

namespace App\Http\Controllers;

use App\Models\Vehicle;
use Illuminate\View\View;

class VehicleController extends Controller
{
    public function index(): View
    {
        $vehicles = Vehicle::query()
            ->with(['dealer', 'images'])
            ->where('status', 'approved')
            ->latest()
            ->paginate(12);

        return view('vehicles.index', compact('vehicles'));
    }
}