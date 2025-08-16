@props([
    'name',
    'id' => $name,
    'label' => '',
    // 'required' => true,
    'checked' => false,
    'description' => '',
])

<div class="flex items-start">
    <input
        type="checkbox"
        name="{{ $name }}"
        id="{{ $id }}"
        class="w-4 h-4 text-indigo-600 border-gray-300 rounded focus:ring-indigo-500"
        @checked(old($name, $checked))
        {{-- @if($required) required @endif --}}
    >
    <label for="{{ $id }}" class="ml-2 text-sm text-gray-600">
        {!! $label !!}
    </label>
</div>

<x-input-error :messages="$errors->get($name)" class="mt-1" />
