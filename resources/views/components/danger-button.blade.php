<button
    {{ $attributes->merge([
        'type' => $attributes->get('type', 'button'),
        'class' => 'inline-flex items-center justify-center px-8 py-3 rounded-full bg-gradient-to-r from-teal-500 to-coral-400 hover:from-teal-600 hover:to-coral-500 text-white font-semibold text-sm uppercase tracking-widest transition ease-in-out duration-150 focus:outline-none focus:ring-2 focus:ring-teal-500 focus:ring-offset-2'
    ]) }}>
    {{ $slot }}
</button>
