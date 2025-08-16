<!-- Main Content Area -->
<main class="flex-1 px-6 py-8">
    <div class="max-w-4xl mx-auto">
        <h1 class="text-3xl font-bold text-gray-900 mb-8">Profile Overview</h1>

        <div class="bg-white rounded-2xl p-6 shadow-[0_4px_24px_rgba(0,0,0,0.05)] mb-8">
            <div class="flex items-center mb-6">
                <div class="w-10 h-10 bg-teal-100 rounded-lg flex items-center justify-center">
                    <i class="fas fa-user-circle text-teal-600"></i>
                </div>
                <h3 class="ml-3 text-xl font-semibold text-gray-800">Personal Information</h3>
            </div>

            <!-- Info Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="p-4 bg-gray-50 rounded-xl">
                    <p class="text-sm font-medium text-gray-500 mb-1">Full Name</p>
                    <p class="font-medium text-gray-900">{{ Auth::user()->name }}</p>
                </div>

                <div class="p-4 bg-gray-50 rounded-xl">
                    <p class="text-sm font-medium text-gray-500 mb-1">Email Address</p>
                    <p class="font-medium text-gray-900">{{ Auth::user()->email }}</p>
                </div>

                <div class="p-4 bg-gray-50 rounded-xl">
                    <p class="text-sm font-medium text-gray-500 mb-1">Joined Since</p>
                    <p class="font-medium text-gray-900">{{ Auth::user()->created_at->format('d M Y') }}</p>
                </div>

                <div class="p-4 bg-gray-50 rounded-xl">
                    <p class="text-sm font-medium text-gray-500 mb-1">Account Status</p>
                    <p class="font-medium text-teal-600 flex items-center">
                        <span class="w-2 h-2 bg-teal-600 rounded-full mr-2"></span>
                        Verified
                    </p>
                </div>
            </div>
        </div>

        <!-- Stats Cards -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
            <div class="bg-gradient-to-br from-teal-50 to-blue-50 p-6 rounded-2xl">
                <div class="flex items-center justify-between">
                    <div>
                        @php
                            $campaignCount = Auth::user()?->campaigns()->count() ?? 0;
                        @endphp

                        <p class="text-sm text-gray-600 mb-1">Total Campaigns</p>
                        <p class="text-2xl font-bold text-gray-900">{{ $campaignCount }}</p>
                    </div>
                    <div class="w-12 h-12 bg-teal-100 rounded-xl flex items-center justify-center">
                        <i class="fas fa-bullhorn text-teal-600"></i>
                    </div>
                </div>
            </div>

            <div class="bg-gradient-to-br from-blue-50 to-green-50 p-6 rounded-2xl">
                <div class="flex items-center justify-between">
                    <div>
                        @php
                            $donationSum = null;
                            if (request()->routeIs('profiles.index')) {
                                $donationSum = Auth::user()?->donations()->sum('fundraise_amount') ?? 0;
                            }
                        @endphp

                        <p class="text-sm text-gray-600 mb-1">Total Donations</p>
                        <p class="text-2xl font-bold text-gray-900">
                            MMK {{ number_format($donationSum ?? 0, 2) }}
                        </p>
                    </div>
                    <div class="w-12 h-12 bg-blue-100 rounded-xl flex items-center justify-center">
                        <i class="fas fa-hand-holding-heart text-blue-600"></i>
                    </div>
                </div>
            </div>

            <div class="bg-gradient-to-br from-green-50 to-yellow-50 p-6 rounded-2xl">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-600 mb-1">Achievements</p>
                        <p class="text-2xl font-bold text-gray-900">8/10</p>
                    </div>
                    <div class="w-12 h-12 bg-green-100 rounded-xl flex items-center justify-center">
                        <i class="fas fa-trophy text-green-600"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>

</div>
</div>
</div>
<style>
    @keyframes floating {
        0% {
            transform: translateY(0px);
        }

        50% {
            transform: translateY(-10px);
        }

        100% {
            transform: translateY(0px);
        }
    }

    .floating-effect {
        animation: floating 3s ease-in-out infinite;
    }
</style>
