@extends('layouts.admin')

@section('content')
    @include('partials.admin.topBar')

    <section class="p-6 space-y-6">
        <h2 class="text-xl font-bold">Edit Campaign</h2>

        <form action="{{ route('campaigns.update', $data->id) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf
            @method('PUT')

            {{-- Title --}}
            <div>
                <x-input-label for="title" :value="__('Title')" />
                <x-text-input name="title" id="title" value="{{ old('title', $data->title) }}" required class="w-full" />
                <x-input-error :messages="$errors->get('title')" class="mt-1" />
            </div>

            {{-- Category (Read-only) --}}
            <div>
                <x-input-label for="category_id" :value="__('Category')" />
                <input type="hidden" name="category_id" value="{{ old('category_id', $data->category_id) }}">
                <x-text-input value="{{ old('category_id', $data->category?->name) }}" readonly class="w-full bg-gray-100 cursor-not-allowed" />
                <x-input-error :messages="$errors->get('category_id')" class="mt-1" />
            </div>

            {{-- Type (Read-only) --}}
            <div>
                <x-input-label for="type_id" :value="__('Type')" />
                <input type="hidden" name="type_id" value="{{ old('type_id', $data->type_id) }}">
                <x-text-input value="{{ ucfirst($data->type?->name) }}" readonly class="w-full bg-gray-100 cursor-not-allowed" />
                <x-input-error :messages="$errors->get('type_id')" class="mt-1" />
            </div>

            {{-- Goal Amount --}}
            <div>
                <x-input-label for="goal_amount" :value="__('Goal Amount')" />
                <x-text-input name="goal_amount" id="goal_amount" type="number" min="1" step="0.01"
                              value="{{ old('goal_amount', $data->goal_amount) }}" required class="w-full" />
                <x-input-error :messages="$errors->get('goal_amount')" class="mt-1" />
            </div>

            {{-- Start and End Dates --}}
            <div class="grid md:grid-cols-2 gap-6">
                <div>
                    <x-input-label for="start_date" :value="__('Start Date')" />
                    <x-text-input name="start_date" id="start_date" type="date"
                                  value="{{ old('start_date', \Carbon\Carbon::parse($data->start_date)->format('Y-m-d')) }}"
                                   class="w-full" />
                    <x-input-error :messages="$errors->get('start_date')" class="mt-1" />
                </div>

                <div>
                    <x-input-label for="end_date" :value="__('End Date')" />
                    <x-text-input name="end_date" id="end_date" type="date"
                                  value="{{ old('end_date', \Carbon\Carbon::parse($data->end_date)->format('Y-m-d')) }}"
                                   class="w-full" />
                    <x-input-error :messages="$errors->get('end_date')" class="mt-1" />
                </div>
            </div>

            {{-- Media: Image --}}
            <div>
                <x-input-label for="image" :value="__('Campaign Image')" />
                @if ($image = $data->medias->where('type_id', \App\Models\Type::IMAGE)->first())
                    <img src="{{ Storage::url($image->url) }}" alt="Image" class="w-32 h-auto mb-2 rounded">
                @endif
               <input type="file" name="image[]" accept="image/*" multiple>

                <x-input-error :messages="$errors->get('image')" class="mt-1" />
            </div>

            {{-- Media: Video --}}
            <div>
                <x-input-label for="video" :value="__('Campaign Video')" />
                @if ($video = $data->medias->where('type_id', \App\Models\Type::VIDEO)->first())
                    <video controls class="w-64 h-auto mb-2 rounded">
                        <source src="{{ Storage::url($video->url) }}" type="video/mp4">
                    </video>
                @endif
                <input type="file" name="video" accept="video/*" class="w-full">
                <x-input-error :messages="$errors->get('video')" class="mt-1" />
            </div>


            {{-- Description --}}
            <div>
                <x-input-label for="description" :value="__('Description')" />
                <x-textarea name="description" id="description" rows="4" class="w-full">
                    {{ old('description', $data->description) }}
                </x-textarea>
                <x-input-error :messages="$errors->get('description')" class="mt-1" />
            </div>

            {{-- Submit --}}
            <div>
                <x-primary-button class="w-full justify-center py-3 text-lg">
                    Update Campaign
                </x-primary-button>
            </div>
        </form>
    </section>
@endsection
