<x-layouts.app>
<div x-data="diagnosticApp" class="min-h-screen flex flex-col">
    {{-- Header --}}
    <header class="bg-white dark:bg-gray-900 border-b border-gray-200 dark:border-gray-800 sticky top-0 z-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-14">
                <div class="flex items-center gap-3">
                    <svg class="w-6 h-6 text-brand-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                    </svg>
                    <span class="font-semibold text-base">Domain Checker Tools</span>
                </div>
                <div class="flex items-center gap-2">
                    <button @click="darkMode = !darkMode" class="p-2 rounded-lg hover:bg-gray-100 dark:hover:bg-gray-800 transition-colors" title="Toggle dark mode">
                        <svg x-show="!darkMode" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"/>
                        </svg>
                        <svg x-show="darkMode" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"/>
                        </svg>
                    </button>
                </div>
            </div>
        </div>
    </header>

    {{-- Main --}}
    <main class="flex-1 max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-8">
        {{-- Input --}}
        <div class="max-w-2xl mx-auto mb-8">
            <h1 class="text-2xl font-bold text-center mb-2" x-text="mode === 'port' ? 'Port Scanner' : 'Domain Checker Tools'">Domain Checker Tools</h1>
            <p class="text-gray-500 dark:text-gray-400 text-center text-sm mb-4" x-text="mode === 'port' ? 'Cek port cPanel, WHM, Webmail, dan layanan server' : 'Periksa domain dan server Anda secara realtime'">Periksa domain dan server Anda secara realtime</p>

            {{-- Mode Tabs --}}
            <div class="flex justify-center mb-6">
                <div class="inline-flex p-1 bg-gray-100 dark:bg-gray-800 rounded-xl">
                    <button @click="switchMode('domain')" :class="mode === 'domain' ? 'bg-white dark:bg-gray-900 shadow-sm text-brand-600' : 'text-gray-500 dark:text-gray-400'" class="px-4 py-2 rounded-lg text-sm font-medium transition-colors">Domain Checker</button>
                    <button @click="switchMode('port')" :class="mode === 'port' ? 'bg-white dark:bg-gray-900 shadow-sm text-brand-600' : 'text-gray-500 dark:text-gray-400'" class="px-4 py-2 rounded-lg text-sm font-medium transition-colors">Port Scanner</button>
                </div>
            </div>

            <form @submit.prevent="startCheck" class="flex gap-3">
                <div class="flex-1 relative">
                    <input
                        type="text"
                        x-model="domain"
                        x-ref="domainInput"
                        placeholder="Masukkan Domain, Hostname, atau IP Address (contoh: example.com / 203.0.113.1)"
                        :placeholder="mode === 'port' ? 'Masukkan IP Address atau Hostname (contoh: 203.0.113.1)' : 'Masukkan Domain atau Hostname (contoh: example.com)'"
                        class="w-full px-4 py-3 rounded-xl border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-900 text-sm focus:ring-2 focus:ring-brand-500 focus:border-brand-500 outline-none transition-shadow"
                        :disabled="checking"
                    >
                </div>
                <button
                    type="submit"
                    :disabled="checking || !domain"
                    class="px-6 py-3 bg-brand-600 hover:bg-brand-700 disabled:bg-gray-300 dark:disabled:bg-gray-700 text-white font-medium text-sm rounded-xl transition-colors disabled:cursor-not-allowed flex items-center gap-2"
                >
                    <svg x-show="!checking" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                    <svg x-show="checking" class="w-4 h-4 animate-spin" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                    </svg>
                    <span x-text="checking ? 'Checking...' : 'Check'"></span>
                </button>
            </form>

            <div x-show="mode === 'port'" x-cloak class="mt-4 flex flex-wrap items-center justify-center gap-2 text-sm">
                <span class="text-gray-400 text-xs">Profil:</span>
                <select x-model="portProfile" :disabled="checking" class="px-3 py-2 rounded-lg border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-900 text-xs focus:ring-2 focus:ring-brand-500 focus:border-brand-500 outline-none">
                    <option value="panel">Panel (cPanel/WHM/Webmail)</option>
                    <option value="common">Common Ports</option>
                    <option value="email">Email</option>
                    <option value="custom">Custom</option>
                </select>
                <input
                    x-show="portProfile === 'custom'"
                    x-cloak
                    type="text"
                    x-model="customPorts"
                    :disabled="checking"
                    placeholder="e.g. 80,443,2082"
                    class="px-3 py-2 rounded-lg border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-900 text-xs focus:ring-2 focus:ring-brand-500 focus:border-brand-500 outline-none"
                >
            </div>

            <div x-show="error" x-cloak class="mt-3 p-3 bg-red-50 dark:bg-red-950/30 border border-red-200 dark:border-red-800 rounded-lg text-sm text-red-600 dark:text-red-400" x-text="error"></div>
        </div>

        {{-- Results Grid: Domain Checker --}}
        <div x-show="mode === 'domain' && (checking || hasAnyResult)" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
            {{-- WHOIS --}}
            <x-diagnostic.card-shell title="WHOIS Lookup" cardKey="whois" detailUrl="/detail/whois">
                <x-slot:icon><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9"/></svg></x-slot:icon>
                <x-diagnostic.whois-card :data="null" x-data x-ref="whoisCard" />
            </x-diagnostic.card-shell>

            {{-- DNS --}}
            <x-diagnostic.card-shell title="DNS Records" cardKey="dns" detailUrl="/detail/dns">
                <x-slot:icon><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 7v10c0 2 1 3 3 3h10c2 0 3-1 3-3V7M4 7c0-2 1-3 3-3h10c2 0 3 1 3 3M4 7h16M9 11h6m-6 4h3"/></svg></x-slot:icon>
                <x-diagnostic.dns-card :data="null" x-data x-ref="dnsCard" />
            </x-diagnostic.card-shell>

            {{-- SSL --}}
            <x-diagnostic.card-shell title="SSL Checker" cardKey="ssl" detailUrl="/detail/ssl">
                <x-slot:icon><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg></x-slot:icon>
                <x-diagnostic.ssl-card :data="null" x-data x-ref="sslCard" />
            </x-diagnostic.card-shell>

            {{-- IP --}}
            <x-diagnostic.card-shell title="IP Information" cardKey="ip" detailUrl="/detail/ip">
                <x-slot:icon><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg></x-slot:icon>
                <x-diagnostic.ip-card :data="null" x-data x-ref="ipCard" />
            </x-diagnostic.card-shell>

            {{-- HTTP --}}
            <x-diagnostic.card-shell title="HTTP Information" cardKey="http" detailUrl="/detail/http">
                <x-slot:icon><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg></x-slot:icon>
                <x-diagnostic.http-card :data="null" x-data x-ref="httpCard" />
            </x-diagnostic.card-shell>

            {{-- Security Header --}}
            <x-diagnostic.card-shell title="Security Headers" cardKey="securityHeader" detailUrl="/detail/security-header">
                <x-slot:icon><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg></x-slot:icon>
                <x-diagnostic.security-header-card :data="null" x-data x-ref="securityHeaderCard" />
            </x-diagnostic.card-shell>

            {{-- Propagation --}}
            <x-diagnostic.card-shell title="DNS Propagation" cardKey="propagation" detailUrl="/detail/propagation">
                <x-slot:icon><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"/></svg></x-slot:icon>
                <x-diagnostic.propagation-card :data="null" x-data x-ref="propagationCard" />
            </x-diagnostic.card-shell>

            {{-- Response Time --}}
            <x-diagnostic.card-shell title="Response Time" cardKey="responseTime">
                <x-slot:icon><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg></x-slot:icon>
                <x-diagnostic.response-time-card :data="null" x-data x-ref="responseTimeCard" />
            </x-diagnostic.card-shell>
        </div>

        {{-- Results: Port Scanner --}}
        <div x-show="mode === 'port' && (checking || hasAnyResult)" class="max-w-3xl mx-auto">
            <x-diagnostic.card-shell title="Port Scanner" cardKey="portScanner">
                <x-slot:icon><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 3v2m6-2v2M9 19v2m6-2v2M5 9H3m2 6H3m18-6h-2m2 6h-2M7 3h10a2 2 0 012 2v14a2 2 0 01-2 2H7a2 2 0 01-2-2V5a2 2 0 012-2zM9 9h6v6H9z"/></svg></x-slot:icon>
                <x-diagnostic.port-scanner-card :data="null" x-data x-ref="portScannerCard" />
            </x-diagnostic.card-shell>
        </div>

        {{-- Empty State --}}
        <div x-show="!checking && !hasAnyResult" class="text-center py-16">
            <svg class="w-16 h-16 mx-auto text-gray-300 dark:text-gray-700 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
            </svg>
            <p class="text-gray-400 dark:text-gray-500 text-sm" x-text="mode === 'port' ? 'Masukkan IP Address atau hostname untuk memulai pengecekan port' : 'Masukkan domain untuk memulai pengecekan'">Masukkan domain untuk memulai pengecekan</p>
        </div>
    </main>

    {{-- Toast container --}}
    <div x-data class="fixed bottom-4 right-4 z-50 flex flex-col gap-2" x-show="toast" x-cloak x-transition>
        <div class="bg-gray-900 dark:bg-gray-100 text-white dark:text-gray-900 px-4 py-2 rounded-lg shadow-lg text-sm" x-text="toast"></div>
    </div>
</div>

<script>
document.addEventListener('alpine:init', () => {
    Alpine.data('diagnosticApp', () => ({
        domain: '',
        mode: 'domain',
        checking: false,
        error: '',
        hasAnyResult: false,
        toast: '',
        results: {},
        portProfile: 'panel',
        customPorts: '',

        switchMode(m) {
            if (this.mode === m) return;
            this.mode = m;
            this.results = {};
            this.hasAnyResult = false;
            this.error = '';
            this.checking = false;
            this.domain = '';
        },

        async startCheck() {
            if (!this.domain.trim() || this.checking) return;

            this.checking = true;
            this.error = '';
            this.hasAnyResult = true;
            this.results = {};

            const domain = this.domain.trim();
            const savedData = { domain };

            const endpoints = this.mode === 'port'
                ? [
                    { key: 'portScanner', url: `/api/diagnostic/port-scan?domain=${encodeURIComponent(domain)}&profile=${encodeURIComponent(this.portProfile)}${this.portProfile === 'custom' ? '&ports=' + encodeURIComponent(this.customPorts) : ''}`, el: 'portScannerCard' },
                ]
                : [
                    { key: 'whois', url: `/api/diagnostic/whois?domain=${encodeURIComponent(domain)}`, el: 'whoisCard' },
                    { key: 'dns', url: `/api/diagnostic/dns?domain=${encodeURIComponent(domain)}`, el: 'dnsCard' },
                    { key: 'ssl', url: `/api/diagnostic/ssl?domain=${encodeURIComponent(domain)}`, el: 'sslCard' },
                    { key: 'ip', url: `/api/diagnostic/ip?domain=${encodeURIComponent(domain)}`, el: 'ipCard' },
                    { key: 'http', url: `/api/diagnostic/http?domain=${encodeURIComponent(domain)}`, el: 'httpCard' },
                    { key: 'securityHeader', url: `/api/diagnostic/security-header?domain=${encodeURIComponent(domain)}`, el: 'securityHeaderCard' },
                    { key: 'propagation', url: `/api/diagnostic/propagation?domain=${encodeURIComponent(domain)}`, el: 'propagationCard' },
                    { key: 'responseTime', url: `/api/diagnostic/response-time?domain=${encodeURIComponent(domain)}`, el: 'responseTimeCard' },
                ];

            const promises = endpoints.map(ep =>
                fetch(ep.url)
                    .then(r => r.json())
                    .then(json => {
                        if (json.success) {
                            this.results[ep.key] = json.data;
                            this.updateCardDOM(ep.key, ep.el, json.data);
                        } else {
                            this.results[ep.key] = { error: json.friendly_message || json.error };
                            this.updateCardErrorDOM(ep.key, ep.el, json.friendly_message || json.error);
                        }
                    })
                    .catch(err => {
                        this.updateCardErrorDOM(ep.key, ep.el, 'Gagal terhubung ke server');
                    })
            );

            await Promise.allSettled(promises);

            this.checking = false;

            if (this.mode === 'domain') {
                if (this.results.ip?.ipv4) savedData.resolved_ip = this.results.ip.ipv4;
                if (this.results.ssl?.status) savedData.ssl_status = this.results.ssl.status;
                if (this.results.http?.status_code) savedData.http_status = this.results.http.status_code;

                fetch('/api/diagnostic/save-history', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || '' },
                    body: JSON.stringify(savedData),
                }).catch(() => {});
            }

            this.showToast('Pengecekan selesai');
        },

        updateCardDOM(key, elRef, data) {
            const loading = this.$refs[key + 'Loading'];
            const error = this.$refs[key + 'Error'];
            const content = this.$refs[key + 'Content'];
            const dots = this.$refs[key + 'Dots'];
            const check = this.$refs[key + 'Check'];
            const errDot = this.$refs[key + 'ErrDot'];
            const detailLink = this.$refs[key + 'DetailLink'];

            if (loading) loading.style.display = 'none';
            if (error) error.style.display = 'none';
            if (dots) dots.style.display = 'none';
            if (errDot) errDot.style.display = 'none';
            if (check) check.style.display = 'inline-block';

            if (content) {
                content.style.display = 'block';
                switch (key) {
                    case 'whois': content.innerHTML = this.renderWhois(data); break;
                    case 'dns': content.innerHTML = this.renderDns(data); break;
                    case 'ssl': content.innerHTML = this.renderSsl(data); break;
                    case 'ip': content.innerHTML = this.renderIp(data); break;
                    case 'http': content.innerHTML = this.renderHttp(data); break;
                    case 'securityHeader': content.innerHTML = this.renderSecurityHeader(data); break;
                    case 'propagation': content.innerHTML = this.renderPropagation(data); break;
                    case 'responseTime': content.innerHTML = this.renderResponseTime(data); break;
                    case 'portScanner': content.innerHTML = this.renderPortScanner(data); break;
                }
            }

            if (detailLink) {
                detailLink.style.display = 'block';
                const baseUrl = detailLink.getAttribute('data-base-url');
                if (baseUrl) {
                    detailLink.querySelector('a').href = baseUrl + '?domain=' + encodeURIComponent(this.domain.trim());
                }
            }
        },

        updateCardErrorDOM(key, elRef, message) {
            const loading = this.$refs[key + 'Loading'];
            const error = this.$refs[key + 'Error'];
            const content = this.$refs[key + 'Content'];
            const dots = this.$refs[key + 'Dots'];
            const check = this.$refs[key + 'Check'];
            const errDot = this.$refs[key + 'ErrDot'];
            const detailLink = this.$refs[key + 'DetailLink'];

            if (loading) loading.style.display = 'none';
            if (content) content.style.display = 'none';
            if (dots) dots.style.display = 'none';
            if (check) check.style.display = 'none';
            if (detailLink) detailLink.style.display = 'none';
            if (errDot) errDot.style.display = 'inline-block';

            if (error) {
                error.style.display = 'block';
                error.textContent = message || 'Terjadi kesalahan';
            }
        },

        renderWhois(d) {
            if (!d) return '<p class="text-sm text-gray-400">No data</p>';
            let h = '';
            h += `<div class="flex justify-between items-center text-sm"><span class="text-gray-400">Domain</span><span class="font-medium">${d.domain||'-'}</span></div>`;
            if (d.status?.length) h += `<div class="mt-2"><span class="text-xs text-gray-400 block mb-1">Status</span><div class="flex flex-wrap gap-1">${d.status.map(s => `<span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800 dark:bg-yellow-900/40 dark:text-yellow-400">${s}</span>`).join('')}</div></div>`;
            if (d.registrar) h += `<div class="flex justify-between items-center text-sm mt-2"><span class="text-gray-400">Registrar</span><span class="font-medium">${d.registrar}</span></div>`;
            if (d.created_date) h += `<div class="flex justify-between items-center text-sm mt-2"><span class="text-gray-400">Created</span><span class="font-medium">${d.created_date}</span></div>`;
            if (d.updated_date) h += `<div class="flex justify-between items-center text-sm mt-2"><span class="text-gray-400">Updated</span><span class="font-medium">${d.updated_date}</span></div>`;
            if (d.expiration_date) h += `<div class="flex justify-between items-center text-sm mt-2"><span class="text-gray-400">Expiration</span><span class="font-medium">${d.expiration_date}</span></div>`;
            if (d.name_servers?.length) h += `<div class="mt-2"><span class="text-xs text-gray-400 block mb-1">Name Servers</span>${d.name_servers.map(ns => `<div class="font-mono text-xs">${ns}</div>`).join('')}</div>`;
            if (d.dnssec !== null) h += `<div class="flex justify-between items-center text-sm mt-2"><span class="text-gray-400">DNSSEC</span><span class="badge ${d.dnssec?'bg-green-100 text-green-800':'bg-red-100 text-red-800'} px-2 py-0.5 rounded-full text-xs">${d.dnssec?'Signed':'Unsigned'}</span></div>`;
            if (d.registrant_country) h += `<div class="flex justify-between items-center text-sm mt-2"><span class="text-gray-400">Country</span><span>${d.registrant_country}</span></div>`;
            return h;
        },

        renderDns(d) {
            if (!d?.records?.length) return '<p class="text-sm text-gray-400">No DNS records found</p>';
            let h = '<div class="overflow-x-auto"><table class="w-full text-sm"><thead><tr class="text-left text-xs text-gray-400 border-b"><th class="pb-2">Type</th><th class="pb-2">Host</th><th class="pb-2">Value</th><th class="pb-2">TTL</th></tr></thead><tbody class="divide-y divide-gray-100 dark:divide-gray-800">';
            d.records.forEach(r => { h += `<tr class="text-xs font-mono"><td class="py-2 pr-2 text-brand-600 font-semibold">${r.type}</td><td class="py-2 pr-2 max-w-[100px] truncate">${r.host}</td><td class="py-2 pr-2 max-w-[200px] truncate">${r.value}</td><td class="py-2">${r.ttl||'-'}</td></tr>`; });
            h += '</tbody></table></div>';
            return h;
        },

        renderSsl(d) {
            if (!d) return '<p class="text-sm text-gray-400">No SSL data</p>';
            let colors = {green:'bg-green-100 text-green-800',red:'bg-red-100 text-red-800',yellow:'bg-yellow-100 text-yellow-800',gray:'bg-gray-100 text-gray-800'};
            let h = `<div class="flex justify-between items-center text-sm"><span class="text-gray-400">Status</span><span class="px-2 py-0.5 rounded-full text-xs font-medium ${colors[d.status_color]||colors.gray}">${d.status_label}</span></div>`;
            if (d.issuer) h += `<div class="flex justify-between items-center text-sm mt-2"><span class="text-gray-400">Issuer</span><span class="font-medium truncate max-w-[180px]">${d.issuer}</span></div>`;
            if (d.common_name) h += `<div class="flex justify-between items-center text-sm mt-2"><span class="text-gray-400">CN</span><span class="font-mono text-xs">${d.common_name}</span></div>`;
            if (d.valid_from) h += `<div class="flex justify-between items-center text-sm mt-2"><span class="text-gray-400">Valid From</span><span class="text-xs">${d.valid_from}</span></div>`;
            if (d.expired_on) h += `<div class="flex justify-between items-center text-sm mt-2"><span class="text-gray-400">Expired</span><span class="text-xs">${d.expired_on}</span></div>`;
            if (d.days_remaining !== null) { let c = d.days_remaining>30?'green':d.days_remaining>0?'yellow':'red'; h += `<div class="flex justify-between items-center text-sm mt-2"><span class="text-gray-400">Remaining</span><span class="px-2 py-0.5 rounded-full text-xs font-medium ${colors[c]}">${d.days_remaining} days</span></div>`; }
            return h;
        },

        renderIp(d) {
            if (!d) return '<p class="text-sm text-gray-400">No IP data</p>';
            let h = `<div class="grid grid-cols-2 gap-2 text-sm"><div class="bg-gray-50 dark:bg-gray-800 rounded p-2"><span class="text-xs text-gray-400">IPv4</span><p class="font-mono text-sm font-medium">${d.ipv4||'-'}</p></div><div class="bg-gray-50 dark:bg-gray-800 rounded p-2"><span class="text-xs text-gray-400">IPv6</span><p class="font-mono text-sm font-medium">${d.ipv6||'-'}</p></div></div>`;

            // Reverse DNS IPv4
            if (d.reverse_dns_ipv4) {
                let rdns = d.reverse_dns_ipv4;
                h += '<div class="border-t border-gray-100 dark:border-gray-800 mt-2 pt-2">';
                h += '<span class="text-xs text-gray-400 block mb-1">Reverse DNS (IPv4)</span>';
                if (rdns.hostnames && rdns.hostnames.length > 0) {
                    rdns.hostnames.forEach(hn => { h += `<div class="font-mono text-xs text-blue-600 dark:text-blue-400 truncate">${hn}</div>`; });
                } else {
                    h += '<div class="text-xs text-gray-400">No Reverse DNS Record</div>';
                }
                h += '</div>';
            }

            // Reverse DNS IPv6
            if (d.reverse_dns_ipv6) {
                let rdns6 = d.reverse_dns_ipv6;
                h += '<div class="border-t border-gray-100 dark:border-gray-800 mt-2 pt-2">';
                h += '<span class="text-xs text-gray-400 block mb-1">Reverse DNS (IPv6)</span>';
                if (rdns6.hostnames && rdns6.hostnames.length > 0) {
                    rdns6.hostnames.forEach(hn => { h += `<div class="font-mono text-xs text-blue-600 dark:text-blue-400 truncate">${hn}</div>`; });
                } else {
                    h += '<div class="text-xs text-gray-400">No Reverse DNS Record</div>';
                }
                h += '</div>';
            }

            if (d.asn || d.isp || d.country) {
                h += '<div class="border-t border-gray-100 dark:border-gray-800 mt-3 pt-3"><span class="text-xs text-gray-400 block mb-2">Geolocation</span><div class="grid grid-cols-2 gap-2">';
                if (d.asn) h += `<div><span class="text-xs text-gray-400">ASN</span><p class="font-mono text-xs">${d.asn}</p></div>`;
                if (d.isp) h += `<div><span class="text-xs text-gray-400">ISP</span><p class="text-xs">${d.isp}</p></div>`;
                if (d.organization) h += `<div><span class="text-xs text-gray-400">Org</span><p class="text-xs">${d.organization}</p></div>`;
                if (d.country) h += `<div><span class="text-xs text-gray-400">Country</span><p class="text-xs">${d.country}</p></div>`;
                if (d.region) h += `<div><span class="text-xs text-gray-400">Region</span><p class="text-xs">${d.region}</p></div>`;
                if (d.city) h += `<div><span class="text-xs text-gray-400">City</span><p class="text-xs">${d.city}</p></div>`;
                h += '</div></div>';
            }
            return h;
        },

        renderPropagation(d) {
            if (!d?.results) return '<p class="text-sm text-gray-400">No propagation data</p>';
            let recordTypes = ['A', 'AAAA', 'CNAME', 'MX', 'NS'];
            let renderResolvers = d.resolvers || [];
            let h = '<div class="overflow-x-auto"><table class="w-full text-sm"><thead><tr class="text-left text-xs text-gray-400 border-b"><th class="pb-2">Record</th>';
            renderResolvers.forEach(r => h += `<th class="pb-2 font-medium">${r}</th>`);
            h += '</tr></thead><tbody class="divide-y divide-gray-100 dark:divide-gray-800">';
            recordTypes.forEach(type => {
                h += `<tr><td class="py-2 font-mono text-xs font-semibold text-brand-600">${type}</td>`;
                renderResolvers.forEach(resolver => {
                    let vals = d.results[resolver]?.[type] || [];
                    h += `<td class="py-2 text-xs">${vals.length ? vals.map(v => `<span class="block font-mono text-xs truncate max-w-[100px]" title="${v}">${v.substring(0,15)}</span>`).join('') : '<span class="text-red-400">-</span>'}</td>`;
                });
                h += '</tr>';
            });
            return h + '</tbody></table></div>';
        },

        renderResponseTime(d) {
            if (!d) return '<p class="text-sm text-gray-400">No response time data</p>';
            let h = `<div class="grid grid-cols-3 gap-2 mb-3"><div class="bg-blue-50 dark:bg-blue-950/30 rounded p-2 text-center"><span class="text-xs text-blue-400 block">Min</span><span class="text-lg font-bold text-blue-700 dark:text-blue-300">${d.min} ms</span></div>`;
            h += `<div class="bg-purple-50 dark:bg-purple-950/30 rounded p-2 text-center"><span class="text-xs text-purple-400 block">Avg</span><span class="text-lg font-bold text-purple-700 dark:text-purple-300">${d.average} ms</span></div>`;
            h += `<div class="bg-red-50 dark:bg-red-950/30 rounded p-2 text-center"><span class="text-xs text-red-400 block">Max</span><span class="text-lg font-bold text-red-700 dark:text-red-300">${d.max} ms</span></div></div>`;
            if (d.samples?.length) {
                h += '<div class="flex items-end gap-2 h-16 pt-2">';
                let maxSample = Math.max(...d.samples);
                d.samples.forEach(s => { let hPct = maxSample>0?(s/maxSample)*100:5; h += `<div class="flex-1 flex flex-col items-center gap-1"><span class="text-[10px] text-gray-500">${s}</span><div class="w-full bg-brand-500 rounded-t" style="height:${Math.max(hPct,5)}%"></div></div>`; });
                h += '</div>';
            }
            return h;
        },

        renderPortScanner(d) {
            if (!d?.ports?.length) return '<p class="text-sm text-gray-400">No port data</p>';
            let colors = {green:'bg-green-100 text-green-800 dark:bg-green-900/40 dark:text-green-400',red:'bg-red-100 text-red-800 dark:bg-red-900/40 dark:text-red-400',yellow:'bg-yellow-100 text-yellow-800 dark:bg-yellow-900/40 dark:text-yellow-400'};
            let h = `<div class="flex justify-between items-center text-sm mb-3"><span class="text-gray-400">Target</span><span class="font-mono text-xs">${d.ip||d.host||'-'}</span></div>`;
            h += '<div class="space-y-1.5">';
            d.ports.forEach(p => {
                h += `<div class="flex items-center justify-between py-1.5 border-b border-gray-100 dark:border-gray-800 last:border-0"><div class="flex items-center gap-3"><span class="font-mono text-xs text-gray-500 w-8">${p.port}</span><span class="text-xs font-medium">${p.service}</span></div><span class="px-2 py-0.5 rounded-full text-xs font-medium ${colors[p.status_color]||colors.yellow}">${p.status_label}</span></div>`;
            });
            h += '</div>';
            return h;
        },

        renderHttp(d) {
            if (!d) return '<p class="text-sm text-gray-400">No HTTP data</p>';
            let statusColor = d.status_code === null ? 'gray' : (d.status_code < 300 ? 'green' : (d.status_code < 400 ? 'yellow' : 'red'));
            let colors = {green:'bg-green-100 text-green-800',red:'bg-red-100 text-red-800',yellow:'bg-yellow-100 text-yellow-800',gray:'bg-gray-100 text-gray-800'};
            let h = `<div class="flex justify-between items-center text-sm"><span class="text-gray-400">Status</span><span class="px-2 py-0.5 rounded-full text-xs font-medium ${colors[statusColor]}">${d.status_code ?? '-'}${d.status_text ? ' ' + d.status_text : ''}</span></div>`;
            if (d.http_version) h += `<div class="flex justify-between items-center text-sm mt-2"><span class="text-gray-400">HTTP Version</span><span class="font-mono text-xs">${d.http_version}</span></div>`;
            if (d.url) h += `<div class="mt-2"><span class="text-xs text-gray-400 block mb-1">URL</span><span class="font-mono text-[11px] break-all">${d.url}</span></div>`;
            if (d.redirects?.length) { h += `<div class="mt-2"><span class="text-xs text-gray-400 block mb-1">Redirects (${d.redirect_count})</span>${d.redirects.map(r => `<div class="font-mono text-[11px] text-brand-600 dark:text-brand-400 truncate" title="${r}">${r}</div>`).join('')}</div>`; }
            if (d.server) h += `<div class="flex justify-between items-center text-sm mt-2"><span class="text-gray-400">Server</span><span class="font-medium truncate max-w-[180px]">${d.server}</span></div>`;
            if (d.content_type) h += `<div class="flex justify-between items-center text-sm mt-2"><span class="text-gray-400">Content Type</span><span class="font-mono text-[11px] truncate max-w-[150px]">${d.content_type}</span></div>`;
            h += `<div class="flex justify-between items-center text-sm mt-2"><span class="text-gray-400">Compression</span><span class="px-2 py-0.5 rounded-full text-xs font-medium ${d.compression ? colors.green : colors.gray}">${d.compression || 'None'}</span></div>`;
            if (d.hsts !== null) h += `<div class="flex justify-between items-center text-sm mt-2"><span class="text-gray-400">HSTS</span><span class="px-2 py-0.5 rounded-full text-xs font-medium ${d.hsts ? colors.green : colors.red}">${d.hsts ? 'Enabled' : 'Disabled'}</span></div>`;
            if (d.powered_by) h += `<div class="flex justify-between items-center text-sm mt-2"><span class="text-gray-400">Powered By</span><span class="font-mono text-xs">${d.powered_by}</span></div>`;
            return h;
        },

        renderSecurityHeader(d) {
            if (!d?.items?.length) return '<p class="text-sm text-gray-400">No security header data</p>';
            let colors = {good:'bg-green-100 text-green-800 dark:bg-green-900/40 dark:text-green-400',warning:'bg-yellow-100 text-yellow-800 dark:bg-yellow-900/40 dark:text-yellow-400',missing:'bg-red-100 text-red-800 dark:bg-red-900/40 dark:text-red-400'};
            let h = '';
            if (d.summary) {
                h += `<div class="grid grid-cols-3 gap-2 mb-3"><div class="bg-green-50 dark:bg-green-950/30 rounded p-2 text-center"><span class="text-lg font-bold text-green-700 dark:text-green-300 block">${d.summary.good||0}</span><span class="text-xs text-green-600 dark:text-green-400">Good</span></div>`;
                h += `<div class="bg-yellow-50 dark:bg-yellow-950/30 rounded p-2 text-center"><span class="text-lg font-bold text-yellow-700 dark:text-yellow-300 block">${d.summary.warning||0}</span><span class="text-xs text-yellow-600 dark:text-yellow-400">Warning</span></div>`;
                h += `<div class="bg-red-50 dark:bg-red-950/30 rounded p-2 text-center"><span class="text-lg font-bold text-red-700 dark:text-red-300 block">${d.summary.missing||0}</span><span class="text-xs text-red-600 dark:text-red-400">Missing</span></div></div>`;
            }
            h += '<div class="space-y-1.5">';
            d.items.forEach(item => {
                h += `<div class="flex items-center justify-between py-1.5 border-b border-gray-100 dark:border-gray-800 last:border-0"><div class="min-w-0 pr-2"><span class="text-xs font-medium block">${item.name}</span>${item.value ? `<span class="font-mono text-[10px] text-gray-400 truncate block max-w-[150px]" title="${item.value}">${item.value}</span>` : ''}</div><span class="px-2 py-0.5 rounded-full text-xs font-medium ${colors[item.status_color]||colors.warning}">${item.status_label}</span></div>`;
            });
            h += '</div>';
            return h;
        },

        showToast(msg) {
            this.toast = msg;
            setTimeout(() => this.toast = '', 3000);
        }
    }));
});
</script>
</x-layouts.app>
