<?php

namespace App\Filament\Resources\FinanceCategories;

use App\Filament\Resources\FinanceCategories\Pages\CreateFinanceCategory;
use App\Filament\Resources\FinanceCategories\Pages\EditFinanceCategory;
use App\Filament\Resources\FinanceCategories\Pages\ListFinanceCategories;
use App\Models\FinanceCategory;
use BackedEnum;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class FinanceCategoryResource extends Resource
{
    protected static ?string $model = FinanceCategory::class;

    protected static ?string $navigationLabel = 'Kategori Keuangan';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedTag;

    public static function canViewAny(): bool
    {
        return auth()->user()?->hasPermissionTo('finance.view') ?? false;
    }

    public static function canCreate(): bool
    {
        return auth()->user()?->hasPermissionTo('finance.manage') ?? false;
    }

    public static function canEdit($record): bool
    {
        return auth()->user()?->hasPermissionTo('finance.manage') ?? false;
    }

    public static function canDelete($record): bool
    {
        return false;
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('name')->label('Nama kategori')->required()->maxLength(255),
            Select::make('type')->label('Jenis')->options([
                'income' => 'Pemasukan',
                'expense' => 'Pengeluaran',
            ])->required(),
            Select::make('is_active')->label('Status')->options([1 => 'Aktif', 0 => 'Tidak aktif'])->required()->default(1),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            TextColumn::make('name')->label('Nama')->searchable()->sortable(),
            TextColumn::make('type')->label('Jenis')->badge(),
            IconColumn::make('is_active')->label('Aktif')->boolean(),
        ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListFinanceCategories::route('/'),
            'create' => CreateFinanceCategory::route('/create'),
            'edit' => EditFinanceCategory::route('/{record}/edit'),
        ];
    }
}
