@props(['class' => 'hover:bg-slate-800 hover:scale-[1.01] transform transition-all duration-200 ease-in-out'])

<tr {{ $attributes->merge(['class' => $class]) }}>
    {{ $slot }}
</tr>
