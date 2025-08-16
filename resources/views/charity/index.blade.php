@extends('layouts.app')

@section('content')
    @include('components.campaigns.campaigns-category')

  {{-- @include('components.filter-with-name') --}}
  <x-filter-with-name />

    @include('components.campaigns.charities-list', ['charities' => $charity])

    @include('components.campaigns.campaigns-pagination')
@endsection
