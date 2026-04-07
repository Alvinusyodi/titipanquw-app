<?php

namespace App\Filament\Widgets;

use App\Models\Customer;
use App\Models\Order;
use Filament\Tables;
use Filament\Widgets\TableWidget as BaseWidget;
use Illuminate\Database\Eloquent\Builder;

class TopCustomerTable extends BaseWidget
{
    protected static ?string $heading = 'Top Customer';

    protected int | string | array $columnSpan = 'full';

    protected static ?int $sort = 2;

    protected function isTablePaginationEnabled(): bool
    {
        return false;
    }

    protected function getTableQuery(): Builder
    {
        return Customer::query()
            ->with(['lastOrderTrip' => function ($query) {
                $query->whereHas('orders', function ($q) {
                    $q->where('status_pembayaran', 'paid');
                });
            }])
            ->withSum(['orders as total_belanja' => function ($query) {
                $query->where('status_pembayaran', 'paid');
            }], 'total_harga')
            ->withMax(['orders as tanggal_order_terakhir' => function ($query) {
                $query->where('status_pembayaran', 'paid'); 
            }], 'tanggal_order')
            ->whereHas('orders', function ($query) {
                $query->where('status_pembayaran', 'paid'); 
            })
            ->orderByDesc('total_belanja')
            ->limit(3);
    }

    protected function getTableColumns(): array
    {
        return [
            Tables\Columns\TextColumn::make('nama_customer')
                ->label('Nama Customer')
                ->badge()
                ->color(function ($record) {
                    $rank = $this->getCustomerRank($record->total_belanja);

                    if ($rank == 1) return 'success';
                    if ($rank == 2) return 'warning';
                    if ($rank == 3) return 'info';
                    return 'gray';
                })
                ->formatStateUsing(function ($state, $record) {
                    $rank = $this->getCustomerRank($record->total_belanja);

                    if ($rank == 1) {
                        return '🏆 ' . $state;
                    } elseif ($rank == 2) {
                        return '🥈 ' . $state;
                    } elseif ($rank == 3) {
                        return '🥉 ' . $state;
                    }

                    return $state;
                }),
            Tables\Columns\TextColumn::make('tanggal_order_terakhir')
                ->label('Tanggal Order')
                ->date('d M Y'),
            Tables\Columns\TextColumn::make('lastOrderTrip.nama_trip')
                ->label('Trip Terakhir')
                ->getStateUsing(fn($record) => $record->lastOrderTrip?->nama_trip ?? '-'),
            Tables\Columns\TextColumn::make('total_belanja')
                ->label('Total Belanja')
                ->formatStateUsing(fn($state) => 'Rp ' . number_format($state, 0, ',', '.'))
                ->badge()
                ->color(function ($record) {
                    $rank = $this->getCustomerRank($record->total_belanja);

                    if ($rank == 1) return 'success';
                    if ($rank == 2) return 'warning';
                    if ($rank == 3) return 'info';
                    return 'gray';
                }),
        ];
    }

    protected function getCustomerRank($totalBelanja): int
    {
        static $rankings = [];
        static $processed = false;

        if (!$processed) {
            $customers = $this->getTableQuery()->get();
            $sortedBelanja = $customers->pluck('total_belanja')->unique()->sortDesc()->values();

            foreach ($customers as $customer) {
                $rankings[$customer->total_belanja] = $sortedBelanja->search($customer->total_belanja) + 1;
            }

            $processed = true;
        }

        return $rankings[$totalBelanja] ?? 999;
    }
}
