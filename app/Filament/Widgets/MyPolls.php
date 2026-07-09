<?php

namespace App\Filament\Widgets;

use App\Models\Poll;

use Filament\Widgets\Widget;

class MyPolls extends Widget
{
    protected ?string $maxHeight = '280px';
    protected int|string|array $columnSpan = [
    'default' => 1,
    'md' =>3,
    'lg' => 3,
];
protected function getOptions(): array
{
    return [
        'maintainAspectRatio' => false,
    ];
}

    protected string $view = 'filament.widgets.my-polls';
    public function getPolls()
{
    return Poll::latest()
        ->take(5)
        ->get();
}
}
