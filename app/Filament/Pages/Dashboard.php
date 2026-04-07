<?php

namespace App\Filament\Pages;

use App\Filament\Widgets\OverviewStats;
use App\Filament\Widgets\PointHistoryTable;
use App\Filament\Widgets\TopCustomerTable;
use App\Filament\Widgets\TripRevenueChart;
use Filament\Pages\Page;

class Dashboard extends Page
{
    protected static ?string $navigationIcon = 'heroicon-o-home';
    
    protected static string $view = 'filament.pages.dashboard';

    protected function getWidgets(): array
    {
        return [
            OverviewStats::class,
            TopCustomerTable::class,
            TripRevenueChart::class,
            // PointHistoryTable::class,
        ];
    }
}
