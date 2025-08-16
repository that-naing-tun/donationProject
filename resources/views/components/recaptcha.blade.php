<div class="mt-4">
    <div class="g-recaptcha" data-sitekey="{{ config('services.recaptcha.site_key') }}"></div>
    <x-input-error :messages="$errors->get('g-recaptcha-response')" class="text-sm text-red-500 mt-2" />
</div>
