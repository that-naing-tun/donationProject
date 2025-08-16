@extends('layouts.app')

@section('content')
    <section
        class="min-h-screen flex items-center justify-center bg-gradient-to-br from-teal-50 via-white to-coral-50 px-6 py-16 font-sans">

        <form x-data="charityForm()" method="POST" action="{{ route('charity.store') }}" enctype="multipart/form-data"
            class="w-full max-w-4xl bg-white rounded-3xl shadow-2xl p-12 space-y-10 border border-teal-200">
            @csrf

            <!-- Heading -->
            <h1
                class="text-4xl font-extrabold text-center mb-12 bg-gradient-to-r from-teal-500 to-coral-400 text-transparent bg-clip-text">
                {{ __('messages.create_charity') }}
            </h1>

            <!-- Step Progress Bar -->
            @include('components.charities.progressBar')

            <!-- Step 1: Basic Info -->
            @include('components.charities.basicInfo')

            <!-- Step 2: Details & Documents -->
            @include('components.charities.detail-document')

            <!-- Navigation -->
            @include('components.charities.navbar')
        </form>
    </section>

    <!-- Alpine Function -->
    <script>
        function charityForm() {
            return {
                currentStep: 1,
                steps: [
                    "{{ __('messages.basic_info') }}",
                    "{{ __('messages.details_documents') }}"
                ],

                validateStep() {
                    const fields = {
                        1: ['charityName', 'charitablePurpose', 'contactEmail', 'dateOfEstablishment'],
                        2: ['trustees', 'governingDocument']
                    };

                    let valid = true;

                    fields[this.currentStep]?.forEach((id) => {
                        const el = document.getElementById(id);
                        if (el && !el.value) {
                            el.classList.add('border-red-500', 'ring-2', 'ring-red-300');
                            valid = false;
                        } else if (el) {
                            el.classList.remove('border-red-500', 'ring-2', 'ring-red-300');
                        }
                    });

                    return valid;
                },

                nextStep() {
                    if (this.validateStep()) {
                        this.currentStep++;
                        window.scrollTo({
                            top: 0,
                            behavior: "smooth"
                        });
                    }
                },

                prevStep() {
                    if (this.currentStep > 1) {
                        this.currentStep--;
                        window.scrollTo({
                            top: 0,
                            behavior: "smooth"
                        });
                    }
                }
            };
        }
    </script>
@endsection
