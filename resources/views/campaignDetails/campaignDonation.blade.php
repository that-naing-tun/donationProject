@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-4 py-6 grid grid-cols-1 lg:grid-cols-3 gap-8">


    <!-- Main Content -->
    <div class="lg:col-span-2 mt-14">
    @include('components.campaignDetails.campaignUpdateForm')

        <!-- Image Carousel -->
        @include('components.campaignDetails.content', ['campaign' => $data])
        @include('components.campaignDetails.campaignDetailTab', ['campaign' => $data])
        @include('components.campaignDetails.campaignDonation', ['donations' => $donations, 'donationsCount' => $donationsCount ?? 0])
    </div>

    <!-- Sidebar -->
    <div class="space-y-6 ">
        <!-- Donation Box -->
        @include('components.campaignDetails.donateBox', ['campaign' => $data])
        <!-- Trust & Safety -->
        @include('components.campaignDetails.trustAndSafety', ['campaign' => $data])
        <!-- Recent Donors -->
       @include('components.campaignDetails.recentDonor', ['campaign' => $data])


    </div>
</div>
@endsection
