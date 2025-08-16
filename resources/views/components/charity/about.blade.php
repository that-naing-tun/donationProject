<section class="bg-white rounded-3xl shadow-xl border border-gray-200 p-10 flex flex-col gap-10 animate-fade-slide-left hover:shadow-2xl hover:scale-[1.03] transition duration-500">
    <h2 class="text-3xl font-extrabold text-blue-800 border-b-4 border-gradient-to-r from-blue-400 to-indigo-600 pb-3">About Us</h2>
    <div class="space-y-8 text-gray-700">
        <div class="flex items-center gap-5 group">
            <i class="fas fa-info-circle text-blue-500 text-2xl group-hover:animate-pulse"></i>
            <div>
                <h3 class="font-semibold text-lg">Status</h3>
                <p>{{ $charity->status->name ?? 'Unknown' }}</p>
            </div>
        </div>
        <div class="flex items-center gap-5 group">
            <i class="fas fa-users text-indigo-500 text-2xl group-hover:animate-bounce"></i>
            <div>
                <h3 class="font-semibold text-lg">Board Members</h3>
                <p>{{ $charity->board_member }}</p>
            </div>
        </div>
        <div class="flex items-center gap-5 group">
            <i class="fas fa-calendar-alt text-teal-500 text-2xl group-hover:animate-pulse"></i>
            <div>
                <h3 class="font-semibold text-lg">Established</h3>
                <p>{{ \Carbon\Carbon::parse($charity->established_date)->format('F d, Y') }}</p>
            </div>
        </div>
    </div>
</section>
