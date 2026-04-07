<?php

namespace App\Filament\Widgets;

use App\Models\Trip;
use Filament\Widgets\ChartWidget;

class TripRevenueChart extends ChartWidget
{
    protected static ?string $heading = 'Total Belanja per Trip';

    protected int | string | array $columnSpan = 'full';

    protected function getData(): array
    {
        $data = Trip::where('status_trip', 'completed')
                ->withSum(['orders' => function ($query) {
                $query->where('status_pembayaran', 'paid')
                    ->where('status_pengiriman', 'completed');
            }], 'total_harga')
            ->orderByDesc('orders_sum_total_harga')
            ->get();
        $labels = $data->map(function ($trip) {
            $berangkat = \Carbon\Carbon::parse($trip->tanggal_berangkat)->format('d M Y');

            $pulang = $trip->tanggal_pulang
                ? \Carbon\Carbon::parse($trip->tanggal_pulang)->format('d M Y')
                : '-';

            return "{$trip->nama_trip} ({$berangkat} - {$pulang})";
        });

        return [
            'datasets' => [
                [
                    'label' => 'Total Belanja',
                    'data' => $data->pluck('orders_sum_total_harga')->toArray(),
                ],
            ],
            'labels' => $labels->toArray(),
        ];
    }

    protected function getType(): string
    {
        return 'bar';
    }
}
