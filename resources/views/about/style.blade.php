@push('styles')
    <style>
        .animate-ping-slow {
            animation: ping 4s cubic-bezier(0, 0, 0.2, 1) infinite;
        }

        .animate-pulse-slow {
            animation: pulse 3s cubic-bezier(0.4, 0, 0.6, 1) infinite;
        }

        .animate-gradient-rotate {
            animation: gradient-rotate 6s ease infinite;
        }

        .animate-timeline-progress {
            animation: timeline-progress 8s linear infinite;
            transform-origin: left;
        }

        @keyframes ping {

            75%,
            100% {
                transform: scale(1.5);
                opacity: 0;
            }
        }

        @keyframes pulse {

            0%,
            100% {
                opacity: 1;
                transform: scale(1);
            }

            50% {
                opacity: 0.9;
                transform: scale(1.02);
            }
        }

        @keyframes gradient-rotate {
            0% {
                transform: rotate(0deg);
            }

            100% {
                transform: rotate(360deg);
            }
        }

        @keyframes timeline-progress {
            0% {
                transform: scaleX(0);
            }

            100% {
                transform: scaleX(1);
            }
        }

        .group:hover .group-hover\:text-cyan-700 {
            color: #0e7490;
        }

        .group:hover .group-hover\:text-gray-800 {
            color: #1f2937;
        }

        .group:hover .group-hover\:text-amber-300 {
            color: #fcd34d;
        }
    </style>
@endpush
