<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Dealer;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class DealerVerificationController extends Controller
{
    /**
     * Display dealerships awaiting verification.
     */
    public function index(): View
    {
        $dealers = Dealer::with('user')
            ->latest()
            ->paginate(10);
        $Status = "all";

        return view('admin.dealers.registration', compact('dealers', "Status"));
    }
    public function registered(): View
    {
        $dealers = Dealer::with('user')
            ->where('is_verified', true)
            ->latest()
            ->paginate(10);
        $Status = "registered";

        return view('admin.dealers.registration', compact('dealers', "Status"));
    }

    public function pending(): View
    {
        $dealers = Dealer::with('user')
            ->where('is_verified', false)
            ->latest()
            ->paginate(10);
        $Status = "pending";

        return view('admin.dealers.registration', compact('dealers', "Status"));
    }
    

    /**
     * Display dealership details.
     */
    public function show(Dealer $dealer): View
    {
        $dealer->load(['user', 'vehicles']);

        return view('admin.dealers.show', compact('dealer'));
    }

    /**
     * Verify a dealership.
     */
    public function approve(Dealer $dealer): RedirectResponse
    {
        if ($dealer->is_verified) {
            return back()
                ->with('error', 'This dealership is already verified.');
        }

        $dealer->is_verified = true;
        $dealer->save();

        return redirect()
            ->route('admin.dealers.pending')
            ->with('success', 'Dealership verified successfully!');
    }
}