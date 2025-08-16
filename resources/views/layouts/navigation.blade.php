{{-- <!-- Navbar -->
<nav x-data="{ isOpen: false, authModalOpen: false, activeForm: 'login' }" class="bg-white shadow-sm fixed w-full z-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex justify-between items-center h-16">
        <a href="/" class="flex items-center">
            <img src="{{ asset('images/givemm.png') }}" alt="Logo" class="h-10 w-10">
            <span class="ml-2 text-xl font-bold text-teal-600">Golden Kindness</span>
        </a>
        <div class="hidden md:flex items-center space-x-8">
            <a href="#campaigns" class="text-gray-600 hover:text-teal-600">Campaigns</a>
            <a href="#campaigns" class="text-gray-600 hover:text-teal-600">Fundraiser</a>
            <a href="#about" class="text-gray-600 hover:text-teal-600">About Us</a>
            <a href="#contact" class="text-gray-600 hover:text-teal-600">Contact</a>
            <!-- Search Bar Start -->
            <form action="/search" method="GET" class="relative">
                <label for="navbar-search" class="sr-only">Search</label>
                <input type="search" id="navbar-search" name="q"
                    class="block w-40 md:w-56 p-2 ps-9 text-sm text-gray-900 border border-gray-300 rounded-lg bg-gray-50 focus:ring-teal-500 focus:border-teal-500 transition"
                    placeholder="Search..." required />
                <button type="submit"
                    class="absolute left-2 top-1/2 -translate-y-1/2 text-gray-500 hover:text-teal-600">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 20 20">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="m19 19-4-4m0-7A7 7 0 1 1 1 8a7 7 0 0 1 14 0Z" />
                    </svg>
                    <span class="sr-only">Search</span>
                </button>
            </form>
            <!-- Search Bar End -->
        </div>

        <div class="flex items-center space-x-4">
            @guest
                <a href="{{ route('login') }}" class="text-gray-600 hover:text-teal-600">
                    Login
                </a>
                <a href="{{ route('register') }}" class="text-gray-600 hover:text-teal-600">
                    Register
                </a>
            @else
                <span class="text-teal-600 font-semibold hover:text-teal-700">
                    {{ Auth::user()->name }}
                </span>
                <form method="POST" action="{{ route('logout') }}" class="inline">
                    @csrf
                    <button type="submit" class="text-gray-600 hover:text-teal-600">Logout</button>
                </form>
            @endguest
        </div>


    </div>

    <!-- Auth Modal -->
    <div x-show="authModalOpen" x-cloak
        class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
        <div class="bg-white rounded-lg p-8 w-full max-w-md relative">
            <button @click="authModalOpen = false"
                class="absolute top-4 right-4 text-gray-500 hover:text-gray-700">✕</button>
            <template x-if="activeForm === 'login'">
                <x-guest-layout>
                    <x-auth-session-status class="mb-4" :status="session('status')" />
                    @include('auth.login')
                </x-guest-layout>
            </template>
            <template x-if="activeForm === 'register'">
                <x-guest-layout>
                    @include('auth.register')
                </x-guest-layout>
            </template>
        </div>
    </div>
</nav> --}}
