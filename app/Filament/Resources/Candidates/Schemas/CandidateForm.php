<?php

namespace App\Filament\Resources\Candidates\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class CandidateForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('poll.title')
                ->label("Poll"),
                // ->required(),
                // ->numeric(),
                TextInput::make('position.name')
                ->label("Position"),
                    // ->required(),
                    // ->numeric(),
                TextInput::make('name')
                    ->required(),
                TextInput::make('photo')
                    ->default(null),
                TextInput::make('course')
                    ->default(null),
                TextInput::make('year_level')
                    ->default(null),
                Textarea::make('platform')
                    ->default(null)
                    ->columnSpanFull(),
            ]);
    }
}
