<main class="flex-1 px-6 py-8 bg-gray-50 min-h-screen">
    <div class="max-w-4xl mx-auto">
        <h1 class="text-3xl font-bold text-teal-700 mb-8">Edit Profile Settings</h1>

        <form action="{{ route('profiles.update', ['userId' => Auth::id()]) }}" method="POST"
            enctype="multipart/form-data" class="bg-white rounded-2xl p-8 shadow-[0_4px_24px_rgba(0,0,0,0.05)] space-y-8">
            @csrf
            @method('PUT')

            @php
                $user = Auth::user();
                $existingImage = optional(
                    $user->medias()->whereHas('type', fn($q) => $q->where('name', 'image'))->latest()->first(),
                )->url;
            @endphp

            <x-profile-image-upload :currentImage="$existingImage" />

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Name -->
                <div>
                    <x-input-label for="name" :value="__('Full Name')" />
                    <x-text-input id="name" name="name" type="text" value="{{ old('name', $user->name) }}"
                        required autofocus autocomplete="name" placeholder="Enter your full name" />
                    <x-input-error :messages="$errors->get('name')" class="mt-1" />
                </div>

                <!-- Email -->
                <div>
                    <x-input-label for="email" :value="__('Email')" />
                    <x-text-input id="email" name="email" type="email" value="{{ old('email', $user->email) }}"
                        required autocomplete="email" placeholder="Enter your email address" />
                    <x-input-error :messages="$errors->get('email')" class="mt-1" />
                </div>

                <!-- Current Password -->
                <div class="relative">
                    <x-input-label for="current_password" :value="__('Current Password')" />
                    <x-text-input id="current_password" name="current_password" type="password"
                        autocomplete="current-password" placeholder="Enter your current password" />
                    <x-password-toggle-button fieldId="current_password" />
                    <x-input-error :messages="$errors->get('current_password')" class="mt-1" />
                </div>

                <!-- New Password -->
                <div class="relative">
                    <x-input-label for="password" :value="__('New Password')" />
                    <x-text-input id="password" name="password" type="password" autocomplete="new-password"
                        placeholder="Enter a new password" class="pr-10" />
                    <x-password-toggle-button fieldId="password" />
                    <x-input-error :messages="$errors->get('password')" class="mt-1" />
                </div>

                <!-- Confirm New Password -->
                <div class="relative md:col-span-2">
                    <x-input-label for="password_confirmation" :value="__('Confirm New Password')" />
                    <x-text-input id="password_confirmation" name="password_confirmation" type="password"
                        autocomplete="new-password" placeholder="Confirm your new password" class="pr-10" />
                    <x-password-toggle-button fieldId="password_confirmation" />
                    <x-input-error :messages="$errors->get('password_confirmation')" class="mt-1" />
                </div>
            </div>

            <!-- Submit -->
            <div class="text-right">
                <x-primary-button variant="inline" class="bg-teal-600 hover:bg-teal-700 text-white">
                    <i class="fas fa-save mr-2"></i> Save Changes
                </x-primary-button>
            </div>
        </form>
    </div>
</main>
