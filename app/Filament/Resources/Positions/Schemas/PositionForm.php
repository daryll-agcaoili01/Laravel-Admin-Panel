<?php

namespace App\Filament\Resources\Positions\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class PositionForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('poll.title')
                    ->label("Poll")
                    ->searchable()
                    ->sortable()
                    ->required(),
                    // ->numeric(),
                TextInput::make('name')
                    ->required(),
                TextInput::make('max_votes')
                    ->required()
                    ->numeric()
                    ->default(1),
                TextInput::make('display_order')
                    ->required()
                    ->numeric()
                    ->default(1),
            ]);
    }
}
