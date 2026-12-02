<?php

namespace App\Filament\Resources\SpecialEditions;

use App\Filament\Resources\SpecialEditions\Pages\CreateSpecialEdition;
use App\Filament\Resources\SpecialEditions\Pages\EditSpecialEdition;
use App\Filament\Resources\SpecialEditions\Pages\ListSpecialEditions;
use App\Filament\Resources\SpecialEditions\Schemas\SpecialEditionForm;
use App\Filament\Resources\SpecialEditions\Tables\SpecialEditionsTable;
use App\Models\SpecialEdition;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class SpecialEditionResource extends Resource
{
    protected static ?string $model = SpecialEdition::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static string|\UnitEnum|null $navigationGroup = 'Redaksi';

    public static function canViewAny(): bool
    {
        return auth()->user()?->isSuperAdmin() ?? false;
    }

    public static function form(Schema $schema): Schema
    {
        return SpecialEditionForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return SpecialEditionsTable::configure($table);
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
            'index' => ListSpecialEditions::route('/'),
            'create' => CreateSpecialEdition::route('/create'),
            'edit' => EditSpecialEdition::route('/{record}/edit'),
        ];
    }
}
