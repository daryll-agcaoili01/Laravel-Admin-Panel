<?php

namespace App\Filament\Resources\RespondentGroups;

use App\Filament\Resources\RespondentGroups\Pages\CreateRespondentGroup;
use App\Filament\Resources\RespondentGroups\Pages\EditRespondentGroup;
use App\Filament\Resources\RespondentGroups\Pages\ListRespondentGroups;
use App\Filament\Resources\RespondentGroups\Schemas\RespondentGroupForm;
use App\Filament\Resources\RespondentGroups\Tables\RespondentGroupsTable;
use App\Models\RespondentGroup;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
// use Illuminate\Database\Eloquent\SoftDeletingScope;

class RespondentGroupResource extends Resource
{
    protected static ?string $model = RespondentGroup::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-users';

    protected static ?string $recordTitleAttribute = 'name';

    public static function form(Schema $schema): Schema
    {
        return RespondentGroupForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return RespondentGroupsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListRespondentGroups::route('/'),
            'create' => CreateRespondentGroup::route('/create'),
            'edit' => EditRespondentGroup::route('/{record}/edit'),
        ];
    }

    // public static function getRecordRouteBindingEloquentQuery(): Builder
    // {
    //     return parent::getRecordRouteBindingEloquentQuery()
    //         ->withoutGlobalScopes([
    //             SoftDeletingScope::class,
    //         ]);
    // }
}
