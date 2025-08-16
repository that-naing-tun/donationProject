<section class="py-24 bg-gradient-to-r from-cyan-700 to-teal-600 text-white">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
    <h2 class="text-3xl md:text-4xl font-extrabold mb-6">
      Join Our <span class="bg-gradient-to-r from-amber-300 to-amber-400 bg-clip-text text-transparent">Movement</span> of Kindness
    </h2>

    <p class="text-xl text-cyan-50 max-w-3xl mx-auto mb-10 opacity-90">
      Become part of a community transforming lives through compassionate action.
    </p>

    <div class="flex flex-col sm:flex-row justify-center gap-4">
      <a href="{{ route('personal_campaigns.index') }}"
         class="bg-white text-cyan-800 hover:bg-amber-50 font-bold py-4 px-8 rounded-xl transition-all duration-300 shadow-lg hover:shadow-xl hover:-translate-y-1 transform no-underline">
        Become a Donor
      </a>

      <a href="{{ route('user.start') }}"
         class="bg-transparent border-2 border-white text-white hover:bg-white/10 font-bold py-3.5 px-8 rounded-xl transition-all duration-300 backdrop-blur-sm hover:border-cyan-300 no-underline">
        Start a Campaign
      </a>
    </div>

    <div class="mt-10 text-cyan-100 text-sm flex flex-wrap justify-center gap-6">
      <div class="flex items-center">
        <svg class="h-5 w-5 mr-2 text-amber-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
        </svg>
        No platform fees
      </div>
      <div class="flex items-center">
        <svg class="h-5 w-5 mr-2 text-amber-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
        </svg>
        Verified campaigns
      </div>
      <div class="flex items-center">
        <svg class="h-5 w-5 mr-2 text-amber-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
        </svg>
        Secure payments
      </div>
    </div>
  </div>
</section>
