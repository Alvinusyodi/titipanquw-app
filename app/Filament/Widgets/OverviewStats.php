<?php

namespace App\Filament\Widgets;

use App\Models\Customer;
use App\Models\Order;
use App\Models\Reward;
use App\Models\Trip;
use Carbon\Carbon;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class OverviewStats extends BaseWidget
{
    // protected function getStats(): array
    // {
    //     return [
    //         Stat::make('Total Customer', Customer::count())
    //             ->label('Total Customer')
    //             ->color('success')
    //             ->icon('heroicon-o-users'),

    //         Stat::make(
    //             'Total Revenue',
    //             'Rp ' . number_format(Order::sum('total_harga'), 0, ',', '.')
    //         )
    //             ->label('Total Pemasukan')
    //             ->color('primary')
    //             ->icon('heroicon-o-banknotes'),

    //         Stat::make('Product Reward', Reward::count())
    //             ->label('Semua Product')
    //             ->color('warning')
    //             ->icon('heroicon-o-archive-box'),
    //     ];
    // }

    protected function getStats(): array
    {
        // =========================
        // CUSTOMER
        // =========================
        $totalCustomer = Customer::count();
        $lastCustomer = Customer::latest()->first();

        $beforeCustomer = $lastCustomer
            ? Customer::where('id', '<', $lastCustomer->id)->count()
            : 0;

        $diffCustomer = $totalCustomer - $beforeCustomer;

        $customerDescription = 'Belum ada data baru';
        $customerColor = 'gray';

        if ($diffCustomer != 0) {
            $customerDescription =
                ($diffCustomer >= 0 ? '+ ' : '- ') . abs($diffCustomer) . ' Customer Baru';

            $customerColor = $diffCustomer >= 0 ? 'success' : 'danger';
        }

        // =========================
        // PRODUCT
        // =========================
        $totalProduct = Reward::count();
        $lastProduct = Reward::latest()->first();

        $beforeProduct = $lastProduct
            ? Reward::where('id', '<', $lastProduct->id)->count()
            : 0;

        $diffProduct = $totalProduct - $beforeProduct;

        $productDescription = 'Belum ada data baru';
        $productColor = 'gray';

        if ($diffProduct != 0) {
            $productDescription =
                ($diffProduct >= 0 ? '+ ' : '- ') . abs($diffProduct) . ' Product Baru';

            $productColor = $diffProduct >= 0 ? 'success' : 'danger';
        }

        // =========================
        // REVENUE
        // =========================
        $tripIds = Trip::where('status_trip', 'completed')
            ->orderByDesc('tanggal_berangkat')
            ->pluck('id')
            ->take(2);

        $lastTripId = $tripIds[0] ?? null;
        $prevTripId = $tripIds[1] ?? null;

        $lastTripRevenue = $lastTripId
            ? Order::where('trip_id', $lastTripId)
            ->where('status_pembayaran', 'paid')
            ->sum('total_harga')
            : 0;

        $prevTripRevenue = $prevTripId
            ? Order::where('trip_id', $prevTripId)
            ->where('status_pembayaran', 'paid')
            ->sum('total_harga')
            : 0;

        $totalRevenue = Order::where('status_pembayaran', 'paid')
            ->whereHas('trip', function ($query) {
                $query->where('status_trip', 'completed');
            })
            ->sum('total_harga');

        $diffRevenue = $lastTripRevenue - $prevTripRevenue;

        if ($diffRevenue == 0) {
            $revenueDescription = 'Belum ada data';
            $revenueIcon = 'heroicon-o-information-circle';
            $revenueColor = 'gray';
        } else {
            $revenueDescription =
                ($diffRevenue >= 0 ? '+ Rp ' : '- Rp ') .
                number_format(abs($diffRevenue), 0, ',', '.');

            $revenueIcon = $diffRevenue >= 0
                ? 'heroicon-m-arrow-trending-up'
                : 'heroicon-m-arrow-trending-down';

            $revenueColor = $diffRevenue >= 0 ? 'success' : 'danger';
        }

        return [
            // CUSTOMER
            Stat::make('Total Customer', $totalCustomer)
                ->description($customerDescription)
                ->color($customerColor),
            // PRODUCT
            Stat::make('Product Reward', $totalProduct)
                ->description($productDescription)
                ->color($productColor),
            //REVENUE   
            Stat::make(
                'Total Revenue',
                'Rp ' . number_format($totalRevenue, 0, ',', '.')
            )
                ->description(
                    ($diffRevenue >= 0 ? '+ Rp ' : '- Rp ') .
                        number_format(abs($diffRevenue), 0, ',', '.')
                )
                ->description($revenueDescription)
                ->descriptionIcon($revenueIcon)
                ->color($revenueColor)
                ->icon('heroicon-o-banknotes')
        ];
    }
}
