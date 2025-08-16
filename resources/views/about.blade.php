@extends('layouts.app')

@section('content')
    <!-- Story Section -->
    @include('about.sectionStory')

    <!-- Modern How It Works -->
    @include('about.process')

    <!-- Modern Core Values -->
    @include('about.values')

    <!-- Modern Impact Section -->
    @include('about.impactSection')
    <!-- Modern CTA -->

    @include('about.modernCTA')
@endsection


@include('about.style')
