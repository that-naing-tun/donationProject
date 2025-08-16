{{-- resources/views/components/charities/progress-bar.blade.php --}}
<div class="flex justify-between mb-12 relative">
    <template x-for="(step, index) in steps" :key="index">
        <div class="flex-1 flex flex-col items-center relative">
            <!-- Step Circle -->
            <div :class="{
                'bg-gradient-to-r from-teal-500 to-coral-400 text-white': currentStep === index + 1,
                'bg-gray-300 text-gray-600': currentStep !== index + 1,
                'scale-110 shadow-lg': currentStep === index + 1,
            }"
                class="w-12 h-12 rounded-full flex items-center justify-center text-lg font-semibold transition-all">
                <template x-if="currentStep > index + 1">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                    </svg>
                </template>
                <template x-if="currentStep <= index + 1">
                    <span x-text="index + 1"></span>
                </template>
            </div>

            <!-- Step Label -->
            <p class="mt-2 text-xs font-medium text-center text-gray-700" x-text="step"></p>

            <!-- Progress Line -->
            <template x-if="index < steps.length - 1">
                <div :class="{
                    'bg-gradient-to-r from-teal-500 to-coral-400': currentStep > index + 1,
                    'bg-gray-300': currentStep <= index + 1,
                }"
                    class="absolute top-6 right-[-50%] w-full h-1 rounded-full transition-colors"></div>
            </template>
        </div>
    </template>
</div>
