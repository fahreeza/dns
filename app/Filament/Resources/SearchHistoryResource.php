<?php

declare(strict_types=1);

namespace App\Filament\Resources;

use App\Filament\Resources\SearchHistoryResource\Pages\ListSearchHistories;
use App\Models\SearchHistory;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Actions\Action;
use Filament\Tables\Table;

class SearchHistoryResource extends Resource
{
    protected static ?string $model = SearchHistory::class;

    protected static ?string $navigationIcon = 'heroicon-o-magnifying-glass';

    protected static ?string $navigationLabel = 'Search History';

    protected static ?string $navigationGroup = 'Monitoring';

    protected static ?int $navigationSort = 2;

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('domain')
                    ->searchable()
                    ->sortable()
                    ->copyable(),
                Tables\Columns\TextColumn::make('resolved_ip')
                    ->label('IP')
                    ->searchable()
                    ->toggleable(),
                Tables\Columns\TextColumn::make('ssl_status')
                    ->badge()
                    ->color(fn (?string $state): string => match ($state) {
                        'valid' => 'success',
                        'expired' => 'danger',
                        'self_signed' => 'warning',
                        default => 'gray',
                    }),
                Tables\Columns\TextColumn::make('http_status')
                    ->badge()
                    ->color(fn (?int $state): string => match (true) {
                        $state === null => 'gray',
                        $state < 300 => 'success',
                        $state < 400 => 'warning',
                        $state < 500 => 'info',
                        default => 'danger',
                    }),
                Tables\Columns\TextColumn::make('checked_at')
                    ->dateTime('d M Y H:i')
                    ->sortable(),
                Tables\Columns\TextColumn::make('user_ip')
                    ->label('User IP')
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->defaultSort('checked_at', 'desc')
            ->actions([
                Action::make('check_again')
                    ->label('Check Again')
                    ->icon('heroicon-o-arrow-path')
                    ->color('primary')
                    ->url(fn (SearchHistory $record): string => '/?domain=' . urlencode($record->domain))
                    ->openUrlInNewTab(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\DeleteBulkAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListSearchHistories::route('/'),
        ];
    }
}
