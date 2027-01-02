<header class="border-b border-slate-200 bg-white">

    <div class="flex h-18 items-center justify-between gap-4 px-4 md:px-8">

        <div class="flex items-center gap-3">

            <button
                type="button"
                @click="sidebarOpen = true"
                class="rounded-lg border border-slate-200 p-2 lg:hidden"
                aria-label="Open navigation menu">

                ☰
            </button>

            <div>
                <h1 class="font-bold">
                    @yield('page-title', 'Dashboard')
                </h1>

                <p class="hidden text-xs text-slate-500 sm:block">
                    Nyasudi Automotive Marketplace
                </p>
            </div>

        </div>

        <div class="flex items-center gap-3">

            <span class="hidden text-sm font-medium md:block">
                {{ auth()->user()?->name }}
            </span>

            <form method="POST" action="{{ route('logout') }}">
                @csrf

                <button type="submit"
                        class="rounded-lg bg-slate-900 px-4 py-2 text-sm text-white">
                    Logout
                </button>
            </form>

        </div>

    </div>

</header>