@php
    $charity = $campaign->charities->first();

    $logo = $charity->image_url
        ?? ($charity->medias->where('type.name', 'image')->first()->url ?? null);
@endphp

<a href="{{ route('charity.show', $charity->id) }}"
   class="block bg-white rounded-2xl shadow hover:shadow-lg transition-shadow duration-300 flex flex-col overflow-hidden border border-gray-100 hover:-translate-y-1 hover:scale-[1.03] transition-transform duration-300 focus:outline-none focus:ring-2 focus:ring-teal-600 focus:ring-offset-2 mb-2 no-underline"
   aria-label="View details for {{ $charity->name }}">
    <div class="w-full flex justify-center pt-6 pb-3 px-3 bg-gray-50">
        <img src="{{ $logo ? asset('storage/' . $logo) : asset('images/default-campaign.jpg') }}"
             alt="{{ $charity->name }}"
             class="h-20 w-20 object-contain rounded-full border border-gray-200 shadow-sm bg-white p-1">
    </div>

    <div class="flex-1 flex flex-col w-full px-4 pb-4 pt-1 text-gray-900">
        <div class="flex justify-between items-center mb-2">
            <div class="flex items-center space-x-2 text-green-600 font-semibold text-xs">
                <span class="inline-flex items-center justify-center w-5 h-5 rounded-full border-2 border-green-600 text-green-600 select-none">
                    ✓
                </span>
                <span>VERIFIED</span>
            </div>
            @if ($charity->website_link)
                <span class="bg-blue-100 text-blue-800 text-xs font-medium px-2 py-0.5 rounded-full">
                    Website
                </span>
            @endif
        </div>

        <h3 class="text-base font-semibold mb-1 truncate" title="{{ $charity->name }}">
            {{ $charity->name }}
        </h3>

        <p class="text-gray-700 text-xs mb-1 line-clamp-no-ellipsis" style="white-space: pre-line;">
            {{ $charity->purpose ?? 'No description provided' }}
        </p>

        <span class="text-teal-600 font-semibold underline text-xs cursor-pointer mb-2">
            Read more
        </span>

        <p class="text-xs text-gray-500 mt-auto mb-0">
            <span class="font-semibold text-gray-800">Board Members:</span> {{ $charity->board_member ?? 'N/A' }}
        </p>
    </div>
</a>

<style>
    .line-clamp-no-ellipsis {
        display: -webkit-box;
        -webkit-line-clamp: 5;
        -webkit-box-orient: vertical;
        overflow: hidden;
        text-overflow: clip;
    }
</style>
