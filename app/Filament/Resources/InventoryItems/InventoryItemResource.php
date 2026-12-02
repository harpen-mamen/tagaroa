<?php

namespace App\Filament\Resources\InventoryItems;

use App\Filament\Resources\InventoryItems\Pages\CreateInventoryItem;
use App\Filament\Resources\InventoryItems\Pages\EditInventoryItem;
use App\Filament\Resources\InventoryItems\Pages\ListInventoryItems;
use App\Models\InventoryCategory;
use App\Models\InventoryItem;
use BackedEnum;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class InventoryItemResource extends Resource
{
    protected static ?string $model = InventoryItem::class;

    protected static ?string $navigationLabel = 'Aset Inventaris';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCube;

    public static function canViewAny(): bool
    {
        return auth()->user()?->hasPermissionTo('inventory.view') ?? false;
    }

    public static function canCreate(): bool
    {
        return auth()->user()?->hasPermissionTo('inventory.manage') ?? false;
    }

    public static function canEdit($record): bool
    {
        return auth()->user()?->hasPermissionTo('inventory.manage') ?? false;
    }

    public static function canDelete($record): bool
    {
        return false;
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('inventory_code')->label('Kode aset')->required()->maxLength(255)->unique('inventory_items', 'inventory_code', ignoreRecord: true),
            TextInput::make('name')->label('Nama aset')->required()->maxLength(255),
            Select::make('inventory_category_id')->label('Kategori')->options(fn () => InventoryCategory::orderBy('name')->pluck('name', 'id'))->searchable()->nullable(),
            TextInput::make('brand_model')->label('Merek/model')->maxLength(255),
            DatePicker::make('acquired_at')->label('Tanggal perolehan'),
            TextInput::make('acquisition_source')->label('Sumber perolehan')->maxLength(255),
            TextInput::make('acquisition_value')->label('Nilai perolehan')->numeric()->minValue(0),
            Select::make('condition')->label('Kondisi')->options(['good' => 'Baik', 'minor_damage' => 'Rusak ringan', 'major_damage' => 'Rusak berat'])->required()->default('good'),
            TextInput::make('location')->label('Lokasi')->maxLength(255),
            Select::make('status')->label('Status')->options(['available' => 'Tersedia', 'on_loan' => 'Dipinjam', 'maintenance' => 'Perawatan', 'retired' => 'Tidak digunakan'])->required()->default('available'),
            Textarea::make('notes')->label('Catatan')->columnSpanFull(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            TextColumn::make('inventory_code')->label('Kode')->searchable()->sortable(),
            TextColumn::make('name')->label('Aset')->searchable()->sortable(),
            TextColumn::make('category.name')->label('Kategori'),
            TextColumn::make('condition')->label('Kondisi')->badge(),
            TextColumn::make('status')->label('Status')->badge()->sortable(),
            TextColumn::make('location')->label('Lokasi')->placeholder('Belum ditentukan'),
        ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListInventoryItems::route('/'),
            'create' => CreateInventoryItem::route('/create'),
            'edit' => EditInventoryItem::route('/{record}/edit'),
        ];
    }
}
