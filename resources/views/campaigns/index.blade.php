@extends('layouts.admin')

@section('content')
    @include('partials.admin.topBar')

    <section class="p-0 space-y-4">
        {{-- Search Form --}}
        <div class="flex justify-end mb-4">
            @include('partials.admin.filter')
        </div>

        {{-- Campaigns Table --}}
        <x-table class="min-w-[1000px] w-full table-auto divide-y divide-slate-700 text-sm text-left text-gray-300">
            <thead class="bg-slate-800 text-gray-400 uppercase text-xs tracking-wider">
                <x-tr>
                    <x-th class="w-10">#</x-th>
                    <x-th class="min-w-[150px]">Title</x-th>
                    <x-th class="min-w-[120px]">Category</x-th>
                    <x-th class="min-w-[100px]">Goal</x-th>
                    <x-th class="min-w-[100px]">Raised</x-th>
                    <x-th class="min-w-[100px]">Status</x-th>
                    <x-th class="min-w-[120px]">Created At</x-th>
                    <x-th class="min-w-[150px] text-right">Actions</x-th>
                </x-tr>
            </thead>
            <tbody class="divide-y divide-slate-700">
                @forelse ($campaigns as $index => $campaign)

                    <x-tr>
                        <x-td class="align-middle">{{ $index + 1 }}</x-td>
                        <x-td class="font-medium text-white truncate max-w-[200px] align-middle">{{ $campaign->title }}</x-td>
                        <x-td class="align-middle">{{ $campaign->category?->name ?? '-' }}</x-td>
                        <x-td class="align-middle">${{ number_format($campaign->goal_amount, 2) }}</x-td>
                        <x-td class="align-middle">${{ number_format($campaign->current_amount, 2) }}</x-td>
                        <x-td class="align-middle">
                            <x-status :status="$campaign->status->name ?? 'unknown'" />
                        </x-td>
                        <x-td class="align-middle whitespace-nowrap">{{ $campaign->created_at->format('Y-m-d') }}</x-td>
                        <x-td class="text-right space-x-2 align-middle whitespace-nowrap">
                            @can('view', $campaign)
                                <a href="{{ route('campaigns.show', $campaign->id) }}" class="text-sm text-blue-400 hover:underline">View</a>
                            @endcan

                            @can('update', $campaign)
                                <a href="{{ route('campaigns.edit', $campaign->id) }}" class="text-sm text-teal-400 hover:underline">Edit</a>
                            @endcan

                            @can('delete', $campaign)
                                <form action="{{ route('campaigns.destroy', $campaign->id) }}" method="POST" class="inline-block">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-sm text-red-400 hover:underline"
                                            onclick="return confirm('Are you sure you want to delete this campaign?')">
                                        Delete
                                    </button>
                                </form>
                            @endcan
                        </x-td>
                    </x-tr>
                @empty
                    <x-tr>
                        <x-td colspan="8" class="text-center text-gray-400">No campaigns available.</x-td>
                    </x-tr>
                @endforelse
            </tbody>
            {{-- <tbody class="divide-y divide-slate-700">
            @php
                $reversedCampaigns = $campaigns->sortByDesc('id')->values();
            @endphp

            @forelse ($reversedCampaigns as $index => $campaign)
                <x-tr>
                    <x-td class="align-middle">{{ $campaign->id }}</x-td>
                    <x-td class="font-medium text-white truncate max-w-[200px] align-middle">{{ $campaign->title }}</x-td>
                    <x-td class="align-middle">{{ $campaign->category?->name ?? '-' }}</x-td>
                    <x-td class="align-middle">${{ number_format($campaign->goal_amount, 2) }}</x-td>
                    <x-td class="align-middle">${{ number_format($campaign->current_amount, 2) }}</x-td>
                    <x-td class="align-middle">
                        <x-status :status="$campaign->status->name ?? 'unknown'" />
                    </x-td>
                    <x-td class="align-middle whitespace-nowrap">{{ $campaign->created_at->format('Y-m-d') }}</x-td>
                    <x-td class="text-right space-x-2 align-middle whitespace-nowrap">
                        @can('view', $campaign)
                            <a href="{{ route('campaigns.show', $campaign->id) }}" class="text-sm text-blue-400 hover:underline">View</a>
                        @endcan

                        @can('update', $campaign)
                            <a href="{{ route('campaigns.edit', $campaign->id) }}" class="text-sm text-teal-400 hover:underline">Edit</a>
                        @endcan

                        @can('delete', $campaign)
                            <form action="{{ route('campaigns.destroy', $campaign->id) }}" method="POST" class="inline-block">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-sm text-red-400 hover:underline"
                                        onclick="return confirm('Are you sure you want to delete this campaign?')">
                                    Delete
                                </button>
                            </form>
                        @endcan
                    </x-td>
                </x-tr>
            @empty
                <x-tr>
                    <x-td colspan="8" class="text-center text-gray-400">No campaigns available.</x-td>
                </x-tr>
            @endforelse
        </tbody> --}}

        </x-table>
    </section>
@endsection
