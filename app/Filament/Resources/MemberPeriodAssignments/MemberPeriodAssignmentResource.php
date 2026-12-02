<?php

namespace App\Filament\Resources\MemberPeriodAssignments;

use App\Filament\Resources\MemberPeriodAssignments\Pages\CreateMemberPeriodAssignment;
use App\Filament\Resources\MemberPeriodAssignments\Pages\EditMemberPeriodAssignment;
use App\Filament\Resources\MemberPeriodAssignments\Pages\ListMemberPeriodAssignments;
use App\Filament\Resources\MemberPeriodAssignments\Schemas\MemberPeriodAssignmentForm;
use App\Filament\Resources\MemberPeriodAssignments\Tables\MemberPeriodAssignmentsTable;
use App\Models\MemberPeriodAssignment;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class MemberPeriodAssignmentResource extends Resource
{
    protected static ?string $model = MemberPeriodAssignment::class;

    protected static ?string $navigationLabel = 'Penempatan Anggota';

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
        return MemberPeriodAssignmentForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return MemberPeriodAssignmentsTable::configure($table);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListMemberPeriodAssignments::route('/'),
            'create' => CreateMemberPeriodAssignment::route('/create'),
            'edit' => EditMemberPeriodAssignment::route('/{record}/edit'),
        ];
    }
}
