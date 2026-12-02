<?php

namespace App\Filament\Resources\BudgetPeriods;

use App\Filament\Resources\BudgetPeriods\Pages\CreateBudgetPeriod;
use App\Filament\Resources\BudgetPeriods\Pages\EditBudgetPeriod;
use App\Filament\Resources\BudgetPeriods\Pages\ListBudgetPeriods;
use App\Models\BudgetPeriod;
use BackedEnum;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class BudgetPeriodResource extends Resource
{
    protected static ?string $model = BudgetPeriod::class;

    protected static ?string $navigationLabel = 'Periode Anggaran';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCalendarDays;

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
            TextInput::make('name')->label('Nama periode')->required()->maxLength(255),
            DatePicker::make('starts_at')->label('Mulai')->required(),
            DatePicker::make('ends_at')->label('Selesai')->afterOrEqual('starts_at'),
            Select::make('status')->label('Status')->options([
                'open' => 'Terbuka',
                'closed' => 'Ditutup',
            ])->required()->default('open'),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            TextColumn::make('name')->label('Periode')->searchable()->sortable(),
            TextColumn::make('starts_at')->label('Mulai')->date()->sortable(),
            TextColumn::make('ends_at')->label('Selesai')->date()->placeholder('Belum ditentukan'),
            TextColumn::make('status')->label('Status')->badge(),
        ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListBudgetPeriods::route('/'),
            'create' => CreateBudgetPeriod::route('/create'),
            'edit' => EditBudgetPeriod::route('/{record}/edit'),
        ];
    }
}
