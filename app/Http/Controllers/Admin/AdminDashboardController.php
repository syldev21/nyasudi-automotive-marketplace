<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Vehicle;
use Illuminate\View\View;

class AdminDashboardController extends Controller
{
    public function index(): View
    {
        $pendingVehicles = Vehicle::where('status', 'pending')->count();

        $approvedVehicles = Vehicle::where('status', 'approved')->count();

        $rejectedVehicles = Vehicle::where('status', 'rejected')->count();

        $totalVehicles = Vehicle::count();

        return view('admin.dashboard', compact(
            'pendingVehicles',
            'approvedVehicles',
            'rejectedVehicles',
            'totalVehicles'
        ));
    }
}