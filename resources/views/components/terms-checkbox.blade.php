@props(['name' => 'terms', 'id' => 'terms'])

<div class="flex items-center">
    <input
        id="{{ $id }}"
        name="{{ $name }}"
        type="checkbox"
        required
        class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500 mr-2"
        {{ $attributes }}
    />
    <label for="{{ $id }}" class="text-sm text-gray-600">
        {{ __('messages.agree') }}
        <a href="" class="underline hover:text-indigo-600">{{ __('messages.terms') }}</a>
    </label>
</div>

