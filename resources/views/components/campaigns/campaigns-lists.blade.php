{{-- Campaign List --}}
<div class="container mx-auto mt-8 px-4">
    @php
        $filteredCampaigns = $campaigns->where('status_id', 3);
    @endphp

    @if ($filteredCampaigns->isEmpty())
        <div class="flex flex-col items-center justify-center py-20 bg-gray-50 rounded-lg shadow-md">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-16 w-16 text-gray-400 mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 13h6m2 4H7a2 2 0 01-2-2V7a2 2 0 012-2h3l2-2h4l2 2h3a2 2 0 012 2v8a2 2 0 01-2 2z" />
            </svg>
            <h2 class="text-xl font-semibold text-gray-700 mb-2">No campaigns available</h2>
            <p class="text-gray-500 max-w-md text-center">
                Sorry, we couldn't find any campaigns matching your criteria at the moment. Please check back later or try adjusting your filters.
            </p>
        </div>
    @else
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6 auto-rows-fr items-stretch">
            @foreach ($filteredCampaigns as $campaign)
                <a href="{{ request()->routeIs('personal_campaigns.*') ? route('personal_campaigns.show', $campaign->id) : route('charity_campaigns.show', $campaign->id) }}"
                   class="block h-full">
                    <div class="flex flex-col h-full bg-white rounded-xl shadow-lg overflow-hidden transition duration-500 hover:scale-105">
                        @php
                            $campaignImage = $campaign->medias->where('type.name', 'image')->first();
                        @endphp
                        <img src="{{ $campaignImage ? asset('storage/' . $campaignImage->url) : asset('images/default-campaign.jpg') }}"
                             alt="{{ $campaign->title }}"
                             class="w-full h-48 object-cover object-center">

                        <div class="flex-1 flex flex-col p-6">
                            <div>
                                <div class="flex justify-between items-start mb-3">
                                    <div class="flex items-center text-green-600 font-semibold text-sm mb-2">
                                        <span class="flex items-center justify-center w-5 h-5 mr-2 rounded-full border-2 border-green-600 text-green-600 select-none">
                                            ✓
                                        </span>
                                        <span>VERIFIED</span>
                                    </div>
                                    <span class="bg-teal-100 text-teal-800 text-xs font-medium px-2.5 py-0.5 rounded-full">
                                        {{ $campaign->goal_amount > 0 ? intval(($campaign->current_amount / $campaign->goal_amount) * 100) : 0 }}%
                                        Funded
                                    </span>
                                </div>
                                <h3 class="text-lg font-bold text-gray-900 leading-snug mb-2">
                                    {{ \Illuminate\Support\Str::limit($campaign->title, 20) }}
                                </h3>
                                <p class="text-sm text-gray-700 mb-4 min-h-[72px]">
                                    {{ \Illuminate\Support\Str::limit($campaign->description, 100) }}
                                </p>
                                <p class="text-sm text-gray-500 mb-3">
                                    By {{ $campaign->user->name ?? 'Unknown' }}
                                </p>
                            </div>
                            <div class="mt-auto mb-3">
                                <div class="flex justify-between text-sm font-medium text-gray-700 mb-1">
                                    <span>${{ number_format($campaign->current_amount, 2) }}</span>
                                    <span>${{ number_format($campaign->goal_amount, 2) }}</span>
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
            @endforeach
        </div>
    @endif
</div>
{{-- Remove underline styling globally from <a> tags if needed --}}

<style>
    a {
        text-decoration: none !important;
    }
    a * {
        text-decoration: none !important;
    }
</style>
