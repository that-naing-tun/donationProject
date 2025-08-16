
@extends('layouts.admin')

@section('content')
    @include('partials.admin.topBar')

    <section class="p-0 space-y-4">
        {{-- Search Form --}}
        <div class="flex justify-end mb-4">
            @include('partials.admin.filter')
        </div>

        {{-- Donations Table --}}
        <x-table class="min-w-[1000px] w-full table-auto divide-y divide-slate-700 text-sm text-left text-gray-300">
            <thead class="bg-slate-800 text-gray-400 uppercase text-xs tracking-wider">
                <x-tr>
                    <x-th>#</x-th>
                    <x-th>Donor</x-th>
                    <x-th>Campaign</x-th>
                    <x-th>Type</x-th>
                    <x-th>Fundraised ($)</x-th>
                    <x-th>Operation ($)</x-th>
                    {{-- <x-th>Status</x-th> --}}
                    <x-th>Checked By</x-th>
                    <x-th>Donated At</x-th>
                    <x-th class="min-w-[150px] text-right">Actions</x-th>

                </x-tr>
            </thead>
            <tbody class="divide-y divide-slate-700">
                @forelse ($donations as $index => $donation)
                    <x-tr>
                        <x-td>{{ $index + 1 }}</x-td>
                        <x-td>{{ $donation->user->name ?? '-' }}</x-td>
                        <x-td>{{ $donation->campaign->title ?? '-' }}</x-td>
                        <x-td>{{ $donation->type->name ?? '-' }}</x-td>
                        <x-td>${{ number_format($donation->fundraise_amount, 2) }}</x-td>
                        <x-td>${{ number_format($donation->operation_amount, 2) }}</x-td>
                        {{-- <x-td>
                            <x-status :status="$donation->status->name ?? 'unknown'" />
                        </x-td> --}}
                        <x-td>{{ $donation->checkedBy->name ?? '-' }}</x-td>
                        <x-td>{{ $donation->created_at->format('Y-m-d') }}</x-td>
                        {{-- ✅ Actions (Edit / Delete) --}}
                        <x-td class="text-right space-x-2 align-middle whitespace-nowrap">
                            {{-- <a href="{{ route('donations.edit', $donation->id) }}" class="text-sm text-teal-400 hover:underline">Edit</a> --}}

                            <form action="{{ route('donations.destroy', $donation->id) }}" method="POST" class="inline-block">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-sm text-red-400 hover:underline"
                                        onclick="return confirm('Are you sure you want to delete this donation?')">
                                    Delete
                                </button>
                            </form>
                        </x-td>

                    </x-tr>
                @empty
                    <x-tr>
                        <x-td colspan="9" class="text-center text-gray-400">No donations available.</x-td>
                    </x-tr>
                @endforelse
            </tbody>
        </x-table>
    </section>
@endsection
