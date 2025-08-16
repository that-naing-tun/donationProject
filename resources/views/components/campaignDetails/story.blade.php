    @php
    use Illuminate\Support\Str;

    $sentences = preg_split('/(?<=[.?!])\s+/', trim($campaign->description));

    $chunks = array_chunk($sentences, ceil(count($sentences) / 4));

    $paragraphs = array_map(function ($chunk) {
        return implode(' ', $chunk);
    }, $chunks);

    $images = $campaign->medias->where('type.name', 'image')->take(4)->values();
@endphp

<div class="prose max-w-none mb-8 text-gray-700">

    {{-- Campaign Videos --}}
    @if($campaign->medias->where('type.name', 'video')->isNotEmpty())
        <div class="mb-10">
            <h2 class="text-2xl font-semibold mb-4 text-gray-900">Campaign Video</h2>
            <div class="space-y-6">
                @foreach ($campaign->medias->where('type.name', 'video') as $media)
                    <video controls class="w-full rounded-lg shadow-lg">
                        <source src="{{ asset('storage/' . $media->url) }}" type="video/mp4">
                        Your browser does not support the video tag.
                    </video>
                    @if($media->alt_text)
                        <p class="text-sm text-gray-500 mt-1 italic">{{ $media->alt_text }}</p>
                    @endif
                @endforeach
            </div>
        </div>
    @endif

    <div class="mb-6">
        <h2 class="text-2xl font-semibold mb-4 text-gray-900">Campaign Story</h2>

        @for($i = 0; $i < count($paragraphs); $i++)
            <p class="leading-relaxed mb-4">{{ $paragraphs[$i] }}</p>

            @if(isset($images[$i]))
                <figure class="overflow-hidden rounded-lg shadow-md mb-6">
                    <img src="{{ asset('storage/' . $images[$i]->url) }}"
                         alt="{{ $images[$i]->alt_text ?? 'Campaign image' }}"
                         class="w-full max-h-96 object-cover mx-auto" />
                    @if($images[$i]->alt_text)
                        <figcaption class="text-sm text-center text-gray-500 mt-2 px-2">
                            {{ $images[$i]->alt_text }}
                        </figcaption>
                    @endif
                </figure>
            @endif
        @endfor
    </div>

    @if($campaign->remark)
        <div class="bg-gray-50 border-l-4 border-teal-500 p-4 mb-8 rounded shadow-sm">
            <h3 class="font-semibold text-teal-700 mb-2">Remark</h3>
            <p class="text-gray-700">{{ $campaign->remark }}</p>
        </div>
    @endif

</div>

