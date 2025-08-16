@php
    $authUser = Auth::user();
@endphp
{{-- @dd($rolesDropdown); --}}
{{-- @dd($data->roles->name) --}}
{{-- @dd($data->roles) --}}

@extends('layouts.admin')

@section('content')
    @include('partials.admin.topBar')

    <section class="p-6">
        <div class="max-w-xl mx-auto bg-white shadow-lg rounded-xl p-8">
            <h2 class="text-2xl font-semibold text-slate-700 mb-6 text-center">Edit User</h2>

            {{-- <form action="{{ route('users.update', $data->id) }}" method="POST" class="space-y-4"> --}}
                <form method="POST" action="{{ route('admin.users.update-role') }}">
                @csrf
                @method('PATCH')

                {{-- Name Field --}}
                <div>
                    <label for="name" class="block text-sm font-medium text-slate-700">Name</label>
                    <input
                        type="text"
                        name="name"
                        id="name"
                        value="{{ old('name', $data->name) }}"
                        class="mt-1 block w-full px-4 py-2 border border-slate-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500 focus:outline-none"
                        placeholder="Enter user name"
                        required
                    >
                    @error('name')
                        <p class="text-sm text-red-500 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Email Field --}}
                <div>
                    <label for="email" class="block text-sm font-medium text-slate-700">Email</label>
                    <input
                        type="email"
                        name="email"
                        id="email"
                        value="{{ old('email', $data->email) }}"
                        class="mt-1 block w-full px-4 py-2 border border-slate-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500 focus:outline-none"
                        placeholder="Enter email address"
                        required
                    >
                    @error('email')
                        <p class="text-sm text-red-500 mt-1">{{ $message }}</p>
                    @enderror
                </div>
                {{-- Roles Dropdown --}}
                {{-- <div>
                    <label for="roles" class="block text-sm font-medium text-slate-700">Roles</label>
                    <select name="roles[]" id="roles" multiple
                            class="mt-1 block w-full px-4 py-2 border border-slate-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500 focus:outline-none">
                    @foreach($roleDropdown as $roleId => $roleName)
                    <option value="{{ $roleId }}"
                        {{ $data->roles->pluck('id')->contains($roleId) ? 'selected' : '' }}>
                        {{ $roleName }}
                    </option>
                @endforeach

                    </select>
                    <p class="text-sm text-gray-500 mt-1">Hold Ctrl (Windows) or Command (Mac) to select multiple roles</p>
                    @error('roles')
                        <p class="text-sm text-red-500 mt-1">{{ $message }}</p>
                    @enderror
                </div> --}}
                <input type="hidden" name="user_id" value="{{ $data->id }}">

                <div class="form-group">
                    <label for="role">Role</label>
                    <select name="role" id="role" class="form-control">
                        @foreach($roleDropdown as $id => $role)
                            <option value="{{ $id }}" {{ $data->roles->pluck('id')->contains($id) ? 'selected' : '' }}>
                                {{ $role }}
                            </option>
                        @endforeach
                    </select>
                </div>


                {{-- Submit Button --}}
                <div class="flex justify-end">
                    <button type="submit"
                            class="px-5 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">
                        Update
                    </button>
                </div>
            </form>
        </div>
    </section>
@endsection
