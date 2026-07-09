<?php

namespace App\Filament\Resources\Polls\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class PollForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('title')
                    ->required(),
                Textarea::make('description')
                    ->default(null)
                    ->columnSpanFull(),
                Select::make('type')
                    ->options(['election' => 'Election', 'survey' => 'Survey', 'referendum' => 'Referendum'])
                    ->required(),
                Select::make('status')
                    ->options([
            'draft' => 'Draft',
            'scheduled' => 'Scheduled',
            'active' => 'Active',
            'closed' => 'Closed',
            'cancelled' => 'Cancelled',
        ])
                    ->default('draft')
                    ->required(),
                DateTimePicker::make('starts_at'),
                DateTimePicker::make('ends_at'),
                Toggle::make('allow_multiple_votes')
                    ->required(),
                Toggle::make('show_live_results')
                    ->required(),
                Toggle::make('require_login')
                    ->required(),
                TextInput::make('created_by')
                    ->required()
                    ->numeric(),
            ]);
    }
}
