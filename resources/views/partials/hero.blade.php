<section class="relative w-full min-h-screen overflow-hidden bg-gray-900">

  <!-- Animated Split Background Images -->
  <div class="absolute inset-0 flex z-0">
    <div class="w-1/3 h-full overflow-hidden group relative">
      <img src="https://images.unsplash.com/photo-1725203653086-b774ec111109?q=80&w=1925&auto=format&fit=crop"
           class="w-full h-full object-cover brightness-50 transform scale-100 group-hover:scale-105 transition-all duration-[4000ms]" />
    </div>
    <div class="w-1/3 h-full overflow-hidden group relative">
      <img src="https://images.unsplash.com/photo-1506744038136-46273834b3fb?auto=format&fit=crop&w=1920&q=80"
           class="w-full h-full object-cover brightness-50 transform scale-100 group-hover:scale-105 transition-all duration-[4000ms]" />
    </div>
    <div class="w-1/3 h-full overflow-hidden group relative">
      <img src="https://images.unsplash.com/photo-1465101046530-73398c7f28ca?auto=format&fit=crop&w=1920&q=80"
           class="w-full h-full object-cover brightness-50 transform scale-100 group-hover:scale-105 transition-all duration-[4000ms]" />
    </div>
  </div>

  <!-- Glass Overlay Content -->
  <div class="relative z-10 flex items-center justify-center min-h-screen px-6 sm:px-12 text-white">
    <div class="bg-white bg-opacity-10 backdrop-blur-lg rounded-3xl p-10 max-w-3xl text-center shadow-2xl border border-white border-opacity-20">

      <h1 class="text-4xl sm:text-5xl lg:text-6xl font-bold mb-6 leading-tight drop-shadow-xl animate-fade-in-up">
        {{ __('messages.make') }}
      </h1>

      <p class="text-lg sm:text-xl text-gray-100 mb-8 animate-fade-in-up delay-100">
        {{ __('messages.hero_content') }}
      </p>

      <div class="flex flex-wrap justify-center gap-4">
        <a href="{{ route('personal_campaigns.index') }}"
          class="bg-gradient-to-r from-teal-400 to-green-500 text-white px-6 py-3 rounded-full text-lg font-semibold shadow-md hover:shadow-lg hover:scale-105 transition">
          {{ __('messages.donate_now') }}
        </a>
        <a href="#campaigns"
          class="bg-white text-teal-700 px-6 py-3 rounded-full text-lg font-semibold shadow-md hover:bg-teal-50 hover:scale-105 transition">
          Watch Video
        </a>
      </div>

    </div>
  </div>

  <!-- Ambient Glow Animation -->
  <div class="absolute -bottom-20 left-1/2 transform -translate-x-1/2 w-[500px] h-[500px] bg-gradient-to-br from-teal-400 to-green-400 opacity-20 rounded-full blur-3xl animate-pulse z-0"></div>
</section>
<style>
@keyframes fade-in-up {
  0% {
    opacity: 0;
    transform: translateY(20px);
  }
  100% {
    opacity: 1;
    transform: translateY(0);
  }
}

.animate-fade-in-up {
  animation: fade-in-up 1s ease-out forwards;
}
.delay-100 {
  animation-delay: 0.5s;
}
</style>
