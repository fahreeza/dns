@extends('detail.layout')

@section('title', 'HTTP Information')

@section('content')
<div x-data="detailPage('http')" x-init="load()">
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
                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium"
                        :class="data.status_code ? (data.status_code < 300 ? 'bg-green-100 text-green-800' : (data.status_code < 400 ? 'bg-yellow-100 text-yellow-800' : 'bg-red-100 text-red-800')) : 'bg-gray-100 text-gray-800'"
                        x-text="(data.status_code || '-') + (data.status_text ? ' ' + data.status_text : '')"></span>
                </div>
                <template x-if="data.http_version">
                    <div><span class="text-gray-400 text-xs block">HTTP Version</span><span class="font-mono" x-text="data.http_version"></span></div>
                </template>
                <template x-if="data.url">
                    <div class="sm:col-span-2"><span class="text-gray-400 text-xs block">URL</span><span class="font-mono text-xs break-all" x-text="data.url"></span></div>
                </template>
                <template x-if="data.server">
                    <div><span class="text-gray-400 text-xs block">Server Header</span><span class="font-medium" x-text="data.server"></span></div>
                </template>
                <template x-if="data.content_type">
                    <div><span class="text-gray-400 text-xs block">Content Type</span><span class="font-mono text-xs" x-text="data.content_type"></span></div>
                </template>
                <div>
                    <span class="text-gray-400 text-xs block">Compression</span>
                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium"
                        :class="data.compression ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800'"
                        x-text="data.compression || 'None'"></span>
                </div>
                <template x-if="data.hsts !== null">
                    <div>
                        <span class="text-gray-400 text-xs block">HSTS</span>
                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium"
                            :class="data.hsts ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800'"
                            x-text="data.hsts ? 'Enabled' : 'Disabled'"></span>
                    </div>
                </template>
                <template x-if="data.powered_by">
                    <div><span class="text-gray-400 text-xs block">Powered By</span><span class="font-mono text-xs" x-text="data.powered_by"></span></div>
                </template>
            </div>
        </div>

        <template x-if="data.redirects && data.redirects.length">
            <div class="bg-white dark:bg-gray-900 rounded-xl border border-gray-200 dark:border-gray-800 p-6">
                <h3 class="font-medium text-sm mb-3">Redirect Chain</h3>
                <div class="space-y-2">
                    <template x-for="(redirect, i) in data.redirects">
                        <div class="flex items-center gap-2 font-mono text-xs py-2 px-3 bg-gray-50 dark:bg-gray-800 rounded-lg">
                            <span class="text-gray-400" x-text="'#' + (i + 1)"></span>
                            <span class="text-brand-600 dark:text-brand-400 break-all" x-text="redirect"></span>
                            <button @click="navigator.clipboard.writeText(redirect); toast='Copied!'; setTimeout(() => toast='', 1500)" class="ml-auto text-brand-500 hover:text-brand-400 text-xs">Copy</button>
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
