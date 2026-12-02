<?php

namespace App\Filament\DeskWidgets;

use App\Models\PlainNote;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Notes', (string) PlainNote::query()->count())
                ->description('Plainnote records')
                ->color('primary'),
        ];
    }
}
