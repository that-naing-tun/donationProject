@props(['value', 'label', 'img', 'checked' => false])

<label class="flex items-center gap-2 cursor-pointer bg-gray-50 rounded-lg px-3 py-2 hover:bg-teal-50 transition">
  <input type="radio" name="method" value="{{ $value }}" class="h-4 w-4 text-teal-600" {{ $checked ? 'checked' : '' }} />
  <img src="{{ $img }}" alt="{{ $label }}" class="h-6 w-6 object-contain" />
  <span>{{ $label }}</span>
</label>
