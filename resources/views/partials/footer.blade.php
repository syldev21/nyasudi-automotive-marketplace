<footer class="bg-slate-950 text-slate-300">

    <div class="mx-auto grid max-w-7xl gap-10 px-4 py-12 md:grid-cols-3">

        <div>
            <h2 class="text-2xl font-black text-white">
                NYASUDI<span class="text-orange-500">AUTO</span>
            </h2>

            <p class="mt-4 text-sm leading-7">
                Your trusted automotive marketplace for discovering
                vehicles and connecting with dealers.
            </p>
        </div>

        <div>
            <h3 class="mb-4 font-bold text-white">Quick Links</h3>

            <ul class="space-y-3 text-sm">
                <li>
                    <a href="{{ route('home') }}" class="hover:text-orange-400">
                        Home
                    </a>
                </li>

                <li>
                    <a href="{{ route('vehicles.index') }}" class="hover:text-orange-400">
                        Browse Vehicles
                    </a>
                </li>
            </ul>
        </div>

        <div>
            <h3 class="mb-4 font-bold text-white">Contact</h3>

            <p class="text-sm">Nairobi, Kenya</p>
            <p class="mt-2 text-sm">Customer support coming soon</p>
        </div>

    </div>

    <div class="border-t border-slate-800">
    <div class="mx-auto flex max-w-7xl flex-col items-center justify-between gap-2 px-4 py-5 text-center text-sm md:flex-row md:text-left">
        <p>© {{ date('Y') }} Nyasudi Automotive Marketplace. All rights reserved.</p>
        <p class="text-slate-400">Designed and developed by 
            <a href="https://your-url-here.com" target="_blank" rel="noopener noreferrer" class="font-medium text-slate-200 transition hover:text-orange-400">
                    Codewave Technologies Inc.
            </a>
        </p>
    </div>
</div>

</footer>