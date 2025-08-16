<div>
    <h2 class="text-3xl font-extrabold text-blue-800 border-b-4 border-gradient-to-r from-blue-400 to-indigo-600 pb-3 mb-10">
        Contact Information
    </h2>
    <div class="grid grid-cols-1 md:grid-cols-2 gap-12 text-gray-700">
        <div class="flex items-center gap-5 group">
            <i class="fas fa-envelope text-blue-500 text-2xl group-hover:animate-pulse"></i>
            <div>
                <h3 class="font-semibold text-lg">Email</h3>
                <a href="mailto:{{ $charity->company_email }}" class="text-indigo-600 hover:underline break-all">
                    {{ $charity->company_email }}
                </a>
            </div>
        </div>
        <div class="flex items-center gap-5 group">
            <i class="fas fa-phone-alt text-blue-500 text-2xl group-hover:animate-bounce"></i>
            <div>
                <h3 class="font-semibold text-lg">Phone</h3>
                <p>{{ $charity->company_phone }}</p>
            </div>
        </div>
        <div class="flex items-center gap-5 md:col-span-2 group">
            <i class="fas fa-map-marker-alt text-indigo-500 text-2xl group-hover:animate-pulse"></i>
            <div>
                <h3 class="font-semibold text-lg">Address</h3>
                <p>{{ $charity->company_address }}</p>
            </div>
        </div>
        @if ($charity->website_link)
        <div class="flex items-center gap-5 md:col-span-2 group">
            <i class="fas fa-globe text-teal-500 text-2xl group-hover:animate-bounce"></i>
            <div>
                <h3 class="font-semibold text-lg">Website</h3>
                <a href="{{ $charity->website_link }}" target="_blank" class="text-indigo-600 hover:underline break-all">
                    {{ parse_url($charity->website_link, PHP_URL_HOST) }}
                </a>
            </div>
        </div>
        @endif
    </div>
</div>
