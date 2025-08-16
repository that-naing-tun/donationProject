@props(['status'])

@php
    $status = strtolower($status ?? 'unknown');
    $classes = [
        'pending'   => 'bg-yellow-500 text-black',
        'approved'  => 'bg-green-600 text-white',
        'active'    => 'bg-blue-600 text-white',
        'completed' => 'bg-emerald-500 text-white',
        'rejected'  => 'bg-red-600 text-white',
        'suspended' => 'bg-orange-500 text-black',
        'failed'    => 'bg-gray-800 text-white',
        'processing' => 'bg-blue-500 text-white',
    ];

    $badgeClass = $classes[$status] ?? 'bg-gray-500 text-white';
@endphp

<span class="px-3 py-1 rounded-full text-xs font-semibold {{ $badgeClass }}">
    {{ ucfirst($status) }}
</span>
