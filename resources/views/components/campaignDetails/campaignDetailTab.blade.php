<div class="flex border-b mb-4 space-x-4 text-lg font-semibold bg-white z-20 sticky top-16" id="tabs">
    <!-- Stories Tab -->
    <div class="px-4 py-2">
        <a href="{{ route('personal_campaigns.show', $data->id) }}"
           class="block px-4 py-2 no-underline text-center transition-colors duration-200
           {{ request()->routeIs('personal_campaigns.show') ? 'border-b-2 border-teal-800 text-teal-800' : 'text-teal-500 hover:text-teal-800' }}">
            Stories
        </a>
    </div>
    <!-- Updates Tab -->
    <div class="px-4 py-2 relative">
        <a href="{{ route('campaignDetails.campaignUpdate', $data->id) }}"
           class="block px-4 py-2 no-underline text-center transition-colors duration-200
           {{ request()->routeIs('campaignDetails.campaignUpdate') ? 'border-b-2 border-teal-800 text-teal-800' : 'text-teal-500 hover:text-teal-800' }}">
            Updates
        </a>
        <span class="bg-teal-700 text-white rounded-full text-xs px-2 absolute top-0 right-0 mt-1 mr-1">
            {{ $updatesCount ?? 0 }}
        </span>
    </div>
    <!-- Donations Tab -->
    <div class="px-4 py-2 relative">
        <a href="{{ route('campaignDetails.campaignDonation', $data->id) }}"
           class="block px-4 py-2 no-underline text-center transition-colors duration-200
           {{ request()->routeIs('campaignDetails.campaignDonation') ? 'border-b-2 border-teal-600 text-teal-600' : 'text-teal-500 hover:text-teal-600' }}">
            Donations
        </a>
        <span class="bg-teal-600 text-white rounded-full text-xs px-2 absolute top-0 right-0 mt-1 mr-1">
            {{ $donationsCount ?? 0 }}
        </span>
    </div>

</div>
