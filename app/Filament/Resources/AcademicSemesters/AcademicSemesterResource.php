<?php

namespace App\Filament\Resources\AcademicSemesters;

use App\Filament\Resources\AcademicSemesters\Pages\CreateAcademicSemester;
use App\Filament\Resources\AcademicSemesters\Pages\EditAcademicSemester;
use App\Filament\Resources\AcademicSemesters\Pages\ListAcademicSemesters;
use App\Filament\Resources\AcademicSemesters\Schemas\AcademicSemesterForm;
use App\Filament\Resources\AcademicSemesters\Tables\AcademicSemestersTable;
use App\Models\AcademicSemester;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class AcademicSemesterResource extends Resource
{
    protected static ?string $model = AcademicSemester::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    public static function canViewAny(): bool
    {
        return auth()->user()?->isSuperAdmin() ?? false;
    }

    public static function form(Schema $schema): Schema
    {
        return AcademicSemesterForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return AcademicSemestersTable::configure($table);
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
            'index' => ListAcademicSemesters::route('/'),
            'create' => CreateAcademicSemester::route('/create'),
            'edit' => EditAcademicSemester::route('/{record}/edit'),
        ];
    }
}
