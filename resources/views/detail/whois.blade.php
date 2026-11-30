@extends('detail.layout')

@section('title', 'WHOIS Details')

@section('content')
<div x-data="detailPage('whois')" x-init="load()">
    <div x-show="loading" class="space-y-3">
        <div class="skeleton h-6 rounded w-1/3"></div>
        <div class="skeleton h-4 rounded w-full"></div>
        <div class="skeleton h-4 rounded w-2/3"></div>
    </div>
    <div x-show="error" x-cloak class="p-4 bg-red-50 dark:bg-red-950/30 border border-red-200 dark:border-red-800 rounded-lg text-red-600 text-sm" x-text="error"></div>
    <div x-show="!loading && !error" x-cloak class="space-y-4">
        <div class="bg-white dark:bg-gray-900 rounded-xl border border-gray-200 dark:border-gray-800 p-6">
            <h2 class="text-lg font-semibold mb-4" x-text="data.domain"></h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
                <template x-if="data.registrar">
                    <div><span class="text-gray-400 text-xs block">Registrar</span><span class="font-medium" x-text="data.registrar"></span></div>
                </template>
                <template x-if="data.created_date">
                    <div><span class="text-gray-400 text-xs block">Created</span><span class="font-medium" x-text="data.created_date"></span></div>
                </template>
                <template x-if="data.updated_date">
                    <div><span class="text-gray-400 text-xs block">Updated</span><span class="font-medium" x-text="data.updated_date"></span></div>
                </template>
                <template x-if="data.expiration_date">
                    <div><span class="text-gray-400 text-xs block">Expiration</span><span class="font-medium" x-text="data.expiration_date"></span></div>
                </template>
                <template x-if="data.registrant_country">
                    <div><span class="text-gray-400 text-xs block">Country</span><span class="font-medium" x-text="data.registrant_country"></span></div>
                </template>
                <template x-if="data.dnssec !== null">
                    <div>
                        <span class="text-gray-400 text-xs block">DNSSEC</span>
                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium" :class="data.dnssec ? 'bg-green-100 text-green-800 dark:bg-green-900/40 dark:text-green-400' : 'bg-red-100 text-red-800'" x-text="data.dnssec ? 'Signed' : 'Unsigned'"></span>
                    </div>
                </template>
            </div>
        </div>

        <template x-if="data.status && data.status.length">
            <div class="bg-white dark:bg-gray-900 rounded-xl border border-gray-200 dark:border-gray-800 p-6">
                <h3 class="font-medium text-sm mb-3">Domain Status</h3>
                <div class="flex flex-wrap gap-2">
                    <template x-for="s in data.status">
                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800 dark:bg-yellow-900/40 dark:text-yellow-400" x-text="s"></span>
                    </template>
                </div>
            </div>
        </template>

        <template x-if="data.name_servers && data.name_servers.length">
            <div class="bg-white dark:bg-gray-900 rounded-xl border border-gray-200 dark:border-gray-800 p-6">
                <h3 class="font-medium text-sm mb-3">Name Servers</h3>
                <div class="space-y-2">
                    <template x-for="ns in data.name_servers">
                        <div class="flex items-center justify-between font-mono text-sm py-2 px-3 bg-gray-50 dark:bg-gray-800 rounded-lg">
                            <span x-text="ns"></span>
                            <button @click="navigator.clipboard.writeText(ns); toast='Copied!'; setTimeout(() => toast='', 1500)" class="text-xs text-brand-500 hover:text-brand-400">Copy</button>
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
