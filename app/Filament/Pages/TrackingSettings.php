<?php

namespace App\Filament\Pages;

use App\Models\Setting;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Illuminate\Support\Facades\Cache;

class TrackingSettings extends Page
{
    protected static ?string $navigationIcon  = 'heroicon-o-chart-bar';
    protected static ?string $navigationGroup = 'Pengaturan';
    protected static ?string $navigationLabel = 'Tracking & Analytics';
    protected static ?string $title           = 'Pengaturan Tracking & Analytics';
    protected static ?int    $navigationSort  = 2;
    protected static string  $view            = 'filament.pages.tracking-settings';

    public bool    $tracking_enabled  = true;
    public ?string $ga4_id            = '';
    public ?string $meta_pixel_id     = '';
    public ?string $tiktok_pixel_id   = '';

    public function mount(): void
    {
        $settings = Setting::where('group', 'tracking')->pluck('value', 'key');

        $this->tracking_enabled  = (bool) $settings->get('tracking_enabled',  '1');
        $this->ga4_id            = $settings->get('ga4_id',            env('GOOGLE_ANALYTICS_ID', ''));
        $this->meta_pixel_id     = $settings->get('meta_pixel_id',     env('META_PIXEL_ID', ''));
        $this->tiktok_pixel_id   = $settings->get('tiktok_pixel_id',   env('TIKTOK_PIXEL_ID', ''));
    }

    public function form(Form $form): Form
    {
        return $form->schema([

            Forms\Components\Section::make('Status Tracking')
                ->schema([
                    Forms\Components\Toggle::make('tracking_enabled')
                        ->label('Aktifkan Semua Tracking')
                        ->helperText('Matikan untuk mematikan semua pixel & analytics sekaligus.')
                        ->onColor('success')
                        ->offColor('danger'),
                ]),

            Forms\Components\Section::make('Google Analytics 4')
                ->description('Pantau traffic, konversi, dan perilaku pengguna di website.')
                ->schema([
                    Forms\Components\TextInput::make('ga4_id')
                        ->label('Measurement ID')
                        ->placeholder('G-XXXXXXXXXX')
                        ->helperText('Dari Google Analytics → Admin → Data Streams → Measurement ID')
                        ->prefixIcon('heroicon-o-chart-bar'),

                    Forms\Components\Placeholder::make('ga4_events_info')
                        ->label('Events yang Dilacak')
                        ->content('page_view · search · view_item · begin_checkout · add_payment_info · purchase'),
                ]),

            Forms\Components\Section::make('Meta (Facebook) Pixel')
                ->description('Retargeting, lookalike audience, dan konversi iklan Facebook/Instagram.')
                ->schema([
                    Forms\Components\TextInput::make('meta_pixel_id')
                        ->label('Pixel ID')
                        ->placeholder('123456789012345')
                        ->helperText('Dari Meta Business Suite → Events Manager → Pixels')
                        ->prefixIcon('heroicon-o-eye'),

                    Forms\Components\Placeholder::make('meta_events_info')
                        ->label('Events yang Dilacak')
                        ->content('PageView · Search · ViewContent · InitiateCheckout · AddPaymentInfo · Purchase'),
                ]),

            Forms\Components\Section::make('TikTok Pixel')
                ->description('Tracking konversi untuk iklan TikTok.')
                ->schema([
                    Forms\Components\TextInput::make('tiktok_pixel_id')
                        ->label('Pixel ID')
                        ->placeholder('CXXXXXXXXXXXXXXXX')
                        ->helperText('Dari TikTok Ads Manager → Assets → Events → Web Events')
                        ->prefixIcon('heroicon-o-video-camera'),

                    Forms\Components\Placeholder::make('tiktok_events_info')
                        ->label('Events yang Dilacak')
                        ->content('PageView · Search · ViewContent · InitiateCheckout · CompletePayment'),
                ]),

        ])->statePath('');
    }

    public function save(): void
    {
        $data = [
            'tracking_enabled'  => ['value' => $this->tracking_enabled ? '1' : '0',     'label' => 'Tracking Aktif'],
            'ga4_id'            => ['value' => $this->ga4_id ?? '',                      'label' => 'Google Analytics 4 ID'],
            'meta_pixel_id'     => ['value' => $this->meta_pixel_id ?? '',               'label' => 'Meta Pixel ID'],
            'tiktok_pixel_id'   => ['value' => $this->tiktok_pixel_id ?? '',             'label' => 'TikTok Pixel ID'],
        ];

        foreach ($data as $key => $item) {
            Setting::updateOrCreate(
                ['key' => $key],
                ['group' => 'tracking', 'value' => $item['value'], 'label' => $item['label'], 'type' => 'string']
            );
        }

        Cache::forget('tracking_config');

        Notification::make()
            ->title('Pengaturan tracking disimpan!')
            ->success()
            ->send();
    }
}
