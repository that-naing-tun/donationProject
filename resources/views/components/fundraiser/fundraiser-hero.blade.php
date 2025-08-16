<div class="max-w-7xl mx-auto rounded-2xl overflow-hidden shadow-2xl hover:shadow-3xl transition-shadow duration-300">
  <div class="bg-gradient-to-br from-white via-teal-50 to-teal-100 py-24 px-6 text-center relative overflow-hidden">

    <!-- Animated Floating Circles -->
    <div class="absolute -top-8 -left-8 w-24 h-24 bg-teal-200/30 rounded-full animate-float"></div>
    <div class="absolute top-1/3 -right-12 w-36 h-36 bg-teal-300/20 rounded-full animate-float delay-1000"></div>

    <div class="relative z-10 space-y-8">
      <h2 class="text-sm md:text-base uppercase tracking-wide text-teal-800 font-semibold animate-slide-in-down">
        <span class="inline-block bg-teal-100/60 px-4 py-2 rounded-full shadow-sm">
          Share Your Story, Fund Your Mission
        </span>
      </h2>

      <div class="space-y-6">
        <h1 class="text-4xl md:text-5xl font-bold text-gray-800 leading-snug animate-slide-in-up">
          <span class="bg-gradient-to-r from-teal-600 to-blue-600 bg-clip-text text-transparent">
            Build Your Campaign<br>
            <span class="text-5xl md:text-6xl font-black block mt-4">Ignite Lasting Impact</span>
          </span>
        </h1>
      </div>
      <div>
        <div class="animate-scale-in">
          <a href="{{ route('user.start') }}"
             class="inline-flex items-center space-x-2 bg-gradient-to-br from-blue-600 to-teal-600 hover:from-blue-700 hover:to-teal-700 text-white font-medium text-base px-8 py-3.5 rounded-xl shadow-lg transition-all duration-300 hover:scale-[1.02] hover:shadow-xl focus:ring-2 focus:ring-blue-300/40 no-underline">
            <span>Start A Fundraiser</span>
          </a>
        </div>
      </div>
    </div>

    <!-- Enhanced Wave Design -->
    <div class="absolute bottom-0 left-0 w-full opacity-95">
      <svg viewBox="0 0 1440 320" class="w-full h-24 text-teal-50" xmlns="http://www.w3.org/2000/svg">
        <path fill="currentColor" fill-opacity="1"
              d="M0,224L48,213.3C96,203,192,181,288,165.3C384,149,480,139,576,149.3C672,160,768,192,864,213.3C960,235,1056,245,1152,229.3C1248,213,1344,171,1392,149.3L1440,128L1440,320L1392,320C1344,320,1248,320,1152,320C1056,320,960,320,864,320C768,320,672,320,576,320C480,320,384,320,288,320C192,320,96,320,48,320L0,320Z">
        </path>
      </svg>
    </div>
  </div>
</div>
