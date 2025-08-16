{{-- Show update form only for campaign owner --}}
        @if (auth()->id() === $data->user_id)
            <div class="bg-white shadow-md rounded-lg p-6 mb-8">
            <h2 class="text-2xl font-semibold mb-4 text-teal-700">Update Your Campaign</h2>
            <form action="{{ route('campaign_update.store') }}" method="POST" enctype="multipart/form-data" class="space-y-5">
                @csrf
                {{-- @method('PUT') --}}
                <input type="hidden" name="campaign_id" value="{{ $data->id }}">

                <div>
                <label for="description" class="block text-sm font-medium text-gray-700">New Description</label>
                <textarea name="description" rows="4" class="mt-1 w-full border rounded-lg p-3 shadow-sm focus:ring focus:ring-teal-200"></textarea>
                @error('description') <p class="text-red-500 text-sm">{{ $message }}</p> @enderror
                </div>

                <div>
                <label for="image" class="block text-sm font-medium text-gray-700">New Images</label>
                <input type="file" name="image[]" accept="image/*" multiple class="block w-full text-sm mt-1">
                @error('image') <p class="text-red-500 text-sm">{{ $message }}</p> @enderror
                </div>

                <div>
                <label for="video" class="block text-sm font-medium text-gray-700">New Video</label>
                <input type="file" name="video" accept="video/*" class="block w-full text-sm mt-1">
                @error('video') <p class="text-red-500 text-sm">{{ $message }}</p> @enderror
                </div>

                <button type="submit" class="bg-teal-600 hover:bg-teal-700 text-white px-6 py-2 rounded-md transition shadow">
                Submit Update
                </button>
            </form>
            </div>
        @endif
