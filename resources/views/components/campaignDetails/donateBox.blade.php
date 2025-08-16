<div class="bg-white border border-gray-200 rounded-lg shadow p-4 mt-24">
    <div class="mb-4">
        {{-- Raised amount --}}
        <p class="text-teal-600 font-semibold">
            Raised: ${{ number_format($data->current_amount ?? 0, 2) }}
        </p>

        {{-- Goal amount --}}
        <p class="text-xs text-gray-500 mb-1">
            of ${{ number_format($data->goal_amount ?? 0, 2) }} Goal
        </p>



        {{-- Progress bar --}}
        @php
            $progress = ($data->goal_amount > 0) ? ($data->current_amount / $data->goal_amount) * 100 : 0;
            $progress = $progress > 100 ? 100 : $progress; // cap at 100%
        @endphp
        <div class="w-full bg-gray-300 rounded-full h-2.5 dark:bg-gray-700">
            <div class="bg-teal-600 h-2.5 rounded-full" style="width: {{ $progress }}%"></div>
        </div>

        {{-- Number of givers --}}
        <p class="text-xs text-gray-500 mt-1">
            from {{ $data->donations()->count() }} Givers
        </p>

        {{-- End Date --}}
        @if(!empty($data->end_date))
            <p class="text-xs text-gray-500 mb-1">
                End Date: {{ \Carbon\Carbon::parse($data->end_date)->format('d.m.Y') }}
            </p>
        @else
            <p class="text-xs text-gray-500 mb-1">
                End Date: N/A
            </p>
        @endif
    </div>

    {{-- Donate button --}}
    <a href="{{ route('user_donations.donateForm', ['id' => $data->id]) }}"
       class="block w-full bg-gray-900 hover:bg-gray-800 text-white text-center py-2 rounded font-semibold mb-2 no-underline">
        Please Donate
    </a>

    {{-- Verified and protection badges --}}
    <div class="flex items-center mt-4 space-x-2 text-xs text-gray-500">
        <span class="bg-blue-100 text-blue-800 px-2 py-0.5 rounded">
            Verified on {{ optional($data->verified_at)->format('d.m.Y') ?? 'N/A' }}
        </span>
        <span class="bg-gray-100 text-gray-700 px-2 py-0.5 rounded">Donation protected</span>
    </div>

    {{-- Donor info (example: campaign owner) --}}
    <div class="text-sm mt-4 text-gray-800 font-medium">{{ $data->user->name ?? 'John' }}</div>
    <div class="text-xs text-gray-500">{{ $data->user->role ?? 'Family member' }}</div>
</div>
