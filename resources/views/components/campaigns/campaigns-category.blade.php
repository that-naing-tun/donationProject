 <!-- Category Tabs - Fixed Version -->
 <div class="bg-white shadow-sm sticky top-14 z-10">
     <div class="container mx-auto px-4">
         <div class="flex justify-center border-b border-gray-200">
             <div class="flex w-full md:w-2/3">


                 <a href="{{ route('personal_campaigns.index') }}"

                     class="w-1/3 px-4 py-4 font-medium text-center transition-colors duration-200 no-underline
                          {{ request()->routeIs('personal_campaigns.index') ? 'border-b-2 border-teal-600 text-teal-600' : 'text-gray-500 hover:text-teal-600' }}">
                     Personal Campaigns
                 </a>

                 <a href="{{ route('charity_campaigns.index') }}"
                     class="w-1/3 px-4 py-4 font-medium text-center transition-colors duration-200 no-underline
                          {{ request()->routeIs('charity_campaigns.index') ? 'border-b-2 border-teal-600 text-teal-600' : 'text-gray-500 hover:text-teal-600' }}">
                     Charity Campaigns
                 </a>

                 <a href="{{ route('charity.index') }}"
                     class="w-1/3 px-4 py-4 font-medium text-center transition-colors duration-200 no-underline
                          {{ request()->routeIs('charity.index') ? 'border-b-2 border-teal-600 text-teal-600' : 'text-gray-500 hover:text-teal-600' }}">
                     Charitities
                 </a>
             </div>
         </div>
     </div>
 </div>
