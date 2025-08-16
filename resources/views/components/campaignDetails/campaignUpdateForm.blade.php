@if (auth()->id() === $data->user_id)
    @php
        $statusMap = [
            1 => [
                'label' => 'Pending',
                'color' => 'text-yellow-700 bg-yellow-100',
                'message' => 'Your campaign update is pending approval. Please wait for the review.',
                'icon' => '<circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="2" fill="none" />
                           <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3" />',
            ],
            3 => [
                'label' => 'Approved',
                'color' => 'text-green-700 bg-green-100',
                'message' => '',
                'icon' => '',
            ],
            4 => [
                'label' => 'Rejected',
                'color' => 'text-red-700 bg-red-100',
                'message' => 'Your campaign update was rejected. Please contact support for details.',
                'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />',
            ],
            5 => [
                'label' => 'Completed',
                'color' => 'text-blue-700 bg-blue-100',
                'message' => 'This campaign has been completed. Updates are no longer accepted.',
                'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />',
            ],
            7 => [
                'label' => 'Suspended',
                'color' => 'text-amber-700 bg-amber-100',
                'message' => 'This campaign is suspended. Updates are temporarily disabled.',
                'icon' => '<circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="2" fill="none" />
                           <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3" />',
            ],
        ];

        $status = $statusMap[$data->status_id] ?? [
            'label' => 'Unknown',
            'color' => 'text-gray-700 bg-gray-100',
            'message' => 'Status information is not available.',
            'icon' => '<circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="2" fill="none" />',
        ];
    @endphp

    <div class="bg-white shadow-md rounded-lg p-6 mb-8">
        @if ($data->status_id === 3)
            <h2 class="text-2xl font-semibold mb-4 text-teal-700">Update Your Campaign</h2>
            <form action="{{ route('campaign_update.store') }}" method="POST" enctype="multipart/form-data" class="space-y-5" id="campaignUpdateForm">
                @csrf
                <input type="hidden" name="campaign_id" value="{{ $data->id }}">

                <div>
                    <x-input-label for="description" value="New Description" />
                    <x-textarea name="description" rows="4" class="mt-1 w-full border rounded-lg p-3 shadow-sm focus:ring focus:ring-teal-200" />
                    <x-input-error :messages="$errors->get('description')" class="mt-1" />
                </div>

                <div>
                    <x-input-label for="image" value="New Images" />
                    <x-text-input type="file" name="image[]" accept="image/*" multiple class="block w-full text-sm mt-1" id="imageInput" />
                    <x-input-error :messages="$errors->get('image')" class="mt-1" />
                    <!-- Image preview container -->
                    <div id="imagePreview" class="mt-4 flex flex-wrap gap-4"></div>
                </div>

                <div>
                    <x-input-label for="video" value="New Video" />
                    <x-text-input type="file" name="video" accept="video/*" class="block w-full text-sm mt-1" id="videoInput" />
                    <x-input-error :messages="$errors->get('video')" class="mt-1" />
                    <!-- Video preview container -->
                    <div id="videoPreview" class="mt-4"></div>
                </div>

                <x-primary-button class="w-full py-3 rounded-lg font-semibold hover:bg-gray-900 transition">
                    Submit Update
                </x-primary-button>
            </form>
        @else
            <div class="flex items-center space-x-4 p-6 rounded-lg border {{ $status['color'] }} border-opacity-50 bg-opacity-20">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10 flex-shrink-0 {{ $status['color'] }}" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true" role="img" aria-label="{{ $status['label'] }} icon">
                    {!! $status['icon'] !!}
                </svg>
                <div>
                    <h3 class="text-xl font-semibold {{ $status['color'] }}">
                        Campaign Status: {{ $status['label'] }}
                    </h3>
                    <p class="text-gray-600 mt-1">
                        {{ $status['message'] }}
                    </p>
                </div>
            </div>
        @endif
    </div>


@endif
