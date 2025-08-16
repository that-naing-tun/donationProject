<!-- Stats -->
<section class="bg-teal-50 py-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid md:grid-cols-3 gap-8 text-center">
        @foreach ([['value' => '$2.1M+', 'label' => __('messages.raised_worldwide')], ['value' => '1.2K+', 'label' => __('messages.campaigns_funded')], ['value' => '98%', 'label' => __('messages.success_rate')]] as $stat)
            <div class="p-6">
                <div class="text-4xl font-bold text-teal-600 mb-2">{{ $stat['value'] }}</div>
                <div class="text-gray-600">{{ $stat['label'] }}</div>
            </div>
        @endforeach
    </div>
</section>
