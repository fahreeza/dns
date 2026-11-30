@extends('detail.layout')

@section('title', 'Security Headers')

@section('content')
<div x-data="detailPage('security-header')" x-init="load()">
    <div x-show="loading" class="space-y-3">
        <div class="skeleton h-6 rounded w-1/3"></div>
        <div class="skeleton h-4 rounded w-full"></div>
    </div>
    <div x-show="error" x-cloak class="p-4 bg-red-50 dark:bg-red-950/30 border border-red-200 dark:border-red-800 rounded-lg text-red-600 text-sm" x-text="error"></div>
    <div x-show="!loading && !error" x-cloak class="space-y-4">
        <div class="bg-white dark:bg-gray-900 rounded-xl border border-gray-200 dark:border-gray-800 p-6">
            <h2 class="text-lg font-semibold mb-4" x-text="data.domain"></h2>
            <div class="grid grid-cols-3 gap-3 mb-6">
                <div class="bg-green-50 dark:bg-green-950/30 rounded-lg p-3 text-center">
                    <span class="text-2xl font-bold text-green-700 dark:text-green-300 block" x-text="data.summary?.good || 0"></span>
                    <span class="text-xs text-green-600 dark:text-green-400">Good</span>
                </div>
                <div class="bg-yellow-50 dark:bg-yellow-950/30 rounded-lg p-3 text-center">
                    <span class="text-2xl font-bold text-yellow-700 dark:text-yellow-300 block" x-text="data.summary?.warning || 0"></span>
                    <span class="text-xs text-yellow-600 dark:text-yellow-400">Warning</span>
                </div>
                <div class="bg-red-50 dark:bg-red-950/30 rounded-lg p-3 text-center">
                    <span class="text-2xl font-bold text-red-700 dark:text-red-300 block" x-text="data.summary?.missing || 0"></span>
                    <span class="text-xs text-red-600 dark:text-red-400">Missing</span>
                </div>
            </div>
            <div class="space-y-2">
                <template x-for="item in data.items">
                    <div class="flex items-center justify-between gap-3 py-3 px-4 bg-gray-50 dark:bg-gray-800 rounded-lg">
                        <div class="min-w-0">
                            <span class="text-sm font-medium block" x-text="item.name"></span>
                            <span class="font-mono text-xs text-gray-400 block truncate" x-text="item.header"></span>
                            <template x-if="item.value">
                                <span class="font-mono text-[11px] text-gray-500 dark:text-gray-400 break-all block mt-1" x-text="item.value"></span>
                            </template>
                        </div>
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium flex-shrink-0"
                            :class="{'good': 'bg-green-100 text-green-800 dark:bg-green-900/40 dark:text-green-400', 'warning': 'bg-yellow-100 text-yellow-800 dark:bg-yellow-900/40 dark:text-yellow-400', 'missing': 'bg-red-100 text-red-800 dark:bg-red-900/40 dark:text-red-400'}[item.status]"
                            x-text="item.status_label"></span>
                    </div>
                </template>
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
