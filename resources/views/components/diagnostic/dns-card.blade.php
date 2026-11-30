@props(['data' => null])

@php $d = $data; @endphp
@if($d && !empty($d['records']))
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead>
                <tr class="text-left text-xs text-gray-500 dark:text-gray-400 border-b border-gray-100 dark:border-gray-800">
                    <th class="pb-2 font-medium">Type</th>
                    <th class="pb-2 font-medium">Host</th>
                    <th class="pb-2 font-medium">Value</th>
                    <th class="pb-2 font-medium">TTL</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50 dark:divide-gray-800/50">
                @foreach($d['records'] as $record)
                    <tr class="text-xs font-mono">
                        <td class="py-2 pr-2">
                            @if($record['tag'] ?? null)
                                <x-ui.badge :label="strtoupper($record['tag'])" :color="match($record['tag']) { 'spf' => 'blue', 'dkim' => 'green', 'dmarc' => 'yellow', default => 'gray' }" />
                            @else
                                <span class="text-brand-600 dark:text-brand-400 font-semibold">{{ $record['type'] }}</span>
                            @endif
                        </td>
                        <td class="py-2 pr-2 max-w-[120px] truncate">{{ $record['host'] }}</td>
                        <td class="py-2 pr-2 max-w-[300px] truncate">{{ $record['value'] }}</td>
                        <td class="py-2">{{ $record['ttl'] ?? '-' }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@else
    <p class="text-sm text-gray-400">No DNS records found</p>
@endif
