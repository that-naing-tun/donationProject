@props([
    'id',
    'name',
    'options' => [],
    'selected' => null,
    'label' => null
])

    <select
        id="{{ $id }}"
        name="{{ $name }}"
        {{ $attributes->merge(['class' => 'w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-indigo-500 focus:border-indigo-500']) }}
    >
        <option disabled {{ is_null($selected) ? 'selected' : '' }}>
            Select {{ $label ?? ucfirst(str_replace('_', ' ', $name)) }}
        </option>

        @foreach ($options as $value => $text)
            <option value="{{ $value }}" {{ (string) $value === (string) $selected ? 'selected' : '' }}>
                {{ $text }}
            </option>
        @endforeach
    </select>

