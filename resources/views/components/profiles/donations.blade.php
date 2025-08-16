@php
    $user = auth()->user();
    $donations = $user->donations()->with('campaign')->latest()->get();
    $totalDonated = $donations->sum('fundraise_amount');
@endphp

<div class="flex-1 bg-gray-100 p-8 md:p-12 min-h-screen">
    <div class="max-w-5xl mx-auto space-y-10">

        {{-- 🌟 Donation Summary Card --}}
        <section
            class="bg-gradient-to-br from-teal-100 via-teal-100 to-white rounded-3xl shadow-xl p-8 flex flex-col md:flex-row items-center md:justify-between gap-8">
            <div class="flex items-center space-x-5">
                <div class="w-16 h-16 rounded-full bg-teal-500 flex items-center justify-center shadow-md">
                    <svg class="w-9 h-9 text-white" fill="none" stroke="currentColor" stroke-width="2"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M12 8c-1.657 0-3 1.343-3 3 0 2.5 3 5 3 5s3-2.5 3-5c0-1.657-1.343-3-3-3z" />
                        <circle cx="12" cy="11" r="9" stroke="currentColor" stroke-width="2"
                            fill="none" />
                    </svg>
                </div>
                <div>
                    <h2 class="text-2xl font-bold text-teal-800">Donation Summary</h2>
                    <p class="text-gray-600 mt-1">Thank you for supporting our mission!</p>
                </div>
            </div>
            <div class="flex flex-col items-center md:items-end">
                <span class="text-4xl font-extrabold text-teal-700">${{ number_format($totalDonated, 2) }}</span>
                <span class="text-gray-500 text-sm mt-1">Total Donated</span>
                <span class="mt-2 text-base text-gray-700">Donor: <span
                        class="font-semibold text-teal-600">{{ $user->name }}</span></span>
            </div>
        </section>

        {{-- 💳 Donation History --}}
        <section class="bg-white rounded-3xl shadow-lg p-8">
            <header class="flex items-center justify-between border-b border-gray-200 pb-6 mb-6">
                <h2 class="text-3xl font-extrabold text-gray-900">Your Donations</h2>
            </header>

            @if ($donations->isEmpty())
                <div class="flex flex-col items-center justify-center py-20 text-center text-gray-400 space-y-6">
                    <img src="{{ asset('images/givemm.png') }}" alt="No Donations" class="w-48 opacity-60 mx-auto">
                    <p class="text-xl font-semibold">Make your first donation today and join our community of Givers!
                    </p>
                    <a href="{{ route('personal_campaigns.index') }}"
                        class="inline-block bg-gradient-to-r from-teal-600 to-teal-600 hover:from-teal-700 hover:to-teal-700 text-white px-8 py-3 rounded-full font-semibold transition shadow-lg">
                        View Campaigns
                    </a>
                </div>
            @else
                {{-- Scrollable Donation List --}}
                <div
                    class="max-h-[480px] overflow-y-auto space-y-4 pr-3 scrollbar-thin scrollbar-thumb-rounded scrollbar-thumb-teal-400 scrollbar-track-gray-100">
                    @foreach ($donations as $donation)
                        <article
                            class="bg-gray-50 border border-gray-200 rounded-lg px-4 py-3 flex flex-col md:flex-row justify-between items-start md:items-center shadow-sm hover:shadow-md transition-transform transform hover:scale-[1.02] duration-300 ease-in-out">
                            <div class="flex flex-col md:flex-row md:items-center md:space-x-3">
                                <h3 class="text-base font-semibold text-gray-900 max-w-xs truncate">
                                    {{ $donation->campaign->title ?? 'Unknown Campaign' }}
                                </h3>
                                <time class="text-sm text-gray-500">
                                    {{ $donation->created_at->format('M d, Y') }}
                                </time>
                            </div>
                            <div class="mt-2 md:mt-0 flex items-center space-x-4">
                                <span class="text-base font-bold text-teal-600">
                                    ${{ number_format($donation->fundraise_amount, 2) }}
                                </span>
                                @if ($donation->campaign)
                                    <a href="{{ route('personal_campaigns.show', ['personal_campaign' => $donation->campaign->id]) }}"
                                        class="text-sm text-teal-600 hover:text-teal-800 font-medium transition">
                                        View Campaign
                                    </a>
                                @endif
                            </div>
                        </article>
                    @endforeach
                </div>


            @endif
        </section>

    </div>
</div>
