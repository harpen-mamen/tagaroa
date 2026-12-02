<?php

namespace App\Filament\Resources\CategoryEditorAssignments;

use App\Filament\Resources\CategoryEditorAssignments\Pages\CreateCategoryEditorAssignment;
use App\Filament\Resources\CategoryEditorAssignments\Pages\EditCategoryEditorAssignment;
use App\Filament\Resources\CategoryEditorAssignments\Pages\ListCategoryEditorAssignments;
use App\Filament\Resources\CategoryEditorAssignments\Schemas\CategoryEditorAssignmentForm;
use App\Filament\Resources\CategoryEditorAssignments\Tables\CategoryEditorAssignmentsTable;
use App\Models\CategoryEditorAssignment;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class CategoryEditorAssignmentResource extends Resource
{
    protected static ?string $model = CategoryEditorAssignment::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    public static function canViewAny(): bool
    {
        return auth()->user()?->isSuperAdmin() ?? false;
    }

    public static function form(Schema $schema): Schema
    {
        return CategoryEditorAssignmentForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return CategoryEditorAssignmentsTable::configure($table);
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
            'index' => ListCategoryEditorAssignments::route('/'),
            'create' => CreateCategoryEditorAssignment::route('/create'),
            'edit' => EditCategoryEditorAssignment::route('/{record}/edit'),
        ];
    }
}
