@props(['name', 'class' => ''])

<svg class="{{ $class }}" xmlns="http://www.w3.org/2000/svg" fill="none"
     viewBox="0 0 24 24" stroke="currentColor">
    @switch($name)
        @case('info') <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M12 20a8 8 0 100-16 8 8 0 000 16z" /> @break
        @case('mail') <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8" /> @break
        @case('phone') <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28l1.5 4.5-2.26 1.13a11.04 11.04 0 005.52 5.52l1.13-2.26L19 18h1a2 2 0 002-2v-1" /> @break
        @case('calendar') <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10m-9 4h9" /> @break
        @case('users') <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5-2m0 0H7m10 0v-2a5 5 0 00-9.999-.001M7 20H2v-2a3 3 0 015-2" /> @break
        @case('badge-check') <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /> @break
        @case('map-pin') <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a2 2 0 01-2.828 0L6.343 16.657a8 8 0 1111.314 0zM12 11a3 3 0 100-6 3 3 0 000 6z" /> @break
        @case('globe') <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 01-9 9m0-18a9 9 0 010 18m9-9H3" /> @break
        @case('file-text') <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6M7 4h10v16H7z" /> @break
        @default <circle cx="12" cy="12" r="10" stroke-width="2" />
    @endswitch
</svg>
