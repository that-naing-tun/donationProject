@props(['user'])

<div class="flex items-center gap-4 bg-gradient-to-r from-teal-50 to-indigo-50 border border-teal-100 rounded-xl p-5 mb-8 shadow-sm">
  <div class="flex-shrink-0">
    <div class="bg-teal-600 text-white rounded-full h-12 w-12 flex items-center justify-center text-2xl shadow">
      <i class="fa fa-user"></i>
    </div>
  </div>
  <div>
    <div class="text-base font-semibold text-teal-800 flex items-center gap-2">
      {{ $user->name ?? 'N/A' }}
      <span class="inline-block bg-teal-100 text-teal-700 text-xs px-2 py-0.5 rounded ml-2">Donor</span>
    </div>
    <div class="text-gray-600 text-sm flex items-center gap-2">
      <i class="fa fa-envelope text-teal-400"></i>
      {{ $user->email ?? 'N/A' }}
    </div>
  </div>
</div>
