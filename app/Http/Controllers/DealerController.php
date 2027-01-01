<?php

namespace App\Http\Controllers;

use App\Models\Dealer;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class DealerController extends Controller
{
    public function create(): View
    {
        abort_if(auth()->user()->dealer()->exists(), 403);

        return view('dealers.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $user = $request->user();

        if ($user->dealer()->exists()) {
            return redirect()->route('dealer.dashboard');
        }

        $validated = $request->validate([
            'business_name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:30'],
            'location' => ['required', 'string', 'max:255'],
        ]);

        $user->dealer()->create($validated);

        return redirect()
            ->route('dealer.dashboard')
            ->with('success', 'Dealership registered successfully!');
    }

    public function dashboard(Request $request): View
    {
        $dealer = $request->user()->dealer;

        abort_unless($dealer, 403);

        $vehicles = $dealer->vehicles()
            ->latest()
            ->paginate(10);

        return view('dealers.dashboard', compact('dealer', 'vehicles'));
    }
}