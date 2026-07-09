<?php

namespace App\Filament\Widgets;

use App\Filament\Resources\Polls\PollResource;
use App\Models\Poll;
use App\Models\CreatePollRespondents;
use App\Models\Vote;
use Filament\Support\Enums\IconPosition;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;


class PollOverview extends StatsOverviewWidget
{
    protected int|string|array $columnSpan = 'full';

        protected function getColumns(): int | array
    {
        return [
            'default' => 1, // Mobile
            'md' => 3,      // Small screens
            'lg' => 5,      // Large screens
            // 'xl' => 5,      // Desktop
        ];
    }

    protected function getStats(): array
    {
        $eligible = CreatePollRespondents::count();

        $voted = CreatePollRespondents::where('has_voted', true)->count();

        $turnout = $eligible > 0
            ? round(($voted / $eligible) * 100, 1)
            : 0;

        return [

            Stat::make('My Polls', Poll::count())
                ->description('Total created polls')
                ->descriptionIcon('heroicon-m-document-text', IconPosition::Before)
                ->color('primary')
                ->chart([4, 6, 8, 10, 12, 15])
                ->url(PollResource::getUrl()),

            Stat::make('Active Polls', Poll::where('status', 'active')->count())
                ->description('Currently running')
                ->descriptionIcon('heroicon-m-play-circle', IconPosition::Before)
                ->color('success')
                ->chart([1, 2, 3, 3, 4, 5]),
                // ->url(PollResource::getUrl()),

            Stat::make('Eligible Voters', $eligible)
                ->description('Assigned respondents')
                ->descriptionIcon('heroicon-m-users', IconPosition::Before)
                ->color('info')
                ->chart([150, 300, 450, 800, 1200]),

            Stat::make('Total Votes', Vote::count())
                ->description('Votes submitted')
                ->descriptionIcon('heroicon-m-check-badge', IconPosition::Before)
                ->color('warning')
                ->chart([20, 50, 90, 130, 180]),

            Stat::make('Turnout', "{$turnout}%")
                ->description('Participation rate')
                ->descriptionIcon('heroicon-m-arrow-trending-up', IconPosition::Before)
                ->color('danger')
                ->chart([10, 30, 45, 60, 75, $turnout]),

        ];
    }
}