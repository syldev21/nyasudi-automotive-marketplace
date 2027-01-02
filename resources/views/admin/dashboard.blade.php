
<x-layouts::app :title="__('Administrator Dashboard')">

    <div class="flex h-full w-full flex-1 flex-col gap-6 p-6">

        <div>
            <h1 class="text-2xl font-bold">
                Administrator Dashboard
            </h1>

            <p class="text-gray-500">
                Manage vehicle listings and marketplace approvals.
            </p>
        </div>

        <div class="grid gap-4 md:grid-cols-4">

            <div class="rounded-xl border p-5">
                <p class="text-sm text-gray-500">Total Vehicles</p>
                <h2 class="text-3xl font-bold">
                    {{ $totalVehicles }}
                </h2>
            </div>

            <div class="rounded-xl border p-5">
                <p class="text-sm text-gray-500">Pending Approval</p>
                <h2 class="text-3xl font-bold text-yellow-600">
                    {{ $pendingVehicles }}
                </h2>
            </div>

            <div class="rounded-xl border p-5">
                <p class="text-sm text-gray-500">Approved Vehicles</p>
                <h2 class="text-3xl font-bold text-green-600">
                    {{ $approvedVehicles }}
                </h2>
            </div>

            <div class="rounded-xl border p-5">
                <p class="text-sm text-gray-500">Rejected Vehicles</p>
                <h2 class="text-3xl font-bold text-red-600">
                    {{ $rejectedVehicles }}
                </h2>
            </div>

        </div>

        <div class="rounded-xl border p-6">

            <h2 class="text-lg font-semibold">
                Vehicle Management
            </h2>

            <p class="mt-2 text-gray-500">
                Review submitted vehicles and manage marketplace listings.
            </p>

            <a href="{{ route('admin.vehicles.pending') }}"
               class="mt-4 inline-block rounded-lg bg-blue-600 px-5 py-3 text-white hover:bg-blue-700">

                Review Pending Vehicles

            </a>

        </div>

    </div>

</x-layouts::app>