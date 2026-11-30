@extends('detail.layout')

@section('title', 'DNS Details')

@section('content')
<div x-data="detailPage('dns')" x-init="load()">
    <div x-show="loading" class="space-y-3">
        <div class="skeleton h-6 rounded w-1/3"></div>
        <div class="skeleton h-4 rounded w-full"></div>
        <div class="skeleton h-4 rounded w-full"></div>
    </div>
    <div x-show="error" x-cloak class="p-4 bg-red-50 dark:bg-red-950/30 border border-red-200 dark:border-red-800 rounded-lg text-red-600 text-sm" x-text="error"></div>
    <div x-show="!loading && !error" x-cloak>
        <div class="bg-white dark:bg-gray-900 rounded-xl border border-gray-200 dark:border-gray-800 p-6">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-4">
                <h2 class="text-lg font-semibold" x-text="data.domain"></h2>
                <div class="flex items-center gap-2">
                    <select x-model="filterType" @change="filter()" class="text-xs rounded-lg border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-800 px-3 py-2 outline-none focus:ring-2 focus:ring-brand-500">
                        <option value="">All Types</option>
                        <option value="A">A</option>
                        <option value="AAAA">AAAA</option>
                        <option value="MX">MX</option>
                        <option value="TXT">TXT</option>
                        <option value="CNAME">CNAME</option>
                        <option value="NS">NS</option>
                        <option value="SOA">SOA</option>
                        <template x-for="t in uniqueTags">
                            <option :value="t.toUpperCase()" x-text="'Tag: ' + t.toUpperCase()"></option>
                        </template>
                    </select>
                    <input type="text" x-model="searchQuery" @input="filter()" placeholder="Search value/host..." class="text-xs rounded-lg border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-800 px-3 py-2 w-40 outline-none focus:ring-2 focus:ring-brand-500">
                    <span class="text-xs text-gray-400" x-text="'Showing ' + filteredRecords.length + ' of ' + allRecords.length"></span>
                </div>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="text-left text-xs text-gray-400 border-b border-gray-100 dark:border-gray-800">
                            <th class="pb-2 font-medium">Type</th>
                            <th class="pb-2 font-medium">Host</th>
                            <th class="pb-2 font-medium">Value</th>
                            <th class="pb-2 font-medium">TTL</th>
                            <th class="pb-2 font-medium">Priority</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50 dark:divide-gray-800/50">
                        <template x-for="r in filteredRecords">
                            <tr class="text-xs font-mono">
                                <td class="py-2.5 pr-2">
                                    <span x-show="!r.tag" class="text-brand-600 dark:text-brand-400 font-semibold" x-text="r.type"></span>
                                    <span x-show="r.tag" class="inline-flex items-center px-1.5 py-0.5 rounded text-xs font-semibold uppercase" :class="{'SPF': 'bg-blue-100 text-blue-700 dark:bg-blue-900/40 dark:text-blue-400', 'DKIM': 'bg-green-100 text-green-700 dark:bg-green-900/40 dark:text-green-400', 'DMARC': 'bg-yellow-100 text-yellow-700 dark:bg-yellow-900/40 dark:text-yellow-400'}[r.tag?.toUpperCase()] || 'bg-gray-100 text-gray-700'" x-text="r.tag?.toUpperCase()"></span>
                                </td>
                                <td class="py-2.5 pr-2 max-w-[200px] truncate" x-text="r.host"></td>
                                <td class="py-2.5 pr-2 max-w-[400px] truncate" x-text="r.value"></td>
                                <td class="py-2.5 pr-2" x-text="r.ttl || '-'"></td>
                                <td class="py-2.5" x-text="r.priority || '-'"></td>
                            </tr>
                        </template>
                    </tbody>
                </table>
            </div>
            <div x-show="filteredRecords.length === 0" class="text-center py-8 text-gray-400 text-sm">No records match your filter</div>
        </div>
    </div>
    <div x-show="toast" x-cloak class="fixed bottom-4 right-4 bg-gray-900 dark:bg-gray-100 text-white dark:text-gray-900 px-4 py-2 rounded-lg shadow-lg text-sm z-50" x-text="toast" x-transition></div>
</div>
<script>
document.addEventListener('alpine:init', () => {
    Alpine.data('detailPage', (endpoint) => ({
        loading: true, error: '', data: {}, toast: '',
        filterType: '', searchQuery: '', allRecords: [], filteredRecords: [], uniqueTags: [],
        async load() {
            const domain = new URLSearchParams(window.location.search).get('domain');
            if (!domain) { this.error = 'Domain parameter required'; this.loading = false; return; }
            try {
                const res = await fetch(`/api/diagnostic/${endpoint}?domain=${encodeURIComponent(domain)}`);
                const json = await res.json();
                if (json.success) {
                    this.data = json.data;
                    this.allRecords = json.data.records || [];
                    let tags = new Set();
                    this.allRecords.forEach(r => { if (r.tag) tags.add(r.tag.toUpperCase()); });
                    this.uniqueTags = Array.from(tags);
                    this.filter();
                } else {
                    this.error = json.friendly_message || json.error || 'Error fetching data';
                }
            } catch (e) { this.error = 'Failed to connect'; }
            this.loading = false;
        },
        filter() {
            let records = [...this.allRecords];
            if (this.filterType) {
                const ft = this.filterType.toLowerCase();
                if (ft.startsWith('tag:')) {
                    const tag = ft.replace('tag:', '').trim();
                    records = records.filter(r => r.tag?.toLowerCase() === tag);
                } else {
                    records = records.filter(r => r.type === this.filterType);
                }
            }
            if (this.searchQuery) {
                const q = this.searchQuery.toLowerCase();
                records = records.filter(r => r.host.toLowerCase().includes(q) || r.value.toLowerCase().includes(q));
            }
            this.filteredRecords = records;
        }
    }));
});
</script>
@endsection
