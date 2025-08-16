<section class="py-24 bg-gradient-to-b from-gray-50 to-white">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">
      <div class="order-2 lg:order-1">
        <div class="relative">
          <div class="absolute -inset-4">
            <div class="w-full h-full rotate-6 bg-gradient-to-r from-teal-400 to-teal-600 rounded-2xl"></div>
          </div>
          <div class="relative grid grid-cols-2 gap-5">
            @foreach([
              'photo-1507679799987-c73779587ccf',
              'photo-1522202176988-66273c2fd55f',
              'photo-1523240795612-9a054b0db644',
              'photo-1469571486292-0ba58a3f068b'
            ] as $i => $img)
              <div class="overflow-hidden rounded-2xl shadow-xl {{ $i === 1 ? 'mt-10' : ($i === 3 ? '-mt-10' : '') }}">
                <img src="https://images.unsplash.com/{{$img}}?q=80&w=2071&auto=format&fit=crop"
                     alt="Image {{$i+1}}"
                     class="w-full h-64 object-cover transition-all duration-500 hover:scale-105">
              </div>
            @endforeach
          </div>
        </div>
      </div>

      <div class="order-1 lg:order-2">
        <h2 class="text-3xl md:text-4xl font-extrabold text-gray-900 mb-6">
          Our <span class="bg-gradient-to-r from-cyan-600 to-teal-500 bg-clip-text text-transparent">Journey</span> of Impact
        </h2>

        <p class="text-gray-600 mb-6 text-lg leading-relaxed">
          Founded in 2025, Golden Kindness began with a simple idea: to create a platform where compassion meets action. What started as a local initiative has grown into a global movement.
        </p>

        <div class="space-y-6 mt-10">
          <div class="flex group">
            <div class="flex-shrink-0 mt-1">
              <div class="w-8 h-8 rounded-full bg-cyan-100 flex items-center justify-center group-hover:bg-cyan-500 transition-colors">
                <svg class="h-5 w-5 text-cyan-700 group-hover:text-white transition-colors" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                </svg>
              </div>
            </div>
            <div class="ml-4">
              <h3 class="text-lg font-bold text-gray-900 group-hover:text-cyan-700 transition-colors">Verified Campaigns</h3>
              <p class="text-gray-600 mt-1 group-hover:text-gray-800 transition-colors">Every campaign undergoes strict verification for legitimacy</p>
            </div>
          </div>

          <div class="flex group">
            <div class="flex-shrink-0 mt-1">
              <div class="w-8 h-8 rounded-full bg-cyan-100 flex items-center justify-center group-hover:bg-cyan-500 transition-colors">
                <svg class="h-5 w-5 text-cyan-700 group-hover:text-white transition-colors" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
              </div>
            </div>
            <div class="ml-4">
              <h3 class="text-lg font-bold text-gray-900 group-hover:text-cyan-700 transition-colors">Global Reach</h3>
              <p class="text-gray-600 mt-1 group-hover:text-gray-800 transition-colors">Projects in 45+ countries creating measurable change</p>
            </div>
          </div>

          <div class="flex group">
            <div class="flex-shrink-0 mt-1">
              <div class="w-8 h-8 rounded-full bg-cyan-100 flex items-center justify-center group-hover:bg-cyan-500 transition-colors">
                <svg class="h-5 w-5 text-cyan-700 group-hover:text-white transition-colors" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z" />
                </svg>
              </div>
            </div>
            <div class="ml-4">
              <h3 class="text-lg font-bold text-gray-900 group-hover:text-cyan-700 transition-colors">Real Impact</h3>
              <p class="text-gray-600 mt-1 group-hover:text-gray-800 transition-colors">Transparent reporting on every dollar's journey</p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
