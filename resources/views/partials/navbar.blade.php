<nav class="bg-slate-950 text-white shadow-lg">

    <div class="mx-auto max-w-7xl px-4">

        <div class="flex h-20 items-center justify-between">

            <a href="{{ route('home') }}"
               class="text-2xl font-black tracking-tight">

                NYASUDI<span class="text-orange-500">AUTO</span>

            </a>

            <div class="hidden items-center gap-8 md:flex">

                <a href="{{ route('home') }}"
                   class="hover:text-orange-400">
                    Home
                </a>

                <a href="{{ route('vehicles.index') }}"
                   class="hover:text-orange-400">
                    Browse Cars
                </a>

                @auth

                    <a href="{{ route('dealer.dashboard') }}"
                       class="hover:text-orange-400">
                        Dealer Dashboard
                    </a>

                @else

                    <a href="{{ route('login') }}"
                       class="hover:text-orange-400">
                        Login
                    </a>

                    <a href="{{ route('register') }}"
                       class="rounded-lg bg-orange-500 px-5 py-2 font-semibold hover:bg-orange-600">
                        Get Started
                    </a>

                @endauth

            </div>

        </div>

    </div>

</nav>