<div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-6">
    <div class="bg-white p-4 shadow rounded border-l-4 border-blue-500">
        <div class="text-sm text-gray-500">
            <a href="{{ url('/campaigns') }}" class="no-underline">{{ __('messages.total_campaigns') }}</a>
        </div>
        <div class="text-2xl font-bold text-blue-600">{{ $stats['totalCampaigns'] }}</div>
    </div>
    <div class="bg-white p-4 shadow rounded border-l-4 border-green-500">
        <div class="text-sm text-gray-500">
            <a href="{{ url('/donations') }}" class="no-underline">{{ __('messages.total_donations') }}</a>
        </div>
        <div class="text-2xl font-bold text-green-600">${{ number_format($stats['totalDonations'], 2) }}</div>
    </div>
    <div class="bg-white p-4 shadow rounded border-l-4 border-purple-500">
        <div class="text-sm text-gray-500">
            <a href="{{ url('/users') }}" class="no-underline">{{ __('messages.total_users') }}</a>
        </div>
        <div class="text-2xl font-bold text-purple-600">{{ $stats['totalUsers'] }}</div>
    </div>
    <div class="bg-white p-4 shadow rounded border-l-4 border-yellow-500">
        <div class="text-sm text-gray-500">
            <a href="{{ url('/charities') }}" class="no-underline">{{ __('messages.total_charities') }}</a>
        </div>
        <div class="text-2xl font-bold text-yellow-600">{{ $stats['totalCharities'] }}</div>
    </div>
</div>
