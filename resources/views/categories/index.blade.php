
@extends('layouts.admin')

@section('content')
    @include('partials.admin.topBar')

    <section class="p-6 space-y-4">
        {{-- Search and Add Button Row --}}
        <div class="flex justify-between items-center mb-4">
            {{-- Search Form --}}
            @include('partials.admin.filter')

            {{-- Add Category Button (only if authorized) --}}
            @can('create', \App\Models\Category::class)
                <a href="{{ route('categories.create') }}"
                   class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition">
                    {{__('messages.add_category') }}
                </a>
            @endcan
        </div>

        {{-- Categories Table --}}
        <x-table>
            <thead class="bg-slate-800">
                <x-tr>
                    <x-th>#</x-th>
                    <x-th>Name</x-th>
                    <x-th>Created At</x-th>
                    <x-th class="text-right">Actions</x-th>
                </x-tr>
            </thead>
            <tbody class="divide-y divide-slate-700">
                @forelse ($categories as $index => $category)
                    <x-tr>
                        <x-td>{{ $index + 1 }}</x-td>
                        <x-td class="font-medium text-white">{{ $category->name }}</x-td>
                        <x-td>{{ $category->created_at->format('Y-m-d') }}</x-td>
                        <x-td class="text-right space-x-2">
                            {{-- Edit (if authorized) --}}
                            @can('update', $category)
                                <a href="{{ route('categories.edit', $category->id) }}"
                                   class="text-sm text-teal-400 hover:underline">Edit</a>
                            @endcan

                            {{-- Delete (only if authorized) --}}
                            @can('delete', $category)
                                <form action="{{ route('categories.destroy', $category->id) }}" method="POST" class="inline-block">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            class="text-sm text-red-400 hover:underline"
                                            onclick="return confirm('Are you sure you want to delete this category?')">
                                        Delete
                                    </button>
                                </form>
                            @endcan
                        </x-td>
                    </x-tr>
                @empty
                    <x-tr>
                        <x-td colspan="4" class="text-center text-gray-400">
                            No categories available.
                        </x-td>
                    </x-tr>
                @endforelse
            </tbody>
        </x-table>
    </section>
@endsection
