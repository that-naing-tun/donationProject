@props([
    'variant' => 'default',
])

@php
    $baseClasses = 'inline-flex items-center px-6 py-3 rounded-lg font-semibold text-sm text-white transition ease-in-out duration-150';
    $sharedStyle = 'bg-gray-800 border border-transparent uppercase tracking-widest hover:bg-gray-900 focus:bg-gray-700 active:bg-gray-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2';

    $variants = [
        'default' => 'w-full justify-center ' . $sharedStyle,
        'inline' => 'justify-end ' . $sharedStyle,
    ];
@endphp

<button {{ $attributes->merge([
    'type' => 'submit',
    'class' => "$baseClasses {$variants[$variant]}"
]) }}>
    {{ $slot }}
</button>
