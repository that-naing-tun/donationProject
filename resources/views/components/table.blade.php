@props(['class' => 'min-w-full divide-y divide-slate-700 text-sm text-left text-gray-300'])

<div class="overflow-x-auto bg-slate-600 shadow rounded-xl">
    <table {{ $attributes->merge(['class' => $class]) }}>
        {{ $slot }}
    </table>
</div>
