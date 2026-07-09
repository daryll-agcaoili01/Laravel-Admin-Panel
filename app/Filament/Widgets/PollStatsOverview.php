<?php

namespace App\Filament\Widgets;

use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class PollStatsOverview extends StatsOverviewWidget
{
    protected int|string|array $columnSpan = '';
    protected function getStats(): array
    {
        return [
            //
        ];
    }
}
