@include('components.campaignDetails.style')

<body class="bg-gray-50 text-gray-800">
    <div class="max-w-6xl mx-auto px-4 py-8">
        <!-- Campaign Header -->
        <div class="text-center mb-12">
            <h1
                class="text-4xl md:text-5xl font-bold text-transparent bg-clip-text bg-gradient-to-r from-emerald-600 to-teal-600 mb-4">
                {{ $data->title }}
            </h1>
            <div class="w-24 h-1 bg-accent mx-auto mb-6"></div>

        </div>

        <!-- Main Gallery Section -->
        <div class="bg-white rounded-xl shadow-lg overflow-hidden mb-10">
            <!-- Featured Image -->
            <div class="relative group">
                <img id="featuredImage"
                    src="{{ asset('storage/' . $data->medias->where('type.name', 'image')->first()->url) }}"
                    class="w-full h-96 object-cover cursor-pointer transition-all duration-300 group-hover:opacity-90"
                    onclick="openLightbox(0)">
                <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent flex items-end p-6">
                    <div class="text-white">
                        <p class="flex items-center mt-2">
                            <i class="fas fa-images mr-2"></i>
                        </p>
                    </div>
                </div>

            </div>

            <!-- Thumbnail Gallery -->
            <div class="p-4">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="text-xl font-semibold text-gray-900">Campaign Gallery</h3>
                    <button class="text-primary hover:text-secondary flex items-center transition-colors"
                        onclick="openLightbox(0)">
                        <span>View All</span>
                        <i class="fas fa-arrow-right ml-2"></i>
                    </button>
                </div>

                <div class="gallery-grid">
                    <!-- Thumbnails will be generated here -->
                </div>
            </div>
        </div>
    </div>

    <!-- Lightbox -->
    <div id="lightbox" class="lightbox">
        <span class="close-btn" onclick="closeLightbox()">
            <i class="fas fa-times"></i>
        </span>

        <button class="lightbox-nav prev" onclick="changeImage(-1)">
            <i class="fas fa-chevron-left text-xl"></i>
        </button>

        <img id="lightboxImage" class="lightbox-content fade-in" src="" alt="">

        <button class="lightbox-nav next" onclick="changeImage(1)">
            <i class="fas fa-chevron-right text-xl"></i>
        </button>

        <div id="imageCounter" class="image-counter"></div>
    </div>


    @include('components.campaignDetails.script')
