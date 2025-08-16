<!-- resources/views/auth/verify-email.blade.php -->
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>{{ __('messages.verify_email') }} | GiveMM</title>

    <!-- Fonts and Tailwind CSS -->
    <link rel="preconnect" href="https://fonts.bunny.net" />
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
    <script src="https://cdn.tailwindcss.com"></script>

    <style>
        body {
            font-family: 'Figtree', sans-serif;
            background: linear-gradient(135deg, #6e8efb 0%, #a777e3 100%);
        }
    </style>
</head>

<body class="min-h-screen flex items-center justify-center px-4">

    <div class="bg-white rounded-2xl shadow-xl max-w-md w-full p-8 md:p-12">

        <header class="mb-8 text-center">
            <a href="/" class="inline-flex items-center justify-center mb-4">
                <img src="{{ asset('images/givemm.png') }}" alt="GiveMM Logo" class="w-14 h-14" />
            </a>
            <h1 class="text-3xl font-bold text-gray-900">{{ __('messages.verify_email') }}</h1>
            <p class="text-gray-600 mt-2 italic">{{ __('messages.verification_instructions') }}</p>
        </header>

        @php
            // Mask email: show first 3 and last 2 chars of username, mask the middle with asterisks
            function maskEmail($email)
            {
                $parts = explode('@', $email);
                $name = $parts[0];
                $domain = $parts[1] ?? '';

                $length = strlen($name);

                if ($length <= 5) {
                    // If username too short, show first char + mask + last char
                    $maskedName = substr($name, 0, 1) . str_repeat('*', max(0, $length - 2)) . substr($name, -1);
                } else {
                    $firstThree = substr($name, 0, 3);
                    $lastTwo = substr($name, -2);
                    $maskedMiddle = str_repeat('*', $length - 5);
                    $maskedName = $firstThree . $maskedMiddle . $lastTwo;
                }

                return $maskedName . '@' . $domain;
            }

            // Expiration text, assuming $expiresAt is a Carbon instance
            $expiresText = '';
            if (isset($expiresAt)) {
                $expiresText = $expiresAt->diffForHumans(null, true);
            }
        @endphp

        <p class="text-center text-gray-700 mb-4">
            {{ __('messages.email_sent_to') }} <strong>{{ maskEmail($email) }}</strong>
        </p>

        @if ($expiresText)
            <p class="text-center text-red-600 font-semibold mb-6">
                {{ __('messages.expire_in') }}: {{ $expiresText }}
            </p>
        @endif

        <form method="POST" action="{{ route('verify.email.submit') }}" class="space-y-6" novalidate>
            @csrf
            <input type="hidden" name="email" value="{{ $email }}">

            <div>
                <x-input-label for="verification_code" :value="__('messages.verification_code')"
                    class="block text-sm font-medium text-gray-700" />

                <x-text-input id="verification_code" name="verification_code" type="text" maxlength="6" required
                    autofocus autocomplete="one-time-code" pattern="\d{6}"
                    title="{{ __('messages.enter_6_digit_code') }}" placeholder="******"
                    class="mt-1 block w-full rounded-lg border border-gray-300 px-4 py-3 text-gray-900 placeholder-gray-400 text-center focus:border-indigo-500 focus:ring-indigo-500 @error('verification_code') border-black-500 @enderror" />


                @error('verification_code')
                    <p class="mt-1 text-red-600 text-sm">{{ $message }}</p>
                @enderror
            </div>

            <button type="submit"
                class="w-full py-3 rounded-lg bg-indigo-600 text-white font-semibold hover:bg-indigo-700 transition">
                {{ __('messages.verify_now') }}
            </button>
        </form>

        @if (session('success'))
            <div class="mt-6 text-center text-green-600 font-semibold">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="mt-6 text-center text-red-600 font-semibold">
                {{ $errors->first() }}
            </div>
        @endif

        <p class="mt-8 text-center text-sm text-gray-500">
            {{ __('messages.did_not_receive_code') }}
           <form class="text-center" method="POST" action="{{ route('resend.code') }}" class="inline">
                @csrf
                <input type="hidden" name="email" value="{{ $email }}">
                <button type="submit" class="font-semibold text-indigo-600 hover:underline">
                    {{ __('messages.resend_code') }}
                </button>
            </form>
        </p>
    </div>

</body>

</html>
