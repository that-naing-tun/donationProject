@extends('layouts.app')

@section('content')
    <div class="max-w-7xl mx-auto px-4 py-6 grid grid-cols-1 lg:grid-cols-3 gap-8">

        <div class="lg:col-span-2 mt-14">
            @include('components.campaignDetails.campaignUpdateForm')
            @include('components.campaignDetails.content', ['campaigns' => $data])
            @include('components.campaignDetails.campaignDetailTab', [
                'updatesCount' => $updatesCount ?? 0,
            ])
            @include('components.campaignDetails.campaignUpdate')
        </div>

        <!-- Sidebar -->
        <div class="space-y-6 ">
            <!-- Donation Box -->
            @include('components.campaignDetails.donateBox')
            <!-- Trust & Safety -->
            @include('components.campaignDetails.trustAndSafety')
            <!-- Recent Donors -->
            @include('components.campaignDetails.recentDonor')


        </div>
    </div>
@endsection
