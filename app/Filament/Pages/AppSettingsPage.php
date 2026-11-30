<?php

declare(strict_types=1);

namespace App\Filament\Pages;

use App\Models\Setting;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Pages\Page;

class AppSettingsPage extends Page
{
    protected static ?string $navigationIcon = 'heroicon-o-adjustments-horizontal';

    protected static ?string $navigationLabel = 'App Settings';

    protected static ?string $title = 'Application Settings';

    protected static string $view = 'filament.pages.api-settings';

    public ?array $data = [];

    public function mount(): void
    {
        $this->form->fill([
            'default_timeout' => Setting::get('default_timeout', '10'),
            'port_scan_timeout' => Setting::get('port_scan_timeout', '3'),
            'max_history_days' => Setting::get('max_history_days', '30'),
        ]);
    }

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                TextInput::make('default_timeout')
                    ->label('Default Timeout (seconds)')
                    ->numeric()
                    ->minValue(1)
                    ->maxValue(30)
                    ->default(10)
                    ->helperText('Maximum wait time for HTTP, SSL, and other checks'),
                TextInput::make('port_scan_timeout')
                    ->label('Port Scan Timeout (seconds)')
                    ->numeric()
                    ->minValue(1)
                    ->maxValue(10)
                    ->default(3)
                    ->helperText('Per-port timeout for port scanning'),
                TextInput::make('max_history_days')
                    ->label('History Retention (days)')
                    ->numeric()
                    ->minValue(1)
                    ->maxValue(365)
                    ->default(30)
                    ->helperText('Automatically purge search history older than this'),
            ])
            ->statePath('data');
    }

    public function save(): void
    {
        $data = $this->form->getState();

        Setting::set('default_timeout', $data['default_timeout'] ?? '10', 'integer');
        Setting::set('port_scan_timeout', $data['port_scan_timeout'] ?? '3', 'integer');
        Setting::set('max_history_days', $data['max_history_days'] ?? '30', 'integer');

        Notification::make()
            ->title('Settings saved successfully')
            ->success()
            ->send();
    }
}
