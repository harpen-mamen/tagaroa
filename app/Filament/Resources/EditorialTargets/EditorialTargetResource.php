<?php

namespace App\Filament\Resources\EditorialTargets;

use App\Filament\Resources\EditorialTargets\Pages\CreateEditorialTarget;
use App\Filament\Resources\EditorialTargets\Pages\EditEditorialTarget;
use App\Filament\Resources\EditorialTargets\Pages\ListEditorialTargets;
use App\Filament\Resources\EditorialTargets\Schemas\EditorialTargetForm;
use App\Filament\Resources\EditorialTargets\Tables\EditorialTargetsTable;
use App\Models\EditorialTarget;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class EditorialTargetResource extends Resource
{
    protected static ?string $model = EditorialTarget::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    public static function canViewAny(): bool
    {
        return auth()->user()?->isSuperAdmin() ?? false;
    }

    public static function form(Schema $schema): Schema
    {
        return EditorialTargetForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return EditorialTargetsTable::configure($table);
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
            'index' => ListEditorialTargets::route('/'),
            'create' => CreateEditorialTarget::route('/create'),
            'edit' => EditEditorialTarget::route('/{record}/edit'),
        ];
    }
}
