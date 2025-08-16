<!-- Campaigns Section -->
<section id="campaigns" class="py-4 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        <!-- Left-aligned Heading with smaller font -->
        <div class="mb-16">
            <h2
                class="mt-4 text-2xl sm:text-4xl font-bold text-transparent bg-clip-text bg-gradient-to-r from-emerald-600 to-teal-600 text-left">
                {{ __('messages.featured_charity_campaigns') }}
            </h2>
        </div>

        <script src="//unpkg.com/alpinejs" defer></script>

        <div x-data="{ scroll: null }" class="relative">

            <!-- Left Scroll Button -->
            <button @click="scroll.scrollBy({ left: -320, behavior: 'smooth' })"
                class="absolute -left-12 top-1/2 -translate-y-1/2 bg-white shadow-md rounded-full p-3 z-10 hover:bg-gray-50 transition duration-200">
                <svg class="w-6 h-6" fill="none" stroke="url(#emerald-gradient-left-charity)" stroke-width="2"
                    viewBox="0 0 24 24">
                    <defs>
                        <linearGradient id="emerald-gradient-left-charity" x1="0%" y1="0%" x2="100%"
                            y2="0%">
                            <stop offset="0%" style="stop-color:#059669" />
                            <stop offset="100%" style="stop-color:#0d9488" />
                        </linearGradient>
                    </defs>
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
                </svg>
            </button>

            <!-- Scrollable Container (button-controlled only) -->
            <div x-ref="scroll" x-init="scroll = $refs.scroll"
                class="overflow-hidden no-scrollbar scroll-smooth pointer-events-none"
                style="scroll-snap-type: x mandatory;">
                <div class="flex space-x-6 px-10 py-4 pointer-events-auto" style="scroll-snap-type: x mandatory;">
                    @foreach ($featuredCharityCampaigns->take(10) as $campaign)
                        <a href="{{ route('charity_campaigns.show', $campaign->id) }}"
                            class="no-underline text-inherit">
                            <div class="min-w-[381px] bg-white rounded-xl shadow-lg overflow-hidden transform transition duration-500 hover:scale-105"
                                style="scroll-snap-align: start;">
                                @php
                                    $campaignImage = $campaign->medias->where('type.name', 'image')->first();
                                @endphp
                                <img src="{{ $campaignImage ? asset('storage/' . $campaignImage->url) : asset('images/default-campaign.jpg') }}"
                                    alt="{{ $campaign->title }}" class="w-full h-48 object-cover object-center">
                                <div class="p-6">
                                    <div class="flex justify-between items-start mb-3">
                                        <div class="flex items-center text-green-600 font-semibold text-sm mb-2">
                                            <span
                                                class="flex items-center justify-center w-5 h-5 mr-2 rounded-full border-2 border-green-600 text-green-600 select-none">
                                                ✓
                                            </span>
                                            @if ($campaign->approved_by === 1)
                                                VERIFIED
                                            @else
                                                <span class="text-red-600">NOT VERIFIED</span>
                                            @endif
                                        </div>
                                        <span
                                            class="bg-teal-100 text-teal-800 text-xs font-medium px-2.5 py-0.5 rounded-full">
                                            {{ intval(($campaign->current_amount / $campaign->goal_amount) * 100) }}%
                                            Funded
                                        </span>
                                    </div>
                                    <h3 class="text-lg font-bold text-gray-900 leading-snug mb-2">
                                        {{ Str::limit($campaign->title, 20) }}</h3>
                                    <p class="text-sm text-gray-700 mb-4">
                                        {{ Str::limit($campaign->description, 50) }}
                                    </p>
                                    <p class="text-sm text-gray-500 mb-3">By {{ $campaign->user->name }}</p>
                                    <div class="mb-3">
                                        <div class="flex justify-between text-sm font-medium text-gray-700 mb-1">
                                            <span>$ {{ $campaign->current_amount }}</span>
                                            <span>${{ $campaign->goal_amount }}</span>
                                        </div>
                                        <div class="w-full bg-gray-200 rounded-full h-2.5">
                                            <div class="bg-teal-600 h-2.5 rounded-full"
                                                style="width: {{ min(100, ($campaign->current_amount / $campaign->goal_amount) * 100) }}%">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </a>
                    @endforeach
                </div>
            </div>

            <!-- Right Scroll Button -->
            <button @click="scroll.scrollBy({ left: 320, behavior: 'smooth' })"
                class="absolute -right-12 top-1/2 -translate-y-1/2 bg-white shadow-md rounded-full p-3 z-10 hover:bg-gray-50 transition duration-200">
                <svg class="w-6 h-6" fill="none" stroke="url(#emerald-gradient-right-charity)" stroke-width="2"
                    viewBox="0 0 24 24">
                    <defs>
                        <linearGradient id="emerald-gradient-right-charity" x1="0%" y1="0%" x2="100%"
                            y2="0%">
                            <stop offset="0%" style="stop-color:#059669" />
                            <stop offset="100%" style="stop-color:#0d9488" />
                        </linearGradient>
                    </defs>
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                </svg>
            </button>

        </div>

        <!-- Centered CTA Button -->
        <div class="mt-14 flex justify-center">
            <a href="{{ route('charity_campaigns.index') }}"
                class="px-8 py-3 bg-gray-900 text-white font-semibold rounded-lg hover:bg-gray-800 transition duration-300 transform hover:scale-105 shadow-lg flex items-center justify-center no-underline">
                Explore All Charities Campaigns
                <span class="ml-2">→</span>
            </a>
        </div>

    </div>
</section>

<style>
    .no-scrollbar {
        -ms-overflow-style: none;
        scrollbar-width: none;
    }

    .no-scrollbar::-webkit-scrollbar {
        display: none;
    }

    /* Remove underlines from all links */
    a.no-underline {
        text-decoration: none !important;
    }

    a.no-underline:hover {
        text-decoration: none !important;
    }

    a.no-underline:visited {
        text-decoration: none !important;
    }

    a.no-underline:active {
        text-decoration: none !important;
    }
</style>
