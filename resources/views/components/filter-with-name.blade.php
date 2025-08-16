@php
    $buttonText = $buttonText ?? 'Search Now';
    // Set the form action to a named route, fallback to current URL if not provided
    $formAction = $formAction ?? route('charities.filter');
@endphp

<div class="bg-gray-50 py-6 border-b mt-12">
    <div class="container mx-auto px-4">
        <form method="GET" action="{{ $formAction }}">
            <div class="flex flex-wrap items-center justify-center gap-4">

                {{-- Search Input --}}
                <input
                    type="text"
                    name="search"
                    value="{{ request('search') }}"
                    placeholder="Search by name..."
                    class="bg-white border border-gray-300 rounded-md px-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-teal-500 focus:border-teal-500 min-w-[250px]"
                    aria-label="Search by name"
                />

                {{-- Search Button --}}
                <button type="submit"
                    class="bg-gray-600 hover:bg-teal-700 text-white px-4 py-2 rounded-md text-sm font-medium transition-colors duration-200 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gray-500">
                    {{ $buttonText }}
                </button>

            </div>
        </form>
    </div>
</div>
