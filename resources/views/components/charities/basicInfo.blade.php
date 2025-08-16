<!-- Step 1 -->
<div x-show="currentStep === 1" x-transition class="space-y-6" x-data="{ selectedLegalStructure: null }">
    <!-- Charity Name -->
    <x-input-label for="name" :value="__('messages.charity_name')" required />
    <x-text-input id="name" name="name" type="text" value="{{ old('name') }}" :placeholder="__('messages.charity_name_placeholder')"
        class="w-full rounded-xl border-gray-300 focus:ring-teal-500" />
    <x-input-error :messages="$errors->get('name')" class="text-sm text-red-500" />

    <!-- Charitable Purpose -->
    <x-input-label for="purpose" :value="__('messages.charitable_purpose')" required />
    <x-textarea id="purpose" name="purpose" rows="4" :placeholder="__('messages.charitable_purpose_placeholder')"
        value="{{ old('purpose') }}" />
    <x-input-error :messages="$errors->get('purpose')" class="text-sm text-red-500" />

    <!-- Contact Email -->
    <x-input-label for="company_email" :value="__('messages.contact_email')" required />
    <x-text-input id="company_email" name="company_email" type="email" value="{{ old('company_email') }}"
        :placeholder="__('messages.contact_email_placeholder')" class="w-full rounded-xl border-gray-300 focus:ring-teal-500" />
    <x-input-error :messages="$errors->get('company_email')" class="text-sm text-red-500" />

    <!-- Contact Phone no -->
    <x-input-label for="company_phone" :value="__('messages.phone')" />
    <div class="flex">
        <span
            class="inline-flex items-center px-3 rounded-l-xl border border-r-0 border-gray-300 bg-gray-100 text-gray-600 text-sm select-none">+959</span>
        <x-text-input id="company_phone" name="company_phone" type="tel" maxlength="9" minlength="9"
            value="{{ old('company_phone') ? ltrim(old('company_phone'), '+959') : '' }}" :placeholder="__('messages.phone_placeholder')"
            class="w-full rounded-r-xl border-gray-300 focus:ring-teal-500" pattern="\d{9}" inputmode="numeric" />
    </div>
    <x-input-error :messages="$errors->get('company_phone')" class="text-sm text-red-500" />

    <!-- Date of Establishment -->
    <x-input-label for="established_date" :value="__('messages.date_of_establishment')" required />
    <x-text-input id="established_date" name="established_date" type="datetime-local"
        value="{{ old('established_date') }}" class="w-full rounded-xl border-gray-300 focus:ring-teal-500" />
    <x-input-error :messages="$errors->get('established_date')" class="text-sm text-red-500" />

    <x-input-label for="board_member" :value="__('messages.board_members')" required />
    <x-text-input id="board_member" name="board_member" type="number" value="{{ old('board_member') }}"
        :placeholder="__('messages.board_members_placeholder')" class="w-full rounded-xl border-gray-300 focus:ring-teal-500" />
    <x-input-error :messages="$errors->get('board_member')" class="text-sm text-red-500" />
</div>
