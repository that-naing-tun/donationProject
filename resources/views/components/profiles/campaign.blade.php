<div class="container mx-auto mt-8 px-4"
     x-data="{
        campaignsCount: {{ auth()->user()?->campaigns()->count() ?? 0 }},
        visibleCount: 6,
        increment() {
            this.visibleCount = Math.min(this.visibleCount + 3, this.campaignsCount);
        }
     }">

    @php
        $campaigns = auth()->user()?->campaigns ?? collect();

        // Map status_id to label and color
        $statusMap = [
            1 => ['label' => 'Pending', 'color' => 'text-yellow-600 bg-yellow-100'],
            3 => ['label' => 'Approved', 'color' => 'text-green-600 bg-green-100'],
            4 => ['label' => 'Rejected', 'color' => 'text-red-600 bg-red-100'],
            5 => ['label' => 'Completed', 'color' => 'text-blue-600 bg-blue-100'],
            7 => ['label' => 'Suspended', 'color' => 'text-gray-600 bg-gray-100'],
        ];
    @endphp

    @if ($campaigns->isEmpty())
        <div class="flex flex-col items-center justify-center py-16 text-center text-gray-500 space-y-6">
            <img src="{{ asset('images/givemm.png') }}" alt="No Campaigns" class="w-40 opacity-70 mx-auto">
            <p class="text-lg font-semibold">No campaigns found. Start by creating your first campaign!</p>
            <a href="{{ route('user.start') }}"
               class="mt-2 inline-block bg-teal-600 hover:bg-teal-700 text-white px-8 py-3 rounded-md font-medium transition">
                Create Campaign
            </a>
        </div>
    @else
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 items-stretch auto-rows-fr">
            @foreach ($campaigns as $index => $campaign)
                <template x-if="{{ $index }} < visibleCount" x-cloak>
                    <a href="{{ route('personal_campaigns.show', $campaign->id) }}" class="block h-full no-underline">
                        @php
                            $image = $campaign->medias()
                                ->whereHas('type', fn($q) => $q->where('name', 'image'))
                                ->latest()
                                ->first();
                            $imageUrl = $image ? asset('storage/' . $image->url) : asset('images/default.png');

                            $status = $statusMap[$campaign->status_id] ?? ['label' => 'Unknown', 'color' => 'text-gray-600 bg-gray-100'];
                        @endphp

                        <div class="flex flex-col h-full bg-white rounded-xl shadow-md overflow-hidden transform transition duration-500 hover:scale-105">
                            <img src="{{ $imageUrl }}" alt="{{ $campaign->title }}" class="w-full h-48 object-cover object-center">

                            <div class="flex-1 flex flex-col p-6">
                                <div>
                                    <div class="flex justify-between items-start mb-3">
                                        <div class="flex items-center font-semibold text-sm mb-2 {{ $status['color'] }} rounded-full px-3 py-1 select-none">
                                            {{ $status['label'] }}
                                        </div>
                                        <span class="bg-teal-100 text-teal-800 text-xs font-medium px-2.5 py-0.5 rounded-full select-none">
                                            {{ $campaign->goal_amount > 0 ? intval(($campaign->current_amount / $campaign->goal_amount) * 100) : 0 }}%
                                            Funded
                                        </span>
                                    </div>
                                    <h3 class="text-lg font-bold text-gray-900 leading-snug mb-2 truncate" title="{{ $campaign->title }}">
                                        {{ \Illuminate\Support\Str::limit($campaign->title, 30) }}
                                    </h3>
                                    <p class="text-sm text-gray-700 mb-4 min-h-[72px] line-clamp-3">
                                        {{ \Illuminate\Support\Str::limit($campaign->description, 120) }}
                                    </p>
                                    <p class="text-sm text-gray-500 mb-3">
                                        By {{ $campaign->user->name ?? 'Unknown' }}
                                    </p>
                                </div>
                                <div class="mt-auto mb-3">
                                    <div class="flex justify-between text-sm font-medium text-gray-700 mb-1">
                                        <span>${{ number_format($campaign->current_amount) }}</span>
                                        <span>${{ number_format($campaign->goal_amount) }}</span>
                                    </div>
                                    <div class="w-full bg-gray-200 rounded-full h-2.5">
                                        <div class="bg-teal-600 h-2.5 rounded-full"
                                             style="width: {{ $campaign->goal_amount > 0 ? min(100, ($campaign->current_amount / $campaign->goal_amount) * 100) : 0 }}%">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </a>
                </template>
            @endforeach
        </div>

        <div class="flex justify-center mt-8" x-show="visibleCount < campaignsCount" x-cloak>
            <button @click="increment()"
                    class="bg-teal-600 hover:bg-teal-700 text-white px-8 py-3 rounded-md font-semibold transition">
                See More
            </button>
        </div>
    @endif
</div>

<script src="//unpkg.com/alpinejs" defer></script>
