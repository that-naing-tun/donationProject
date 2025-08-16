@props([
    'rows' => 4,
    'disabled' => false,
    'placeholder' => '',
])

<textarea
    {{ $attributes->merge([
        'class' => 'mt-1 block w-full rounded-xl border-gray-300 focus:ring-teal-500 focus:border-teal-500 shadow-sm',
        'rows' => $rows,
        'placeholder' => $placeholder,
    ]) }}
    @disabled($disabled)>{{ $slot ?? old($attributes->get('name')) }}</textarea>
