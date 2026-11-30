@props(['data' => null])

@php $d = $data; @endphp
<div class="space-y-3 text-sm">
    @if($d)
        @php
            $statusColor = match(true) {
                $d['status_code'] === null => 'gray',
                $d['status_code'] < 300 => 'green',
                $d['status_code'] < 400 => 'yellow',
                default => 'red',
            };
        @endphp
        <div class="flex justify-between items-center">
            <span class="text-gray-500 dark:text-gray-400">Status</span>
            <x-ui.badge :label="($d['status_code'] ?? '-') . ($d['status_text'] ? ' ' . $d['status_text'] : '')" :color="$statusColor" />
        </div>
        @if($d['http_version'])
            <div class="flex justify-between items-center">
                <span class="text-gray-500 dark:text-gray-400">HTTP Version</span>
                <span class="font-mono text-xs">{{ $d['http_version'] }}</span>
            </div>
        @endif
        @if($d['url'])
            <div>
                <span class="text-gray-500 dark:text-gray-400 text-xs block mb-1">URL</span>
                <span class="font-mono text-xs break-all">{{ $d['url'] }}</span>
            </div>
        @endif
        @if(!empty($d['redirects']))
            <div>
                <span class="text-gray-500 dark:text-gray-400 text-xs block mb-1">Redirects ({{ count($d['redirects']) }})</span>
                @foreach($d['redirects'] as $redirect)
                    <div class="font-mono text-xs text-brand-600 dark:text-brand-400 truncate">{{ $redirect }}</div>
                @endforeach
            </div>
        @endif
        @if($d['server'])
            <div class="flex justify-between items-center">
                <span class="text-gray-500 dark:text-gray-400">Server</span>
                <span class="font-medium truncate max-w-[200px]">{{ $d['server'] }}</span>
            </div>
        @endif
        @if($d['content_type'])
            <div class="flex justify-between items-center">
                <span class="text-gray-500 dark:text-gray-400">Content Type</span>
                <span class="font-mono text-xs truncate max-w-[200px]">{{ $d['content_type'] }}</span>
            </div>
        @endif
        <div class="flex justify-between items-center">
            <span class="text-gray-500 dark:text-gray-400">Compression</span>
            <x-ui.badge :label="$d['compression'] ?: 'None'" :color="$d['compression'] ? 'green' : 'gray'" />
        </div>
        @if($d['hsts'] !== null)
            <div class="flex justify-between items-center">
                <span class="text-gray-500 dark:text-gray-400">HSTS</span>
                <x-ui.badge :label="$d['hsts'] ? 'Enabled' : 'Disabled'" :color="$d['hsts'] ? 'green' : 'red'" />
            </div>
        @endif
        @if($d['powered_by'])
            <div class="flex justify-between items-center">
                <span class="text-gray-500 dark:text-gray-400">Powered By</span>
                <span class="font-mono text-xs">{{ $d['powered_by'] }}</span>
            </div>
        @endif
    @endif
</div>
