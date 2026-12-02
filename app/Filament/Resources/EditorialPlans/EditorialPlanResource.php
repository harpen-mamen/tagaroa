<?php

namespace App\Filament\Resources\EditorialPlans;

use App\Filament\Resources\EditorialPlans\Pages\CreateEditorialPlan;
use App\Filament\Resources\EditorialPlans\Pages\EditEditorialPlan;
use App\Filament\Resources\EditorialPlans\Pages\ListEditorialPlans;
use App\Filament\Resources\EditorialPlans\Schemas\EditorialPlanForm;
use App\Filament\Resources\EditorialPlans\Tables\EditorialPlansTable;
use App\Models\EditorialPlan;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class EditorialPlanResource extends Resource
{
    protected static ?string $model = EditorialPlan::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static string|\UnitEnum|null $navigationGroup = 'Redaksi';

    public static function canViewAny(): bool
    {
        $user = auth()->user();

        return $user?->hasPermissionTo('newsroom.assignment.view')
            || $user?->hasPermissionTo('editorial.article.review')
            || $user?->hasPermissionTo('editorial.article.create');
    }

    public static function canCreate(): bool
    {
        return auth()->user()?->hasPermissionTo('newsroom.assignment.manage') ?? false;
    }

    public static function canEdit($record): bool
    {
        return auth()->user()?->hasPermissionTo('newsroom.assignment.manage') ?? false;
    }

    public static function getEloquentQuery(): Builder
    {
        $query = parent::getEloquentQuery();
        $user = auth()->user();

        if ($user && ! $user->isSuperAdmin()
            && ! $user->hasPermissionTo('editorial.article.approve')
            && ! $user->hasPermissionTo('editorial.article.publish')) {
            $query->whereIn('category_id', $user->accessibleCategoryIds());
        }

        return $query;
    }

    public static function form(Schema $schema): Schema
    {
        return EditorialPlanForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return EditorialPlansTable::configure($table);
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
            'index' => ListEditorialPlans::route('/'),
            'create' => CreateEditorialPlan::route('/create'),
            'edit' => EditEditorialPlan::route('/{record}/edit'),
        ];
    }
}
