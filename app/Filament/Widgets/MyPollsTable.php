<?php

namespace App\Filament\Widgets;

use Filament\Actions\BulkActionGroup;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;
use Illuminate\Database\Eloquent\Builder;
use App\Models\Poll;
use Filament\Tables\Columns\TextColumn;


class MyPollsTable extends TableWidget
{

    public function table(Table $table): Table
    {
        return $table
            ->query(fn (): Builder => Poll::query())
            ->columns([
                //
                TextColumn::make('id')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('title')
                    ->label("Poll")
                    ->numeric()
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
