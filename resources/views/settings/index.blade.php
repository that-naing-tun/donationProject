@extends('layouts.admin')

@section('content')
<div class="p-6 bg-white dark:!bg-gray-900 text-gray-800 dark:text-gray-100 shadow-md rounded-lg mt-0 transition-colors duration-300">

    <h2 class="text-2xl font-bold mb-6">{{ __('messages.settings') }}</h2>

    <!-- Language Selection -->
    <div class="mb-6">
        <h3 class="text-lg font-semibold mb-2">{{ __('messages.language') }}</h3>
        <form action="{{ route('locale.change') }}" method="POST" class="space-y-2">
            @csrf
            <select
                name="locale"
                onchange="this.form.submit()"
                class="w-full p-2 border border-gray-300 dark:border-gray-600 rounded bg-gray dark:bg-slate-700 text-gray-900 dark:text-white transition-colors duration-300"
            >
                <option value="en" {{ session('locale') == 'en' ? 'selected' : '' }}>English</option>
                <option value="mm" {{ session('locale') == 'mm' ? 'selected' : '' }}>မြန်မာ</option>
            </select>
        </form>
    </div>

    <!-- Theme Toggle -->
    <div class="mb-6">
        <h3 class="text-lg font-semibold mb-2">{{ __('messages.theme_mode') }}</h3>
        <div class="flex items-center space-x-4">
            <label for="themeToggle" class="inline-flex relative items-center cursor-pointer">
                <input type="checkbox" id="themeToggle" class="sr-only peer">
                <div class="w-11 h-6 bg-gray-300 dark:bg-gray-700 peer-focus:outline-none peer-focus:ring-2 peer-focus:ring-blue-500 dark:peer-focus:ring-blue-800 rounded-full peer peer-checked:bg-blue-600 transition-colors duration-300"></div>
                <div class="absolute left-1 top-1 w-4 h-4 bg-white dark:bg-gray-300 rounded-full transition-transform peer-checked:translate-x-full"></div>
                <span class="ml-3 text-sm font-medium text-gray-900 dark:text-gray-300" id="themeLabel">
                    {{ __('messages.light_mode') }}
                </span>
            </label>
        </div>
    </div>

    <!-- Timezone Selection -->
    <div class="mb-6">
        <h3 class="text-lg font-semibold mb-2">{{__('messages.timezone')}}</h3>
        <select
            name="timezone"
            class="w-full p-2 border border-gray-300 dark:border-gray-600 rounded bg-gray dark:bg-slate-700 text-gray-900 dark:text-white transition-colors duration-300"
        >
            <option value="UTC" selected>UTC</option>
            <option value="Asia/Yangon">Asia/Yangon (Myanmar)</option>
            <option value="Asia/Tokyo">Asia/Tokyo (Japan)</option>
            <option value="Asia/Dubai">Asia/Dubai (UAE)</option>
            <option value="Europe/London">Europe/London (UK)</option>
            <option value="America/New_York">America/New_York (US - East)</option>
            <option value="America/Los_Angeles">America/Los_Angeles (US - West)</option>
            <option value="Australia/Sydney">Australia/Sydney</option>
        </select>
    </div>
    <!-- About Section -->
    <div class="mb-6">
        <h3 class="text-lg font-semibold mb-2">{{__('messages.about')}}</h3>
        <div class="text-gray-700 dark:text-gray-200">
            <p>
                {{__('messages.about_text')}}<br>
                {{__('messages.version')}}<br>
                &copy; 2025 GiveMM Team
            </p>
        </div>
    </div>

    <!-- System Management Section -->
    <div class="mb-6">
        <h3 class="text-lg font-semibold mb-2">{{__('messages.system_management')}}</h3>
        <div class="space-y-2">
            <a href="{{ route('settings.cache.clear') }}"
               class="inline-block px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700 transition no-underline">
                {{__('messages.clear_cache') }}
            </a>
            <a href="{{ route('settings.logs') }}"
               class="inline-block px-4 py-2 bg-gray-600 text-white rounded hover:bg-gray-700 transition no-underline">
                {{__('messages.view_system_logs')}}
            </a>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const toggle = document.getElementById('themeToggle');
        const storedTheme = localStorage.getItem('theme') || 'light';

        // Apply stored theme
        if (storedTheme === 'dark') {
            document.documentElement.classList.add('dark');
            toggle.checked = true;
            document.getElementById('themeLabel').textContent = '{{__('messages.dark_mode') }}';
        } else {
            toggle.checked = false;
            document.documentElement.classList.remove('dark');
            document.getElementById('themeLabel').textContent = '{{__('messages.light_mode') }}';
        }

        // Listen for toggle change
        toggle.addEventListener('change', function () {
            if (this.checked) {
                document.documentElement.classList.add('dark');
                localStorage.setItem('theme', 'dark');
                document.getElementById('themeLabel').textContent = '{{__('messages.dark_mode') }}';
            } else {
                document.documentElement.classList.remove('dark');
                localStorage.setItem('theme', 'light');
                document.getElementById('themeLabel').textContent = '{{__('messages.light_mode') }}';
            }
        });
    });
</script>
@endsection
