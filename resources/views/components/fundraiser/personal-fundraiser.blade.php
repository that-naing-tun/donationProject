@php
    $typeId = Str::contains(Route::currentRouteName(), 'personal_campaigns') ? 8 : 9;
@endphp

<x-campaign-form-layout title="Launch Your Mission<br />Change the World"
    description="Tell your story, connect with people, and start your fundraising journey." :backHref="route('user.start')">
    <form method="POST" action="{{ route('personal_campaigns.store') }}" enctype="multipart/form-data" class="space-y-10">
        @csrf

        {{-- Hidden Fields --}}
        <input type="hidden" name="type_id" value="{{ $typeId }}">
        <input type="hidden" name="user_id" value="{{ auth()->id() }}">

        {{-- Header --}}
        <x-form-header title="New Personal Campaign" subtitle="Start making a difference today" />

        <div class="grid md:grid-cols-2 gap-6">
            {{-- Title --}}
            <div class="col-span-2">
                <x-input-label for="title" :value="__('Campaign Title')" required />
                <x-text-input id="title" name="title" type="text" class="w-full"
                    placeholder="Amazing Project 2024" />
                <x-input-error :messages="$errors->get('title')" class="mt-1" />
            </div>

            {{-- Category --}}
            <div>
                <x-input-label for="category_id" :value="__('Category')" required/>
                <x-select id="category_id" name="category_id" :options="$categoryDropdown" :selected="old('category_id')" label="Category" />
                <x-input-error :messages="$errors->get('category_id')" class="mt-1" />
            </div>

            {{-- Goal Amount --}}
            <div>
                <x-input-label for="goal_amount" :value="__('Target Amount')" required/>
                <x-text-input id="goal_amount" name="goal_amount" type="number" class="w-full"
                    placeholder="500000 MMK" />
                <x-input-error :messages="$errors->get('goal_amount')" class="mt-1" />
            </div>

            @php
                $today = now()->format('Y-m-d\TH:i'); // Use 'Y-m-d\TH:i' for datetime-local
            @endphp

            <div>
                <x-input-label for="start_date" :value="__('Start Date & Time')" required/>
                <x-text-input id="start_date" name="start_date" type="datetime-local" required class="w-full"
                    min="{{ $today }}" value="{{ old('start_date', $today) }}" />
                <x-input-error :messages="$errors->get('start_date')" class="mt-1" />
            </div>

            <div>
                <x-input-label for="end_date" :value="__('End Date & Time')" required/>
                <x-text-input id="end_date" name="end_date" type="datetime-local" required class="w-full"
                    min="{{ old('start_date', $today) }}" value="{{ old('end_date') }}" />
                <x-input-error :messages="$errors->get('end_date')" class="mt-1" />
            </div>
        </div>

        {{-- Media Upload --}}
        <div class="grid md:grid-cols-2 gap-6">
            <x-file-upload id="imageInput" name="image" label="New Images" accept="image/*" multiple required />

            <x-file-upload id="videoInput" name="video" label="New Video" accept="video/*" />

        </div>

        {{-- Description --}}
        <div>
            <x-input-label for="description" :value="__('Campaign Story')" required/>
            <x-textarea id="description" name="description" rows="5" placeholder="Tell your compelling story..."
                class="w-full" />
            <x-input-error :messages="$errors->get('description')" class="mt-1" />
        </div>

        {{-- Terms --}}
        <div>
            <x-checkbox name="terms"
                label='I agree to the <a href="#" class="text-teal-600 underline hover:text-teal-800 transition" required >terms and conditions</a>'
                 />
        </div>

        {{-- Submit Button --}}
        <div>
            <x-primary-button class="w-full justify-center py-3 text-lg gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 inline" fill="none" viewBox="0 0 24 24"
                    stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                </svg>
                Launch Campaign
            </x-primary-button>
        </div>
    </form>
</x-campaign-form-layout>
<script src="{{ asset('js/campaign-form.js') }}"></script>
