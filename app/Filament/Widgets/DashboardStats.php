<?php

namespace App\Filament\Widgets;

use App\Models\Ticket;
use App\Models\Schedule;
use App\Enums\TicketStatus;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Carbon\Carbon;
use App\Helpers\Rupiah;

class DashboardStats extends BaseWidget
{
    protected static ?int $sort = 1;
    protected int | string | array $columnSpan = 'full';

    protected function getStats(): array
    {
        $today = Carbon::today();

        // 1. Pendapatan Hari Ini
        $revenueToday = Ticket::whereDate('created_at', $today)
            ->where('status', TicketStatus::Confirmed)
            ->sum('total_amount');

        // 2. Tiket Terjual Hari Ini
        $ticketsSoldToday = Ticket::whereDate('created_at', $today)
            ->where('status', TicketStatus::Confirmed)
            ->sum('passenger_count');

        // 3. Bus yang Sedang Berjalan (Operasi hari ini)
        $runningBusesToday = Schedule::where('is_active', true)
            ->get()
            ->filter(fn ($s) => $s->operatesOn($today))
            ->count();

        return [
            Stat::make('Pendapatan (Hari Ini)', Rupiah::format($revenueToday))
                ->description('Total penjualan tiket sukses')
                ->descriptionIcon('heroicon-m-banknotes')
                ->color('success'),

            Stat::make('Tiket Terjual (Hari Ini)', $ticketsSoldToday . ' Kursi')
                ->description('Tiket dengan status Lunas')
                ->descriptionIcon('heroicon-m-ticket')
                ->color('primary'),

            Stat::make('Bus Beroperasi', $runningBusesToday . ' Armada')
                ->description('Jadwal aktif pada hari ini')
                ->descriptionIcon('heroicon-m-truck')
                ->color('info'),
        ];
    }
}
