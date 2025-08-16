<div>
    <h2 class="text-3xl font-extrabold text-blue-800 border-b-4 border-gradient-to-r from-blue-400 to-indigo-600 pb-3 mb-10">
        Documents
    </h2>

    @if ($documents->isNotEmpty())
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach ($documents as $doc)
                <div class="group relative bg-white rounded-2xl border border-indigo-100 shadow-md hover:shadow-xl transition duration-300 overflow-hidden hover:scale-[1.02]">
                    <div class="absolute inset-0 bg-gradient-to-r from-indigo-100 via-transparent to-blue-100 opacity-0 group-hover:opacity-100 transition duration-300 z-0"></div>
                    <div class="relative z-10 p-6 flex flex-col h-full justify-between gap-4">
                        <div class="flex items-center gap-4">
                            <div class="bg-indigo-100 text-indigo-600 rounded-lg w-12 h-12 flex items-center justify-center text-2xl shadow-sm">
                                <i class="fas fa-file-alt"></i>
                            </div>
                            <div>
                                <h3 class="text-lg font-semibold text-gray-800 group-hover:text-indigo-700 transition">
                                    {{ $doc->name }}
                                </h3>
                                <p class="text-sm text-gray-500">{{ $doc->description ?? 'Document file' }}</p>
                            </div>
                        </div>

                        <a href="{{ asset('storage/' . ltrim($doc->url, '/')) }}"
                           target="_blank"
                           class="mt-4 inline-flex items-center justify-center gap-2 px-4 py-2 text-sm font-semibold text-white bg-gradient-to-r from-indigo-600 to-blue-500 rounded-lg hover:from-indigo-700 hover:to-blue-600 transition">
                            <i class="fas fa-download"></i> Download
                        </a>
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <div class="text-center py-16 bg-indigo-50 rounded-xl border border-indigo-200 text-indigo-600 animate-fade-in shadow-sm">
            <i class="fas fa-file-alt text-5xl mb-4 opacity-60"></i>
            <h3 class="text-xl font-semibold mb-2">No documents available</h3>
            <p class="text-gray-500">Please check back again soon.</p>
        </div>
    @endif
</div>
