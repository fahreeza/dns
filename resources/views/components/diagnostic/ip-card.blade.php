@props(['data' => null])

@php $d = $data; @endphp
<div class="space-y-3 text-sm">
    @if($d)
        <div class="grid grid-cols-2 gap-3">
            <div class="bg-gray-50 dark:bg-gray-800 rounded-lg p-3">
                <span class="text-xs text-gray-500 dark:text-gray-400 block">IPv4</span>
                <span class="font-mono font-medium text-sm">{{ $d['ipv4'] ?? '-' }}</span>
            </div>
            <div class="bg-gray-50 dark:bg-gray-800 rounded-lg p-3">
                <span class="text-xs text-gray-500 dark:text-gray-400 block">IPv6</span>
                <span class="font-mono font-medium text-sm">{{ $d['ipv6'] ?? '-' }}</span>
            </div>
        </div>

        {{-- Reverse DNS IPv4 --}}
        @if(!empty($d['reverse_dns_ipv4']))
            @php $rdns = $d['reverse_dns_ipv4']; @endphp
            <div class="border-t border-gray-100 dark:border-gray-800 pt-2">
                <span class="text-xs text-gray-500 dark:text-gray-400 block mb-1">Reverse DNS (IPv4)</span>
                @if(!empty($rdns['hostnames']))
                    @foreach($rdns['hostnames'] as $hostname)
                        <div class="font-mono text-xs text-blue-600 dark:text-blue-400 truncate">{{ $hostname }}</div>
                    @endforeach
                @else
                    <span class="text-xs text-gray-400">No Reverse DNS Record</span>
                @endif
            </div>
        @endif

        {{-- Reverse DNS IPv6 --}}
        @if(!empty($d['reverse_dns_ipv6']))
            @php $rdns6 = $d['reverse_dns_ipv6']; @endphp
            <div class="border-t border-gray-100 dark:border-gray-800 pt-2">
                <span class="text-xs text-gray-500 dark:text-gray-400 block mb-1">Reverse DNS (IPv6)</span>
                @if(!empty($rdns6['hostnames']))
                    @foreach($rdns6['hostnames'] as $hostname)
                        <div class="font-mono text-xs text-blue-600 dark:text-blue-400 truncate">{{ $hostname }}</div>
                    @endforeach
                @else
                    <span class="text-xs text-gray-400">No Reverse DNS Record</span>
                @endif
            </div>
        @endif

        {{-- Geolocation --}}
        @if($d['asn'] || $d['isp'] || $d['country'])
            <div class="border-t border-gray-100 dark:border-gray-800 pt-3">
                <span class="text-xs text-gray-500 dark:text-gray-400 block mb-2">Geolocation</span>
                <div class="grid grid-cols-2 gap-2">
                    @if($d['asn'])
                        <div>
                            <span class="text-xs text-gray-400">ASN</span>
                            <p class="font-mono text-xs">{{ $d['asn'] }}</p>
                        </div>
                    @endif
                    @if($d['isp'])
                        <div>
                            <span class="text-xs text-gray-400">ISP</span>
                            <p class="text-xs">{{ $d['isp'] }}</p>
                        </div>
                    @endif
                    @if($d['organization'])
                        <div>
                            <span class="text-xs text-gray-400">Organization</span>
                            <p class="text-xs">{{ $d['organization'] }}</p>
                        </div>
                    @endif
                    @if($d['country'])
                        <div>
                            <span class="text-xs text-gray-400">Country</span>
                            <p class="text-xs">{{ $d['country'] }}</p>
                        </div>
                    @endif
                    @if($d['region'])
                        <div>
                            <span class="text-xs text-gray-400">Region</span>
                            <p class="text-xs">{{ $d['region'] }}</p>
                        </div>
                    @endif
                    @if($d['city'])
                        <div>
                            <span class="text-xs text-gray-400">City</span>
                            <p class="text-xs">{{ $d['city'] }}</p>
                        </div>
                    @endif
                </div>
            </div>
        @endif
    @endif
</div>
