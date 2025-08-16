<!-- Search Bar -->
<form action="/search" method="GET" class="relative">
    <label for="navbar-search" class="sr-only">Search</label>
    <input type="search" id="navbar-search" name="q"
        class="block w-40 md:w-56 p-2 ps-9 text-sm text-gray-900 border border-gray-300 rounded-lg bg-gray-50 focus:ring-teal-500 focus:border-teal-500 transition"
        placeholder="Search..." required />
    <button type="submit" class="absolute left-2 top-1/2 -translate-y-1/2 text-gray-500 hover:text-teal-600">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 20 20">
            <path stroke-linecap="round" stroke-linejoin="round" d="m19 19-4-4m0-7A7 7 0 1 1 1 8a7 7 0 0 1 14 0Z" />
        </svg>
        <span class="sr-only">Search</span>
    </button>
</form>
