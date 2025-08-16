<!-- Step 2 -->
<div x-show="currentStep === 2" x-transition class="space-y-6">
    <!-- Website URL -->
    <x-input-label for="website_link" :value="__('messages.website_url')" />
    <x-text-input id="website_link" name="website_link" type="url" value="{{ old('website_link') }}" :placeholder="__('messages.website_url_placeholder')"
        class="w-full rounded-xl border-gray-300 focus:ring-teal-500" />
    <x-input-error :messages="$errors->get('website_link')" class="text-sm text-red-500" />

    <!-- Address -->
    <x-input-label for="company_address" :value="__('messages.charity_address')" />
    <x-textarea id="company_address" name="company_address" rows="3" :placeholder="__('messages.charity_address_placeholder')" />
    <x-input-error :messages="$errors->get('company_address')" class="text-sm text-red-500" />

    <!-- Governing Document -->
    <x-input-label for="document" :value="__('messages.governing_document')" required />
    <input type="file" id="document" name="document" accept=".pdf"
        class="w-full rounded-xl border-gray-300 focus:ring-teal-500" />
    <x-input-error :messages="$errors->get('document')" class="text-sm text-red-500" />

    <!-- Charity Image Gallery -->
    <x-input-label for="image" :value="__('messages.upload_charity_images')" />
    <x-file-upload id="imageInput" name="image" label="New Images" accept="image/*" multiple required />
    <x-input-error :messages="$errors->get('image')" class="text-sm text-red-500 mt-1" />

    <x-recaptcha />
</div>
