<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Vehicle;
use Illuminate\View\View;
use App\Models\Dealer;

class AdminDashboardController extends Controller
{
    public function index(): View
    {
        $pendingVehicles = Vehicle::where('status', 'pending')->count();

        $approvedVehicles = Vehicle::where('status', 'approved')->count();

        $rejectedVehicles = Vehicle::where('status', 'rejected')->count();

        $totalVehicles = Vehicle::count();
        $pendingDealers = Dealer::where('is_verified', false)->count();

        $verifiedDealers = Dealer::where('is_verified', true)->count();
        $totalDealers = Dealer::count();

        $rejectedDealers = Dealer::where('is_verified', false)->count();

        return view('admin.dashboard', compact(
            'pendingVehicles',
            'approvedVehicles',
            'rejectedVehicles',
            'totalVehicles',
            'pendingDealers',
            'verifiedDealers',
            'totalDealers',
            'rejectedDealers'
        ));
    }
}