@extends('layouts.dashboard-shell')

@section('title', 'Dealership Approvals | Nyasudi Automotive')
@section('page-title', 'Dealership Approvals')

@section('content')
<main class="max-w-4xl mx-auto px-4 py-10">

    <div class="bg-white rounded-xl shadow p-8">

        <div class="flex flex-wrap items-center justify-between gap-4 mb-6">
            <h1 class="text-3xl font-bold">
                {{ $dealer->business_name }}
            </h1>

            @if($dealer->is_verified)
                <span class="rounded-full bg-green-100 px-3 py-1 text-sm font-semibold text-green-800">
                    Verified Dealership
                </span>
            @else
                <span class="rounded-full bg-yellow-100 px-3 py-1 text-sm font-semibold text-yellow-800">
                    Pending Verification
                </span>
            @endif
        </div>

        <div class="space-y-3 mb-8">

            <p>
                <strong>Owner:</strong>
                {{ $dealer->user->name ?? 'N/A' }}
            </p>

            <p>
                <strong>Email:</strong>
                {{ $dealer->user->email ?? 'N/A' }}
            </p>

            <p>
                <strong>Phone:</strong>
                {{ $dealer->phone }}
            </p>

            <p>
                <strong>Location:</strong>
                {{ $dealer->location }}
            </p>

            <p>
                <strong>Status:</strong>
                {{ $dealer->is_verified ? 'Verified' : 'Pending Verification' }}
            </p>

        </div>

        @if(!$dealer->is_verified)

            <form method="POST"
                  action="{{ route('admin.dealers.approve', $dealer) }}">

                @csrf
                @method('PATCH')

                <button type="submit"
                        onclick="return confirm('Verify this dealership?')"
                        class="bg-green-700 text-white px-6 py-3 rounded-lg font-semibold hover:bg-green-800 transition">
                    Verify Dealership
                </button>

            </form>

        @else

            <div class="bg-green-100 text-green-800 p-4 rounded">
                This dealership has already been verified.
            </div>

        @endif

        @php
            $backStatus = $Status ?? $status ?? request('status', 'pending');
            $backRoute = $route ?? request('route', 'admin.dealers.pending');
        @endphp

        <div class="mt-8 border-t border-slate-200 pt-5">
            <div class="flex flex-col items-center justify-between gap-3 text-center text-sm md:flex-row md:text-left">
                <a href="{{ Route::has($backRoute) ? route($backRoute) : route('admin.dealers.pending') }}"
                   class="inline-block font-medium text-blue-600 hover:underline">
                    ←
                    @if ($backStatus == "pending")
                        Back to Pending Dealerships
                    @elseif ($backStatus == "registered")
                        Back to Registered Dealers
                    @elseif ($backStatus == "all")
                        Back to All Dealer Registrations
                    @else
                        Back to Registrations
                    @endif
                </a>

                <a href="{{ route('admin.dashboard') }}"
                   class="inline-block font-medium text-slate-600 hover:text-blue-600 hover:underline">
                    ← Back to Dashboard
                </a>
            </div>
        </div>

    </div>

</main>
@endsection