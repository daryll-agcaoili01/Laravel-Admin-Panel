<?php

namespace App\Filament\Resources\Candidates\Tables;

use App\Models\Position;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Actions\BulkAction;

use Illuminate\Support\Collection;
use Filament\Forms;



class CandidatesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('poll_id')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('position_id')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('name')
                    ->searchable(),
                TextColumn::make('photo')
                    ->searchable(),
                TextColumn::make('course')
                    ->searchable(),
                TextColumn::make('year_level')
                    ->searchable(),
                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                    //Assign Position
                    BulkAction::make('assignPosition')
                    ->label('Assign Position')
                    ->icon('heroicon-o-user-group')
                    ->form([
                        Forms\Components\Select::make('position_id')
                            ->label('Position')
                            ->options(Position::pluck('name', 'id'))
                            ->required(),
                    ])
                    ->action(function (Collection $records, array $data) {
                        $records->each(function ($record) use ($data) {
                            $record->update([
                                'position_id' => $data['position_id'],
                            ]);
                        });
                    }),
                    //Approval Candidate
                    BulkAction::make('approve')
                    ->label('Approve')
                    ->icon('heroicon-o-check-circle')
                    ->color('success')
                    ->requiresConfirmation()
                    ->action(fn (Collection $records)
                        => $records->each->update([
                            'status' => 'approved',
                        ])),
                        //Soft Delete
                        BulkAction::make('remove')
                        ->label('Remove')
                        ->color('danger')
                        ->requiresConfirmation()
                        ->action(fn (Collection $records)
                            => $records->each->update([
                                'poll_id' => null,
                            ])),

                ]),
                
            ]);
    }
}
