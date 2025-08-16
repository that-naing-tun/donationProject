@extends('layouts.app')

@section('content')
    @php
        $charity = $data;
        $documents = $charity->medias->where('type_id', \App\Models\Type::DOCUMENT);
    @endphp

    <x-charity.hero :charity="$charity" />

    <div class="max-w-7xl mx-auto px-6 sm:px-12 py-20 grid grid-cols-1 lg:grid-cols-3 gap-14">
        <x-charity.about :charity="$charity" />
        <section class="lg:col-span-2 flex flex-col gap-16">
            <x-charity.contact :charity="$charity" />
            <x-charity.documents :documents="$documents" />
        </section>
    </div>

    <x-charity.back-button />
@endsection
