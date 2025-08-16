@props(['icon', 'title'])
<div {{ $attributes->merge(['class' => 'flex items-start space-x-4']) }}>
    <div class="w-12 h-12 bg-indigo-100 text-indigo-600 rounded-xl flex items-center justify-center text-xl">
        <i class="{{ $icon }}"></i>
    </div>
    <div>
        <h3 class="font-semibold text-gray-800">{{ $title }}</h3>
        <div class="text-gray-600 text-sm mt-1">{{ $slot }}</div>
    </div>
</div>
