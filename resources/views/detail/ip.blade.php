@extends('detail.layout')

@section('title', 'IP Details')

@section('content')
<div x-data="detailPage('ip')" x-init="load()">
    <div x-show="loading" class="space-y-3">
        <div class="skeleton h-6 rounded w-1/3"></div>
        <div class="skeleton h-4 rounded w-full"></div>
    </div>
    <div x-show="error" x-cloak class="p-4 bg-red-50 dark:bg-red-950/30 border border-red-200 dark:border-red-800 rounded-lg text-red-600 text-sm" x-text="error"></div>
    <div x-show="!loading && !error" x-cloak class="space-y-4">
        <div class="bg-white dark:bg-gray-900 rounded-xl border border-gray-200 dark:border-gray-800 p-6">
            <h2 class="text-lg font-semibold mb-4" x-text="data.domain"></h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div class="bg-gray-50 dark:bg-gray-800 rounded-lg p-4">
                    <span class="text-xs text-gray-400 block mb-1">IPv4</span>
                    <span class="font-mono text-lg font-medium" x-text="data.ipv4 || '-'"></span>
                </div>
                <div class="bg-gray-50 dark:bg-gray-800 rounded-lg p-4">
                    <span class="text-xs text-gray-400 block mb-1">IPv6</span>
                    <span class="font-mono text-lg font-medium" x-text="data.ipv6 || '-'"></span>
                </div>
            </div>
        </div>

        <template x-if="data.reverse_dns_ipv4?.hostnames?.length">
            <div class="bg-white dark:bg-gray-900 rounded-xl border border-gray-200 dark:border-gray-800 p-6">
                <h3 class="font-medium text-sm mb-3">Reverse DNS (IPv4)</h3>
                <div class="space-y-3">
                    <template x-for="hn in data.reverse_dns_ipv4.hostnames">
                        <div>
                            <div class="flex items-center gap-2 font-mono text-sm text-blue-600 dark:text-blue-400">
                                <span x-text="hn"></span>
                                <template x-if="data.reverse_dns_ipv4.forward_results[hn]">
                                    <span class="text-xs text-gray-400">&rarr; <span x-text="data.reverse_dns_ipv4.forward_results[hn]"></span></span>
                                </template>
                                <span class="inline-flex items-center px-1.5 py-0.5 rounded text-xs font-medium" :class="data.reverse_dns_ipv4.forward_results[hn] === data.ipv4 ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700'" x-text="data.reverse_dns_ipv4.forward_results[hn] === data.ipv4 ? '✓ Match' : '✗ Mismatch'" x-show="data.reverse_dns_ipv4.forward_results[hn]"></span>
                            </div>
                        </div>
                    </template>
                </div>
            </div>
        </template>

        <template x-if="data.reverse_dns_ipv6?.hostnames?.length">
            <div class="bg-white dark:bg-gray-900 rounded-xl border border-gray-200 dark:border-gray-800 p-6">
                <h3 class="font-medium text-sm mb-3">Reverse DNS (IPv6)</h3>
                <div class="space-y-3">
                    <template x-for="hn in data.reverse_dns_ipv6.hostnames">
                        <div class="font-mono text-sm text-blue-600 dark:text-blue-400" x-text="hn"></div>
                    </template>
                </div>
            </div>
        </template>

        <template x-if="data.asn || data.isp || data.country">
            <div class="bg-white dark:bg-gray-900 rounded-xl border border-gray-200 dark:border-gray-800 p-6">
                <h3 class="font-medium text-sm mb-3">Geolocation</h3>
                <div class="grid grid-cols-2 sm:grid-cols-3 gap-4 text-sm">
                    <template x-if="data.asn"><div><span class="text-gray-400 text-xs block">ASN</span><span class="font-mono" x-text="data.asn"></span></div></template>
                    <template x-if="data.isp"><div><span class="text-gray-400 text-xs block">ISP</span><span x-text="data.isp"></span></div></template>
                    <template x-if="data.organization"><div><span class="text-gray-400 text-xs block">Organization</span><span x-text="data.organization"></span></div></template>
                    <template x-if="data.country"><div><span class="text-gray-400 text-xs block">Country</span><span x-text="data.country"></span></div></template>
                    <template x-if="data.region"><div><span class="text-gray-400 text-xs block">Region</span><span x-text="data.region"></span></div></template>
                    <template x-if="data.city"><div><span class="text-gray-400 text-xs block">City</span><span x-text="data.city"></span></div></template>
                </div>
            </div>
        </template>
    </div>
    <div x-show="toast" x-cloak class="fixed bottom-4 right-4 bg-gray-900 dark:bg-gray-100 text-white dark:text-gray-900 px-4 py-2 rounded-lg shadow-lg text-sm z-50" x-text="toast" x-transition></div>
</div>
<script>
document.addEventListener('alpine:init', () => {
    Alpine.data('detailPage', (endpoint) => ({
        loading: true, error: '', data: {}, toast: '',
        async load() {
            const domain = new URLSearchParams(window.location.search).get('domain');
            if (!domain) { this.error = 'Domain parameter required'; this.loading = false; return; }
            try {
                const res = await fetch(`/api/diagnostic/${endpoint}?domain=${encodeURIComponent(domain)}`);
                const json = await res.json();
                if (json.success) { this.data = json.data; }
                else { this.error = json.friendly_message || json.error || 'Error fetching data'; }
            } catch (e) { this.error = 'Failed to connect'; }
            this.loading = false;
        }
    }));
});
</script>
@endsection
