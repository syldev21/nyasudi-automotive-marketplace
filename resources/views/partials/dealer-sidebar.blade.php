<div class="p-6">

    <a href="{{ route('dealer.dashboard') }}"
       class="text-xl font-black">

        NYASUDI<span class="text-orange-500">DEALER</span>

    </a>

    <nav class="mt-10 space-y-2">

        <a href="{{ route('dealer.dashboard') }}"
           class="block rounded-lg px-4 py-3 hover:bg-slate-800">
            Dashboard
        </a>

        <a href="{{ route('dealer.vehicles.index') }}"
           class="block rounded-lg px-4 py-3 hover:bg-slate-800">
            My Vehicles
        </a>

        <a href="{{ route('dealer.vehicles.create') }}"
           class="block rounded-lg px-4 py-3 hover:bg-slate-800">
            Add Vehicle
        </a>

        <a href="{{ route('vehicles.index') }}"
           class="block rounded-lg px-4 py-3 hover:bg-slate-800">
            View Marketplace
        </a>

    </nav>

</div>