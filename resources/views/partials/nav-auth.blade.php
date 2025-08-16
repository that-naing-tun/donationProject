@guest
    <a href="{{ route('login') }}" class="text-gray-600 hover:text-teal-600">Login</a>
    <a href="{{ route('register') }}" class="text-gray-600 hover:text-teal-600">Register</a>
@endguest

@auth
    <span class="text-teal-600 font-semibold hover:text-teal-700">
        {{ Auth::user()->name }}
    </span>
    <form method="POST" action="{{ route('logout') }}" class="inline">
        @csrf
        <button type="submit" class="text-gray-600 hover:text-teal-600">Logout</button>
    </form>
@endauth
