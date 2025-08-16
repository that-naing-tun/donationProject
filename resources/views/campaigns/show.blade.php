@extends('layouts.admin')

@section('content')
    @include('partials.admin.topBar')

    @php
        $authUser = Auth::user();
    @endphp

    <section class="p-6 space-y-6 max-w-4xl mx-auto">

        {{-- Campaign Details --}}
        <div class="bg-slate-700 p-6 rounded-xl shadow space-y-4 text-gray-200">
            <h2 class="text-2xl font-semibold text-white">Campaign Details</h2>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <x-detail label="ID" :value="$data->id" />
                <x-detail label="Title" :value="$data->title" />
                <x-detail label="Category" :value="$data->category?->name ?? '-'" />
                <x-detail label="User" :value="$data->user?->name ?? '-'" />
                <x-detail label="Approved By" :value="$data->approvedBy?->name ?? '-'" />
                <x-detail label="Type" :value="ucfirst($data->type?->name ?? '-')" />
                <x-detail label="Goal Amount" :value="'$' . number_format($data->goal_amount, 2)" />
                <x-detail label="Current Amount" :value="'$' . number_format($data->current_amount, 2)" />
                <div>
                    <span class="font-semibold">Status:</span>
                    <x-status :status="$data->status->name ?? 'unknown'" />
                </div>
                <x-detail label="Created At" :value="$data->created_at->format('Y-m-d H:i')" />
                <x-detail label="Updated At" :value="$data->updated_at->format('Y-m-d H:i')" />
            </div>

            {{-- Description --}}
            @if ($data->description)
                <div class="mt-6">
                    <h3 class="text-lg font-semibold">Description</h3>
                    <p class="text-gray-300 whitespace-pre-line mt-2">{{ $data->description }}</p>
                </div>
            @endif
        </div>

           @php
                $IMAGE = \App\Models\Type::IMAGE;
                $VIDEO = \App\Models\Type::VIDEO;

                $images = $data->medias->where('type_id', $IMAGE)->values();
                $videos = $data->medias->where('type_id', $VIDEO)->values();
            @endphp

            @if ($images->isNotEmpty() || $videos->isNotEmpty())
                <div class="mt-6 space-y-6 md:space-y-0 md:grid md:grid-cols-2 md:gap-6">
                    {{-- Image Slider --}}
                    @if ($images->isNotEmpty())
                        <div x-data="mediaSlider({{ json_encode($images->map(fn($m) => [
                            'url' => Str::startsWith($m->url, 'http') ? $m->url : Storage::url($m->url),
                            'type' => 'image'
                        ])) }})" class="bg-gray-800 p-4 rounded shadow text-white">
                            <h3 class="text-lg font-semibold mb-4">Images</h3>

                            <div class="relative min-h-[300px] flex items-center justify-center">
                                <template x-if="mediaItems.length">
                                    <img :src="mediaItems[currentIndex].url" alt="Image" class="w-full h-auto rounded" />
                                </template>

                                <button @click="prev" class="absolute left-0 top-1/2 -translate-y-1/2 p-2 bg-gray-700 hover:bg-gray-600 rounded-full">
                                    &#8592;
                                </button>
                                <button @click="next" class="absolute right-0 top-1/2 -translate-y-1/2 p-2 bg-gray-700 hover:bg-gray-600 rounded-full">
                                    &#8594;
                                </button>
                            </div>

                            <div class="flex justify-center space-x-2 mt-3">
                                <template x-for="(item, index) in mediaItems" :key="index">
                                    <div
                                        @click="goTo(index)"
                                        :class="{'bg-blue-500': index === currentIndex, 'bg-gray-500': index !== currentIndex}"
                                        class="w-3 h-3 rounded-full cursor-pointer"
                                    ></div>
                                </template>
                            </div>
                        </div>
                    @endif

                    {{-- Video Slider --}}
                    @if ($videos->isNotEmpty())
                        <div x-data="mediaSlider({{ json_encode($videos->map(fn($m) => [
                            'url' => Str::startsWith($m->url, 'http') ? $m->url : Storage::url($m->url),
                            'type' => 'video'
                        ])) }})" class="bg-gray-800 p-4 rounded shadow text-white">
                            <h3 class="text-lg font-semibold mb-4">Videos</h3>

                            <div class="relative min-h-[300px] flex items-center justify-center">
                                <template x-if="mediaItems.length">
                                    <video controls class="w-full rounded">
                                        <source :src="mediaItems[currentIndex].url" type="video/mp4" />
                                        Your browser does not support the video tag.
                                    </video>
                                </template>

                                <button @click="prev" class="absolute left-0 top-1/2 -translate-y-1/2 p-2 bg-gray-700 hover:bg-gray-600 rounded-full">
                                    &#8592;
                                </button>
                                <button @click="next" class="absolute right-0 top-1/2 -translate-y-1/2 p-2 bg-gray-700 hover:bg-gray-600 rounded-full">
                                    &#8594;
                                </button>
                            </div>

                            <div class="flex justify-center space-x-2 mt-3">
                                <template x-for="(item, index) in mediaItems" :key="index">
                                    <div
                                        @click="goTo(index)"
                                        :class="{'bg-blue-500': index === currentIndex, 'bg-gray-500': index !== currentIndex}"
                                        class="w-3 h-3 rounded-full cursor-pointer"
                                    ></div>
                                </template>
                            </div>
                        </div>
                    @endif
                </div>
            @endif


        {{-- Remark Box and Action Buttons for Admin --}}
        @can('approve', $data)
            <form action="{{ route('campaigns.handleApproval', $data->id) }}" method="POST" class="space-y-4">
                @csrf
                @method('PUT')

                {{-- Remark Box --}}
                <div>
                    <label for="remark" class="block text-sm font-medium text-gray-200 mb-1">Remark</label>
                    <textarea name="remark" id="remark" rows="3" required
                        class="w-full px-4 py-2 bg-slate-800 border border-slate-600 rounded-md text-sm text-white focus:outline-none focus:ring-2 focus:ring-blue-500"
                        placeholder="Add a remark (optional)..."></textarea>
                </div>

                {{-- Action Buttons --}}
                <div class="flex justify-between items-center mt-4">
                    <a href="{{ route('campaigns.index') }}"
                       class="bg-slate-600 hover:bg-slate-700 text-white px-4 py-2 rounded transition">
                        ← Back
                    </a>

                    <div class="flex space-x-4">
                        <button type="submit" name="status_id" value="3" class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700">
                            Approve
                        </button>
                        <button type="submit" name="status_id" value="4" class="bg-red-600 text-white px-4 py-2 rounded hover:bg-red-700">
                            Reject
                        </button>
                        <button type="submit" name="status_id" value="7" class="bg-yellow-600 text-white px-4 py-2 rounded hover:bg-yellow-700">
                            Suspend
                        </button>

                    </div>
                </div>
            </form>
        @else
            {{-- Only Back Button --}}
            <div class="flex justify-between items-center mt-4">
                <a href="{{ route('campaigns.index') }}"
                   class="bg-slate-600 hover:bg-slate-700 text-white px-4 py-2 rounded transition">
                    ← Back
                </a>
            </div>
        @endcan
    </section>
@endsection
<script>
        function mediaSlider(items) {
            return {
                currentIndex: 0,
                mediaItems: items,
                next() {
                    this.currentIndex = (this.currentIndex + 1) % this.mediaItems.length;
                },
                prev() {
                    this.currentIndex = (this.currentIndex - 1 + this.mediaItems.length) % this.mediaItems.length;
                },
                goTo(index) {
                    this.currentIndex = index;
                }
            }
        }
    </script>
