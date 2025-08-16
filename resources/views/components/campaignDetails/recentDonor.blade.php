<div class="bg-white border p-4 rounded shadow-sm">
    <h3 class="text-lg font-semibold mb-4">Recent Donors</h3>
    <div class="space-y-3">
        @forelse($data->donations->sortByDesc('created_at')->take(3) as $donation)
            <div class="flex items-center space-x-3 text-sm text-gray-700">
                <div class="w-8 h-8 rounded-full overflow-hidden flex-shrink-0">
                    @php
                        $user = $donation->user;
                        $image = $user ? $user->medias
                            ->where('type.name', 'image')
                            ->sortByDesc('created_at')
                            ->first() : null;

                        $imageUrl = $image
                            ? asset('storage/' . $image->url)
                            : asset('images/avatar.avif');
                    @endphp
                    <img src="{{ $imageUrl }}"
                         class="w-full h-full object-cover"
                         alt="{{ $user->name ?? 'Anonymous' }} profile picture">
                </div>
                <div class="flex-1 min-w-0">
                    <span class="block font-medium text-gray-900 truncate" title="{{ $donation->user->name ?? 'Anonymous donor' }}">
                        {{ $donation->user->name ?? 'Anonymous donor' }}
                    </span>
                    <div class="flex items-center space-x-2 mt-0.5 text-gray-500 text-xs">
                        <span class="text-teal-600 font-semibold">
                            MMK {{ number_format($donation->fundraise_amount, 2) }}
                        </span>
                        <span>·</span>
                        <time datetime="{{ $donation->created_at->toIso8601String() }}">
                            {{ $donation->created_at->diffForHumans() }}
                        </time>
                    </div>
                </div>
            </div>
        @empty
            <p class="text-gray-500 text-sm">No donations yet</p>
        @endforelse
    </div>

    @if($data->donations->count() > 3)
        <p class="text-sm text-gray-500 mt-4">
            <strong>+{{ $data->donations->count() - 3 }} givers</strong> have donated to this campaign
        </p>
    @endif
</div>
