@props(['data' => null])

@php $d = $data; @endphp
<div class="space-y-3 text-sm">
    @if($d)
        <div class="flex justify-between items-center">
            <span class="text-gray-500 dark:text-gray-400">Status</span>
            <x-ui.badge :label="$d['status_label']" :color="$d['status_color']" />
        </div>
        @if($d['issuer'])
            <div class="flex justify-between items-center">
                <span class="text-gray-500 dark:text-gray-400">Issuer</span>
                <span class="font-medium truncate max-w-[200px]">{{ $d['issuer'] }}</span>
            </div>
        @endif
        @if($d['common_name'])
            <div class="flex justify-between items-center">
                <span class="text-gray-500 dark:text-gray-400">Common Name</span>
                <span class="font-mono text-xs truncate max-w-[200px]">{{ $d['common_name'] }}</span>
            </div>
        @endif
        @if(!empty($d['san']))
            <div>
                <span class="text-gray-500 dark:text-gray-400 text-xs block mb-1">SAN ({{ count($d['san']) }})</span>
                <div class="max-h-24 overflow-y-auto space-y-0.5 bg-gray-50 dark:bg-gray-800 rounded p-2">
                    @foreach(array_slice($d['san'], 0, 10) as $san)
                        <div class="font-mono text-xs truncate">{{ $san }}</div>
                    @endforeach
                </div>
            </div>
        @endif
        @if($d['signature_algorithm'])
            <div class="flex justify-between items-center">
                <span class="text-gray-500 dark:text-gray-400">Signature</span>
                <span class="font-mono text-xs">{{ $d['signature_algorithm'] }}</span>
            </div>
        @endif
        <div class="flex justify-between items-center">
            <span class="text-gray-500 dark:text-gray-400">Valid From</span>
            <span class="text-xs">{{ $d['valid_from'] ?? '-' }}</span>
        </div>
        <div class="flex justify-between items-center">
            <span class="text-gray-500 dark:text-gray-400">Expired On</span>
            <span class="text-xs">{{ $d['expired_on'] ?? '-' }}</span>
        </div>
        @if($d['days_remaining'] !== null)
            <div class="flex justify-between items-center">
                <span class="text-gray-500 dark:text-gray-400">Days Remaining</span>
                <x-ui.badge
                    :label="$d['days_remaining'] . ' days'"
                    :color="$d['days_remaining'] > 30 ? 'green' : ($d['days_remaining'] > 0 ? 'yellow' : 'red')"
                />
            </div>
        @endif
    @endif
</div>
