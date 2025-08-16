<div
    x-data="{
        showCount: 5,
        total: {{ $donationsCount ?? 0 }},
        showMore() { this.showCount += 5 },
        showLess() { this.showCount = 5 }
    }"
    class="max-w-3xl mx-auto px-4 py-8 space-y-4"
>
    <h2 class="text-2xl font-bold mb-6">Donations ({{ $donationsCount ?? 0 }})</h2>
    @if($donations->count())
        <template x-for="(donation, idx) in {{ $donations->toJson() }}" :key="donation.id">
            <div x-show="idx < showCount" class="flex items-start gap-4 border-b pb-4">
                <img :src="donation.user && donation.user.medias && donation.user.medias.length
                        ? '{{ asset('storage') }}/' + (donation.user.medias.filter(m => m.type && m.type.name === 'image').sort((a, b) => new Date(b.created_at) - new Date(a.created_at))[0]?.url ?? '')
                        : '{{ asset('images/avatar.avif') }}'"
                     class="w-12 h-12 rounded-full object-cover" alt="avatar">
                <div>
                    <p class="font-semibold">
                        <span x-text="donation.user?.name ?? 'Anonymous donor'"></span>
                        <span class="font-normal">
                            has donated
                            <span class="text-teal-600 font-medium">
                                MMK <span x-text="Number(donation.fundraise_amount ?? donation.amount).toLocaleString(undefined, {minimumFractionDigits: 2})"></span>
                            </span>
                        </span>
                    </p>
                    {{-- <p class="text-sm text-gray-500" x-text="donation->created_at.diffForHumans()"></p> --}}
                    <p class="text-sm text-gray-500" x-text="new Date(donation.created_at).toLocaleString()"></p>
                </div>
            </div>
        </template>
    @else
        <p>No donations yet.</p>
    @endif

    <div class="mt-4 flex justify-center space-x-2">
        <button
            x-show="showCount < total"
            @click="showMore"
            class="px-8 py-3 bg-teal-600 text-white font-semibold rounded-lg hover:bg-teal-700 transition duration-300 transform hover:scale-105 shadow-lg">
            See more donations
            <span class="ml-2">→</span>
        </button>
        <button
            x-show="showCount > 5"
            @click="showLess"
            class="px-8 py-3 bg-teal-100 text-teal-800 font-semibold rounded-lg hover:bg-teal-200 transition duration-300 transform hover:scale-105 shadow-lg">
            Show less
            <span class="ml-2">↑</span>
        </button>
    </div>
</div>

<script src="//unpkg.com/alpinejs" defer></script>
