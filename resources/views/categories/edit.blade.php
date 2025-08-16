@php
    $authUser = Auth::user();
@endphp
@extends('layouts.admin')

@section('content')
    @include('partials.admin.topBar')

    <section class="p-6">
        <div class="max-w-xl mx-auto bg-white shadow-lg rounded-xl p-8">
            <h2 class="text-2xl font-semibold text-slate-700 mb-6 text-center">Edit Category</h2>

            <form action="{{ route('categories.update', $data->id) }}" method="POST" class="space-y-4">
                @csrf
                @method('PUT')

                {{-- Category Name Field --}}
                <div>
                    <label for="name" class="block text-sm font-medium text-slate-700">Category Name</label>
                    <input
                        type="text"
                        name="name"
                        id="name"
                        value="{{ old('name', $data->name) }}"
                        class="mt-1 block w-full px-4 py-2 border border-slate-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500 focus:outline-none"
                        placeholder="Enter category name"
                        required
                    >
                    @error('name')
                        <p class="text-sm text-red-500 mt-1">{{ $message }}</p>
                    @enderror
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
