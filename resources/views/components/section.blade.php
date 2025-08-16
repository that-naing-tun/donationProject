@props(['title', 'icon'])

<section class="bg-white rounded-2xl p-8 shadow-sm">
    <div class="mb-6 flex items-center gap-4">
        <x-icon-box :icon="$icon" />
        <h2 class="text-2xl font-semibold text-gray-800">{{ $title }}</h2>
    </div>
    <div class="space-y-6">
        {{ $slot }}
    </div>
</section>
