<?php

namespace App\Filament\Resources\ContentFormats;

use App\Filament\Resources\ContentFormats\Pages\CreateContentFormat;
use App\Filament\Resources\ContentFormats\Pages\EditContentFormat;
use App\Filament\Resources\ContentFormats\Pages\ListContentFormats;
use App\Filament\Resources\ContentFormats\Schemas\ContentFormatForm;
use App\Filament\Resources\ContentFormats\Tables\ContentFormatsTable;
use App\Models\ContentFormat;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class ContentFormatResource extends Resource
{
    protected static ?string $model = ContentFormat::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    public static function canViewAny(): bool
    {
        return auth()->user()?->isSuperAdmin() ?? false;
    }

    public static function form(Schema $schema): Schema
    {
        return ContentFormatForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return ContentFormatsTable::configure($table);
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
            'index' => ListContentFormats::route('/'),
            'create' => CreateContentFormat::route('/create'),
            'edit' => EditContentFormat::route('/{record}/edit'),
        ];
    }
}
