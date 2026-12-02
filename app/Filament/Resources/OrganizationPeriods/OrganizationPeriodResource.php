<?php

namespace App\Filament\Resources\OrganizationPeriods;

use App\Filament\Resources\OrganizationPeriods\Pages\CreateOrganizationPeriod;
use App\Filament\Resources\OrganizationPeriods\Pages\EditOrganizationPeriod;
use App\Filament\Resources\OrganizationPeriods\Pages\ListOrganizationPeriods;
use App\Filament\Resources\OrganizationPeriods\Schemas\OrganizationPeriodForm;
use App\Filament\Resources\OrganizationPeriods\Tables\OrganizationPeriodsTable;
use App\Models\OrganizationPeriod;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class OrganizationPeriodResource extends Resource
{
    protected static ?string $model = OrganizationPeriod::class;

    protected static ?string $navigationLabel = 'Periode Organisasi';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    public static function canViewAny(): bool
    {
        return auth()->user()?->hasPermissionTo('organization.view') ?? false;
    }

    public static function canCreate(): bool
    {
        return auth()->user()?->hasPermissionTo('organization.manage') ?? false;
    }

    public static function canEdit($record): bool
    {
        return auth()->user()?->hasPermissionTo('organization.manage') ?? false;
    }

    public static function canDelete($record): bool
    {
        return false;
    }

    public static function form(Schema $schema): Schema
    {
        return OrganizationPeriodForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return OrganizationPeriodsTable::configure($table);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListOrganizationPeriods::route('/'),
            'create' => CreateOrganizationPeriod::route('/create'),
            'edit' => EditOrganizationPeriod::route('/{record}/edit'),
        ];
    }
}
