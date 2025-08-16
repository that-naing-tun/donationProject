<div class="flex flex-col md:flex-row">
    <!-- Modern Sidebar Navigation -->
    <aside class="w-full md:w-64 bg-white border-r border-gray-100 px-6 py-8">
        <nav class="space-y-2">
            <a href="{{ route('profiles.index') }}"
                class="flex items-center px-4 py-3 rounded-xl transition-all duration-300 group no-underline
          {{ request()->routeIs('profiles.index') ? 'bg-teal-50 text-teal-600' : 'text-gray-700 hover:bg-teal-50' }}">
                <div
                    class="w-8 h-8 rounded-lg flex items-center justify-center
                {{ request()->routeIs('profiles.index') ? 'bg-teal-200' : 'bg-teal-100 group-hover:bg-teal-200' }}">
                    <i
                        class="fas fa-home text-sm {{ request()->routeIs('profiles.index') ? 'text-teal-600' : 'text-teal-600' }}"></i>
                </div>
                <span class="ml-3 font-medium">Overview</span>
            </a>

            <a href="{{ route('profiles.edit', ['userId' => Auth::id()]) }}"
                class="flex items-center px-4 py-3 rounded-xl transition-all duration-300 group no-underline
          {{ request()->routeIs('profiles.edit') ? 'bg-teal-50 text-teal-600' : 'text-gray-700 hover:bg-teal-50' }}">
                <div
                    class="w-8 h-8 rounded-lg flex items-center justify-center
                {{ request()->routeIs('profiles.edit') ? 'bg-teal-200' : 'bg-teal-100 group-hover:bg-teal-200' }}">
                    <i
                        class="fas fa-cog text-sm {{ request()->routeIs('profiles.edit') ? 'text-teal-600' : 'text-teal-600' }}"></i>
                </div>
                <span class="ml-3 font-medium">Settings</span>
            </a>

            <a href="{{ route('profiles.campaign') }}"
                class="flex items-center px-4 py-3 rounded-xl transition-all duration-300 group no-underline
          {{ request()->routeIs('profiles.campaign') ? 'bg-teal-50 text-teal-600' : 'text-gray-700 hover:bg-teal-50' }}">
                <div
                    class="w-8 h-8 rounded-lg flex items-center justify-center
                {{ request()->routeIs('profiles.campaign') ? 'bg-teal-200' : 'bg-teal-100 group-hover:bg-teal-200' }}">
                    <i
                        class="fas fa-bullhorn text-sm {{ request()->routeIs('profiles.campaign') ? 'text-teal-600' : 'text-teal-600' }}"></i>
                </div>
                <span class="ml-3 font-medium">Campaigns</span>
            </a>

            <a href="{{ route('profiles.donations') }}"
                class="flex items-center px-4 py-3 rounded-xl transition-all duration-300 group no-underline
          {{ request()->routeIs('profiles.donations') ? 'bg-teal-50 text-teal-600' : 'text-gray-700 hover:bg-teal-50' }}">
                <div
                    class="w-8 h-8 rounded-lg flex items-center justify-center
                {{ request()->routeIs('profiles.donations') ? 'bg-teal-200' : 'bg-teal-100 group-hover:bg-teal-200' }}">
                    <i
                        class="fas fa-hand-holding-heart text-sm {{ request()->routeIs('profiles.donations') ? 'text-teal-600' : 'text-teal-600' }}"></i>
                </div>
                <span class="ml-3 font-medium">Donations</span>
            </a>

        </nav>

        <form method="POST" action="{{ route('logout') }}" class="mt-8">
            @csrf
            <button type="submit"
                class="w-full flex items-center px-4 py-2.5 rounded-xl text-red-600 hover:bg-red-50 transition-colors duration-300">
                <div class="w-8 h-8 bg-red-100 rounded-lg flex items-center justify-center">
                    <i class="fas fa-sign-out-alt text-sm"></i>
                </div>
                <span class="ml-3 font-medium">Logout</span>
            </button>
        </form>
    </aside>
