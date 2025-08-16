@props([
    'title' => 'Start a Fundraiser',
    'subtitle' => 'Start making a difference today',
])

<div class="text-center">
    <h2 class="text-3xl font-extrabold text-gray-900 mb-2">{!! $title !!}</h2>
    <p class="text-gray-600">{{ $subtitle }}</p>
</div>
