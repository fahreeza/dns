@props(['data' => null])

@php $d = $data; @endphp
@if($d)
    <div class="space-y-3">
        <div class="flex justify-between items-center text-sm">
            <span class="text-gray-400">Target</span>
            <span class="font-mono text-xs">{{ $d['ip'] ?? '-' }}</span>
        </div>
        <div class="space-y-1.5">
            @foreach($d['ports'] ?? [] as $port)
                @php
                    $colors = [
                        'green' => 'bg-green-100 text-green-800 dark:bg-green-900/40 dark:text-green-400',
                        'red' => 'bg-red-100 text-red-800 dark:bg-red-900/40 dark:text-red-400',
                        'yellow' => 'bg-yellow-100 text-yellow-800 dark:bg-yellow-900/40 dark:text-yellow-400',
                    ];
                    $badge = $colors[$port['status_color'] ?? ''] ?? $colors['yellow'];
                @endphp
                <div class="flex items-center justify-between py-1.5 border-b border-gray-100 dark:border-gray-800 last:border-0">
                    <div class="flex items-center gap-3">
                        <span class="font-mono text-xs text-gray-500 w-8">{{ $port['port'] }}</span>
                        <span class="text-xs font-medium">{{ $port['service'] }}</span>
                    </div>
                    <span class="px-2 py-0.5 rounded-full text-xs font-medium {{ $badge }}">{{ $port['status_label'] }}</span>
                </div>
            @endforeach
        </div>
    </div>
@endif
