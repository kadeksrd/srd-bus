<?php

namespace App\Services\Payment;

use App\Models\Setting;
use Illuminate\Support\Facades\Cache;

/**
 * Resolves the active payment gateway at runtime.
 * Admin can switch gateway from Filament settings panel
 * without redeploying — the active gateway is stored in DB.
 */
class PaymentGatewayManager
{
    public function driver(?string $gateway = null): PaymentGatewayInterface
    {
        $gateway ??= $this->activeGateway();

        return match($gateway) {
            'xendit'    => app(XenditService::class),
            'doku'      => app(DokuService::class),
            'midtrans'  => app(MidtransService::class),
            default     => app(MidtransService::class),
        };
    }

    /**
     * Get the active gateway from DB settings (with cache).
     * Falls back to config/env if no DB setting found.
     */
    public function activeGateway(): string
    {
        return Cache::remember('active_payment_gateway', 60, function () {
            $setting = Setting::where('key', 'active_payment_gateway')->first();
            return $setting?->value ?? config('payment.default', 'midtrans');
        });
    }

    /**
     * Switch the active gateway (called from admin panel).
     */
    public function setActiveGateway(string $gateway): void
    {
        if (!in_array($gateway, ['midtrans', 'xendit', 'doku'])) {
            throw new \InvalidArgumentException("Gateway '{$gateway}' tidak didukung.");
        }

        Setting::updateOrCreate(
            ['key' => 'active_payment_gateway'],
            [
                'group' => 'payment',
                'value' => $gateway,
                'type'  => 'string',
                'label' => 'Gateway Pembayaran Aktif',
            ]
        );

        Cache::forget('active_payment_gateway');
    }

    public function availableGateways(): array
    {
        return [
            'midtrans' => 'Midtrans (Snap)',
            'xendit'   => 'Xendit Invoice',
            'doku'     => 'DOKU Checkout',
        ];
    }
}
