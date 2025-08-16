@php
    $authUser = Auth::user();
@endphp

<div class="flex justify-between items-center mb-6">
    <h2 class="text-2xl font-bold">
        @if($authUser->hasRole('Admin'))
            {{__('messages.admin_dashboard')}}
        @else
            {{__('messages.editor_dashboard')}}
        @endif
    </h2>

    <div class="flex items-center space-x-4">

        <!-- Notification Icon -->
        <div class="relative">
            <button id="notificationToggle" aria-expanded="false" aria-controls="notificationMenu" class="relative focus:outline-none">
                <svg class="w-6 h-6 text-gray-600" fill="none" stroke="currentColor" stroke-width="1.5"
                     viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round"
                          d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6 6 0 00-5-5.917V4a1 1 0 10-2 0v1.083A6 6 0 006 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                </svg>
                <span id="notificationDot" class="absolute top-0 right-0 inline-block w-2 h-2 bg-red-500 rounded-full {{ isset($unreadNotifications) && $unreadNotifications->count() > 0 ? '' : 'hidden' }}"></span>
            </button>

            <!-- Notification Dropdown -->
            <div id="notificationMenu" class="absolute right-0 mt-2 w-72 bg-white rounded shadow-lg p-4 text-sm text-gray-700 hidden z-50">
                <p class="font-semibold mb-2">{{__('messages.notifications')}}</p>
                <ul id="notificationList" class="space-y-2">
                    @if(isset($unreadNotifications) && $unreadNotifications->count() > 0)
                        @foreach ($unreadNotifications as $notification)
                            <li class="border-b pb-2 flex justify-between items-center cursor-pointer" data-id="{{ $notification->id }}">
                                <div>
                                    <span class="font-semibold">{{ $notification->data['message'] ?? 'Notification' }}</span>
                                    @if(isset($notification->data['url']))
                                        <a href="{{ $notification->data['url'] }}" class="text-blue-600 hover:underline text-xs block mt-1 notification-link">View Details</a>
                                    @endif
                                </div>
                                <button class="dismiss-btn text-red-600 text-xs ml-2 hover:underline cursor-pointer">Dismiss</button>
                            </li>
                        @endforeach
                    @else
                        <li class="border-b pb-2" id="noAlerts">No new alerts</li>
                    @endif
                </ul>
            </div>
        </div>

        @php
            $authUser = Auth::user();
            $userImage = $authUser->medias()
                ->whereHas('type', function ($q) {
                    $q->where('name', 'image');
                })
                ->latest()
                ->first();

            $userImageUrl = $userImage
                ? asset('storage/' . $userImage->url)
                : asset('images/avatar.avif');
        @endphp

        <!-- Admin Profile with Dropdown -->
        <div class="relative group" id="dropdownToggle">
            <div class="flex items-center space-x-2 bg-white px-3 py-2 rounded shadow cursor-pointer">

                {{-- <div class="w-8 h-8 bg-gray-300 rounded-full"></div> --}}

                <img src="{{ $userImageUrl }}" alt="User Avatar"
                    class="w-8 h-8 rounded-full object-cover border-2 border-teal-500 shadow-sm">

                <span class="text-sm font-medium text-gray-700">
                    {{ $authUser->name ?? 'Admin' }}
                </span>
            </div>

            <div id="dropdownMenu" class="absolute right-0 mt-2 w-40 bg-white rounded shadow-lg text-sm text-gray-700 hidden z-50">
                <a href="{{ url('/profile') }}" class="block px-4 py-2 hover:bg-gray-100">Profile</a>
                {{-- <a href="{{ url('/settings') }}" class="block px-4 py-2 hover:bg-gray-100">Settings</a> --}}
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="w-full text-left px-4 py-2 hover:bg-gray-100 text-red-600">Logout</button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    window.Laravel = {
        userId: {{ auth()->check() ? auth()->id() : 'null' }},
        csrfToken: '{{ csrf_token() }}'
    };
</script>

<script src="{{ mix('js/app.js') }}"></script>

<script>
    // Profile dropdown toggle
    const toggle = document.getElementById('dropdownToggle');
    const menu = document.getElementById('dropdownMenu');
    toggle.addEventListener('click', () => menu.classList.toggle('hidden'));
    document.addEventListener('click', (event) => {
        if (!menu.contains(event.target) && !toggle.contains(event.target)) {
            menu.classList.add('hidden');
        }
    });

    // Notification dropdown toggle
    const notificationToggle = document.getElementById('notificationToggle');
    const notificationMenu = document.getElementById('notificationMenu');
    notificationToggle.addEventListener('click', (e) => {
        e.stopPropagation();
        const isHidden = notificationMenu.classList.toggle('hidden');
        notificationToggle.setAttribute('aria-expanded', !isHidden);
    });
    document.addEventListener('click', (event) => {
        if (!notificationMenu.contains(event.target) && !notificationToggle.contains(event.target)) {
            notificationMenu.classList.add('hidden');
            notificationToggle.setAttribute('aria-expanded', false);
        }
    });
</script>
