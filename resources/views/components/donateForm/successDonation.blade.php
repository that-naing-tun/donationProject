<x-layout>
    <div class="max-w-lg mx-auto mt-16 p-10 bg-gradient-to-br from-teal-100 to-white rounded-2xl shadow-lg flex flex-col items-center animate-fade-in">
        <div class="bg-teal-600 rounded-full p-4 mb-6 animate-bounce-in">
            <svg class="w-12 h-12 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2l4-4m5 2a9 9 0 11-18 0a9 9 0 0118 0z"/>
            </svg>
        </div>
        <h1 class="text-3xl font-bold text-teal-800 mb-3 animate-slide-down">Donation Successful!</h1>
        <p class="text-base text-gray-700 mb-2 animate-fade-in delay-200">
            Thank you for your kindness and support.
        </p>
        <p class="text-sm text-gray-500 mb-8 animate-fade-in delay-400">
            Your contribution empowers us to create positive change.
        </p>
        <a href="{{ route('personal_campaigns.index') }}"
           class="inline-flex items-center gap-2 px-5 py-2.5 bg-teal-700 text-white font-medium rounded-full shadow hover:bg-teal-800 transition animate-fade-in delay-600 no-underline">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/>
            </svg>
            Back to Campaigns
        </a>
    </div>

    <style>
        @keyframes fade-in {
            from { opacity: 0; transform: translateY(20px);}
            to { opacity: 1; transform: translateY(0);}
        }
        @keyframes slide-down {
            from { opacity: 0; transform: translateY(-30px);}
            to { opacity: 1; transform: translateY(0);}
        }
        @keyframes bounce-in {
            0% { transform: scale(0.5); opacity: 0;}
            60% { transform: scale(1.1); opacity: 1;}
            80% { transform: scale(0.95);}
            100% { transform: scale(1);}
        }
        .animate-fade-in {
            animation: fade-in 0.7s ease forwards;
        }
        .animate-slide-down {
            animation: slide-down 0.7s cubic-bezier(.68,-0.55,.27,1.55) forwards;
        }
        .animate-bounce-in {
            animation: bounce-in 0.8s cubic-bezier(.68,-0.55,.27,1.55) forwards;
        }
        .delay-200 { animation-delay: 0.2s; }
        .delay-400 { animation-delay: 0.4s; }
        .delay-600 { animation-delay: 0.6s; }
    </style>
</x-layout>
