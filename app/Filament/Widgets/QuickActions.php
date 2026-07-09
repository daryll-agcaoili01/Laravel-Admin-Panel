<?php

namespace App\Filament\Widgets;

use Filament\Widgets\Widget;

class QuickActions extends Widget
{
    protected int|string|array $columnSpan = [
    'default' => 1,
    'md' =>3,
    'lg' => 3,
];
    // protected string $view = 'filament.widgets.quick-actions';
    protected string $view = 'filament.widgets.quick-actions';

    // protected int|string|array $columnSpan = 'full';
}
