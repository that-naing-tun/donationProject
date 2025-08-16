@props(['charities'])

<div class="container mx-auto mt-8 px-4">
    @php
        $activeCharities = $charities->where('status_id', 3);
    @endphp

    @if ($activeCharities->isEmpty())
        <div class="flex flex-col items-center justify-center py-20 bg-gray-50 rounded-lg shadow-md">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-16 w-16 text-gray-400 mb-4" fill="none" viewBox="0 0 24 24"
                stroke="currentColor" stroke-width="1.5">
                <path stroke-linecap="round" stroke-linejoin="round"
                    d="M9 13h6m2 4H7a2 2 0 01-2-2V7a2 2 0 012-2h3l2-2h4l2 2h3a2 2 0 012 2v8a2 2 0 01-2 2z" />
            </svg>
            <h2 class="text-xl font-semibold text-gray-700 mb-2">No charities found</h2>
            <p class="text-gray-500 max-w-md text-center">
                We couldn't find any registered charities at the moment. Please check again later.
            </p>
        </div>
    @else
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-8">
            @foreach ($activeCharities as $charity)
                @php
                    $logo = $charity->image_url ?? ($charity->medias->where('type.name', 'image')->first()->url ?? null);
                    $purpose = $charity->purpose ?? 'No description provided';
                    $charityUrl = route('charity.show', $charity->id);
                @endphp

                <a href="{{ $charityUrl }}"
                   class="no-underline hover:no-underline text-inherit block bg-white rounded-2xl shadow hover:shadow-lg transition-shadow duration-300 flex flex-col overflow-hidden border border-gray-100 hover:-translate-y-1 hover:scale-[1.03] transition-transform duration-300 focus:outline-none focus:ring-2 focus:ring-teal-600 focus:ring-offset-2"
                   aria-label="View details for {{ $charity->name }}">
                    <div class="w-full flex justify-center pt-8 pb-4 px-4 bg-gray-50">
                        <img src="{{ $logo ? asset('storage/' . $logo) : asset('images/default-campaign.jpg') }}"
                             alt="{{ $charity->name }}"
                             class="h-28 w-28 object-contain rounded-full border border-gray-200 shadow-sm bg-white p-1">
                    </div>

                    <div class="flex-1 flex flex-col w-full px-6 pb-6 pt-2 text-gray-900">
                        <div class="flex justify-between items-center mb-3">
                            <div class="flex items-center space-x-2 text-green-600 font-semibold text-sm">
                                <span class="inline-flex items-center justify-center w-6 h-6 rounded-full border-2 border-green-600 text-green-600 select-none">
                                    ✓
                                </span>
                                <span>VERIFIED</span>
                            </div>
                            @if ($charity->website_link)
                                <span class="bg-blue-100 text-blue-800 text-xs font-medium px-3 py-1 rounded-full">
                                    Website
                                </span>
                            @endif
                        </div>

                        <h3 class="text-lg font-semibold mb-2 truncate" title="{{ $charity->name }}">
                            {{ $charity->name }}
                        </h3>

                        <p class="text-gray-700 text-sm mb-1 line-clamp-no-ellipsis" style="white-space: pre-line;">
                            {{ $purpose }}
                        </p>

                        <span class="text-teal-600 font-semibold text-sm cursor-pointer mb-4 hover:underline">
                            Read more
                        </span>

                        <p class="text-sm text-gray-500 mt-auto mb-0">
                            <span class="font-semibold text-gray-800">Board Members:</span> {{ $charity->board_member ?? 'N/A' }}
                        </p>
                    </div>
                </a>
            @endforeach
        </div>
    @endif
</div>

{{-- Clamp text to 5 lines without ellipsis --}}
<style>
    .line-clamp-no-ellipsis {
        display: -webkit-box;
        -webkit-line-clamp: 5;
        -webkit-box-orient: vertical;
        overflow: hidden;
        text-overflow: clip;
    }

    a {
        text-decoration: none !important;
    }

    a * {
        text-decoration: none !important;
    }
</style>
