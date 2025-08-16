

    <div class="min-h-screen bg-gradient-to-br from-gray-50 via-blue-50 to-purple-50 py-8">
        <div
            class="max-w-7xl mx-auto bg-white rounded-2xl shadow-2xl overflow-hidden transition-all duration-300 hover:shadow-3xl">
            <div class="relative h-48 bg-gradient-to-r from-purple-600 to-blue-500">
                <div
                    class="absolute inset-0 bg-gradient-to-r from-gray-900 via-gray-800 to-gray-900 opacity-90 backdrop-blur-sm">
                </div>

                <!-- Content Wrapper -->
                <div class="relative flex items-center px-8 h-full">
                    <div class="flex items-center space-x-6">
                        <div class="relative group">
                            <div
                                class="absolute -inset-1 bg-gradient-to-r from-purple-400 to-blue-300 rounded-full blur opacity-30 group-hover:opacity-50 transition duration-1000">
                            </div>
                            @php
                                $image = Auth::user()
                                    ->medias()
                                    ->whereHas('type', fn($q) => $q->where('name', 'image'))
                                    ->latest()
                                    ->first();
                                $imageUrl = $image ? asset('storage/' . $image->url) : asset('images/avatar.avif');
                            @endphp
                            <img src="{{ $imageUrl }}" alt="Avatar"
                                class="w-24 h-24 rounded-full border-4 border-white/80 shadow-xl relative z-10 object-cover transform transition duration-300 hover:scale-105">
                        </div>

                        <!-- User Info -->
                        <div class="space-y-1 text-white">
                            <h2 class="text-2xl font-bold drop-shadow-md">{{ Auth::user()->name }}</h2>
                            <p class="text-sm font-medium text-white/90">{{ Auth::user()->email }}</p>
                            <span
                                class="inline-block px-3 py-1 text-xs font-semibold bg-white/20 backdrop-blur-sm rounded-full">
                                {{ Auth::user()->roles->pluck('name')->join(', ') ?: 'Member' }}
                            </span>
                        </div>
                    </div>
                </div>
            </div>

