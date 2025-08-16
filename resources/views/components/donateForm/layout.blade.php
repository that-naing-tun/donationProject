<x-layout>
    <div class="mb-6">
        <x-back-link :href="url()->previous()" text="← Back" />
    </div>

    <h2 class="text-2xl md:text-3xl font-extrabold text-teal-700 text-center mb-6">
        You’re donating to: <span class="text-gray-900">{{ $data->title ?? 'Campaign Title' }}</span>
    </h2>

    <x-donor-info :user="$data->user" />

    <form method="POST" action="{{ route('user_donations.store') }}" enctype="multipart/form-data" class="space-y-6"
        novalidate>
        @csrf

        <input type="hidden" name="user_id" value="{{ $data->user->id }}" />
        <input type="hidden" name="campaign_id" value="{{ $data->id }}" />
        <input type="hidden" id="type_id" name="type_id" value="" />

        <div>
            <x-input-label for="fundraise_amount" :value="__('Amount')" required />
            <div class="flex items-center space-x-3">
                <x-text-input id="fundraise_amount" name="fundraise_amount" type="number" placeholder="Enter amount"
                    min="1" :value="old('fundraise_amount')" required />
                <span class="text-gray-600 font-medium">MMK</span>
            </div>
            <x-input-error :messages="$errors->get('fundraise_amount')" class="mt-1" />
        </div>

        <!-- Payment Method -->
        @include('components.donateForm.payment-method')

        <!-- Payment Details -->
        @include('components.donateForm.payment-detail')

        <!-- Submit Button -->
        <div>
            <x-primary-button
                class="w-full py-3 font-semibold text-white bg-teal-600 hover:bg-teal-700 rounded-lg transition duration-300">
                Donate Now
            </x-primary-button>
        </div>

        <p class="text-center text-xs text-gray-500 mt-6">
            Every donation, big or small, helps this campaign make a difference.
        </p>
    </form>

    @include('components.donateForm.payment-script')


</x-layout>
