<form action="{{ url()->current() }}" method="GET" class="mb-4">
    <div class="flex items-center space-x-2">
        <input type="text" name="search" value="{{ request('search') }}"
            class="px-4 py-2 rounded-lg bg-slate-700 text-gray-200 placeholder-gray-400 focus:outline-none focus:ring focus:ring-blue-500"
            placeholder="{{__('messages.search') }}">
        <button type="submit"
            class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">
            {{__('messages.search') }}
        </button>
    </div>
</form>

