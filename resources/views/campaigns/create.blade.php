<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>
<body>
    <form action="{{ route('campaigns.store') }}" method="POST">
        @csrf

        <!-- Category -->
        <div class="mb-4">
            <label for="category_id" class="block text-sm font-medium">Category</label>
            <select name="category_id" id="category_id" class="w-full border rounded px-3 py-2">
                {{-- @foreach($category as $category)
                    <option value="{{ $category->id }}">{{ $category->name }}</option>
                @endforeach --}}
            </select>
        </div>

        <!-- Type -->
        <div class="mb-4">
            <label for="type_id" class="block text-sm font-medium">Type</label>
            <select name="type_id" id="type_id" class="w-full border rounded px-3 py-2">
                {{-- @foreach($types as $type)
                    <option value="{{ $type->id }}">{{ $type->name }}</option>
                @endforeach --}}
            </select>
        </div>

        <!-- Title -->
        <div class="mb-4">
            <label for="title" class="block text-sm font-medium">Title</label>
            <input type="text" name="title" id="title" class="w-full border rounded px-3 py-2" required>
        </div>

        <!-- Goal Amount -->
        <div class="mb-4">
            <label for="goal_amount" class="block text-sm font-medium">Goal Amount</label>
            <input type="number" name="goal_amount" id="goal_amount" step="0.01" class="w-full border rounded px-3 py-2" required>
        </div>

        <!-- Current Amount -->
        <div class="mb-4">
            <label for="current_amount" class="block text-sm font-medium">Current Amount</label>
            <input type="number" name="current_amount" id="current_amount" step="0.01" class="w-full border rounded px-3 py-2" value="0.00" required>
        </div>

        <!-- Description -->
        <div class="mb-4">
            <label for="description" class="block text-sm font-medium">Description</label>
            <textarea name="description" id="description" class="w-full border rounded px-3 py-2" rows="5" required></textarea>
        </div>

        <!-- Status -->
        <div class="mb-4">
            <label for="status" class="block text-sm font-medium">Status</label>
            <select name="status" id="status" class="w-full border rounded px-3 py-2">
                <option value="pending" selected>Pending</option>
                <option value="approved">Approved</option>
                <option value="active">Active</option>
                <option value="completed">Completed</option>
                <option value="rejected">Rejected</option>
            </select>
        </div>

        <!-- Submit -->
        <div class="mt-6">
            <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">Create Campaign</button>
        </div>@php
    dd($relModels);
@endphp
    </form>
</body>
</html>
