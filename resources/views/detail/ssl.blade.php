@extends('detail.layout')

@section('title', 'SSL Details')

@section('content')
<div x-data="detailPage('ssl')" x-init="load()">
    <div x-show="loading" class="space-y-3">
        <div class="skeleton h-6 rounded w-1/3"></div>
        <div class="skeleton h-4 rounded w-full"></div>
    </div>
    <div x-show="error" x-cloak class="p-4 bg-red-50 dark:bg-red-950/30 border border-red-200 dark:border-red-800 rounded-lg text-red-600 text-sm" x-text="error"></div>
    <div x-show="!loading && !error" x-cloak class="space-y-4">
        <div class="bg-white dark:bg-gray-900 rounded-xl border border-gray-200 dark:border-gray-800 p-6">
            <h2 class="text-lg font-semibold mb-4" x-text="data.domain"></h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
                <div>
                    <span class="text-gray-400 text-xs block">Status</span>
                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium" :class="{'green': 'bg-green-100 text-green-800', 'red': 'bg-red-100 text-red-800', 'yellow': 'bg-yellow-100 text-yellow-800', 'gray': 'bg-gray-100 text-gray-800'}[data.status_color]" x-text="data.status_label"></span>
                </div>
                <template x-if="data.issuer">
                    <div><span class="text-gray-400 text-xs block">Issuer</span><span class="font-medium truncate block" x-text="data.issuer"></span></div>
                </template>
                <template x-if="data.common_name">
                    <div><span class="text-gray-400 text-xs block">Common Name</span><span class="font-mono text-xs" x-text="data.common_name"></span></div>
                </template>
                <template x-if="data.signature_algorithm">
                    <div><span class="text-gray-400 text-xs block">Signature</span><span class="font-mono text-xs" x-text="data.signature_algorithm"></span></div>
                </template>
                <template x-if="data.valid_from">
                    <div><span class="text-gray-400 text-xs block">Valid From</span><span x-text="data.valid_from"></span></div>
                </template>
                <template x-if="data.expired_on">
                    <div><span class="text-gray-400 text-xs block">Expired On</span><span x-text="data.expired_on"></span></div>
                </template>
                <template x-if="data.days_remaining !== null">
                    <div>
                        <span class="text-gray-400 text-xs block">Days Remaining</span>
                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium" :class="data.days_remaining > 30 ? 'bg-green-100 text-green-800' : (data.days_remaining > 0 ? 'bg-yellow-100 text-yellow-800' : 'bg-red-100 text-red-800')" x-text="data.days_remaining + ' days'"></span>
                    </div>
                </template>
            </div>
        </div>
        <template x-if="data.san && data.san.length">
            <div class="bg-white dark:bg-gray-900 rounded-xl border border-gray-200 dark:border-gray-800 p-6">
                <h3 class="font-medium text-sm mb-3">Subject Alternative Names (SAN)</h3>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-2">
                    <template x-for="s in data.san">
                        <div class="flex items-center justify-between font-mono text-xs py-2 px-3 bg-gray-50 dark:bg-gray-800 rounded-lg">
                            <span class="truncate" x-text="s"></span>
                            <button @click="navigator.clipboard.writeText(s); toast='Copied!'; setTimeout(() => toast='', 1500)" class="ml-2 text-brand-500 hover:text-brand-400 text-xs">Copy</button>
                        </div>
                    </template>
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
