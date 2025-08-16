@props(['method', 'title' => '', 'qrImage' => null, 'showUpload' => false])


<div data-method="{{ $method }}" class="payment-details hidden p-4 border border-teal-300 rounded bg-teal-50">
    @if ($title)
        <p class="mb-2 font-semibold text-teal-700">{{ $title }}</p>
    @endif

    @if ($qrImage)
        <img src="{{ $qrImage }}" alt="{{ $title }}"
            class="mx-auto mb-4 w-48 h-48 object-contain rounded-lg shadow" />
    @endif

    @if ($showUpload)
        <x-file-upload label="Upload your {{ ucfirst($method) }} payment screenshot" id="image" name="image"
            accept="image/*" />
    @elseif (!$qrImage && !$showUpload)
        <p class="text-teal-700 font-semibold">
            You have selected {{ ucfirst($method) }}. Please prepare your donation accordingly.
        </p>
    @endif
</div>
