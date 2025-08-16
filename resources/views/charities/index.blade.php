@extends('layouts.admin')

@section('content')
    @include('partials.admin.topBar')

    <section class="p-0 space-y-4">
        {{-- Search / Filter --}}
        <div class="flex justify-end mb-4">
            @include('partials.admin.filter')
        </div>

        {{-- Charities Table --}}
        <x-table class="min-w-[1000px] w-full table-auto text-sm text-left text-gray-300">
            <thead class="bg-slate-800 text-gray-400">
                <tr>
                    <x-th class="w-10">#</x-th>
                    <x-th class="min-w-[150px]">Name</x-th>
                    <x-th class="min-w-[100px]">Status</x-th>
                    <x-th class="min-w-[150px]">Established</x-th>
                    <x-th class="min-w-[150px]">Email</x-th>
                    <x-th class="min-w-[150px]">Phone</x-th>
                    <x-th class="min-w-[150px] text-right">Actions</x-th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-700">
                @forelse ($charities as $index => $charity)
                    <x-tr>
                        <x-td>{{ $index + 1 }}</x-td>

                        {{-- Name with truncate and hover full text --}}
                        <x-td
                            class="font-medium text-white truncate max-w-[200px] hover:full-text"
                            title="{{ $charity->name }}"
                        >
                            {{ $charity->name }}
                        </x-td>

                        <x-td>
                            <x-status :status="$charity->status->name" />
                        </x-td>

                        <x-td>{{ \Carbon\Carbon::parse($charity->established_date)->format('Y-m-d') }}</x-td>

                        {{-- Email with truncate and hover full text --}}
                        <x-td
                            class="font-medium text-white truncate max-w-[200px] hover:full-text"
                            title="{{ $charity->company_email }}"
                        >
                            {{ $charity->company_email }}
                        </x-td>

                        <x-td class="whitespace-nowrap">{{ $charity->company_phone }}</x-td>

                        <x-td class="whitespace-nowrap text-right space-x-2">
                            @can('view', $charity)
                                <a href="{{ route('charities.show', $charity->id) }}" class="text-sm text-blue-400 hover:underline">View</a>
                            @endcan

                            @can('update', $charity)
                                <a href="{{ route('charities.edit', $charity->id) }}" class="text-sm text-teal-400 hover:underline">Edit</a>
                            @endcan

                            @can('delete', $charity)
                                <form action="{{ route('charities.destroy', $charity->id) }}" method="POST" class="inline-block">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-sm text-red-400 hover:underline"
                                        onclick="return confirm('Are you sure you want to delete this charity?')">
                                        Delete
                                    </button>
                                </form>
                            @endcan
                        </x-td>
                    </x-tr>
                @empty
                    <x-tr>
                        <x-td colspan="9" class="text-center text-gray-400">
                            No charities available.
                        </x-td>
                    </x-tr>
                @endforelse
            </tbody>
        </x-table>
    </section>

    {{-- Custom CSS for hover full text --}}
    <style>
        /* Show full text on hover for truncated cells */
        td.truncate.hover\:full-text:hover {
            overflow: visible !important;
            white-space: normal !important;
            text-overflow: clip !important;
            position: relative;
            z-index: 10;
            background-color: #1e293b; /* same as bg-slate-800 */
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.5);
            padding: 0.5rem 1rem;
            max-width: none !important;
        }
    </style>
@endsection
