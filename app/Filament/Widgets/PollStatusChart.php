<?php

namespace App\Filament\Widgets;

use Filament\Widgets\ChartWidget;

class PollStatusChart extends ChartWidget
{
    protected ?string $heading = 'Poll Status Chart';
protected int|string|array $columnSpan = [
    'default' => 'full',
    'md' => 1,
    'xl' => 2,
];
    protected function getData(): array
    {
        return [
            //
        ];
    }

    protected function getType(): string
    {
        return 'doughnut';
    }
}
