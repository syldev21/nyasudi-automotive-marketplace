<div class="p-6">

    <a href="{{ route('admin.dashboard') }}"
       class="text-xl font-black">

        NYASUDI<span class="text-orange-500">ADMIN</span>

    </a>

    <nav class="mt-10 space-y-2">

        <a href="{{ route('admin.dashboard') }}"
           class="block rounded-lg px-4 py-3 hover:bg-slate-800">
            Dashboard
        </a>

        <a href="{{ route('admin.vehicles.pending') }}"
           class="block rounded-lg px-4 py-3 hover:bg-slate-800">
            Vehicle Approvals
        </a>

        @if(Route::has('admin.dealers.pending'))
            <a href="{{ route('admin.dealers.pending') }}"
               class="block rounded-lg px-4 py-3 hover:bg-slate-800">
                Dealer Verification
            </a>
        @endif

        <a href="{{ route('vehicles.index') }}"
           class="block rounded-lg px-4 py-3 hover:bg-slate-800">
            View Marketplace
        </a>

    </nav>

</div>