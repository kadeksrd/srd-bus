<?php

namespace App\Filament\Widgets;

use App\Enums\BookingStatus;
use App\Models\Booking;
use App\Helpers\Rupiah;
use Filament\Widgets\ChartWidget;
use Illuminate\Support\Carbon;

class BookingChartWidget extends ChartWidget
{
    protected static ?string $heading      = 'Revenue & Booking (30 Hari Terakhir)';
    protected static ?int    $sort         = 2;
    protected int | string | array $columnSpan = 'full';

    protected function getData(): array
    {
        $days    = collect(range(29, 0))->map(fn ($i) => now()->subDays($i)->format('Y-m-d'));
        $labels  = $days->map(fn ($d) => Carbon::parse($d)->locale('id')->translatedFormat('d M'));

        // Revenue per day
        $revenueData = Booking::where('status', BookingStatus::Confirmed)
            ->where('created_at', '>=', now()->subDays(30))
            ->selectRaw('DATE(created_at) as date, SUM(total_amount) as total')
            ->groupBy('date')
            ->pluck('total', 'date');

        // Booking count per day
        $bookingData = Booking::where('status', BookingStatus::Confirmed)
            ->where('created_at', '>=', now()->subDays(30))
            ->selectRaw('DATE(created_at) as date, COUNT(*) as count')
            ->groupBy('date')
            ->pluck('count', 'date');

        $revenues = $days->map(fn ($d) => (int) ($revenueData[$d] ?? 0));
        $bookings = $days->map(fn ($d) => (int) ($bookingData[$d] ?? 0));

        return [
            'datasets' => [
                [
                    'label'           => 'Revenue (Rp)',
                    'data'            => $revenues->values()->toArray(),
                    'borderColor'     => '#e51919',
                    'backgroundColor' => 'rgba(229, 25, 25, 0.08)',
                    'fill'            => true,
                    'tension'         => 0.4,
                    'yAxisID'         => 'y',
                ],
                [
                    'label'           => 'Jumlah Booking',
                    'data'            => $bookings->values()->toArray(),
                    'borderColor'     => '#171d8f',
                    'backgroundColor' => 'rgba(23, 29, 143, 0.08)',
                    'fill'            => false,
                    'tension'         => 0.4,
                    'yAxisID'         => 'y1',
                ],
            ],
            'labels' => $labels->values()->toArray(),
        ];
    }

    protected function getType(): string
    {
        return 'line';
    }

    protected function getOptions(): array
    {
        return [
            'scales' => [
                'y' => [
                    'type'     => 'linear',
                    'display'  => true,
                    'position' => 'left',
                    'ticks'    => [
                        'callback' => 'function(v){ return "Rp " + (v/1000).toFixed(0) + "rb" }',
                    ],
                ],
                'y1' => [
                    'type'     => 'linear',
                    'display'  => true,
                    'position' => 'right',
                    'grid'     => ['drawOnChartArea' => false],
                ],
            ],
            'plugins' => [
                'legend' => ['position' => 'top'],
                'tooltip' => [
                    'callbacks' => [
                        'label' => 'function(ctx){ if(ctx.datasetIndex===0) return " Rp " + ctx.raw.toLocaleString("id-ID"); return " " + ctx.raw + " booking"; }',
                    ],
                ],
            ],
        ];
    }
}
