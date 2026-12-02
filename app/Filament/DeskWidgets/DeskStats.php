<?php

namespace App\Filament\DeskWidgets;

use App\Models\WeightMark;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Weight', (string) WeightMark::query()->count())
                ->description('Scalelog records')
                ->color('primary'),
        ];
    }
}
