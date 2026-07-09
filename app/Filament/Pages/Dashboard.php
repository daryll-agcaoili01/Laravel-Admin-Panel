<?php

namespace App\Filament\Pages;

use Filament\Pages\Dashboard as BaseDashboard;

class Dashboard extends BaseDashboard
{
    public function getColumns(): int | array
    {
        return [
            'default' => 1,
            'md' => 3,
            'lg' => 5,
            // 'xl' => 4,
        ];
    }

    public function getHeaderWidgets(): array
    {
        return [
            \App\Filament\Widgets\PollOverview::class,
        ];
    }
        public function getWidgets(): array
    {
        return [
            \App\Filament\Widgets\MyPolls::class,
            \App\Filament\Widgets\VotesChart::class,
            \App\Filament\Widgets\RecentVotesTable::class,
            \App\Filament\Widgets\QuickActions::class,
        ];
    }
}