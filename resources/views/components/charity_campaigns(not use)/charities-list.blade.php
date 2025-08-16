<div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-8 px-4">
    @foreach ($charity as $charity)
        <a href="{{ route('charity_campaigns.show', $charity->id) }}"
            class="group block bg-white rounded-2xl shadow-md hover:shadow-xl transition-all duration-300 overflow-hidden">

            <div class="relative">
                <img src="https://images.unsplash.com/photo-1593113598332-cd288d649433?q=80&w=2070&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D"
                    alt="{{ $charity->name }}"
                    class="w-full h-48 object-cover object-center transition-transform duration-300 group-hover:scale-105">
            </div>

            <div class="p-5 space-y-2">
                <h3 class="text-xl font-semibold text-gray-800 truncate">
                    {{ $charity->name }}
                </h3>

                <p class="text-sm text-gray-600">
                    <span class="font-semibold text-sky-700">Purpose:</span>
                    {{ \Illuminate\Support\Str::limit($charity->purpose, 80) }}
                </p>

                <p class="text-sm text-gray-600">
                    <span class="font-semibold text-indigo-600">Board Members:</span>
                    {{ $charity->board_member }}
                </p>

                <p class="text-sm text-gray-600">
                    <span class="font-semibold text-blue-700">Email:</span>
                    {{ $charity->company_email }}
                </p>

                <p class="text-sm text-gray-600">
                    <span class="font-semibold text-green-700">Phone:</span>
                    {{ $charity->company_phone }}
                </p>

                <p class="text-sm text-gray-600">
                    <span class="font-semibold text-purple-700">Address:</span>
                    {{ \Illuminate\Support\Str::limit($charity->company_address, 40) }}
                </p>

                <div class="pt-3">
                    <span
                        class="inline-block bg-teal-600 text-white px-4 py-2 text-sm rounded-lg hover:bg-teal-700 transition">
                        View Details
                    </span>
                </div>
            </div>
        </a>
    @endforeach
</div>
