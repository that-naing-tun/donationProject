@php
    $authUser = Auth::user();
@endphp
{{-- @dd($authUser); --}}
@extends('layouts.admin')

@section('content')
    @include('partials.admin.topBar')

    <section class="p-6">
        @include('partials.admin.filter')

        <x-table>
            <thead class="bg-slate-800">
                <x-tr>
                    <x-th>#</x-th>
                    <x-th>Name</x-th>
                    <x-th>Email</x-th>
                    <x-th>Role</x-th>
                    <x-th class="text-right">Actions</x-th>

                </x-tr>
            </thead>
            <tbody class="divide-y divide-slate-700">
                @forelse ($users as $user)
                    <x-tr>
                        <x-td>{{ $user->id }}</x-td>
                        <x-td class="font-medium text-white">{{ $user->name }}</x-td>
                        <x-td>{{ $user->email }}</x-td>
                        <x-td class="capitalize">{{ $user->roles->pluck('name')->implode(', ') }}</x-td>

                        @if($authUser)
                            <x-td class="text-right space-x-2">
                                @can('update', $user)
                                    <a href="{{ route('users.edit', $user->id) }}"
                                    class="text-sm text-teal-400 hover:underline">Edit</a>
                                @endcan

                                {{-- @dd($user) --}}

                                @can('delete', $user)
                                @if(!$user->hasRole('Admin'))
                                    <form action="{{ route('users.destroy', $user->id) }}" method="POST" class="inline-block">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-sm text-red-400 hover:underline"
                                                onclick="return confirm('Are you sure you want to delete this user?')">
                                            Delete
                                        </button>
                                    </form>
                                @endif
                            @endcan

                            </x-td>

                        @endif
                    </x-tr>
                @empty
                    <x-tr>
                        <x-td colspan="5" class="text-center text-gray-400">
                            No users found.
                        </x-td>
                    </x-tr>
                @endforelse
            </tbody>
        </x-table>
    </section>
@endsection
