@props(['class' => ''])

<th {{ $attributes->merge(['class' => 'px-6 py-3 uppercase text-xs tracking-wider text-gray-400']) }}>
    {{ $slot }}
</th>
