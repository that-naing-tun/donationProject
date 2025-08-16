@forelse($updates as $update)
    @php
        $user = $data->user;
        $userImage = $user->medias()
            ->whereHas('type', fn($q) => $q->where('name', 'image'))
            ->latest()
            ->first();
        $userImageUrl = $userImage
            ? asset('storage/' . $userImage->url)
            : asset('images/avatar.avif');

        $videos = $update->medias->where('type.name', 'video');
        $images = $update->medias->where('type.name', 'image')->values();
    @endphp

    <div class="bg-gradient-to-br from-white via-gray-50 to-gray-100 p-8 rounded-2xl shadow-xl mb-10 border border-gray-100 transition hover:shadow-2xl">
        {{-- Header --}}
        <div class="flex items-center gap-5 mb-6">
            <img src="{{ $userImageUrl }}" alt="User avatar" class="w-14 h-14 rounded-full object-cover border-2 border-blue-200 shadow-md ring-2 ring-blue-100">
            <div>
                <h3 class="font-bold text-gray-900 text-lg">{{ $user->name ?? 'Anonymous' }}</h3>
                <p class="text-xs text-gray-400">{{ $update->created_at->diffForHumans() }}</p>
            </div>
        </div>

        {{-- Update Text --}}
        <p class="mb-7 text-gray-800 leading-relaxed text-base">
            {{ $update->description }}
        </p>

        {{-- Videos --}}
        @if($videos->isNotEmpty())
            <div class="space-y-6 mb-7">
                @foreach($videos as $media)
                    <video controls
                        class="w-full rounded-xl shadow-lg border border-gray-200"
                        preload="metadata"
                        style="max-height: 400px;"
                        poster="{{ asset('images/video-poster.png') }}">
                        <source src="{{ asset('storage/' . $media->url) }}" type="video/mp4">
                        Your browser does not support the video tag.
                    </video>
                @endforeach
            </div>
        @endif

        {{-- Images --}}
        @if($images->isNotEmpty())
            <div
                x-data="{
                    shown: 3,
                    images: @js($images->map(fn($img) => [
                        'id' => $img->id,
                        'url' => $img->url,
                    ]))
                }"
                class="space-y-6 mb-7"
            >
                <template x-for="(media, idx) in images" :key="media.id">
                    <div x-show="idx < shown">
                        <img :src="'{{ asset('storage') }}/' + media.url"
                            alt="Update photo"
                            class="w-full rounded-xl object-cover shadow-lg cursor-pointer hover:scale-105 hover:shadow-2xl transition-transform duration-300 border border-gray-200"
                            style="max-height: 400px;">
                    </div>
                </template>
                <div x-show="shown < images.length" class="text-center">
                    <button
                        type="button"
                        class="mt-2 px-4 py-2 bg-blue-100 text-blue-700 rounded hover:bg-blue-200 transition"
                        @click="shown = Math.min(shown + 3, images.length)"
                    >
                        See more images
                    </button>
                </div>
            </div>
        @endif

        {{-- Actions --}}
        <div class="flex items-center gap-8 text-gray-500 border-t pt-5">
            <button type="button" aria-label="Like" class="flex items-center gap-2 hover:text-pink-500 transition-colors font-medium">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 fill-current" viewBox="0 0 20 20"><path d="M3.172 5.172a4 4 0 015.656 0L10 6.343l1.172-1.171a4 4 0 115.656 5.656L10 17.657l-6.828-6.829a4 4 0 010-5.656z"/></svg>
                <span>{{ $update->likes_count ?? 0 }}</span>
            </button>
            <button type="button" aria-label="Comments" class="flex items-center gap-2 hover:text-blue-500 transition-colors font-medium">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 fill-current" viewBox="0 0 20 20"><path d="M18 10c0 3.866-3.582 7-8 7a8.964 8.964 0 01-4-.9L2 17l1.9-4a8.964 8.964 0 01-.9-4c0-4.418 3.134-8 7-8s8 3.582 8 8z"/></svg>
                <span>{{ $update->comments_count ?? 0 }}</span>
            </button>
        </div>
    </div>
@empty
    <p class="text-center text-gray-400 italic text-lg">No updates available for this campaign yet.</p>
@endforelse
