@extends('layouts.app')

@section('content')
    <div class="max-w-7xl mx-auto px-4 py-6 grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Main Content -->
        <div class="lg:col-span-2 mt-14">
            @include('personal_campaigns.campaignUpdate')

            @include('components.campaignDetails.content', ['campaign' => $data])
            @include('components.campaignDetails.campaignDetailTab', [
                'campaign' => $data,
                'updatesCount' => $updatesCount ?? 0,
                'donationsCount' => $donationsCount ?? 0,
            ])

            {{-- Campaign Story --}}
            @include('components.campaignDetails.story', ['campaign' => $data])
        </div>

        <!-- Sidebar -->
        <div class="space-y-6">
            @include('components.campaignDetails.donateBox', ['campaign' => $data])
            @include('components.campaignDetails.trustAndSafety')
            @include('components.campaignDetails.recentDonor', ['campaign' => $data])

            {{-- Pass related charities collection --}}
            @include('components.campaignDetails.charityByCampaign', ['campaign' => $data])
        </div>
    </div>
@endsection
