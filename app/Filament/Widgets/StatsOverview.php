<?php

declare(strict_types=1);

namespace App\Filament\Widgets;

use App\Models\SearchHistory;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsOverview extends BaseWidget
{
    protected function getStats(): array
    {
        $totalSearches = SearchHistory::count();
        $uniqueDomains = SearchHistory::distinct('domain')->count('domain');
        $todaySearches = SearchHistory::whereDate('checked_at', today())->count();

        $validSsl = SearchHistory::where('ssl_status', 'valid')->count();

        return [
            Stat::make('Total Searches', $totalSearches)
                ->description('All time')
                ->icon('heroicon-o-magnifying-glass'),
            Stat::make('Unique Domains', $uniqueDomains)
                ->description('Distinct domains checked')
                ->icon('heroicon-o-globe-alt'),
            Stat::make('Today', $todaySearches)
                ->description('Searches today')
                ->icon('heroicon-o-clock'),
            Stat::make('Valid SSL', $validSsl)
                ->description('Certificates valid')
                ->icon('heroicon-o-shield-check'),
        ];
    }
}
