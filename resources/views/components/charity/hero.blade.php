@php
    $image = $charity->medias->first(fn($m) => strtolower($m->type->name ?? '') === 'image');
    $imageUrl = $image && $image->url ? asset('storage/' . ltrim($image->url, '/')) : null;
@endphp

<section class="relative bg-white min-h-[60vh] flex flex-col md:flex-row items-center max-w-7xl mx-auto rounded-lg shadow-lg overflow-hidden">
    @if ($imageUrl)
        <div class="md:w-1/2 h-64 md:h-auto overflow-hidden">
            <img src="{{ $imageUrl }}" alt="Charity Image"
                 class="w-full h-full object-cover transition-transform duration-700 ease-in-out hover:scale-105" />
        </div>
    @else
        <div class="md:w-1/2 h-64 md:h-auto bg-gradient-to-tr from-purple-600 via-pink-500 to-red-500 flex items-center justify-center">
            <svg class="w-20 h-20 text-white opacity-70" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"/>
            </svg>
        </div>
    @endif

    <div class="md:w-1/2 p-10 flex flex-col justify-center space-y-6 bg-gray-50">
        <span class="inline-block px-4 py-1 text-sm font-semibold rounded-full bg-green-100 text-green-800 w-max">
            {{ $charity->status->name ?? 'Active' }}
        </span>

        <h1 class="text-3xl font-extrabold text-gray-900 leading-tight">
            {{ $charity->name }}
        </h1>

        <p class="text-gray-700 text-lg leading-relaxed">
            {{ $charity->purpose }}
        </p>


    </div>
</section>
