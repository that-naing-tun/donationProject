<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>{{ __('messages.login') }} | Golden Kindness</title>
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

        <!-- Right Side Login Card -->
        <section class="bg-white w-full md:w-1/2 p-8 md:p-12 flex flex-col justify-center rounded-2xl">
            <header class="flex flex-col items-center mb-6">
                <a href="/" class="flex items-center mb-2">
                    <img src="{{ asset('images/givemm.png') }}" alt="Golden Kindness Logo" class="w-12 h-12" />
                </a>
                <h2 class="text-xl font-semibold text-gray-800">{{ __('messages.login') }}</h2>
                <p class="text-gray-500 text-sm mt-1">{{ __('messages.login_quote') }}</p>
            </header>

            {{-- Session Status --}}
            @if (session('status'))
                <div class="mb-4 text-sm text-green-600">
                    {{ session('status') }}
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}" class="space-y-6" novalidate>
                @csrf

                <!-- Email -->
                <div>
                    <x-input-label for="email" :value="__('messages.email')" />
                    <x-text-input id="email" name="email" type="email" :value="old('email')" autocomplete="username"
                        autofocus placeholder="{{ __('messages.email_placeholder') }}" />
                    <x-input-error :messages="$errors->get('email')" class="mt-1" />
                </div>

                <!-- Password -->
                <div class="relative">
                    <x-input-label for="password" :value="__('messages.password')" />

                    <x-text-input id="password" name="password" type="password" autocomplete="current-password"
                        placeholder="{{ __('messages.password_placeholder') }}" />
                    <x-password-toggle-button fieldId="password" />
                    <x-input-error :messages="$errors->get('password')" class="mt-1" />
                </div>

                <div class="flex items-center justify-between">
                    <label for="remember_me" class="inline-flex items-center">
                        <x-text-input id="remember_me" name="remember" type="checkbox" />
                        <span class="ml-2 text-sm text-gray-600">{{ __('messages.remember_me') }}</span>
                    </label>
                    @if (Route::has('password.request'))
                        <a href="{{ route('password.request') }}"
                            class="text-sm text-gray-500 hover:text-indigo-600 underline">
                            {{ __('messages.forgot_password') }}
                        </a>
                    @endif
                </div>

                <x-primary-button class="w-full py-3 rounded-lg font-semibold hover:bg-gray-900 transition">
                    {{ __('messages.log_in') }}
                </x-primary-button>
            </form>

            <div class="my-6 flex items-center justify-center text-gray-400 text-sm">
                <span>{{ __('messages.or_login_with') }}</span>
            </div>

            <div class="flex justify-center gap-4 mb-6">
                <!-- Social Media Login Buttons -->
                <a href="{{ url('auth/google/redirect') }}"
                    class="flex items-center px-4 py-2 border border-gray-300 rounded hover:bg-gray-100 transition">
                    <img src="{{ asset('sociallogoimages/google_logo.png') }}" alt="Google" class="h-5 w-5 mr-2" />
                    Google
                </a>
                <a href="{{ url('auth/facebook/redirect') }}"
                    class="flex items-center px-4 py-2 border border-gray-300 rounded hover:bg-gray-100 transition">
                    <img src="{{ asset('sociallogoimages/facebook_logo.png') }}" alt="Facebook" class="h-5 w-5 mr-2" />
                    Facebook
                </a>
            </div>

            <p class="text-center text-sm text-gray-500 mb-1">
                {{ __('messages.no_account') }}
                <a href="{{ route('register') }}"
                    class="font-semibold underline text-blue-500 hover:text-blue-600">{{ __('messages.register') }}</a>
            </p>

            <p class="text-center text-sm text-gray-500">
                {{ __('messages.need_help') }} <a href="#"
                    class="font-semibold underline">{{ __('messages.help_center') }}</a>
            </p>
        </section>
    </div>

</body>

</html>
