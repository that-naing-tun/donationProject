<div class="flex justify-between pt-8">
    <x-danger-button @click="prevStep" x-show="currentStep > 1">
        {{ __('messages.previous') }}
    </x-danger-button>

    <x-danger-button @click="nextStep" x-show="currentStep < steps.length">
        {{ __('messages.next') }}
    </x-danger-button>

    <x-danger-button type="submit" x-show="currentStep === steps.length">
        {{ __('messages.submit_charity_application') }}
    </x-danger-button>
</div>
