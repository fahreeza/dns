@props(['data' => null])

@php $d = $data; @endphp
@if($d)
    <div class="space-y-3">
        <div class="grid grid-cols-3 gap-3">
            <div class="bg-blue-50 dark:bg-blue-950/30 rounded-lg p-3 text-center">
                <span class="text-xs text-blue-600 dark:text-blue-400 block mb-1">Min</span>
                <span class="text-lg font-bold text-blue-700 dark:text-blue-300">{{ $d['min'] }} ms</span>
            </div>
            <div class="bg-purple-50 dark:bg-purple-950/30 rounded-lg p-3 text-center">
                <span class="text-xs text-purple-600 dark:text-purple-400 block mb-1">Avg</span>
                <span class="text-lg font-bold text-purple-700 dark:text-purple-300">{{ $d['average'] }} ms</span>
            </div>
            <div class="bg-red-50 dark:bg-red-950/30 rounded-lg p-3 text-center">
                <span class="text-xs text-red-600 dark:text-red-400 block mb-1">Max</span>
                <span class="text-lg font-bold text-red-700 dark:text-red-300">{{ $d['max'] }} ms</span>
            </div>
        </div>
        @if(!empty($d['samples']))
            <div class="flex items-end gap-2 h-16 pt-2">
                @foreach($d['samples'] as $i => $sample)
                    @php
                        $maxSample = max($d['samples']);
                        $height = $maxSample > 0 ? ($sample / $maxSample) * 100 : 5;
                    @endphp
                    <div class="flex-1 flex flex-col items-center gap-1">
                        <span class="text-[10px] text-gray-500">{{ $sample }}</span>
                        <div class="w-full bg-brand-500 rounded-t" style="height: {{ max($height, 5) }}%"></div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
@endif
