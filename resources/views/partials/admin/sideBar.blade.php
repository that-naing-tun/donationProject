<aside class="w-64 bg-slate-800 text-white p-6 flex flex-col space-y-6">
    <h1 class="text-2xl font-bold mb-4">Give<span class="text-teal-400">MM</span></h1>

    <nav class="flex flex-col space-y-2 text-sm text-white [&>a]:no-underline [&>a]:text-white">
        <!-- Dashboard -->
        <a href="{{ route('dashboard') }}"
            class="flex items-center space-x-2 py-2 px-4 rounded {{ request()->routeIs('dashboard') ? 'bg-slate-700' : 'hover:bg-slate-700' }}">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round"
                    d="M3 9.75L12 4l9 5.75M4.5 10.5V19a1.5 1.5 0 001.5 1.5h3A1.5 1.5 0 0010.5 19v-3.75A1.5 1.5 0 0112 13.5a1.5 1.5 0 011.5 1.5V19a1.5 1.5 0 001.5 1.5h3a1.5 1.5 0 001.5-1.5v-8.5" />
            </svg>
            <span>{{ __('messages.dashboard') }}</span>
        </a>

        <!-- Users -->
        <a href="{{ url('/users') }}"
            class="flex items-center space-x-2 py-2 px-4 rounded {{ request()->is('users*') ? 'bg-slate-700' : 'hover:bg-slate-700' }}">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round"
                    d="M17.25 6.75A4.5 4.5 0 1112 2.25a4.5 4.5 0 015.25 4.5zM6 21v-2.25A4.5 4.5 0 0110.5 14.25h3A4.5 4.5 0 0118 18.75V21" />
            </svg>
            <span>{{ __('messages.users') }}</span>
        </a>

        <!-- Categories -->
        <a href="{{ url('/categories') }}"
            class="flex items-center space-x-2 py-2 px-4 rounded {{ request()->is('categories*') ? 'bg-slate-700' : 'hover:bg-slate-700' }}">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 10h16M4 14h16M4 18h16" />
            </svg>
            <span>{{ __('messages.categories') }}</span>
        </a>

        <!-- Campaigns -->
        <a href="{{ url('/campaigns') }}"
            class="flex items-center space-x-2 py-2 px-4 rounded {{ request()->is('campaigns*') ? 'bg-slate-700' : 'hover:bg-slate-700' }}">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M4 3v18M4 4h11l-2 4 2 4H4" />
            </svg>
            <span>{{ __('messages.campaigns') }}</span>
        </a>


        <!-- Charities -->
        <a href="{{ url('/charities') }}"
            class="flex items-center space-x-2 py-2 px-4 rounded {{ request()->is('charities*') ? 'bg-slate-700' : 'hover:bg-slate-700' }}">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round"
                    d="M3 15s1-2 4-2 3 2 5 2 3-2 5-2 4 2 4 2M12 7.5l-1.5-1.5a2.121 2.121 0 00-3 3l4.5 4.5 4.5-4.5a2.121 2.121 0 00-3-3L12 7.5z" />
            </svg>
            <span>{{ __('messages.charities') }}</span>
        </a>


        <!-- Donations -->
        <a href="{{ url('/donations') }}"
            class="flex items-center space-x-2 py-2 px-4 rounded {{ request()->is('donations*') ? 'bg-slate-700' : 'hover:bg-slate-700' }}">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round"
                    d="M4.318 6.318a4.5 4.5 0 016.364 0L12 7.636l1.318-1.318a4.5 4.5 0 116.364 6.364L12 20.045l-7.682-7.363a4.5 4.5 0 010-6.364z" />
            </svg>
            <span>{{ __('messages.donations') }}</span>
        </a>

        <!-- Transactions -->
        {{-- <a href="{{ url('/transactions') }}"
        class="flex items-center space-x-2 py-2 px-4 rounded {{ request()->is('transactions*') ? 'bg-slate-700' : 'hover:bg-slate-700' }}">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.5"
                viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round"
                    d="M12 8c-1.333-1.333-4-1-4 1 0 2 4 2 4 4s-2.667 2-4 1m4-5V6m0 12v-2m9-2a9 9 0 11-18 0" />
            </svg>
            <span>{{__('messages.transactions')}}</span>
        </a> --}}

        <!-- Withdraw -->
        {{-- <a href="{{ url('/withdraws') }}"
        class="flex items-center space-x-2 py-2 px-4 rounded {{ request()->is('withdraws*') ? 'bg-slate-700' : 'hover:bg-slate-700' }}">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.5"
                viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round"
                    d="M12 4v12m0 0l-4-4m4 4l4-4m-8 6h8" />
            </svg>
            <span>Withdraws</span>
        </a> --}}
        {{-- <a href="{{ url('/withdraws') }}"
            class="flex items-center space-x-2 py-2 px-4 rounded {{ request()->is('withdraws*') ? 'bg-slate-700' : 'hover:bg-slate-700' }}">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                <rect x="2" y="7" width="20" height="10" rx="2" ry="2" />
                <path stroke-linecap="round" stroke-linejoin="round" d="M2 12h20" />
                <circle cx="12" cy="12" r="3" />
            </svg>
            <span>{{ __('messages.withdrawals') }}</span>
        </a> --}}

        <!-- About -->
        {{-- <a href="{{ url('/about') }}"
           class="flex items-center space-x-2 py-2 px-4 rounded {{ request()->is('about*') ? 'bg-slate-700' : 'hover:bg-slate-700' }}">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.5"
                 viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round"
                      d="M9 17v-2a2 2 0 012-2h2a2 2 0 012 2v2m1 4H8a1 1 0 01-1-1v-4a4 4 0 014-4h2a4 4 0 014 4v4a1 1 0 01-1 1z" />
            </svg>
            <span>About us</span>
        </a> --}}

        <!-- Settings -->
        <a href="{{ route('admin.settings.index') }}"
            class="flex items-center space-x-2 py-2 px-4 rounded {{ request()->is('settings*') ? 'bg-slate-700' : 'hover:bg-slate-700' }}">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round"
                    d="M11.983 13.983a2 2 0 110-3.966 2 2 0 010 3.966zM19.4 15a1.65 1.65 0 01-.33 1.82l-.06.1a1.65 1.65 0 01-1.51.83h-1.26a6.05 6.05 0 01-1.1 1.9l.18 1.27a1.65 1.65 0 01-1.63 1.9h-2.44a1.65 1.65 0 01-1.63-1.9l.18-1.27a6.05 6.05 0 01-1.1-1.9H6.5a1.65 1.65 0 01-1.51-.83l-.06-.1a1.65 1.65 0 01.33-1.82l1.24-1a6.02 6.02 0 010-2l-1.24-1a1.65 1.65 0 01-.33-1.82l.06-.1a1.65 1.65 0 011.51-.83h1.26a6.05 6.05 0 011.1-1.9l-.18-1.27a1.65 1.65 0 011.63-1.9h2.44a1.65 1.65 0 011.63 1.9l-.18 1.27a6.05 6.05 0 011.1 1.9h1.26a1.65 1.65 0 011.51.83l.06.1a1.65 1.65 0 01-.33 1.82l-1.24 1a6.02 6.02 0 010 2l1.24 1z" />
            </svg>
            <span>{{ __('messages.settings') }}</span>
        </a>

        <!-- Logout -->
        @auth
            <form method="POST" action="{{ route('logout') }}" class="pt-4">
                @csrf
                <button type="submit"
                    class="flex items-center gap-3 w-full py-2 px-3 rounded-lg hover:bg-red-100 text-red-600 transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-3A2.25 2.25 0 008.25 5.25V9M4.5 12h15m-3.75 4.5V18a2.25 2.25 0 01-2.25 2.25h-3A2.25 2.25 0 016.75 18v-1.5" />
                    </svg>
                    {{ __('messages.logout') }}
                </button>
            </form>
        @endauth
    </nav>
</aside>
