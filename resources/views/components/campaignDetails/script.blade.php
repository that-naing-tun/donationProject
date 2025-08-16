<script>
        const campaignImages = [
            @foreach ($data->medias->where('type.name', 'image') as $media)
                {
                    url: "{{ asset('storage/' . $media->url) }}",
                    alt: "{{ $media->alt_text ?? 'Campaign image' }}"
                },
            @endforeach
        ];

        // Initialize gallery
        function initGallery() {
            const galleryContainer = document.querySelector('.gallery-grid');

            // Set the featured image
            document.getElementById('featuredImage').src = campaignImages[0].url;
            document.getElementById('featuredImage').alt = campaignImages[0].alt;

            // Limit to first 4 images only
            const thumbnailsToShow = campaignImages.slice(0, 4);

            thumbnailsToShow.forEach((image, index) => {
                const thumbnail = document.createElement('div');
                thumbnail.className = 'gallery-item';
                thumbnail.innerHTML = `
                        <img
                            src="${image.url}"
                            alt="${image.alt}"
                            class="w-full h-32 object-cover rounded-lg"
                            onclick="openLightbox(${index})"
                        >
                    `;
                galleryContainer.appendChild(thumbnail);
            });
        }

        // Lightbox functionality
        let currentImageIndex = 0;

        function openLightbox(index) {
            currentImageIndex = index;
            document.getElementById('lightbox').style.display = 'flex';
            updateLightboxImage();
        }

        function closeLightbox() {
            document.getElementById('lightbox').style.display = 'none';
        }

        function changeImage(direction) {
            currentImageIndex += direction;

            // Loop around if at beginning or end
            if (currentImageIndex < 0) {
                currentImageIndex = campaignImages.length - 1;
            } else if (currentImageIndex >= campaignImages.length) {
                currentImageIndex = 0;
            }

            updateLightboxImage();
        }

        function updateLightboxImage() {
            const lightboxImage = document.getElementById('lightboxImage');
            lightboxImage.src = campaignImages[currentImageIndex].url;
            lightboxImage.alt = campaignImages[currentImageIndex].alt;

            // Add fade animation
            lightboxImage.classList.remove('fade-in');
            void lightboxImage.offsetWidth; // Trigger reflow
            lightboxImage.classList.add('fade-in');

            // Update counter
            document.getElementById('imageCounter').textContent = `${currentImageIndex + 1} of ${campaignImages.length}`;
        }

        // Close lightbox when clicking outside the image
        document.getElementById('lightbox').addEventListener('click', function(e) {
            if (e.target === this) {
                closeLightbox();
            }
        });

        // Initialize gallery when page loads
        window.onload = initGallery;
    </script>
