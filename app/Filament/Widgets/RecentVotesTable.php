<?php

namespace App\Filament\Widgets;

use Filament\Actions\BulkActionGroup;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;
use Illuminate\Database\Eloquent\Builder;
use App\Models\Vote;
use Filament\Tables\Columns\TextColumn;



class RecentVotesTable extends TableWidget
{
    // protected static ?string $maxHeight = '280px';
    protected int|string|array $columnSpan = [
    'default' => 1,
    'md' => 3,
    'lg' => 3,
];
    public function table(Table $table): Table
    {
        return $table
            ->query(fn (): Builder => Vote::query())
            ->columns([
                //
                TextColumn::make('poll.title')
                    ->label("Poll")
                    ->sortable(),
                TextColumn::make('position.name')
                    ->label("Position")
                    ->sortable(),
                TextColumn::make('candidate.name')
                    ->label("Candidate")
                    ->sortable(),   
                TextColumn::make('user.name')
                    ->label("Voter")
                    ->sortable(),  
            ])
            ->filters([
                //
            ])
            ->headerActions([
                //
            ])
            ->recordActions([
                //
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    //
                ]),
            ]);
    }
}
