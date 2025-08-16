@php
    $authUser = Auth::user();
@endphp
@extends('layouts.admin')
@section('content')
    @include('partials.admin.topBar')
    @include('partials.admin.summaryCard')
    @include('partials.admin.dashboardContent')
@endsection
