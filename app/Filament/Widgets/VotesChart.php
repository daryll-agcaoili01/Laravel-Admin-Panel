<?php

namespace App\Filament\Widgets;

use Filament\Widgets\ChartWidget;

class VotesChart extends ChartWidget
{
    protected ?string $maxHeight = '280px';
        protected int|string|array $columnSpan = [
        'default' => 1,
        'md' =>3,
        'lg' => 3,
      ];
     protected ?string $heading = 'Votes Chart';

     protected function getOptions(): array
{
    return [
        'maintainAspectRatio' => false,
    ];
}
    protected function getData(): array
    {
        return [
            'datasets' => [
                [
                    'label' => 'Votes created',
                    'data' => [0, 10, 5, 2, 21, 32, 45, 74, 65, 45, 77, 89],
                ],
            ],
            'labels' => ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
        ];
    }

    protected function getType(): string
    {
        return 'bar';
    }
}
