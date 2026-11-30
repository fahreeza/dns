@props(['data' => null])

@php $d = $data; @endphp
<div class="space-y-3 text-sm">
    @if($d && !empty($d['items']))
        @if(!empty($d['summary']))
            <div class="grid grid-cols-3 gap-2 mb-1">
                <div class="bg-green-50 dark:bg-green-950/30 rounded p-2 text-center">
                    <span class="text-lg font-bold text-green-700 dark:text-green-300 block">{{ $d['summary']['good'] ?? 0 }}</span>
                    <span class="text-xs text-green-600 dark:text-green-400">Good</span>
                </div>
                <div class="bg-yellow-50 dark:bg-yellow-950/30 rounded p-2 text-center">
                    <span class="text-lg font-bold text-yellow-700 dark:text-yellow-300 block">{{ $d['summary']['warning'] ?? 0 }}</span>
                    <span class="text-xs text-yellow-600 dark:text-yellow-400">Warning</span>
                </div>
                <div class="bg-red-50 dark:bg-red-950/30 rounded p-2 text-center">
                    <span class="text-lg font-bold text-red-700 dark:text-red-300 block">{{ $d['summary']['missing'] ?? 0 }}</span>
                    <span class="text-xs text-red-600 dark:text-red-400">Missing</span>
                </div>
            </div>
        @endif
        <div class="space-y-1.5">
            @foreach($d['items'] as $item)
                <div class="flex items-center justify-between py-1.5 border-b border-gray-100 dark:border-gray-800 last:border-0">
                    <div class="min-w-0 pr-2">
                        <span class="text-xs font-medium block">{{ $item['name'] }}</span>
                        @if($item['value'])
                            <span class="font-mono text-[10px] text-gray-400 truncate block max-w-[180px]" title="{{ $item['value'] }}">{{ $item['value'] }}</span>
                        @endif
                    </div>
                    <x-ui.badge :label="$item['status_label']" :color="$item['status_color']" />
                </div>
            @endforeach
        </div>
    @else
        <p class="text-sm text-gray-400">No security header data</p>
    @endif
</div>
