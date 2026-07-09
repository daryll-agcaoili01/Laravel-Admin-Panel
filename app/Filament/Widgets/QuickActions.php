<?php

namespace App\Filament\Widgets;

use Filament\Widgets\Widget;

class QuickActions extends Widget
{
    protected int|string|array $columnSpan = [
    'default' => 2,
];
    // protected string $view = 'filament.widgets.quick-actions';
    protected string $view = 'filament.widgets.quick-actions';

    // protected int|string|array $columnSpan = 'full';
}
