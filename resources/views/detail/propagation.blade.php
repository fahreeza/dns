@extends('detail.layout')

@section('title', 'DNS Propagation Details')

@section('content')
<div x-data="detailPage('propagation')" x-init="load()">
    <div x-show="loading" class="space-y-3">
        <div class="skeleton h-6 rounded w-1/3"></div>
        <div class="skeleton h-4 rounded w-full"></div>
    </div>
    <div x-show="error" x-cloak class="p-4 bg-red-50 dark:bg-red-950/30 border border-red-200 dark:border-red-800 rounded-lg text-red-600 text-sm" x-text="error"></div>
    <div x-show="!loading && !error && data.results" x-cloak>
        <div class="bg-white dark:bg-gray-900 rounded-xl border border-gray-200 dark:border-gray-800 p-6">
            <h2 class="text-lg font-semibold mb-4" x-text="data.domain"></h2>
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="text-left text-xs text-gray-400 border-b border-gray-100 dark:border-gray-800">
                            <th class="pb-2 font-medium">Record</th>
                            <template x-for="r in (data.resolvers || [])"><th class="pb-2 font-medium" x-text="r"></th></template>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50 dark:divide-gray-800/50">
                        <template x-for="type in ['A', 'AAAA', 'CNAME', 'MX', 'NS']">
                            <tr>
                                <td class="py-2.5 font-mono text-xs font-semibold text-brand-600 dark:text-brand-400" x-text="type"></td>
                                <template x-for="resolver in (data.resolvers || [])">
                                    <td class="py-2.5 text-xs">
                                        <template x-if="data.results[resolver] && data.results[resolver][type] && data.results[resolver][type].length">
                                            <template x-for="v in data.results[resolver][type]">
                                                <div class="font-mono text-xs truncate max-w-[200px]" :title="v" x-text="v"></div>
                                            </template>
                                        </template>
                                        <span x-show="!data.results[resolver] || !data.results[resolver][type] || !data.results[resolver][type].length" class="text-red-400">—</span>
                                    </td>
                                </template>
                            </tr>
                        </template>
                    </tbody>
                </table>
            </div>
        </div>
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
