@props([
    'currentImage' => null // Optional existing image from DB (used in edit)
])

@php
    // Determine which image to show:
    $previewImage = old('image')
        ? asset('storage/' . old('image')) // Validation error case
        : ($currentImage
            ? asset('storage/' . $currentImage) // Edit form (existing user image)
            : asset('images/avatar.avif')); // Default fallback
@endphp

<div class="flex flex-col items-center space-y-4">
    <!-- Circle Avatar Preview -->
    <div class="relative w-28 h-28">
        <img id="preview-image"
            src="{{ $previewImage }}"
            class="w-28 h-28 object-cover rounded-full border-4 border-white shadow-md ring-2 ring-teal-300"
            alt="Profile Image Preview" />

        <!-- Camera Icon Button -->
        <label for="image"
            class="absolute bottom-0 right-0 bg-teal-600 hover:bg-teal-700 text-white rounded-full p-2 cursor-pointer shadow-lg">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24"
                stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M15.232 5.232l3.536 3.536M9 13l6-6M6 18h12" />
            </svg>
        </label>
    </div>

    <!-- Hidden File Input -->
    <input id="image" name="image" type="file" accept="image/*"
        class="hidden" onchange="previewImage(event)">
    <x-input-error :messages="$errors->get('image')" class="mt-1 text-center" />

    <!-- Preview Script -->
    <script>
        function previewImage(event) {
            const input = event.target;
            const preview = document.getElementById('preview-image');
            const reader = new FileReader();

            reader.onload = function () {
                preview.src = reader.result;
            };

            if (input.files && input.files[0]) {
                reader.readAsDataURL(input.files[0]);
            }
        }
    </script>
</div>
