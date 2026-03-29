<?php

namespace App\Filament\Widgets;

use App\Enums\BookingStatus;
use App\Enums\PaymentStatus;
use App\Models\Booking;
use App\Models\Payment;
use App\Models\Setting;
use App\Helpers\Rupiah;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Illuminate\Support\Facades\Cache;

class PaymentStatsWidget extends BaseWidget
{
    protected static ?int $sort = 1;

    protected int | string | array $columnSpan = 'full';

    protected function getStats(): array
    {
        // Today's revenue
        $todayRevenue = Booking::where('status', BookingStatus::Confirmed)
            ->whereDate('created_at', today())
            ->sum('total_amount');

        // This month's revenue
        $monthRevenue = Booking::where('status', BookingStatus::Confirmed)
            ->whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->sum('total_amount');

        // Pending payments (need attention)
        $pendingCount = Booking::where('status', BookingStatus::Pending)
            ->where('expires_at', '>', now())
            ->count();

        // Failed payments today
        $failedToday = Payment::where('status', PaymentStatus::Failed)
            ->whereDate('created_at', today())
            ->count();

        // Active gateway
        $activeGateway = Cache::get('active_payment_gateway')
            ?? Setting::where('key', 'active_payment_gateway')->value('value')
            ?? config('payment.default', 'midtrans');

        // Yesterday revenue for comparison
        $yesterdayRevenue = Booking::where('status', BookingStatus::Confirmed)
            ->whereDate('created_at', yesterday())
            ->sum('total_amount');

        $revenueChange = $yesterdayRevenue > 0
            ? round((($todayRevenue - $yesterdayRevenue) / $yesterdayRevenue) * 100, 1)
            : 0;

        return [
            Stat::make('Revenue Hari Ini', Rupiah::format($todayRevenue))
                ->description(
                    $revenueChange >= 0
                        ? "↑ {$revenueChange}% dari kemarin"
                        : "↓ " . abs($revenueChange) . "% dari kemarin"
                )
                ->descriptionIcon($revenueChange >= 0 ? 'heroicon-m-arrow-trending-up' : 'heroicon-m-arrow-trending-down')
                ->color($revenueChange >= 0 ? 'success' : 'danger')
                ->chart($this->getRevenueChart()),

            Stat::make('Revenue Bulan Ini', Rupiah::format($monthRevenue))
                ->description('Booking terkonfirmasi')
                ->descriptionIcon('heroicon-m-banknotes')
                ->color('info'),

            Stat::make('Menunggu Pembayaran', $pendingCount . ' booking')
                ->description('Belum dibayar')
                ->descriptionIcon('heroicon-m-clock')
                ->color($pendingCount > 10 ? 'warning' : 'gray'),

            Stat::make('Gateway Aktif', strtoupper($activeGateway))
                ->description($this->getGatewayMode($activeGateway))
                ->descriptionIcon('heroicon-m-credit-card')
                ->color($this->isGatewayProduction($activeGateway) ? 'danger' : 'warning')
                ->url(route('filament.admin.pages.payment-settings')),
        ];
    }

    private function getRevenueChart(): array
    {
        return Booking::where('status', BookingStatus::Confirmed)
            ->where('created_at', '>=', now()->subDays(7))
            ->selectRaw('DATE(created_at) as date, SUM(total_amount) as total')
            ->groupBy('date')
            ->orderBy('date')
            ->pluck('total')
            ->toArray();
    }

    private function getGatewayMode(string $gateway): string
    {
        $isProd = $this->isGatewayProduction($gateway);
        return $isProd ? '🔴 Mode Produksi (LIVE)' : '🟡 Mode Sandbox (Testing)';
    }

    private function isGatewayProduction(string $gateway): bool
    {
        $key = Setting::where('key', $gateway . '_production')->value('value');
        return $key === '1';
    }
}
