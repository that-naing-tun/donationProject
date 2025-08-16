@extends('layouts.app')

@section('content')
    @include('components.campaigns.campaigns-category')

    @include('components.campaigns.campaigns-filter', [
        'categories' => ['Education', 'Medical', 'Emergency'],
        // 'formAction' => route('user.charities-organization.index'),
    ])

    @include('components.campaigns.charities-list', ['charities' => $charities])

    @include('components.campaigns.campaigns-pagination')
@endsection
