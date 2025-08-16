@props([
    'title' => 'Launch Your Mission<br />Change the World',
    'description' => 'Tell your story, connect with people, and start your fundraising journey.',
    'image' => 'https://images.unsplash.com/photo-1532629345422-7515f3d16bb6?w=600&auto=format&fit=crop&q=60',
    'backHref' => route('user.start')
])

<div class="min-h-screen flex flex-col lg:flex-row bg-gray-50">
    <!-- Left Hero -->
    <div class="hidden lg:flex w-full lg:w-1/2 bg-indigo-100 items-center justify-center relative">
        <img src="{{ $image }}" alt="Hero" class="absolute inset-0 w-full h-full object-cover opacity-30">
        <x-campaign-intro :title="$title" :description="$description" :backHref="$backHref" />
    </div>

    <!-- Right Form -->
    <div class="w-full lg:w-1/2 flex items-center justify-center p-6">
        <div class="w-full max-w-2xl bg-white p-8 rounded-2xl shadow-md space-y-6">
            {{ $slot }}
        </div>
    </div>
</div>
