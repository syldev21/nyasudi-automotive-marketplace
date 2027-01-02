@extends('layouts.dashboard-shell')

@section('title', 'Dealership Approvals | Nyasudi Automotive')
@section('page-title', 'Dealership Approvals')

@section('content')
<main class="max-w-6xl mx-auto px-4 py-10">

    @php
        $currentStatus = $Status ?? $status ?? 'pending';
        $route = match($currentStatus) {
            'registered' => 'admin.dealers.registered',
            'all' => 'admin.dealers.all',
            default => 'admin.dealers.pending',
        };
    @endphp

    <h1 class="text-3xl font-bold mb-6">
        @if($currentStatus === 'pending')
            Pending Dealership Verifications
        @elseif($currentStatus === 'registered')
            Registered Dealers
        @else
            All Dealership Registrations
        @endif
    </h1>

    @if(session('success'))
        <div class="bg-green-100 text-green-800 p-4 rounded mb-6">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="bg-red-100 text-red-800 p-4 rounded mb-6">
            {{ session('error') }}
        </div>
    @endif

    <div class="bg-white rounded-xl shadow p-6">

        @forelse($dealers as $dealer)

            <div class="border-b last:border-b-0 py-5 flex flex-col md:flex-row md:items-center md:justify-between gap-4">

                <div>
                    <div class="flex items-center gap-3">
                        <h2 class="text-xl font-semibold">
                            {{ $dealer->business_name }}
                        </h2>

                        @if($dealer->is_verified)
                            <span class="rounded-full bg-green-100 px-2.5 py-0.5 text-xs font-semibold text-green-800">
                                Verified
                            </span>
                        @else
                            <span class="rounded-full bg-yellow-100 px-2.5 py-0.5 text-xs font-semibold text-yellow-800">
                                Pending
                            </span>
                        @endif
                    </div>

                    <p class="text-gray-600 mt-1">
                        {{ $dealer->location }}
                    </p>

                    <p class="text-sm text-gray-500">
                        Owner: {{ $dealer->user->name ?? 'N/A' }}
                    </p>

                    <p class="text-sm text-gray-500">
                        Registered: {{ $dealer->created_at->format('d M Y') }}
                    </p>
                </div>

                <a href="{{ route('admin.dealers.show', ['dealer' => $dealer, 'status' => $currentStatus, 'route' => $route]) }}"
                   class="bg-blue-700 text-white px-5 py-3 rounded-lg hover:bg-blue-800 text-center font-semibold transition">
                    Review Dealership
                </a>

            </div>

        @empty

            <p class="text-gray-500 text-center py-10">
                No dealerships found in this category.
            </p>

        @endforelse

        <div class="mt-6">
            {{ $dealers->links() }}
        </div>

    </div>
    <div class="mt-8 border-t border-slate-200 pt-5">
                    <a href="{{ route('admin.dashboard') }}"
                   class="inline-block font-medium text-slate-600 hover:text-blue-600 hover:underline">
                    ← Back to Dashboard
                </a>

</main>
@endsection