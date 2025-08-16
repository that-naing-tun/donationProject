<style>
    #campaignDonationChart {
        max-height: 250px;
        width: 100% !important;
        height: auto !important;
    }
</style>


<div class="grid grid-cols-1 xl:grid-cols-2 gap-6 mt-6">
    {{-- Campaign Chart --}}
    <div class="bg-white p-4 shadow rounded">
    <h2 class="text-lg text-gray-700 font-semibold mb-4">{{__('messages.campaign_created')}}</h2>
    <canvas id="campaignChart" height="200"></canvas>
</div>
{{-- Donation Chart --}}
    <div class="bg-white p-4 shadow rounded">
        <h2 class="text-lg text-gray-700 font-semibold mb-4">{{__('messages.donation_amount')}}</h2>
        <canvas id="donationChart" height="200"></canvas>
    </div>


     {{-- Combined Campaign & Donation Chart --}}
    {{-- <div class="bg-white p-4 shadow rounded xl:col-span-2">
        <h2 class="text-lg font-semibold mb-4">Campaigns & Donations Over Time</h2>
        <canvas id="campaignDonationChart" height="200"></canvas>
    </div> --}}


    {{-- Recent Users --}}
    <div class="bg-white p-4 shadow rounded">
        <h2 class="text-lg text-gray-700 font-semibold mb-4">{{__('messages.recent_user_registrations')}}</h2>
        <ul class="space-y-2">
            @forelse ($recentUsers as $user)
                <li class="text-sm text-gray-700 border-b pb-1">
                    {{ $user->name }} <span class="text-gray-500">({{ $user->email }})</span>
                </li>
            @empty
                <li class="text-sm text-gray-500">No recent users found.</li>
            @endforelse
        </ul>
    </div>

    {{-- Recent Donations --}}
    <div class="bg-white p-4 shadow rounded xl:col-span-2">
    <h2 class="text-lg text-gray-700 font-semibold mb-4">{{__('messages.recent_donations')}}</h2>
    <ul class="space-y-2">
        @forelse ($recentDonations as $donation)
            <li class="text-sm text-gray-700 border-b pb-1">
                <span class="font-medium">${{ number_format($donation->fundraise_amount, 2) }}</span>
                by <span class="text-blue-600">{{ $donation->user->name ?? 'Anonymous' }}</span>
                to <span class="text-green-600">{{ $donation->campaign->title ?? 'Unknown Campaign' }}</span>
            </li>
        @empty
            <li class="text-sm text-gray-500">No recent donations found.</li>
        @endforelse
    </ul>
</div>


{{-- Chart.js Script --}}
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const campaignLabels = @json($campaignChart['labels']);
    const campaignData = @json($campaignChart['data']);

    const ctx = document.getElementById('campaignChart').getContext('2d');
    new Chart(ctx, {
        type: 'line',
        data: {
            labels: campaignLabels,
            datasets: [{
                label: 'Campaigns Created',
                data: campaignData,
                borderColor: '#10B981',
                backgroundColor: 'rgba(16, 185, 129, 0.2)',
                fill: true,
                tension: 0.3
            }]
        },
        options: {
            responsive: true,
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        precision: 0
                    }
                }
            }
        }
    });


    // Donation Chart
    const donationLabels = @json($donationChart['labels']);
    const donationData = @json($donationChart['data']);

    const ctxDonation = document.getElementById('donationChart').getContext('2d');
    new Chart(ctxDonation, {
        type: 'line',
        data: {
            labels: donationLabels,
            datasets: [{
                label: 'Donations Amount',
                data: donationData,
                borderColor: '#3B82F6',
                backgroundColor: 'rgba(59, 130, 246, 0.2)',
                fill: true,
                tension: 0.3
            }]
        },
        options: {
            responsive: true,
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        precision: 0
                    }
                }
            }
        }
    });
</script>


{{-- <script>
    const labels = @json($campaignChart['labels']);
    const campaignData = @json($campaignChart['data']);
    const donationData = @json($donationChart['data']);

    const ctx = document.getElementById('campaignDonationChart').getContext('2d');
    new Chart(ctx, {
        type: 'line',
        data: {
            labels: labels,
            datasets: [
                {
                    label: 'Campaigns Created',
                    data: campaignData,
                    borderColor: '#10B981',
                    backgroundColor: 'rgba(16, 185, 129, 0.2)',
                    fill: true,
                    tension: 0.3
                },
                {
                    label: 'Donations Made',
                    data: donationData,
                    borderColor: '#3B82F6',
                    backgroundColor: 'rgba(59, 130, 246, 0.2)',
                    fill: true,
                    tension: 0.3
                }
            ]
        },
        options: {
            responsive: true,
            interaction: {
                mode: 'index',
                intersect: false
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        precision: 0
                    }
                }
            }
        }
    });
</script> --}}
