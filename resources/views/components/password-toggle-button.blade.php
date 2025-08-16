@props(['fieldId'])

<button type="button"
    class="absolute right-3 top-1/2 -translate-y-1/2 flex items-center text-gray-500 hover:text-indigo-600 focus:outline-none"
    aria-label="Toggle password visibility"
    onclick="togglePasswordVisibility('{{ $fieldId }}', this)">

    <!-- Show Icon (Eye) -->
    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 show-icon" fill="none" viewBox="0 0 24 24" stroke="currentColor">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
            d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
            d="M2.458 12C3.732 7.943 7.523 5 12 5c4.477 0 8.268 2.943 9.542 7-1.274 4.057-5.065 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
    </svg>

    <!-- Hide Icon (Eye Off) -->
    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 hide-icon hidden" fill="none" viewBox="0 0 24 24" stroke="currentColor">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
            d="M13.875 18.825A10.05 10.05 0 0112 19c-4.477 0-8.268-2.943-9.542-7a9.956 9.956 0 012.223-3.423M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3l18 18" />
    </svg>
</button>

<script>
    function togglePasswordVisibility(fieldId, btn) {
        const input = document.getElementById(fieldId);
        const showIcon = btn.querySelector('.show-icon');
        const hideIcon = btn.querySelector('.hide-icon');

        if (input.type === "password") {
            input.type = "text";
            showIcon.classList.add('hidden');
            hideIcon.classList.remove('hidden');
        } else {
            input.type = "password";
            showIcon.classList.remove('hidden');
            hideIcon.classList.add('hidden');
        }
    }
</script>
