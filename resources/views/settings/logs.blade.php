
@extends('layouts.admin')

@section('content')
<div class="p-6 bg-gray-900 text-gray-100 rounded-lg shadow-md">
    <h2 class="text-2xl font-bold mb-4">System Logs</h2>

    @if(count($logs) > 0)
        @foreach($logs as $log)
            <div class="mb-4 p-4 rounded bg-gray-800">
                <div class="text-xs text-gray-400">
                    {{ $log['timestamp'] }} — <span class="uppercase font-bold">{{ $log['level'] }}</span>
                </div>
                <div class="font-mono text-sm mt-1 whitespace-pre-wrap">
                    {{ Str::limit($log['message'], 200) }}
                </div>
                @if(strlen($log['message']) > 200)
                    <details class="mt-2">
                        <summary class="cursor-pointer text-blue-400">Show full message</summary>
                        <pre class="text-xs text-gray-300 mt-1 whitespace-pre-wrap">{{ $log['message'] }}</pre>
                    </details>
                @endif
            </div>
        @endforeach
    @else
        <p class="text-gray-400">No logs found.</p>
    @endif
    <a href="{{ url('/settings') }}"
       class="inline-block mt-6 px-4 py-2 bg-blue-600 hover:bg-blue-700 rounded transition">
        ← Back to Settings
    </a>
</div>
@endsection
