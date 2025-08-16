<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>{{ __('messages.register') }} | Golden Kindness</title>
    <link rel="preconnect" href="https://fonts.bunny.net" />
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body {
            font-family: 'Figtree', sans-serif;
        }

        .auth-bg {
            background: linear-gradient(135deg, #6e8efb 0%, #a777e3 100%);
        }
    </style>
</head>

<body class="auth-bg min-h-screen flex items-center justify-center">

    <div class="w-full max-w-5xl flex flex-col md:flex-row rounded-2xl shadow-xl overflow-hidden my-10 bg-transparent">
        <!-- Left Side Branding -->
        <aside class="hidden md:flex flex-col justify-center items-center w-1/2 p-10 bg-transparent">
            <h1 class="text-5xl font-bold text-white mb-4">GiveMM</h1>
            <p class="text-xl text-white italic">{{ __('messages.tagline') }}</p>
        </aside>

        <!-- Right Side Register Card -->
        <section class="bg-white w-full md:w-1/2 p-8 md:p-12 flex flex-col justify-center rounded-2xl">
            <header class="flex flex-col items-center mb-6">
                <a href="/" class="flex items-center mb-2">
                    <img src="{{ asset('images/givemm.png') }}" alt="Golden Kindness Logo" class="w-12 h-12" />
                </a>
                <h2 class="text-xl font-semibold text-gray-800">{{ __('messages.register') }}</h2>
                <p class="text-gray-500 text-sm mt-1">{{ __('messages.registration_quote') }}</p>
            </header>

            <form method="POST" action="{{ route('register') }}" enctype="multipart/form-data" class="space-y-6"
                novalidate>
                @csrf

                <!-- Profile Image Upload -->
                <x-profile-image-upload />

                <!-- Full Name -->
                <div>
                    <x-input-label for="name" :value="__('messages.full_name')" @required(true)/>
                    <x-text-input id="name" name="name" type="text" :value="old('name')" required autofocus
                        autocomplete="name" placeholder="{{ __('messages.full_name_placeholder') }}" />
                    <x-input-error :messages="$errors->get('name')" class="mt-1" />
                </div>

                <!-- Email -->
                <div>
                    <x-input-label for="email" :value="__('messages.email')" />
                    <x-text-input id="email" name="email" type="email" :value="old('email')" required
                        autocomplete="email" placeholder="{{ __('messages.email_placeholder') }}" />
                    <x-input-error :messages="$errors->get('email')" class="mt-1" />
                </div>

                <!-- Password Field -->
                <div class="relative">
                    <x-input-label for="password" :value="__('messages.password')" />
                    <x-text-input id="password" name="password" type="password" required autocomplete="new-password"
                        placeholder="{{ __('messages.password_placeholder') }}" value="{{ old('password') }}" class="pr-10" />
                    <x-password-toggle-button fieldId="password" />
                    <x-input-error :messages="$errors->get('password')" class="mt-1" />
                </div>

                <div class="relative mt-6">
                    <x-input-label for="password_confirmation" :value="__('messages.confirm_password')" />
                    <x-text-input id="password_confirmation" name="password_confirmation" type="password" required
                        autocomplete="new-password" placeholder="{{ __('messages.confirm_password_placeholder') }}"
                        value="{{ old('password_confirmation') }}" class="pr-10" />
                    <x-password-toggle-button fieldId="password_confirmation" />
                    <x-input-error :messages="$errors->get('password_confirmation')" class="mt-1" />
                </div>

                <div>
                    <x-terms-checkbox name="terms" id="terms_and_conditions" termsUrl="#" />
                    <p id="termsError" class="ml-2 text-sm text-red-600 hidden"></p>
                    <x-input-error :messages="$errors->get('terms')" class="mt-1" />
                </div>


                <x-primary-button>
                    <span class="mx-auto">{{ __('messages.register') }}</span>
                </x-primary-button>
            </form>

            <p class="mt-6 text-center text-sm text-gray-500">
                {{ __('messages.already_account') }}
                <a href="{{ route('login') }}" class="font-semibold text-blue-500 hover:underline">
                    {{ __('messages.login') }}
                </a>
            </p>
        </section>
    </div>

</body>

</html>
