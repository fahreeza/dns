@props(['title' => '', 'cardKey' => '', 'detailUrl' => null])

<div x-ref="{{ $cardKey }}Shell" data-card="{{ $cardKey }}"
    class="bg-white dark:bg-gray-900 rounded-xl border border-gray-200 dark:border-gray-800 shadow-sm overflow-hidden transition-all hover:shadow-md">
    <div class="flex items-center gap-3 px-5 py-4 border-b border-gray-100 dark:border-gray-800">
        <div class="flex-shrink-0 w-8 h-8 rounded-lg bg-brand-100 dark:bg-brand-900/40 flex items-center justify-center text-brand-600 dark:text-brand-400">
            {{ $icon ?? '' }}
        </div>
        <h3 class="font-semibold text-sm">{{ $title }}</h3>
        <div class="ml-auto flex items-center gap-2">
            <span x-ref="{{ $cardKey }}Dots" class="flex gap-1">
                <span class="w-1.5 h-1.5 rounded-full bg-brand-400 animate-pulse"></span>
                <span class="w-1.5 h-1.5 rounded-full bg-brand-400 animate-pulse" style="animation-delay: 0.2s"></span>
                <span class="w-1.5 h-1.5 rounded-full bg-brand-400 animate-pulse" style="animation-delay: 0.4s"></span>
            </span>
            <span x-ref="{{ $cardKey }}Check" class="w-2 h-2 rounded-full bg-green-500 hidden"></span>
            <span x-ref="{{ $cardKey }}ErrDot" class="w-2 h-2 rounded-full bg-red-500 hidden"></span>
        </div>
    </div>
    <div class="p-5">
        <div x-ref="{{ $cardKey }}Loading">
            <x-ui.skeleton :rows="[1,2,3,4]" />
        </div>
        <div x-ref="{{ $cardKey }}Error" class="hidden text-sm text-red-600 dark:text-red-400 bg-red-50 dark:bg-red-950/30 rounded-lg p-3"></div>
        <div x-ref="{{ $cardKey }}Content" class="hidden">
            {{ $slot }}
        </div>
    </div>
    @if($detailUrl !== null)
        <div x-ref="{{ $cardKey }}DetailLink" class="px-5 py-3 border-t border-gray-100 dark:border-gray-800 hidden" data-base-url="{{ $detailUrl }}">
            <a href="#" target="_blank" class="text-xs text-brand-600 dark:text-brand-400 hover:text-brand-700 dark:hover:text-brand-300 font-medium flex items-center gap-1">
                See More
                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
            </a>
        </div>
    @endif
</div>
