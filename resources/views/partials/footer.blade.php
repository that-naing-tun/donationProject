<footer class="bg-gray-900 text-white py-12">
    <div class="max-w-7xl mx-auto px-6 sm:px-8 lg:px-12 flex flex-wrap gap-8 md:gap-12 lg:gap-16 justify-between">

        <!-- Brand Section -->
        <div class="max-w-xs">
            <h3 class="text-xl font-bold text-teal-400 mb-3">{{ __('messages.name') }}</h3>
            <p class="text-sm text-gray-400 leading-relaxed">
                {{ __('messages.tagline') }}
            </p>
        </div>

        <!-- Navigation -->
        <div class="space-y-2">
            <h4 class="text-gray-300 font-medium mb-2">{{ __('messages.quick_links') }}</h4>
            <a href="#about"
                class="block text-gray-400 hover:text-teal-400 transition text-sm">{{ __('messages.about') }}</a>
            <a href="#campaigns"
                class="block text-gray-400 hover:text-teal-400 transition text-sm">{{ __('messages.campaigns') }}</a>
            <a href="#contact"
                class="block text-gray-400 hover:text-teal-400 transition text-sm">{{ __('messages.contact') }}</a>
        </div>

        <!-- Legal -->
        <div class="space-y-2">
            <h4 class="text-gray-300 font-medium mb-2">{{ __('messages.legal') }}</h4>
            <a href="#"
                class="block text-gray-400 hover:text-teal-400 transition text-sm">{{ __('messages.privacy') }}</a>
            <a href="#"
                class="block text-gray-400 hover:text-teal-400 transition text-sm">{{ __('messages.terms') }}</a>
        </div>

        <!-- Contact -->
        <div class="space-y-2">
            <h4 class="text-gray-300 font-medium mb-2">{{ __('messages.contact') }}</h4>
            <p class="text-sm text-gray-400"><span class="text-teal-400">{{ __('messages.email') }}:</span>
                thatnaingtun1892000@gmail.com</p>
            <p class="text-sm text-gray-400"><span class="text-teal-400">{{ __('messages.phone') }}:</span>
                +959687502811</p>
        </div>

        <a href="{{ route('charity.create') }}"
            class="self-start bg-teal-500 hover:bg-teal-600 transition text-sm font-medium text-white px-6 py-3 rounded-lg h-fit no-underline">
            {{ __('messages.create_charity') }}
        </a>

    </div>

    <div
        class="border-t border-gray-800 mt-8 pt-6 text-center text-sm text-gray-500 max-w-7xl mx-auto px-6 sm:px-8 lg:px-12">
        © 2025 <span class="text-teal-400 font-medium">{{ __('messages.name') }}</span>.
        {{ __('messages.all_rights_reserved') }}
    </div>
</footer>
