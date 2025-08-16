@extends('layouts.app')

@section('content')
    @include('components.campaigns.campaigns-category')

    @include('components.campaigns.campaigns-filter')


    @include('components.campaigns.campaigns-lists', ['personalCampaigns' => $personalCampaigns])

    @include('components.campaigns.campaigns-pagination')
@endsection
