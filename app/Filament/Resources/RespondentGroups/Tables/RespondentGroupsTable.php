<?php

namespace App\Filament\Resources\RespondentGroups\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ForceDeleteBulkAction;
use Filament\Actions\RestoreBulkAction;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Table;

use App\Models\RespondentGroup;
use Filament\Forms\Components\Select;
use Filament\Actions\BulkAction;
use Illuminate\Support\Collection;
 use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Support\Carbon;

class RespondentGroupsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                //
            ])
            // ->filters([
            //     TrashedFilter::make(),
            // ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                    ForceDeleteBulkAction::make(),
                    RestoreBulkAction::make(),
                    //Assign Group

                    BulkAction::make('assignGroup')
                        ->label('Assign Group')
                        ->icon('heroicon-o-users')
                        ->form([
                            Select::make('respondent_group_id')
                                ->label('Respondent Group')
                                ->options(RespondentGroup::pluck('name', 'id'))
                                ->searchable()
                                ->required(),
                        ])
                        ->action(function (Collection $records, array $data) {
                            $records->each(function ($record) use ($data) {
                                $record->update([
                                    'respondent_group_id' => $data['respondent_group_id'],
                                ]);
                            });
                        })
                        ->successNotificationTitle('Respondents assigned successfully.'),
                        //Reset Password
                       

                BulkAction::make('resetPassword')
                    ->label('Reset Password')
                    ->icon('heroicon-o-key')
                    ->color('warning')
                    ->requiresConfirmation()
                    ->action(function (Collection $records) {

                        foreach ($records as $user) {

                            $password = Str::random(10);

                            $user->update([
                                'password' => Hash::make($password),
                            ]);

                            // Optional:
                            // Mail::to($user)->send(new PasswordResetMail($password));
                        }

                    }),

                    

                    BulkAction::make('verifyEmail')
                        ->label('Verify Email')
                        ->icon('heroicon-o-check-badge')
                        ->color('success')
                        ->requiresConfirmation()
                        ->action(function (Collection $records) {

                            $records->each(function ($record) {

                                $record->update([
                                    'email_verified_at' => now(),
                                ]);

                            });

                        }),


                        
                ]),
            ]);
    }
}
