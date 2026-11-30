@props(['data' => null])

@php $d = $data; @endphp
<div class="space-y-3 text-sm">
    @if($d)
        <div class="flex justify-between items-center">
            <span class="text-gray-500 dark:text-gray-400">Domain</span>
            <span class="font-medium">{{ $d['domain'] }}</span>
        </div>
        @if(!empty($d['status']))
            <div>
                <span class="text-xs text-gray-400 block mb-1">Status</span>
                <div class="flex flex-wrap gap-1">
                    @foreach($d['status'] as $s)
                        <x-ui.badge :label="$s" color="yellow" />
                    @endforeach
                </div>
            </div>
        @endif
        @if($d['registrar'])
            <div class="flex justify-between items-center">
                <span class="text-gray-500 dark:text-gray-400">Registrar</span>
                <span class="font-medium">{{ $d['registrar'] }}</span>
            </div>
        @endif
        @if($d['created_date'])
            <div class="flex justify-between items-center">
                <span class="text-gray-500 dark:text-gray-400">Created</span>
                <span class="font-medium">{{ $d['created_date'] }}</span>
            </div>
        @endif
        @if($d['updated_date'])
            <div class="flex justify-between items-center">
                <span class="text-gray-500 dark:text-gray-400">Updated</span>
                <span class="font-medium">{{ $d['updated_date'] }}</span>
            </div>
        @endif
        @if($d['expiration_date'])
            <div class="flex justify-between items-center">
                <span class="text-gray-500 dark:text-gray-400">Expiration</span>
                <span class="font-medium">{{ $d['expiration_date'] }}</span>
            </div>
        @endif
        @if(!empty($d['name_servers']))
            <div>
                <span class="text-gray-500 dark:text-gray-400 text-xs block mb-1">Name Servers</span>
                <div class="space-y-1">
                    @foreach($d['name_servers'] as $ns)
                        <div class="flex items-center gap-2">
                            <span class="font-mono text-xs">{{ $ns }}</span>
                            <x-ui.copy-button :text="$ns" />
                        </div>
                    @endforeach
                </div>
            </div>
        @endif
        @if($d['dnssec'] !== null)
            <div class="flex justify-between items-center">
                <span class="text-gray-500 dark:text-gray-400">DNSSEC</span>
                <x-ui.badge :label="$d['dnssec'] ? 'Signed' : 'Unsigned'" :color="$d['dnssec'] ? 'green' : 'red'" />
            </div>
        @endif
        @if($d['registrant_country'])
            <div class="flex justify-between items-center">
                <span class="text-gray-500 dark:text-gray-400">Country</span>
                <span class="font-medium">{{ $d['registrant_country'] }}</span>
            </div>
        @endif
    @endif
</div>
