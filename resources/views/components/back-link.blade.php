@props([
    'href',
    'text' => 'Back to Campaign',
])

<a href="{{ $href }}"
    {{ $attributes->merge([
        'class' => 'inline-flex items-center gap-2 text-teal-700 font-semibold rounded-lg px-3 py-2 bg-teal-50 hover:bg-teal-100 transition shadow-sm no-underline'
    ]) }}>
    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
        <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
    </svg>
    {{ $text }}
</a>
