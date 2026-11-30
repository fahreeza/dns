<?php

declare(strict_types=1);

namespace App\Filament\Pages;

use App\Models\Setting;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Pages\Page;

class ApiSettingsPage extends Page
{
    protected static ?string $navigationIcon = 'heroicon-o-cog-6-tooth';

    protected static ?string $navigationLabel = 'API Settings';

    protected static ?string $title = 'API Settings';

    protected static string $view = 'filament.pages.api-settings';

    public ?array $data = [];

    public function mount(): void
    {
        $this->form->fill([
            'whois_provider' => Setting::get('whois_provider', env('WHOIS_PROVIDER', 'iana')),
            'ip_geolocation_provider' => Setting::get('ip_geolocation_provider', env('IP_GEOLOCATION_PROVIDER', 'ip-api')),
            'ip_geolocation_api_key' => Setting::get('ip_geolocation_api_key', env('IP_GEOLOCATION_API_KEY', '')),
            'asn_provider' => Setting::get('asn_provider', env('ASN_PROVIDER', 'ip-api')),
            'ssl_provider' => Setting::get('ssl_provider', env('SSL_PROVIDER', 'native')),
            'dns_provider' => Setting::get('dns_provider', env('DNS_PROVIDER', 'native')),
        ]);
    }

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Select::make('whois_provider')
                    ->label('Whois Provider')
                    ->options([
                        'iana' => 'IANA (Default)',
                        'whoisxmlapi' => 'WhoisXML API',
                    ])
                    ->default('iana')
                    ->required(),
                Select::make('ip_geolocation_provider')
                    ->label('IP Geolocation Provider')
                    ->options([
                        'ip-api' => 'IP-API (Free)',
                        'ipinfo' => 'IPInfo.io',
                    ])
                    ->default('ip-api')
                    ->required(),
                TextInput::make('ip_geolocation_api_key')
                    ->label('IP Geolocation API Key')
                    ->password()
                    ->helperText('Required for IPInfo.io provider'),
                Select::make('asn_provider')
                    ->label('ASN Provider')
                    ->options([
                        'ip-api' => 'IP-API (Free, bundled with geolocation)',
                    ])
                    ->default('ip-api')
                    ->required(),
                Select::make('ssl_provider')
                    ->label('SSL Provider')
                    ->options([
                        'native' => 'Native PHP (openssl)',
                    ])
                    ->default('native')
                    ->required(),
                Select::make('dns_provider')
                    ->label('DNS Provider')
                    ->options([
                        'native' => 'Native PHP (dns_get_record)',
                    ])
                    ->default('native')
                    ->required(),
            ])
            ->statePath('data');
    }

    public function save(): void
    {
        $data = $this->form->getState();

        Setting::set('whois_provider', $data['whois_provider'] ?? 'iana');
        Setting::set('ip_geolocation_provider', $data['ip_geolocation_provider'] ?? 'ip-api');
        Setting::set('asn_provider', $data['asn_provider'] ?? 'ip-api');
        Setting::set('ssl_provider', $data['ssl_provider'] ?? 'native');
        Setting::set('dns_provider', $data['dns_provider'] ?? 'native');

        if (! empty($data['ip_geolocation_api_key'])) {
            Setting::set('ip_geolocation_api_key', $data['ip_geolocation_api_key'], 'string', true);
        }

        Notification::make()
            ->title('Settings saved successfully')
            ->success()
            ->send();
    }
}
