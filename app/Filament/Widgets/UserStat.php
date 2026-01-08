<?php

namespace App\Filament\Widgets;

use Filament\Widgets\StatsOverviewWidget;
use Filament\Support\Enums\IconPosition;
use Filament\Widgets\StatsOverviewWidget\Stat;

class UserStat extends StatsOverviewWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Total Users', \App\Models\User::count())
            ->description('New users registered in the system')
            ->descriptionIcon('heroicon-o-user-group', IconPosition::Before)
            ->chart([1, 5, 10, 20, 15, 30, 25, 40, 35, 50])
            ->color('success')

        ];
    }
}
