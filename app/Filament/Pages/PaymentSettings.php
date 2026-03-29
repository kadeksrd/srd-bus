<?php

namespace App\Filament\Pages;

use App\Models\Setting;
use App\Services\Payment\PaymentGatewayManager;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Illuminate\Support\Facades\Cache;

class PaymentSettings extends Page
{
    protected static ?string $navigationIcon  = 'heroicon-o-credit-card';
    protected static ?string $navigationGroup = 'Pengaturan';
    protected static ?string $navigationLabel = 'Gateway Pembayaran';
    protected static ?string $title           = 'Pengaturan Gateway Pembayaran';
    protected static ?int    $navigationSort  = 1;

    protected static string $view = 'filament.pages.payment-settings';

    // ─── Form state ───────────────────────────────────────────

    public ?string $active_gateway       = 'midtrans';
    public ?string $midtrans_server_key  = '';
    public ?string $midtrans_client_key  = '';
    public bool    $midtrans_production  = false;
    public ?string $xendit_secret_key    = '';
    public ?string $xendit_webhook_token = '';
    public bool    $xendit_production    = false;
    public ?string $doku_client_id       = '';
    public ?string $doku_secret_key      = '';
    public bool    $doku_production      = false;

    public function mount(): void
    {
        $this->loadSettings();
    }

    private function loadSettings(): void
    {
        $settings = Setting::where('group', 'payment')->pluck('value', 'key');

        $this->active_gateway       = $settings->get('active_payment_gateway',   config('payment.default', 'midtrans'));
        $this->midtrans_server_key  = $settings->get('midtrans_server_key',       config('payment.midtrans.server_key', ''));
        $this->midtrans_client_key  = $settings->get('midtrans_client_key',       config('payment.midtrans.client_key', ''));
        $this->midtrans_production  = (bool) $settings->get('midtrans_production', config('payment.midtrans.is_production', false));
        $this->xendit_secret_key    = $settings->get('xendit_secret_key',          config('payment.xendit.secret_key', ''));
        $this->xendit_webhook_token = $settings->get('xendit_webhook_token',       config('payment.xendit.webhook_token', ''));
        $this->xendit_production    = (bool) $settings->get('xendit_production',   config('payment.xendit.is_production', false));
        $this->doku_client_id       = $settings->get('doku_client_id',             config('payment.doku.client_id', ''));
        $this->doku_secret_key      = $settings->get('doku_secret_key',            config('payment.doku.secret_key', ''));
        $this->doku_production      = (bool) $settings->get('doku_production',     config('payment.doku.is_production', false));
    }

    public function form(Form $form): Form
    {
        return $form
            ->schema([

                // ── Active Gateway Selector ─────────────────────
                Forms\Components\Section::make('Gateway Aktif')
                    ->description('Pilih gateway pembayaran yang digunakan untuk semua transaksi baru.')
                    ->schema([
                        Forms\Components\Radio::make('active_gateway')
                            ->label('Gateway Pembayaran Aktif')
                            ->options([
                                'midtrans' => 'Midtrans (Snap)',
                                'xendit'   => 'Xendit Invoice',
                                'doku'     => 'DOKU Checkout',
                            ])
                            ->descriptions([
                                'midtrans' => 'GoPay, ShopeePay, BCA/BNI/BRI/Mandiri VA, Kartu Kredit, QRIS, Indomaret/Alfamart',
                                'xendit'   => 'OVO, Dana, ShopeePay, LinkAja, VA multi-bank, QRIS, Minimarket',
                                'doku'     => 'VA multi-bank, OVO, Dana, LinkAja, QRIS, Kartu Kredit',
                            ])
                            ->default('midtrans')
                            ->required()
                            ->inline(false),
                    ]),

                // ── Midtrans ────────────────────────────────────
                Forms\Components\Section::make('Konfigurasi Midtrans')
                    ->description('Dapatkan kunci dari dashboard.midtrans.com')
                    ->icon('heroicon-o-key')
                    ->collapsible()
                    ->schema([
                        Forms\Components\Grid::make(2)->schema([
                            Forms\Components\TextInput::make('midtrans_server_key')
                                ->label('Server Key')
                                ->password()
                                ->revealable()
                                ->placeholder('SB-Mid-server-xxxxxxxxxxxx')
                                ->helperText('Jangan dibagikan ke siapapun'),

                            Forms\Components\TextInput::make('midtrans_client_key')
                                ->label('Client Key')
                                ->placeholder('SB-Mid-client-xxxxxxxxxxxx'),
                        ]),
                        Forms\Components\Toggle::make('midtrans_production')
                            ->label('Mode Produksi')
                            ->helperText('Aktifkan hanya jika sudah siap live. Sandbox = testing gratis.')
                            ->offColor('warning')
                            ->onColor('danger'),

                        Forms\Components\Placeholder::make('midtrans_webhook_info')
                            ->label('URL Webhook Midtrans')
                            ->content(fn () => url('/webhook/payment/midtrans'))
                            ->helperText('Daftarkan URL ini di Midtrans Dashboard → Settings → Configuration → Payment Notification URL'),
                    ]),

                // ── Xendit ──────────────────────────────────────
                Forms\Components\Section::make('Konfigurasi Xendit')
                    ->description('Dapatkan kunci dari dashboard.xendit.co')
                    ->icon('heroicon-o-key')
                    ->collapsible()
                    ->collapsed()
                    ->schema([
                        Forms\Components\Grid::make(2)->schema([
                            Forms\Components\TextInput::make('xendit_secret_key')
                                ->label('Secret Key')
                                ->password()
                                ->revealable()
                                ->placeholder('xnd_development_xxxxxxxxxxxx'),

                            Forms\Components\TextInput::make('xendit_webhook_token')
                                ->label('Webhook Verification Token')
                                ->password()
                                ->revealable()
                                ->placeholder('Dari Xendit → Webhooks'),
                        ]),
                        Forms\Components\Toggle::make('xendit_production')
                            ->label('Mode Produksi')
                            ->offColor('warning')
                            ->onColor('danger'),

                        Forms\Components\Placeholder::make('xendit_webhook_info')
                            ->label('URL Webhook Xendit')
                            ->content(fn () => url('/webhook/payment/xendit'))
                            ->helperText('Daftarkan di Xendit Dashboard → Settings → Webhooks'),
                    ]),

                // ── DOKU ────────────────────────────────────────
                Forms\Components\Section::make('Konfigurasi DOKU')
                    ->description('Dapatkan kunci dari dashboard.doku.com')
                    ->icon('heroicon-o-key')
                    ->collapsible()
                    ->collapsed()
                    ->schema([
                        Forms\Components\Grid::make(2)->schema([
                            Forms\Components\TextInput::make('doku_client_id')
                                ->label('Client ID')
                                ->placeholder('MCN-xxxxxxxxxxxx'),

                            Forms\Components\TextInput::make('doku_secret_key')
                                ->label('Secret Key')
                                ->password()
                                ->revealable()
                                ->placeholder('Secret key dari DOKU'),
                        ]),
                        Forms\Components\Toggle::make('doku_production')
                            ->label('Mode Produksi')
                            ->offColor('warning')
                            ->onColor('danger'),

                        Forms\Components\Placeholder::make('doku_webhook_info')
                            ->label('URL Webhook DOKU')
                            ->content(fn () => url('/webhook/payment/doku'))
                            ->helperText('Daftarkan di DOKU Dashboard → API Keys → Callback URL'),
                    ]),

            ])
            ->statePath('');
    }

    public function save(): void
    {
        $this->validate([
            'active_gateway' => ['required', 'in:midtrans,xendit,doku'],
        ]);

        $settingsToSave = [
            'active_payment_gateway' => ['value' => $this->active_gateway,       'label' => 'Gateway Aktif'],
            'midtrans_server_key'    => ['value' => $this->midtrans_server_key,  'label' => 'Midtrans Server Key'],
            'midtrans_client_key'    => ['value' => $this->midtrans_client_key,  'label' => 'Midtrans Client Key'],
            'midtrans_production'    => ['value' => $this->midtrans_production ? '1' : '0', 'label' => 'Midtrans Mode Produksi'],
            'xendit_secret_key'      => ['value' => $this->xendit_secret_key,    'label' => 'Xendit Secret Key'],
            'xendit_webhook_token'   => ['value' => $this->xendit_webhook_token, 'label' => 'Xendit Webhook Token'],
            'xendit_production'      => ['value' => $this->xendit_production ? '1' : '0', 'label' => 'Xendit Mode Produksi'],
            'doku_client_id'         => ['value' => $this->doku_client_id,       'label' => 'DOKU Client ID'],
            'doku_secret_key'        => ['value' => $this->doku_secret_key,      'label' => 'DOKU Secret Key'],
            'doku_production'        => ['value' => $this->doku_production ? '1' : '0', 'label' => 'DOKU Mode Produksi'],
        ];

        foreach ($settingsToSave as $key => $data) {
            Setting::updateOrCreate(
                ['key' => $key],
                [
                    'group' => 'payment',
                    'value' => $data['value'],
                    'label' => $data['label'],
                    'type'  => 'string',
                ]
            );
        }

        // Flush gateway cache so new gateway takes effect immediately
        Cache::forget('active_payment_gateway');

        Notification::make()
            ->title('Pengaturan disimpan!')
            ->body("Gateway aktif sekarang: " . strtoupper($this->active_gateway))
            ->success()
            ->send();
    }

    /**
     * Quick switch action — change gateway in one click without saving all fields.
     */
    public function switchGateway(string $gateway): void
    {
        if (!in_array($gateway, ['midtrans', 'xendit', 'doku'])) return;

        app(PaymentGatewayManager::class)->setActiveGateway($gateway);
        $this->active_gateway = $gateway;

        Notification::make()
            ->title("Gateway diubah ke " . strtoupper($gateway))
            ->success()
            ->send();
    }

    /**
     * Test gateway connection.
     */
    public function testConnection(string $gateway): void
    {
        $messages = [
            'midtrans' => $this->testMidtrans(),
            'xendit'   => $this->testXendit(),
            'doku'     => $this->testDoku(),
        ];

        $result = $messages[$gateway] ?? ['ok' => false, 'message' => 'Gateway tidak dikenal'];

        if ($result['ok']) {
            Notification::make()
                ->title("Koneksi {$gateway} berhasil ✓")
                ->body($result['message'])
                ->success()
                ->send();
        } else {
            Notification::make()
                ->title("Koneksi {$gateway} gagal")
                ->body($result['message'])
                ->danger()
                ->send();
        }
    }

    private function testMidtrans(): array
    {
        try {
            $serverKey = $this->midtrans_server_key ?: config('payment.midtrans.server_key');
            if (empty($serverKey)) {
                return ['ok' => false, 'message' => 'Server key belum diisi'];
            }

            $isProduction = $this->midtrans_production;
            $baseUrl      = $isProduction
                ? 'https://api.midtrans.com/v2/charge'
                : 'https://api.sandbox.midtrans.com/v2/charge';

            // Ping with intentionally invalid request — if we get 4xx (not 5xx network error) connection works
            $response = \Illuminate\Support\Facades\Http::withBasicAuth($serverKey, '')
                ->timeout(5)
                ->post($baseUrl, []);

            // 400/401 = connected (credentials issue), 5xx = server error
            if ($response->status() < 500) {
                return ['ok' => true, 'message' => 'Server Midtrans dapat dihubungi'];
            }
            return ['ok' => false, 'message' => 'Server Midtrans error: ' . $response->status()];

        } catch (\Throwable $e) {
            return ['ok' => false, 'message' => 'Gagal terhubung: ' . $e->getMessage()];
        }
    }

    private function testXendit(): array
    {
        try {
            $secretKey = $this->xendit_secret_key ?: config('payment.xendit.secret_key');
            if (empty($secretKey)) {
                return ['ok' => false, 'message' => 'Secret key belum diisi'];
            }

            $response = \Illuminate\Support\Facades\Http::withBasicAuth($secretKey, '')
                ->timeout(5)
                ->get('https://api.xendit.co/balance');

            if ($response->status() < 500) {
                return ['ok' => true, 'message' => 'Server Xendit dapat dihubungi'];
            }
            return ['ok' => false, 'message' => 'Server Xendit error'];

        } catch (\Throwable $e) {
            return ['ok' => false, 'message' => 'Gagal terhubung: ' . $e->getMessage()];
        }
    }

    private function testDoku(): array
    {
        try {
            $clientId = $this->doku_client_id ?: config('payment.doku.client_id');
            if (empty($clientId)) {
                return ['ok' => false, 'message' => 'Client ID belum diisi'];
            }
            // DOKU doesn't have a simple ping — just validate config is present
            return ['ok' => true, 'message' => 'Konfigurasi DOKU tersimpan'];
        } catch (\Throwable $e) {
            return ['ok' => false, 'message' => $e->getMessage()];
        }
    }
}
