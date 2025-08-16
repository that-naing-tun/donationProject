<!-- Add Google Font for Myanmar -->
@if (app()->getLocale() === 'mm')
    <link href="https://fonts.googleapis.com/css2?family=Noto+Sans+Myanmar&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Noto Sans Myanmar', sans-serif;
        }
    </style>
@endif

<nav x-data="{ isOpen: false }" class="bg-white shadow-sm fixed w-full z-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex justify-between items-center h-16">

        <!-- Logo -->
        <a href="/" class="flex items-center space-x-2 no-underline">
            <img src="{{ asset('images/givemm.png') }}" alt="Logo" class="h-10 w-10">
            <span
                class="text-xl font-bold text-teal-600
                {{ app()->getLocale() === 'mm' ? 'text-lg tracking-wide leading-snug' : '' }}">
                {{ __('messages.name') }}
            </span>
        </a>

        <div
            class="hidden md:flex flex-wrap items-center gap-x-6 gap-y-2 {{ app()->getLocale() === 'mm' ? 'text-base' : '' }}">
            <a href="{{ route('personal_campaigns.index') }}"
            class="no-underline {{ request()->routeIs('personal_campaigns.index') ? 'border-b-2 border-teal-600 text-teal-600 font-semibold' : 'text-gray-700 hover:text-teal-600' }}">
            {{ __('messages.campaigns') }}
            </a>

            <a href="{{ route('user.herosection') }}"
            class="no-underline {{ request()->routeIs('user.herosection') ? 'border-b-2 border-teal-600 text-teal-600 font-semibold' : 'text-gray-700 hover:text-teal-600' }}">
            {{ __('messages.fundraiser') ?? 'Fundraiser' }}
            </a>

            <a href="{{ route('about') }}"
            class="no-underline {{ request()->is('about') || request()->is('about/*') ? 'border-b-2 border-teal-600 text-teal-600 font-semibold' : 'text-gray-700 hover:text-teal-600' }}">
            {{ __('messages.about') ?? 'About Us' }}
            </a>

            <a href="{{ route('contact') }}"
            class="no-underline {{ request()->is('contact') || request()->is('contact/*') ? 'border-b-2 border-teal-600 text-teal-600 font-semibold' : 'text-gray-700 hover:text-teal-600' }}">
            {{ __('messages.contact') ?? 'Contact' }}
            </a>


            <!-- Language Switch -->
            <form action="{{ route('language.change.post') }}" method="POST" style="display: inline;">
                @csrf
                <select name="locale" onchange="this.form.submit()"
                    class="text-sm border border-gray-300 rounded-md px-2 py-1">
                    <option value="en" {{ app()->getLocale() === 'en' ? 'selected' : '' }}>English</option>
                    <option value="mm" {{ app()->getLocale() === 'mm' ? 'selected' : '' }}>Myanmar</option>
                </select>
            </form>

            <!-- Search -->
            <form action="{{ route("welcome") }}" method="GET" class="relative">
                <input type="search" name="search" value="{{ request('search') }}" placeholder="{{ __('messages.search') ?? 'Search...' }}"
                    class="w-48 pl-9 pr-3 py-1.5 text-sm border border-gray-300 rounded-md focus:ring-teal-500 focus:border-teal-500" />
                <button type="submit" class="absolute left-2 top-1/2 -translate-y-1/2 text-gray-500">🔍</button>
            </form>
        </div>

        <!-- Auth & Hamburger -->
        <div class="flex items-center space-x-4">
            @guest
                <a href="{{ route('login') }}"
                    class="text-gray-600 hover:text-teal-600 no-underline">{{ __('messages.login') }}</a>
                <a href="{{ route('register') }}"
                    class="text-gray-600 hover:text-teal-600 no-underline">{{ __('messages.register') }}</a>
            @endguest

            @auth
                @php
                    $image = Auth::user()->medias()
                        ->whereHas('type', function ($q) {
                            $q->where('name', 'image');
                        })
                        ->latest()
                        ->first();

                    $imageUrl = $image
                        ? asset('storage/' . $image->url)
                        : asset('images/avatar.avif');
                @endphp

                <div x-data="{ open: false }" class="relative">
                    <button @click="open = !open" class="focus:outline-none flex items-center space-x-2">
                        <img src="{{ $imageUrl }}" alt="User image"
                            class="h-10 w-10 rounded-full border-2 border-teal-500 object-cover shadow" />
                        <span class="text-gray-700 font-medium hidden md:inline">{{ Auth::user()->name }}</span>
                        <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                        </svg>
                    </button>

                    <div x-show="open" @click.away="open = false" x-cloak
                        class="absolute right-0 mt-2 w-48 bg-white rounded-md shadow-lg py-2 z-50">
                        <a href="{{ route('profiles.index') }}"
                            class="block px-4 py-2 text-gray-700 hover:bg-teal-100 no-underline">{{ __('Profile') }}</a>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit"
                                class="block w-full text-left px-4 py-2 text-gray-700 hover:bg-teal-100">{{ __('Logout') }}</button>
                        </form>
                    </div>
                </div>
            @endauth


            <!-- Mobile Toggle -->
            <button @click="isOpen = !isOpen" class="md:hidden">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path x-show="!isOpen" stroke-linecap="round" stroke-linejoin="round"
                        d="M4 6h16M4 12h16M4 18h16" />
                </svg>
            </button>
        </div>
    </div>

    <!-- Mobile Menu -->
    <div x-show="isOpen" @click.away="isOpen = false"
        class="md:hidden px-4 pb-4 space-y-3 bg-white shadow transition-all duration-300">
        <a href="#"
            class="block text-gray-700 hover:text-teal-600">{{ __('messages.campaigns') }}</a>
        <a href="#fundraiser"
            class="block text-gray-700 hover:text-teal-600">{{ __('messages.fundraiser') ?? 'Fundraiser' }}</a>
        <a href="#about" class="block text-gray-700 hover:text-teal-600">{{ __('messages.about') ?? 'About Us' }}</a>
        <a href="#contact"
            class="block text-gray-700 hover:text-teal-600">{{ __('messages.contact') ?? 'Contact' }}</a>
        <form action="/search" method="GET" class="relative">
            <input type="search" name="q" placeholder="{{ __('messages.search') ?? 'Search...' }}"
                class="w-full pl-9 pr-3 py-1.5 text-sm border border-gray-300 rounded-md focus:ring-teal-500 focus:border-teal-500" />
            <button type="submit" class="absolute left-2 top-1/2 -translate-y-1/2 text-gray-500">🔍</button>
        </form>
    </div>
</nav>
