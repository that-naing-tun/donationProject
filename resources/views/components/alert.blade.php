@php
    $baseClasses = "p-4 rounded-xl border text-sm";
    $types = [
        'info' => 'bg-blue-50 text-blue-800 border-blue-200',
        'warning' => 'bg-yellow-50 text-yellow-800 border-yellow-200',
        'success' => 'bg-green-50 text-green-800 border-green-200',
        'danger' => 'bg-red-50 text-red-800 border-red-200',
    ];
    $typeClass = $types[$type] ?? $types['info'];
@endphp

<div {{ $attributes->merge(['class' => "$baseClasses $typeClass"]) }}>
    {{ $slot }}
</div>
