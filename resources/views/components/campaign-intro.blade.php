@props([
    'title' => 'Make a Real Impact<br />One Campaign at a Time',
    'description' => 'Share your story. Rally support. Fund what matters to you most.',
    'backHref' => route('user.start'),
])

<div class="relative z-10 bg-white/20 backdrop-blur-lg border border-white/30 rounded-3xl shadow-2xl px-12 py-16 max-w-lg">
    <x-back-link :href="$backHref" text=" Back" />

    <h1 class="text-4xl font-bold text-gray-800 mb-4">{!! $title !!}</h1>

    <p class="text-gray-700 text-lg leading-relaxed">
        {{ $description }}
    </p>
</div>
