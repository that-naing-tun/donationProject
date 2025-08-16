@extends('layouts.app')

@section('content')

    @if (!empty($showSearchResults) && $showSearchResults)
        <h2 class="text-xl font-semibold mb-4">Search Results</h2>
        @if ($searchResults->isEmpty())
            <p>No campaigns found matching your search.</p>
        @else
            @include('partials.campaign-card', ['campaign' => $searchResults])
        @endif
    @else
        @include('partials.hero')
        @include('partials.status')
        @include('partials.category', ['categories' => $categoryDropdown])
        @include('partials.feature-campaigns', ['personal_campaigns' => $featuredPersonalCampaigns])
        @include('partials.feature-charity-campaigns', ['charity_campaigns' => $featuredCharityCampaigns])
    @endif


    {{-- @include('partials.chatbot') --}}


@endsection
