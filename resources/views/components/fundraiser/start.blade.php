<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Fundraiser Cards</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body>
<!-- Main Container -->
<div class="min-h-screen bg-gradient-to-br from-teal-200 via-white to-slate-100 flex flex-col justify-center items-center px-6 py-12 ">

  <!-- Content Card -->
  <div class="w-full max-w-6xl bg-white shadow-2xl rounded-3xl p-10 relative z-10">
    <h1 class="text-3xl md:text-4xl font-bold text-gray-800 text-center mb-4">Welcome!</h1>
    <p class="text-center text-gray-600 text-lg mb-10">Choose the type of fundraiser you'd like to create</p>

    <!-- Options -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">

      <!-- Personal -->
      <a href="{{ route('personal_campaigns.create') }}"
         class="group relative rounded-xl p-8 text-center shadow-md hover:shadow-xl transition no-underline overflow-hidden"
         style="background-image: url('https://images.unsplash.com/photo-1504600922674-490c7cd27264?w=600&auto=format&fit=crop&q=60'); background-size: cover; background-position: center;">
        <!-- Overlay on hover -->
        <div class="absolute inset-0 bg-white/0 group-hover:bg-white/40 transition duration-300 ease-in-out rounded-xl"></div>
        <div class="relative z-10">
          <div class="flex justify-center items-center w-16 h-16 bg-white rounded-full shadow mb-4 mx-auto">
            <svg class="w-8 h-8 text-gray-400 group-hover:text-teal-500 transition" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
              <path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4z" />
              <path d="M6 20v-2c0-2.21 3.58-4 6-4s6 1.79 6 4v2" />
            </svg>
          </div>
          <h3 class="text-xl font-semibold text-gray-800 mb-2 group-hover:text-teal-600">Personal Fundraiser</h3>
          <p class="text-sm text-gray-600">Raise funds for yourself or someone you care about.</p>
        </div>
      </a>

      <!-- Charity -->
      <a href="{{ route('charity_campaigns.create') }}"
         class="group relative rounded-xl p-8 text-center shadow-md hover:shadow-xl transition no-underline overflow-hidden"
         style="background-image: url('https://images.unsplash.com/photo-1694286068611-d0c24cbc2cd5?w=600&auto=format&fit=crop&q=60'); background-size: cover; background-position: center;">
        <!-- Overlay on hover -->
        <div class="absolute inset-0 bg-white/0 group-hover:bg-white/40 transition duration-300 ease-in-out rounded-xl"></div>
        <div class="relative z-10">
          <div class="flex justify-center items-center w-16 h-16 bg-white rounded-full shadow mb-4 mx-auto">
            <svg class="w-8 h-8 text-gray-400 group-hover:text-teal-500 transition" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
              <path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z" />
            </svg>
          </div>
          <h3 class="text-xl font-semibold text-gray-800 mb-2 group-hover:text-teal-600">Charity Fundraiser</h3>
          <p class="text-sm text-gray-600">Support a registered nonprofit or charitable cause.</p>
        </div>
      </a>

    </div>
  </div>

  <!-- Footer -->
  <footer class="mt-10 text-center text-gray-500 text-sm">
    <p>Need help? <a href="#" class="text-teal-600 font-medium hover:underline">Contact Support</a></p>
  </footer>
</div>
</body>
</html>
