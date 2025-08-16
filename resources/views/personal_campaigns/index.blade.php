@extends('layouts.app')

@section('content')
    @include('components.campaigns.campaigns-category')

    @include('components.campaigns.campaigns-filter', [
        'categories' => $categoryDropdown,
        'sortOptions' => $sortOptions,
        'formAction' => request()->routeIs('personal_campaigns.*') ? route('personal_campaigns.index') : route('charity_campaigns.index'),
    ])


    @include('components.campaigns.campaigns-lists', ['campaigns' => $allPersonalCampaigns])

    @if($allPersonalCampaigns->where('status_id', 3)->count() > 0)
        @include('components.campaigns.campaigns-pagination')
    @endif
@endsection

