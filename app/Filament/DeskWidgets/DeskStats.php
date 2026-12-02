<?php

namespace App\Filament\DeskWidgets;

use App\Models\ShopAccount;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Shop CRM', (string) ShopAccount::query()->count())
                ->description('Shopcrm records')
                ->color('primary'),
        ];
    }
}
